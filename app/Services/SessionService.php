<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Session;
use App\Models\Voucher;

class SessionService
{
    public function __construct(
        private SettingsService $settingsService
    ) {}

    /**
     * Create a new session
     */
    public function createSession(Device $device, Voucher $voucher, array $data): Session
    {
        return $device->sessions()->create([
            'voucher_id' => $voucher->id,
            'client_mac_suffix' => $data['client_mac_suffix'],
            'client_name' => $data['client_name'],
            'started_at' => now(),
            'ends_at' => now()->addMinutes($voucher->plan->minutes),
        ]);
    }

    /**
     * Close/end a session
     */
    public function closeSession(Session $session, string $endReason): Session
    {
        $session->update([
            'ended_at' => now(),
            'end_reason_key' => $endReason,
        ]);

        return $session->fresh();
    }

    /**
     * Get active sessions for device
     */
    public function getActiveSessions(Device $device): \Illuminate\Database\Eloquent\Collection
    {
        return $device->sessions()
            ->whereNull('ended_at')
            ->with(['voucher.plan', 'voucher.issuedByOperator'])
            ->orderBy('started_at', 'desc')
            ->get()
            ->map(function ($session) {
                $session->minutes_remaining = $session->ends_at->diffInMinutes(now());
                $session->is_expired = $session->ends_at->isPast();
                return $session;
            });
    }

    /**
     * Get session history for device
     */
    public function getSessionHistory(Device $device, int $perPage = 20): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $device->sessions()
            ->with(['voucher.plan', 'voucher.issuedByOperator'])
            ->orderBy('started_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get session details
     */
    public function getSessionDetails(string $sessionId, Device $device): ?Session
    {
        return $device->sessions()
            ->with(['voucher.plan', 'voucher.issuedByOperator', 'feedback.category'])
            ->find($sessionId);
    }

    /**
     * Check if session is in grace window
     */
    public function isInGraceWindow(Session $session): bool
    {
        $graceWindow = $this->settingsService->sessionGraceWindow();
        $graceEndTime = $session->ends_at->addSeconds($graceWindow);

        return now()->isBefore($graceEndTime);
    }

    /**
     * Auto-end expired sessions
     */
    public function autoEndExpiredSessions(): int
    {
        $graceWindow = $this->settingsService->sessionGraceWindow();
        $graceEndTime = now()->subSeconds($graceWindow);

        $expiredSessions = Session::whereNull('ended_at')
            ->where('ends_at', '<', $graceEndTime)
            ->get();

        $count = 0;
        foreach ($expiredSessions as $session) {
            $this->closeSession($session, 'time_expired');
            $count++;
        }

        return $count;
    }

    /**
     * Check if client is blacklisted
     */
    public function isClientBlacklisted(string $macSuffix): bool
    {
        return \DB::table('blacklisted_clients')
            ->where('client_mac_suffix', $macSuffix)
            ->where('active', true)
            ->exists();
    }

    /**
     * Add client to blacklist
     */
    public function blacklistClient(string $macSuffix, string $reason = null): void
    {
        \DB::table('blacklisted_clients')->updateOrInsert(
            ['client_mac_suffix' => $macSuffix],
            [
                'reason' => $reason,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Remove client from blacklist
     */
    public function whitelistClient(string $macSuffix): void
    {
        \DB::table('blacklisted_clients')
            ->where('client_mac_suffix', $macSuffix)
            ->update(['active' => false]);
    }

    /**
     * Get session statistics
     */
    public function getSessionStats(Device $device, \Carbon\Carbon $from = null, \Carbon\Carbon $to = null): array
    {
        $from = $from ?? now()->subDays(30);
        $to = $to ?? now();

        $sessions = $device->sessions()
            ->whereBetween('started_at', [$from, $to]);

        $totalSessions = $sessions->count();
        $activeSessions = $device->sessions()->whereNull('ended_at')->count();
        $totalMinutes = $sessions->sum(\DB::raw('TIMESTAMPDIFF(MINUTE, started_at, COALESCE(ended_at, NOW()))'));
        $averageDuration = $totalSessions > 0 ? $totalMinutes / $totalSessions : 0;

        return [
            'total_sessions' => $totalSessions,
            'active_sessions' => $activeSessions,
            'total_minutes' => $totalMinutes,
            'average_duration_minutes' => round($averageDuration, 2),
            'period' => [
                'from' => $from->toISOString(),
                'to' => $to->toISOString(),
            ],
        ];
    }

    /**
     * Get end reasons for sessions
     */
    public function getEndReasons(): array
    {
        return [
            'time_expired' => 'Time Expired',
            'operator' => 'Operator Ended',
            'refund' => 'Refund',
            'error' => 'Error',
        ];
    }
}
