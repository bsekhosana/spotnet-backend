<?php

namespace App\Services;

use App\Models\Device;
use Illuminate\Support\Facades\DB;

class PolicyService
{
    private SettingsService $settingsService;

    public function __construct(SettingsService $settingsService)
    {
        $this->settingsService = $settingsService;
    }

    /**
     * Get policy configuration for a device
     */
    public function policyForDevice(Device $device): array
    {
        $circle = $device->circle;
        $activeOperator = $device->activeOperator()->first();

        // Get system-wide settings
        $heartbeatInterval = $this->settingsService->heartbeatInterval();
        $sessionGraceWindow = $this->settingsService->sessionGraceWindow();
        $defaultMaxConcurrent = $this->settingsService->defaultPhoneMaxConcurrent();
        $showReviews = $this->settingsService->showOperatorReviewsPublic();

        // Get circle-specific settings
        $circleSettings = $this->getCircleSettings($circle->id);

        // Get active revenue profile for the circle
        $revenueProfile = $this->getActiveRevenueProfile($circle->id);

        // Get blacklisted MAC suffixes
        $blacklistedClients = $this->getBlacklistedClients();

        // Get allowed plan scopes (based on device type and circle)
        $allowedScopes = $this->getAllowedPlanScopes($device);

        // Determine max concurrent sessions (device-specific or default)
        $maxConcurrent = $device->max_concurrent ?? $defaultMaxConcurrent;

        // Override with circle settings if available
        if (isset($circleSettings['max_concurrent'])) {
            $maxConcurrent = $circleSettings['max_concurrent'];
        }

        return [
            'device_id' => $device->id,
            'circle_id' => $device->circle_id,
            'circle_name' => $circle->name,
            'device_type' => $device->deviceType->code,

            // Session management
            'max_concurrent' => $maxConcurrent,
            'heartbeat_interval_seconds' => $heartbeatInterval,
            'session_grace_window_seconds' => $sessionGraceWindow,

            // Security
            'blacklisted_mac_suffixes' => $blacklistedClients,

            // Business rules
            'allowed_plan_scopes' => $allowedScopes,
            'premium_allowed' => $circle->premium_allowed,

            // Revenue model
            'revenue_model' => $revenueProfile ? [
                'type' => $revenueProfile['model_key'],
                'split_percent' => $revenueProfile['split_percent'],
                'daily_fee_cents' => $revenueProfile['daily_fee_cents'],
            ] : [
                'type' => 'split',
                'split_percent' => 0,
                'daily_fee_cents' => null,
            ],

            // Features
            'show_operator_reviews_public' => $showReviews,
            'send_device_alerts' => $this->settingsService->sendDeviceAlerts(),

            // File uploads
            'max_upload_mb' => $this->settingsService->maxUploadMb(),
            'allowed_mimes' => $this->settingsService->allowedMimes(),

            // Circle-specific overrides
            'circle_settings' => $circleSettings,

            // Operator context (if available)
            'operator_context' => $activeOperator ? [
                'operator_id' => $activeOperator->id,
                'operator_name' => $activeOperator->name,
                'premium_operator' => $activeOperator->premium,
                'verified_status' => $activeOperator->verified_key,
            ] : null,

            // Metadata
            'generated_at' => now()->toISOString(),
            'policy_version' => '1.0',
        ];
    }

    /**
     * Get circle-specific settings
     */
    private function getCircleSettings(string $circleId): array
    {
        $settings = DB::table('circle_settings')
            ->where('circle_id', $circleId)
            ->get();

        $result = [];
        foreach ($settings as $setting) {
            $result[$setting->key] = json_decode($setting->value, true);
        }

        return $result;
    }

    /**
     * Get active revenue profile for circle
     */
    private function getActiveRevenueProfile(string $circleId): ?array
    {
        $profile = DB::table('revenue_profiles')
            ->where('circle_id', $circleId)
            ->where('active', true)
            ->first();

        if (! $profile) {
            return null;
        }

        return [
            'model_key' => $profile->model_key,
            'split_percent' => $profile->split_percent,
            'daily_fee_cents' => $profile->daily_fee_cents,
        ];
    }

    /**
     * Get blacklisted MAC suffixes
     */
    private function getBlacklistedClients(): array
    {
        return DB::table('blacklisted_clients')
            ->where('active', true)
            ->pluck('client_mac_suffix')
            ->toArray();
    }

    /**
     * Get allowed plan scopes based on device type and circle
     */
    private function getAllowedPlanScopes(Device $device): array
    {
        $circle = $device->circle;
        $deviceType = $device->deviceType;

        // Base scopes based on device type
        $allowedScopes = ['INNER']; // Always allow inner circle plans

        // Add OUTER scope for outer circle devices
        if ($circle->name === 'OUTER') {
            $allowedScopes[] = 'OUTER';
        }

        // Add GLOBAL scope for premium devices or premium operators
        $activeOperator = $device->activeOperator()->first();
        if ($circle->premium_allowed ||
            ($activeOperator && $activeOperator->premium) ||
            $deviceType->code === 'PHONE') { // Phones can use global plans
            $allowedScopes[] = 'GLOBAL';
        }

        return $allowedScopes;
    }

    /**
     * Get policy for multiple devices (batch processing)
     */
    public function policyForDevices(array $deviceIds): array
    {
        $policies = [];

        $devices = Device::with(['circle', 'deviceType', 'activeOperator'])
            ->whereIn('id', $deviceIds)
            ->get();

        foreach ($devices as $device) {
            $policies[$device->id] = $this->policyForDevice($device);
        }

        return $policies;
    }

    /**
     * Get policy summary for a circle
     */
    public function policyForCircle(string $circleId): array
    {
        $circle = DB::table('circles')->where('id', $circleId)->first();

        if (! $circle) {
            throw new \InvalidArgumentException("Circle not found: {$circleId}");
        }

        $revenueProfile = $this->getActiveRevenueProfile($circleId);
        $circleSettings = $this->getCircleSettings($circleId);

        return [
            'circle_id' => $circleId,
            'circle_name' => $circle->name,
            'status' => $circle->status_key,
            'premium_allowed' => (bool) $circle->premium_allowed,

            'default_settings' => [
                'heartbeat_interval_seconds' => $this->settingsService->heartbeatInterval(),
                'session_grace_window_seconds' => $this->settingsService->sessionGraceWindow(),
                'default_max_concurrent' => $this->settingsService->defaultPhoneMaxConcurrent(),
            ],

            'circle_settings' => $circleSettings,
            'revenue_model' => $revenueProfile ? [
                'type' => $revenueProfile['model_key'],
                'split_percent' => $revenueProfile['split_percent'],
                'daily_fee_cents' => $revenueProfile['daily_fee_cents'],
            ] : [
                'type' => 'split',
                'split_percent' => 0,
                'daily_fee_cents' => null,
            ],

            'features' => [
                'show_operator_reviews_public' => $this->settingsService->showOperatorReviewsPublic(),
                'send_device_alerts' => $this->settingsService->sendDeviceAlerts(),
            ],
        ];
    }
}
