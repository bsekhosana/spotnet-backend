<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Payments\DepositRequest;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentsController extends Controller
{
    /**
     * Create a deposit payment (for OUTER operators)
     */
    public function deposit(DepositRequest $request): JsonResponse
    {
        try {
            $operator = $request->user();

            // Only OUTER operators can make deposits
            if (!$operator->hasRole('OUTER_OPERATOR')) {
                return ResponseHelper::error('Only OUTER operators can make deposits', 403);
            }

            // Upload receipt
            $receiptPath = $this->uploadReceipt($request->file('receipt'));

            // Create payment record
            $payment = Payment::create([
                'circle_id' => $operator->circle_id,
                'operator_id' => $operator->id,
                'method_key' => $request->method_key,
                'amount_cents' => $request->amount_cents,
                'status_key' => 'pending',
                'ref' => $request->ref,
                'receipt_path' => $receiptPath,
            ]);

            return ResponseHelper::success([
                'payment' => [
                    'id' => $payment->id,
                    'amount_cents' => $payment->amount_cents,
                    'amount_formatted' => '$' . number_format($payment->amount_cents / 100, 2),
                    'method' => $payment->method_key,
                    'ref' => $payment->ref,
                    'status' => $payment->status_key,
                    'created_at' => $payment->created_at->toISOString(),
                ],
                'message' => 'Deposit submitted successfully. Please wait for admin approval.',
            ], 'Deposit created successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to create deposit: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get payment history for operator
     */
    public function history(Request $request): JsonResponse
    {
        try {
            $operator = $request->user();

            $payments = $operator->payments()
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $payments->getCollection()->transform(function ($payment) {
                return [
                    'id' => $payment->id,
                    'amount_cents' => $payment->amount_cents,
                    'amount_formatted' => '$' . number_format($payment->amount_cents / 100, 2),
                    'method' => $payment->method_key,
                    'status' => $payment->status_key,
                    'ref' => $payment->ref,
                    'created_at' => $payment->created_at->toISOString(),
                    'approved_at' => $payment->updated_at->toISOString(),
                ];
            });

            return ResponseHelper::paginated(
                $payments,
                $payments,
                'Payment history retrieved successfully'
            );

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve payment history: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get payment balance for operator
     */
    public function balance(Request $request): JsonResponse
    {
        try {
            $operator = $request->user();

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

            return ResponseHelper::success([
                'balance' => [
                    'available_cents' => $availableBalance,
                    'available_formatted' => '$' . number_format($availableBalance / 100, 2),
                    'pending_cents' => $pendingTotal,
                    'pending_formatted' => '$' . number_format($pendingTotal / 100, 2),
                    'total_deposited_cents' => $approvedTotal,
                    'total_deposited_formatted' => '$' . number_format($approvedTotal / 100, 2),
                    'total_used_cents' => $usedAmount,
                    'total_used_formatted' => '$' . number_format($usedAmount / 100, 2),
                ],
            ], 'Balance retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve balance: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Upload receipt and return path
     */
    private function uploadReceipt($file): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('payments/receipts', $filename, 'public');

        return $path;
    }
}
