<?php

namespace App\Jobs;

use App\Services\SettingsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EodReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public \Carbon\Carbon $reportDate
    ) {}

    /**
     * Execute the job.
     */
    public function handle(SettingsService $settingsService): void
    {
        try {
            $reportDate = $this->reportDate->format('Y-m-d');

            Log::info('Generating EOD report', ['date' => $reportDate]);

            // Check if EOD reports are enabled
            $reportsEnabled = $settingsService->get('toggles', 'send_eod_reports', false);

            if (!$reportsEnabled) {
                Log::info('EOD reports disabled, skipping');
                return;
            }

            // Generate report data
            $report = $this->generateReportData($reportDate);

            // Store report
            $this->storeReport($report);

            // Send report if configured
            $sendReports = $settingsService->get('toggles', 'email_eod_reports', false);
            if ($sendReports) {
                $this->sendReport($report);
            }

            Log::info('EOD report completed', ['date' => $reportDate]);

        } catch (\Exception $e) {
            Log::error('EOD report job failed', [
                'date' => $this->reportDate->format('Y-m-d'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Generate report data
     */
    private function generateReportData(string $date): array
    {
        $startOfDay = $date . ' 00:00:00';
        $endOfDay = $date . ' 23:59:59';

        // Device statistics
        $deviceStats = [
            'total_devices' => DB::table('devices')->count(),
            'active_devices' => DB::table('devices')->where('status_key', 'active')->count(),
            'pending_devices' => DB::table('devices')->where('status_key', 'pending')->count(),
            'new_devices_today' => DB::table('devices')
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->count(),
        ];

        // Operator statistics
        $operatorStats = [
            'total_operators' => DB::table('operators')->count(),
            'active_operators' => DB::table('operators')->where('status_key', 'active')->count(),
            'pending_operators' => DB::table('operators')->where('status_key', 'pending')->count(),
            'new_operators_today' => DB::table('operators')
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->count(),
        ];

        // Session statistics
        $sessionStats = [
            'total_sessions_today' => DB::table('sessions')
                ->whereBetween('started_at', [$startOfDay, $endOfDay])
                ->count(),
            'active_sessions' => DB::table('sessions')
                ->whereNull('ended_at')
                ->where('started_at', '<=', $endOfDay)
                ->count(),
            'total_minutes_today' => DB::table('sessions')
                ->whereBetween('started_at', [$startOfDay, $endOfDay])
                ->sum(DB::raw('TIMESTAMPDIFF(MINUTE, started_at, COALESCE(ended_at, NOW()))')),
        ];

        // Voucher statistics
        $voucherStats = [
            'vouchers_issued_today' => DB::table('vouchers')
                ->whereBetween('issued_at', [$startOfDay, $endOfDay])
                ->count(),
            'vouchers_activated_today' => DB::table('vouchers')
                ->whereBetween('activated_at', [$startOfDay, $endOfDay])
                ->count(),
            'total_vouchers_active' => DB::table('vouchers')->where('status_key', 'active')->count(),
        ];

        // Payment statistics
        $paymentStats = [
            'total_payments_today' => DB::table('payments')
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->count(),
            'pending_payments' => DB::table('payments')->where('status_key', 'pending')->count(),
            'total_revenue_today' => DB::table('payments')
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->where('status_key', 'approved')
                ->sum('amount_cents'),
        ];

        // Onboarding statistics
        $onboardingStats = [
            'pending_submissions' => DB::table('onboarding_submissions')
                ->where('status_key', 'pending')
                ->count(),
            'submissions_today' => DB::table('onboarding_submissions')
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->count(),
        ];

        // Feedback statistics
        $feedbackStats = [
            'feedback_today' => DB::table('feedback')
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->count(),
            'average_rating_today' => DB::table('feedback')
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->avg('rating'),
        ];

        return [
            'report_date' => $date,
            'generated_at' => now()->toISOString(),
            'device_stats' => $deviceStats,
            'operator_stats' => $operatorStats,
            'session_stats' => $sessionStats,
            'voucher_stats' => $voucherStats,
            'payment_stats' => $paymentStats,
            'onboarding_stats' => $onboardingStats,
            'feedback_stats' => $feedbackStats,
        ];
    }

    /**
     * Store report in database
     */
    private function storeReport(array $report): void
    {
        DB::table('eod_reports')->insert([
            'report_date' => $report['report_date'],
            'report_data' => json_encode($report),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Send report via email
     */
    private function sendReport(array $report): void
    {
        $adminEmail = config('mail.admin_email');

        if (!$adminEmail) {
            Log::warning('Admin email not configured, cannot send EOD report');
            return;
        }

        try {
            Mail::raw($this->formatReportAsText($report), function ($message) use ($adminEmail, $report) {
                $message->to($adminEmail)
                    ->subject('SpotNet EOD Report - ' . $report['report_date']);
            });

            Log::info('EOD report sent via email', ['date' => $report['report_date']]);
        } catch (\Exception $e) {
            Log::error('Failed to send EOD report email', [
                'date' => $report['report_date'],
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Format report as text for email
     */
    private function formatReportAsText(array $report): string
    {
        $text = "SpotNet End of Day Report - {$report['report_date']}\n\n";

        $text .= "DEVICE STATISTICS:\n";
        $text .= "- Total Devices: {$report['device_stats']['total_devices']}\n";
        $text .= "- Active Devices: {$report['device_stats']['active_devices']}\n";
        $text .= "- Pending Devices: {$report['device_stats']['pending_devices']}\n";
        $text .= "- New Devices Today: {$report['device_stats']['new_devices_today']}\n\n";

        $text .= "OPERATOR STATISTICS:\n";
        $text .= "- Total Operators: {$report['operator_stats']['total_operators']}\n";
        $text .= "- Active Operators: {$report['operator_stats']['active_operators']}\n";
        $text .= "- Pending Operators: {$report['operator_stats']['pending_operators']}\n";
        $text .= "- New Operators Today: {$report['operator_stats']['new_operators_today']}\n\n";

        $text .= "SESSION STATISTICS:\n";
        $text .= "- Total Sessions Today: {$report['session_stats']['total_sessions_today']}\n";
        $text .= "- Active Sessions: {$report['session_stats']['active_sessions']}\n";
        $text .= "- Total Minutes Today: {$report['session_stats']['total_minutes_today']}\n\n";

        $text .= "VOUCHER STATISTICS:\n";
        $text .= "- Vouchers Issued Today: {$report['voucher_stats']['vouchers_issued_today']}\n";
        $text .= "- Vouchers Activated Today: {$report['voucher_stats']['vouchers_activated_today']}\n";
        $text .= "- Total Active Vouchers: {$report['voucher_stats']['total_vouchers_active']}\n\n";

        $text .= "PAYMENT STATISTICS:\n";
        $text .= "- Total Payments Today: {$report['payment_stats']['total_payments_today']}\n";
        $text .= "- Pending Payments: {$report['payment_stats']['pending_payments']}\n";
        $text .= "- Revenue Today: $" . number_format($report['payment_stats']['total_revenue_today'] / 100, 2) . "\n\n";

        $text .= "ONBOARDING STATISTICS:\n";
        $text .= "- Pending Submissions: {$report['onboarding_stats']['pending_submissions']}\n";
        $text .= "- Submissions Today: {$report['onboarding_stats']['submissions_today']}\n\n";

        $text .= "FEEDBACK STATISTICS:\n";
        $text .= "- Feedback Today: {$report['feedback_stats']['feedback_today']}\n";
        $text .= "- Average Rating Today: " . round($report['feedback_stats']['average_rating_today'], 1) . "\n\n";

        $text .= "Report generated at: {$report['generated_at']}\n";

        return $text;
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('EodReportJob failed permanently', [
            'date' => $this->reportDate->format('Y-m-d'),
            'error' => $exception->getMessage(),
        ]);
    }
}
