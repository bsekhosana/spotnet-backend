<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Device\DeviceRegisterRequest;
use App\Http\Requests\API\V1\Device\DeviceHandshakeRequest;
use App\Http\Requests\API\V1\Device\HeartbeatRequest;
use App\Http\Resources\API\V1\DeviceResource;
use App\Http\Resources\API\V1\PolicyResource;
use App\Models\Device;
use App\Services\PolicyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DevicesController extends Controller
{
    public function __construct(
        private PolicyService $policyService
    ) {}

    /**
     * Register a new device
     */
    public function register(DeviceRegisterRequest $request): JsonResponse
    {
        try {
            // Get operator from token (if authenticated)
            $operator = $request->user();
            $circleId = $request->circle_id;

            // If no circle specified, use operator's circle
            if (!$circleId && $operator) {
                $circleId = $operator->circle_id;
            }

            // If no operator specified, use authenticated operator
            $operatorId = $request->operator_id;
            if (!$operatorId && $operator) {
                $operatorId = $operator->id;
            }

            // Create device
            $device = Device::create([
                'circle_id' => $circleId,
                'device_type_id' => $request->device_type_id,
                'imei' => $request->imei,
                'make' => $request->make,
                'model' => $request->model,
                'android_version' => $request->android_version,
                'sim_carrier' => $request->sim_carrier,
                'iccid' => $request->iccid,
                'msisdn' => $request->msisdn,
                'app_version' => $request->app_version,
                'status_key' => $operator && $operator->hasRole('ADMIN') ? 'active' : 'pending',
            ]);

            // Associate device with operator if provided
            if ($operatorId) {
                $device->operators()->attach($operatorId, [
                    'assigned_at' => now(),
                ]);
            }

            // Get policy for device
            $policy = $this->policyService->policyForDevice($device);

            return ResponseHelper::success([
                'device' => new DeviceResource($device->load(['deviceType', 'circle', 'operators'])),
                'policy' => new PolicyResource($policy),
                'device_token' => $device->createToken('device-token')->plainTextToken,
            ], 'Device registered successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to register device: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Device handshake - record capabilities and metadata
     */
    public function handshake(DeviceHandshakeRequest $request): JsonResponse
    {
        try {
            $device = Device::findOrFail($request->device_id);

            // Update device metadata
            $device->update([
                'meta' => array_merge($device->meta ?? [], [
                    'capabilities' => $request->capabilities,
                    'health' => $request->health,
                    'last_handshake_at' => now()->toISOString(),
                ]),
            ]);

            // If device is pending and capabilities look good, auto-approve for INNER circle
            if ($device->status_key === 'pending' && $device->circle->name === 'INNER') {
                $device->update(['status_key' => 'active']);
            }

            // Get updated policy
            $policy = $this->policyService->policyForDevice($device);

            return ResponseHelper::success([
                'device' => new DeviceResource($device->fresh()),
                'policy' => new PolicyResource($policy),
            ], 'Device handshake completed');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to complete handshake: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Device heartbeat - record device status
     */
    public function heartbeat(HeartbeatRequest $request): JsonResponse
    {
        try {
            $device = $request->user(); // Device authenticated via token

            // Create heartbeat record
            $device->heartbeats()->create([
                'battery_percent' => $request->battery_percent,
                'temperature_c' => $request->temperature_c,
                'net_type' => $request->net_type,
                'signal_dbm' => $request->signal_dbm,
                'storage_free_mb' => $request->storage_free_mb,
                'app_version' => $request->app_version,
                'lat' => $request->lat,
                'lng' => $request->lng,
            ]);

            // Update device last heartbeat
            $device->update(['last_heartbeat_at' => now()]);

            // Check for alerts if enabled
            $settings = app(\App\Services\SettingsService::class);
            if ($settings->sendDeviceAlerts()) {
                $this->checkDeviceAlerts($device, $request);
            }

            return ResponseHelper::success([
                'device' => new DeviceResource($device->fresh()),
            ], 'Heartbeat recorded');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to record heartbeat: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Check for device alerts
     */
    private function checkDeviceAlerts(Device $device, HeartbeatRequest $request): void
    {
        $alerts = [];

        // Low battery alert
        if ($request->battery_percent < 20) {
            $alerts[] = 'Low battery: ' . $request->battery_percent . '%';
        }

        // High temperature alert
        if ($request->temperature_c && $request->temperature_c > 60) {
            $alerts[] = 'High temperature: ' . $request->temperature_c . '°C';
        }

        // Low storage alert
        if ($request->storage_free_mb && $request->storage_free_mb < 1000) {
            $alerts[] = 'Low storage: ' . $request->storage_free_mb . 'MB free';
        }

        // Poor signal alert
        if ($request->signal_dbm && $request->signal_dbm < -100) {
            $alerts[] = 'Poor signal: ' . $request->signal_dbm . 'dBm';
        }

        // TODO: Send alerts to admin/operator notification system
        if (!empty($alerts)) {
            \Log::warning('Device alerts', [
                'device_id' => $device->id,
                'alerts' => $alerts,
            ]);
        }
    }

    /**
     * Get device policy
     */
    public function policy(string $deviceId): JsonResponse
    {
        try {
            $device = Device::findOrFail($deviceId);
            $policy = $this->deviceService->getPolicy($device);

            return ResponseHelper::success([
                'policy' => new PolicyResource($policy),
            ], 'Device policy retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve device policy: ' . $e->getMessage(), 500);
        }
    }
}
