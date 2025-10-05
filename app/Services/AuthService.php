<?php

namespace App\Services;

use App\Models\Operator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthService
{
    /**
     * Validate operator credentials
     */
    public function validateCredentials(string $phone, string $pin): ?Operator
    {
        $operator = Operator::where('phone', $phone)
            ->where('status_key', 'active')
            ->first();

        if (!$operator || !Hash::check($pin, $operator->pin_hash)) {
            return null;
        }

        // Check if operator is verified
        if ($operator->verified_key !== 'approved') {
            return null;
        }

        return $operator;
    }

    /**
     * Issue authentication token for operator
     */
    public function issueToken(Operator $operator, string $tokenName = 'auth-token'): string
    {
        $token = $operator->createToken($tokenName);
        return $token->plainTextToken;
    }

    /**
     * Issue device token for device operations
     */
    public function issueDeviceToken(Operator $operator, string $deviceId): string
    {
        $token = $operator->createToken("device-{$deviceId}");
        return $token->plainTextToken;
    }

    /**
     * Revoke current token
     */
    public function revokeCurrentToken(Operator $operator): bool
    {
        return $operator->currentAccessToken()->delete();
    }

    /**
     * Revoke all tokens for operator
     */
    public function revokeAllTokens(Operator $operator): bool
    {
        return $operator->tokens()->delete();
    }

    /**
     * Check rate limiting for login attempts
     */
    public function checkRateLimit(string $ip): array
    {
        $key = 'login:' . $ip;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return [
                'allowed' => false,
                'seconds_remaining' => $seconds,
                'message' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ];
        }

        return ['allowed' => true];
    }

    /**
     * Record failed login attempt
     */
    public function recordFailedAttempt(string $ip): void
    {
        $key = 'login:' . $ip;
        RateLimiter::hit($key, 300); // 5 minutes lockout
    }

    /**
     * Clear rate limiting for successful login
     */
    public function clearRateLimit(string $ip): void
    {
        $key = 'login:' . $ip;
        RateLimiter::clear($key);
    }

    /**
     * Validate PIN change
     */
    public function validatePinChange(Operator $operator, string $currentPin): bool
    {
        return Hash::check($currentPin, $operator->pin_hash);
    }

    /**
     * Update operator PIN
     */
    public function updatePin(Operator $operator, string $newPin): bool
    {
        return $operator->update([
            'pin_hash' => Hash::make($newPin),
        ]);
    }

    /**
     * Get operator profile with assigned devices
     */
    public function getOperatorProfile(Operator $operator): array
    {
        return [
            'id' => $operator->id,
            'name' => $operator->name,
            'phone' => $operator->phone,
            'email' => $operator->email,
            'circle_id' => $operator->circle_id,
            'circle_name' => $operator->circle->name,
            'premium' => $operator->premium,
            'verified_key' => $operator->verified_key,
            'roles' => $operator->getRoleNames(),
            'permissions' => $operator->getAllPermissions()->pluck('name'),
            'assigned_devices' => $operator->devices()->with(['deviceType', 'circle'])->get()->map(function ($device) {
                return [
                    'id' => $device->id,
                    'imei' => $device->imei,
                    'make' => $device->make,
                    'model' => $device->model,
                    'device_type' => $device->deviceType->label,
                    'status' => $device->status_key,
                    'last_heartbeat_at' => $device->last_heartbeat_at?->toISOString(),
                ];
            }),
        ];
    }
}
