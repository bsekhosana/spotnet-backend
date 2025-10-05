<?php

namespace App\Services;

use App\Models\Operator;
use App\Models\Payment;
use App\Models\RevenueProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Create a payment record
     */
    public function createPayment(array $data): Payment
    {
        return Payment::create([
            'circle_id' => $data['circle_id'],
            'operator_id' => $data['operator_id'],
            'device_id' => $data['device_id'] ?? null,
            'method_key' => $data['method_key'],
            'amount_cents' => $data['amount_cents'],
            'status_key' => $data['status_key'],
            'ref' => $data['ref'],
            'receipt_path' => $data['receipt_path'] ?? null,
        ]);
    }

    /**
     * Create deposit payment with receipt upload
     */
    public function createDeposit(Operator $operator, array $data, ?UploadedFile $receipt = null): Payment
    {
        $receiptPath = null;
        if ($receipt) {
            $receiptPath = $this->uploadReceipt($receipt);
        }

        return $this->createPayment([
            'circle_id' => $operator->circle_id,
            'operator_id' => $operator->id,
            'method_key' => $data['method_key'],
            'amount_cents' => $data['amount_cents'],
            'status_key' => 'pending',
            'ref' => $data['ref'],
            'receipt_path' => $receiptPath,
        ]);
    }

    /**
     * Approve payment
     */
    public function approvePayment(Payment $payment): Payment
    {
        $payment->update([
            'status_key' => 'approved',
        ]);

        return $payment->fresh();
    }

    /**
     * Reject payment
     */
    public function rejectPayment(Payment $payment): Payment
    {
        $payment->update([
            'status_key' => 'rejected',
        ]);

        return $payment->fresh();
    }

    /**
     * Get operator balance (wallet-like)
     */
    public function getOperatorBalance(Operator $operator): array
    {
        // Calculate approved payments total
        $approvedTotal = $operator->payments()
            ->where('status_key', 'approved')
            ->sum('amount_cents');

        // Calculate pending payments total
        $pendingTotal = $operator->payments()
            ->where('status_key', 'pending')
            ->sum('amount_cents');

        // Calculate used amount (from vouchers issued)
        $usedAmount = $operator->vouchers()
            ->whereHas('payment', function ($query) {
                $query->where('status_key', 'approved');
            })
            ->join('plans', 'vouchers.plan_id', '=', 'plans.id')
            ->sum('plans.price_cents');

        $availableBalance = $approvedTotal - $usedAmount;

        return [
            'available_cents' => $availableBalance,
            'available_formatted' => '$' . number_format($availableBalance / 100, 2),
            'pending_cents' => $pendingTotal,
            'pending_formatted' => '$' . number_format($pendingTotal / 100, 2),
            'total_deposited_cents' => $approvedTotal,
            'total_deposited_formatted' => '$' . number_format($approvedTotal / 100, 2),
            'total_used_cents' => $usedAmount,
            'total_used_formatted' => '$' . number_format($usedAmount / 100, 2),
        ];
    }

    /**
     * Check if operator has sufficient balance for split model
     */
    public function hasSufficientBalance(Operator $operator, int $amountCents): bool
    {
        $balance = $this->getOperatorBalance($operator);
        return $balance['available_cents'] >= $amountCents;
    }

    /**
     * Deduct amount from operator balance (for split model)
     */
    public function deductFromBalance(Operator $operator, int $amountCents, string $reference): Payment
    {
        $balance = $this->getOperatorBalance($operator);

        if ($balance['available_cents'] < $amountCents) {
            throw new \Exception('Insufficient balance');
        }

        // Create a deduction payment record
        return $this->createPayment([
            'circle_id' => $operator->circle_id,
            'operator_id' => $operator->id,
            'method_key' => 'BALANCE_DEDUCTION',
            'amount_cents' => -$amountCents, // Negative amount for deduction
            'status_key' => 'approved',
            'ref' => $reference,
        ]);
    }

    /**
     * Check daily fee requirement for daily model
     */
    public function checkDailyFeeRequirement(Operator $operator): array
    {
        $revenueProfile = RevenueProfile::where('circle_id', $operator->circle_id)
            ->where('active', true)
            ->where('model_key', 'daily')
            ->first();

        if (!$revenueProfile || !$revenueProfile->daily_fee_cents) {
            return [
                'required' => false,
                'amount_cents' => 0,
            ];
        }

        $balance = $this->getOperatorBalance($operator);
        $hasSufficient = $balance['available_cents'] >= $revenueProfile->daily_fee_cents;

        return [
            'required' => true,
            'amount_cents' => $revenueProfile->daily_fee_cents,
            'amount_formatted' => '$' . number_format($revenueProfile->daily_fee_cents / 100, 2),
            'has_sufficient_balance' => $hasSufficient,
            'available_balance_cents' => $balance['available_cents'],
        ];
    }

    /**
     * Process daily fee deduction
     */
    public function processDailyFee(Operator $operator): Payment
    {
        $feeRequirement = $this->checkDailyFeeRequirement($operator);

        if (!$feeRequirement['required'] || !$feeRequirement['has_sufficient_balance']) {
            throw new \Exception('Daily fee not required or insufficient balance');
        }

        return $this->deductFromBalance($operator, $feeRequirement['amount_cents'], 'DAILY_FEE-' . now()->format('Y-m-d'));
    }

    /**
     * Get payment history for operator
     */
    public function getPaymentHistory(Operator $operator, int $perPage = 20): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $operator->payments()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get pending payments for admin approval
     */
    public function getPendingPayments(): \Illuminate\Database\Eloquent\Collection
    {
        return Payment::with(['operator', 'circle'])
            ->where('status_key', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Upload receipt file
     */
    private function uploadReceipt(UploadedFile $file): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('payments/receipts', $filename, 'public');

        return $path;
    }

    /**
     * Get receipt URL
     */
    public function getReceiptUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    /**
     * Get payment statistics
     */
    public function getPaymentStats(\Carbon\Carbon $from = null, \Carbon\Carbon $to = null): array
    {
        $from = $from ?? now()->subDays(30);
        $to = $to ?? now();

        $payments = Payment::whereBetween('created_at', [$from, $to]);

        return [
            'total_payments' => $payments->count(),
            'total_amount_cents' => $payments->sum('amount_cents'),
            'total_amount_formatted' => '$' . number_format($payments->sum('amount_cents') / 100, 2),
            'pending_payments' => $payments->where('status_key', 'pending')->count(),
            'approved_payments' => $payments->where('status_key', 'approved')->count(),
            'rejected_payments' => $payments->where('status_key', 'rejected')->count(),
            'period' => [
                'from' => $from->toISOString(),
                'to' => $to->toISOString(),
            ],
        ];
    }
}
