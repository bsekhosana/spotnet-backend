<?php

namespace App\Services;

use App\Models\Device;
use App\Models\DeviceType;
use App\Models\Operator;
use Illuminate\Support\Facades\Log;

class DeviceService
{
    public function __construct(
        private PolicyService $policyService
    ) {}

    /**
     * Register a new device
     */
    public function register(array $data, ?Operator $operator = null): Device
    {
        // Get device type
        $deviceType = DeviceType::where('code', $data['device_type_code'])->firstOrFail();

        // Determine circle and operator
        $circleId = $data['circle_id'] ?? $operator?->circle_id;
        $operatorId = $data['operator_id'] ?? $operator?->id;

        // Determine status based on operator role
        $status = 'pending';
        if ($operator && $operator->hasRole('ADMIN')) {
            $status = 'active';
        }

        // Create device
        $device = Device::create([
            'circle_id' => $circleId,
            'device_type_id' => $deviceType->id,
            'imei' => $data['imei'],
            'make' => $data['make'],
            'model' => $data['model'],
            'android_version' => $data['android_version'],
            'sim_carrier' => $data['sim_carrier'],
            'iccid' => $data['iccid'] ?? null,
            'msisdn' => $data['msisdn'] ?? null,
            'app_version' => $data['app_version'],
            'status_key' => $status,
        ]);

        // Associate device with operator if provided
        if ($operatorId) {
            $device->operators()->attach($operatorId, [
                'assigned_at' => now(),
            ]);
        }

        return $device;
    }

    /**
     * Process device handshake
     */
    public function handshake(Device $device, array $capabilities, array $health): Device
    {
        // Update device metadata
        $device->update([
            'meta' => array_merge($device->meta ?? [], [
                'capabilities' => $capabilities,
                'health' => $health,
                'last_handshake_at' => now()->toISOString(),
            ]),
        ]);

        // Auto-approve INNER circle devices if capabilities look good
        if ($device->status_key === 'pending' &&
            $device->circle->name === 'INNER' &&
            $this->hasGoodCapabilities($capabilities)) {
            $device->update(['status_key' => 'active']);
        }

        return $device->fresh();
    }

    /**
     * Record device heartbeat
     */
    public function recordHeartbeat(Device $device, array $data): void
    {
        // Create heartbeat record
        $device->heartbeats()->create([
            'battery_percent' => $data['battery_percent'],
            'temperature_c' => $data['temperature_c'] ?? null,
            'net_type' => $data['net_type'],
            'signal_dbm' => $data['signal_dbm'] ?? null,
            'storage_free_mb' => $data['storage_free_mb'] ?? null,
            'app_version' => $data['app_version'],
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
        ]);

        // Update device last heartbeat
        $device->update(['last_heartbeat_at' => now()]);

        // Check for alerts
        $this->checkDeviceAlerts($device, $data);
    }

    /**
     * Get device policy
     */
    public function getPolicy(Device $device): array
    {
        return $this->policyService->policyForDevice($device);
    }

    /**
     * Check device capacity
     */
    public function checkCapacity(Device $device): array
    {
        $activeSessions = $device->sessions()
            ->whereNull('ended_at')
            ->count();

        $maxConcurrent = $device->max_concurrent ?? app(SettingsService::class)->defaultPhoneMaxConcurrent();

        return [
            'active_sessions' => $activeSessions,
            'max_concurrent' => $maxConcurrent,
            'available_slots' => $maxConcurrent - $activeSessions,
            'at_capacity' => $activeSessions >= $maxConcurrent,
        ];
    }

    /**
     * Check if device has good capabilities for auto-approval
     */
    private function hasGoodCapabilities(array $capabilities): bool
    {
        return $capabilities['wifi'] &&
               $capabilities['bluetooth'] &&
               $capabilities['gps'] &&
               $capabilities['storage_gb'] >= 32 &&
               $capabilities['ram_gb'] >= 4;
    }

    /**
     * Check for device alerts
     */
    private function checkDeviceAlerts(Device $device, array $data): void
    {
        $settings = app(SettingsService::class);

        if (!$settings->sendDeviceAlerts()) {
            return;
        }

        $alerts = [];

        // Low battery alert
        if ($data['battery_percent'] < 20) {
            $alerts[] = 'Low battery: ' . $data['battery_percent'] . '%';
        }

        // High temperature alert
        if (isset($data['temperature_c']) && $data['temperature_c'] > 60) {
            $alerts[] = 'High temperature: ' . $data['temperature_c'] . '°C';
        }

        // Low storage alert
        if (isset($data['storage_free_mb']) && $data['storage_free_mb'] < 1000) {
            $alerts[] = 'Low storage: ' . $data['storage_free_mb'] . 'MB free';
        }

        // Poor signal alert
        if (isset($data['signal_dbm']) && $data['signal_dbm'] < -100) {
            $alerts[] = 'Poor signal: ' . $data['signal_dbm'] . 'dBm';
        }

        // Log alerts
        if (!empty($alerts)) {
            Log::warning('Device alerts', [
                'device_id' => $device->id,
                'imei' => $device->imei,
                'alerts' => $alerts,
            ]);
        }
    }
}
