<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Models\Plan;
use App\Models\Circle;
use App\Models\Operator;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Voucher::with(['plan', 'circle', 'operator']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhereHas('operator', function ($operatorQuery) use ($search) {
                      $operatorQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status_key', $request->get('status'));
        }

        // Filter by circle
        if ($request->filled('circle_id')) {
            $query->where('circle_id', $request->get('circle_id'));
        }

        // Filter by operator
        if ($request->filled('operator_id')) {
            $query->where('issued_by_operator_id', $request->get('operator_id'));
        }

        $vouchers = $query->orderBy('created_at', 'desc')->paginate(15);
        $vouchers->loadCrudRoutes(); // Load CRUD routes for each voucher
        $circles = Circle::orderBy('name')->get();
        $operators = Operator::orderBy('name')->get();

        return view('admin.vouchers.index', compact('vouchers', 'circles', 'operators'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $plans = Plan::orderBy('name')->get();
        $circles = Circle::orderBy('name')->get();
        $operators = Operator::orderBy('name')->get();
        return view('admin.vouchers.create', compact('plans', 'circles', 'operators'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'circle_id' => 'required|exists:circles,id',
            'issued_by_operator_id' => 'required|exists:operators,id',
            'code' => 'required|string|max:50|unique:vouchers,code',
            'status_key' => 'required|string',
            'issued_at' => 'nullable|date',
            'activated_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
        ]);

        $voucher = Voucher::create($validated);

        \Alert::success('Voucher created successfully!');
        return redirect()->route('admin.vouchers.show', $voucher);
    }

    /**
     * Display the specified resource.
     */
    public function show(Voucher $voucher): View
    {
        $voucher->load(['plan', 'circle', 'operator', 'sessions']);

        // Get statistics
        $stats = [
            'total_sessions' => $voucher->sessions()->count(),
            'active_sessions' => $voucher->sessions()->whereNull('ended_at')->count(),
            'total_usage_time' => $voucher->sessions()
                ->whereNotNull('ended_at')
                ->selectRaw('SUM(TIMESTAMPDIFF(MINUTE, started_at, ended_at)) as total_minutes')
                ->value('total_minutes') ?? 0,
            'days_since_issued' => $voucher->issued_at ? $voucher->issued_at->diffInDays(now()) : null,
        ];

        return view('admin.vouchers.show', compact('voucher', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Voucher $voucher): View
    {
        $plans = Plan::orderBy('name')->get();
        $circles = Circle::orderBy('name')->get();
        $operators = Operator::orderBy('name')->get();
        return view('admin.vouchers.edit', compact('voucher', 'plans', 'circles', 'operators'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Voucher $voucher): RedirectResponse
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'circle_id' => 'required|exists:circles,id',
            'issued_by_operator_id' => 'required|exists:operators,id',
            'code' => 'required|string|max:50|unique:vouchers,code,' . $voucher->id,
            'status_key' => 'required|string',
            'issued_at' => 'nullable|date',
            'activated_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
        ]);

        $voucher->update($validated);

        \Alert::success('Voucher updated successfully!');
        return redirect()->route('admin.vouchers.show', $voucher);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Voucher $voucher): RedirectResponse
    {
        $voucher->delete();

        \Alert::success('Voucher deleted successfully!');
        return redirect()->route('admin.vouchers.index');
    }
}
