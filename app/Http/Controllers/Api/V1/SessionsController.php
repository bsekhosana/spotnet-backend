<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\SessionResource;
use App\Models\Device;
use App\Models\Session;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SessionsController extends Controller
{
    /**
     * Get active sessions for a device
     */
    public function active(Request $request): JsonResponse
    {
        try {
            $deviceId = $request->query('device_id');

            if ($deviceId) {
                // Get sessions for specific device (operator request)
                $device = Device::findOrFail($deviceId);
            } else {
                // Get sessions for authenticated device (device token request)
                $device = $request->user();
            }

            $activeSessions = $device->sessions()
                ->whereNull('ended_at')
                ->with(['voucher.plan', 'voucher.issuedByOperator'])
                ->orderBy('started_at', 'desc')
                ->get();

            // Add computed fields
            $activeSessions = $activeSessions->map(function ($session) {
                $session->minutes_remaining = $session->ends_at->diffInMinutes(now());
                $session->is_expired = $session->ends_at->isPast();
                return $session;
            });

            return ResponseHelper::success([
                'sessions' => SessionResource::collection($activeSessions),
                'total_active' => $activeSessions->count(),
                'max_concurrent' => $device->max_concurrent,
            ], 'Active sessions retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve active sessions: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get session history for a device
     */
    public function history(Request $request): JsonResponse
    {
        try {
            $device = $request->user(); // Device authenticated via token

            $sessions = $device->sessions()
                ->with(['voucher.plan', 'voucher.issuedByOperator'])
                ->orderBy('started_at', 'desc')
                ->paginate(20);

            return ResponseHelper::paginated(
                SessionResource::collection($sessions),
                $sessions,
                'Session history retrieved successfully'
            );

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve session history: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Get session details
     */
    public function show(Request $request, string $sessionId): JsonResponse
    {
        try {
            $device = $request->user(); // Device authenticated via token

            $session = $device->sessions()
                ->with(['voucher.plan', 'voucher.issuedByOperator', 'feedback.category'])
                ->findOrFail($sessionId);

            return ResponseHelper::success([
                'session' => new SessionResource($session),
            ], 'Session details retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Session not found', 404);
        }
    }
}
