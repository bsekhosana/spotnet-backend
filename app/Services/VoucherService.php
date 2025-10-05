<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Voucher;
use Illuminate\Support\Str;

class VoucherService
{
    public function __construct(
        private DeviceService $deviceService,
        private PaymentService $paymentService,
        private SettingsService $settingsService
    ) {}

    /**
     * Issue a new voucher
     */
    public function issue(array $data, Operator $operator): array
    {
        $plan = Plan::findOrFail($data['plan_id']);

        // Check device capacity if device_id provided
        if (isset($data['device_id'])) {
            $device = Device::findOrFail($data['device_id']);
            $capacity = $this->deviceService->checkCapacity($device);

            if ($capacity['at_capacity']) {
                throw new \Exception('Device at maximum capacity');
            }
        }

        // Generate unique voucher code
        $code = $this->generateVoucherCode();

        // Create payment record
        $payment = $this->paymentService->createPayment([
            'circle_id' => $operator->circle_id,
            'operator_id' => $operator->id,
            'device_id' => $data['device_id'] ?? null,
            'method_key' => $data['payment_method_key'],
            'amount_cents' => $data['amount_cents'],
            'status_key' => $data['payment_method_key'] === 'CASH' ? 'approved' : 'pending',
            'ref' => 'VOUCHER-' . $code,
        ]);

        // Create voucher
        $voucher = Voucher::create([
            'code' => $code,
            'plan_id' => $plan->id,
            'circle_id' => $operator->circle_id,
            'issued_by_operator_id' => $operator->id,
            'payment_id' => $payment->id,
            'status_key' => 'new',
            'issued_at' => now(),
            'expires_at' => now()->addDays(30), // 30 days expiry
        ]);

        return [
            'voucher' => $voucher,
            'code' => $code,
            'expires_at' => $voucher->expires_at->toISOString(),
        ];
    }

    /**
     * Activate a voucher
     */
    public function activate(string $code, array $data): array
    {
        $voucher = Voucher::where('code', $code)->firstOrFail();
        $device = Device::findOrFail($data['device_id']);

        // Check if voucher is still valid
        if ($voucher->expires_at && $voucher->expires_at->isPast()) {
            $voucher->update(['status_key' => 'expired']);
            throw new \Exception('Voucher has expired');
        }

        // Check blacklisted client
        if ($this->isClientBlacklisted($data['client_mac_suffix'])) {
            throw new \Exception('Client is blacklisted');
        }

        // Check device capacity
        $capacity = $this->deviceService->checkCapacity($device);
        if ($capacity['at_capacity']) {
            $message = $this->settingsService->get('messages', 'device_at_capacity', 'Device at maximum capacity');
            throw new \Exception($message);
        }

        // Create session
        $session = $device->sessions()->create([
            'voucher_id' => $voucher->id,
            'client_mac_suffix' => $data['client_mac_suffix'],
            'client_name' => $data['client_name'],
            'started_at' => now(),
            'ends_at' => now()->addMinutes($voucher->plan->minutes),
        ]);

        // Update voucher status
        $voucher->update([
            'status_key' => 'active',
            'activated_at' => now(),
        ]);

        return [
            'session' => $session,
            'ends_at' => $session->ends_at->toISOString(),
            'minutes_remaining' => $session->ends_at->diffInMinutes(now()),
        ];
    }

    /**
     * End a voucher session
     */
    public function end(string $code, string $endReason): array
    {
        $voucher = Voucher::where('code', $code)->firstOrFail();

        if ($voucher->status_key !== 'active') {
            throw new \Exception('Voucher is not active');
        }

        // Find active session
        $session = $voucher->sessions()
            ->whereNull('ended_at')
            ->first();

        if (!$session) {
            throw new \Exception('No active session found');
        }

        // End session
        $session->update([
            'ended_at' => now(),
            'end_reason_key' => $endReason,
        ]);

        // Update voucher status
        $newStatus = match ($endReason) {
            'refund' => 'refunded',
            'time_expired' => 'expired',
            default => 'expired',
        };

        $voucher->update(['status_key' => $newStatus]);

        return [
            'session_ended' => true,
            'end_reason' => $endReason,
            'duration_minutes' => $session->ended_at->diffInMinutes($session->started_at),
        ];
    }

    /**
     * Check if voucher can be activated (grace window enforcement)
     */
    public function canActivate(Voucher $voucher): bool
    {
        if ($voucher->status_key !== 'new') {
            return false;
        }

        if ($voucher->expires_at && $voucher->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Compute voucher expiry
     */
    public function computeExpiry(Voucher $voucher): \Carbon\Carbon
    {
        if ($voucher->activated_at) {
            return $voucher->activated_at->addMinutes($voucher->plan->minutes);
        }

        return $voucher->expires_at;
    }

    /**
     * Check grace window for session ending
     */
    public function checkGraceWindow(Session $session): bool
    {
        $graceWindow = $this->settingsService->sessionGraceWindow();
        $graceEndTime = $session->ends_at->addSeconds($graceWindow);

        return now()->isBefore($graceEndTime);
    }

    /**
     * Generate unique voucher code
     */
    private function generateVoucherCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (Voucher::where('code', $code)->exists());

        return $code;
    }

    /**
     * Check if client is blacklisted
     */
    private function isClientBlacklisted(string $macSuffix): bool
    {
        return \DB::table('blacklisted_clients')
            ->where('client_mac_suffix', $macSuffix)
            ->where('active', true)
            ->exists();
    }
}
