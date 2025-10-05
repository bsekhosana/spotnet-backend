<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Operator;
use App\Models\Session;
use App\Models\Voucher;
use App\Models\Feedback;
use App\Models\Device;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Circle;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function dashboard()
    {
        // Get basic counts
        $totalOperators = Operator::count();
        $totalDevices = Device::count();
        $totalVouchers = Voucher::count();
        $totalSessions = Session::count();
        $totalFeedback = Feedback::count();
        $totalRevenue = Payment::sum('amount_cents') / 100; // Convert cents to dollars

        // Get recent activity (last 7 days)
        $recentSessions = Session::with(['voucher.operator', 'voucher.plan'])
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get monthly revenue data for chart (last 6 months)
        $revenueData = Payment::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(amount_cents) / 100 as revenue')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get top performing operators by revenue
        $topOperators = Operator::withCount('vouchers')
            ->withSum('payments', 'amount_cents')
            ->having('payments_sum_amount_cents', '>', 0)
            ->orderBy('payments_sum_amount_cents', 'desc')
            ->limit(5)
            ->get();

        // Get recent feedback
        $recentFeedback = Feedback::with(['operator', 'voucher'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get session statistics
        $activeSessions = Session::whereNull('ended_at')->count();
        $totalSessionTime = Session::whereNotNull('ended_at')
            ->selectRaw('SUM(TIMESTAMPDIFF(MINUTE, started_at, ended_at)) as total_minutes')
            ->value('total_minutes') ?? 0;

        // Get voucher statistics
        $activeVouchers = Voucher::where('status_key', 'active')->count();
        $usedVouchers = Voucher::where('status_key', 'used')->count();

        // Get device statistics
        $activeDevices = Device::where('status_key', 'active')->count();
        $offlineDevices = Device::where('last_heartbeat_at', '<', Carbon::now()->subMinutes(30))->count();

        return view('admin.dashboard', compact(
            'totalOperators',
            'totalDevices',
            'totalVouchers',
            'totalSessions',
            'totalFeedback',
            'totalRevenue',
            'recentSessions',
            'revenueData',
            'topOperators',
            'recentFeedback',
            'activeSessions',
            'totalSessionTime',
            'activeVouchers',
            'usedVouchers',
            'activeDevices',
            'offlineDevices'
        ));
    }
}
