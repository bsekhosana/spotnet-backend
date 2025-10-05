<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Voucher\ActivateRequest;
use App\Http\Requests\API\V1\Voucher\EndRequest;
use App\Http\Requests\API\V1\Voucher\IssueRequest;
use App\Http\Resources\API\V1\VoucherResource;
use App\Models\Device;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class VouchersController extends Controller
{
    /**
     * Issue a new voucher
     */
    public function issue(IssueRequest $request): JsonResponse
    {
        try {
            $operator = $request->user();
            $plan = Plan::findOrFail($request->plan_id);

            // Check device capacity if device_id provided
            if ($request->device_id) {
                $device = Device::findOrFail($request->device_id);
                $activeSessions = $device->sessions()
                    ->whereNull('ended_at')
                    ->count();

                if ($activeSessions >= $device->max_concurrent) {
                    return ResponseHelper::error('Device at maximum capacity', 400);
                }
            }

            // Generate unique voucher code
            $code = $this->generateVoucherCode();

            // Create payment record
            $payment = Payment::create([
                'circle_id' => $operator->circle_id,
                'operator_id' => $operator->id,
                'device_id' => $request->device_id,
                'method_key' => $request->payment_method_key,
                'amount_cents' => $request->amount_cents,
                'status_key' => $request->payment_method_key === 'CASH' ? 'approved' : 'pending',
                'ref' => 'VOUCHER-' . $code,
            ]);

            // Create voucher
            $voucher = Voucher::create([
                'code' => $code,
                'plan_id' => $plan->id,
                'circle_id' => $operator->circle_id,
                'issued_by_operator_id' => $operator->id,
                'status_key' => 'new',
                'issued_at' => now(),
                'expires_at' => now()->addDays(30), // 30 days expiry
            ]);

            // Link voucher to payment
            $voucher->update(['payment_id' => $payment->id]);

            return ResponseHelper::success([
                'voucher' => new VoucherResource($voucher->load(['plan', 'circle', 'issuedByOperator'])),
                'code' => $code,
                'expires_at' => $voucher->expires_at->toISOString(),
            ], 'Voucher issued successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to issue voucher: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Activate a voucher
     */
    public function activate(string $code, ActivateRequest $request): JsonResponse
    {
        try {
            $voucher = Voucher::where('code', $code)->firstOrFail();
            $device = Device::findOrFail($request->device_id);

            // Check if voucher is still valid
            if ($voucher->expires_at && $voucher->expires_at->isPast()) {
                $voucher->update(['status_key' => 'expired']);
                return ResponseHelper::error('Voucher has expired', 400);
            }

            // Check blacklisted client
            $blacklisted = \DB::table('blacklisted_clients')
                ->where('client_mac_suffix', $request->client_mac_suffix)
                ->where('active', true)
                ->exists();

            if ($blacklisted) {
                return ResponseHelper::error('Client is blacklisted', 403);
            }

            // Check device capacity
            $activeSessions = $device->sessions()
                ->whereNull('ended_at')
                ->count();

            if ($activeSessions >= $device->max_concurrent) {
                return ResponseHelper::error('Device at maximum capacity', 400);
            }

            // Create session
            $session = $device->sessions()->create([
                'voucher_id' => $voucher->id,
                'client_mac_suffix' => $request->client_mac_suffix,
                'client_name' => $request->client_name,
                'started_at' => now(),
                'ends_at' => now()->addMinutes($voucher->plan->minutes),
            ]);

            // Update voucher status
            $voucher->update([
                'status_key' => 'active',
                'activated_at' => now(),
            ]);

            return ResponseHelper::success([
                'session' => $session,
                'ends_at' => $session->ends_at->toISOString(),
                'minutes_remaining' => $session->ends_at->diffInMinutes(now()),
            ], 'Voucher activated successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to activate voucher: ' . $e->getMessage(), 500);
        }
    }

    /**
     * End a voucher session
     */
    public function end(string $code, EndRequest $request): JsonResponse
    {
        try {
            $voucher = Voucher::where('code', $code)->firstOrFail();

            if ($voucher->status_key !== 'active') {
                return ResponseHelper::error('Voucher is not active', 400);
            }

            // Find active session
            $session = $voucher->sessions()
                ->whereNull('ended_at')
                ->first();

            if (!$session) {
                return ResponseHelper::error('No active session found', 400);
            }

            // End session
            $session->update([
                'ended_at' => now(),
                'end_reason_key' => $request->end_reason_key,
            ]);

            // Update voucher status
            $newStatus = match ($request->end_reason_key) {
                'refund' => 'refunded',
                'time_expired' => 'expired',
                default => 'expired',
            };

            $voucher->update(['status_key' => $newStatus]);

            return ResponseHelper::success([
                'session_ended' => true,
                'end_reason' => $request->end_reason_key,
                'duration_minutes' => $session->ended_at->diffInMinutes($session->started_at),
            ], 'Session ended successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to end session: ' . $e->getMessage(), 500);
        }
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
}
