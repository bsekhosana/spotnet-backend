<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Plan::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by scope
        if ($request->filled('scope')) {
            $query->where('scope', $request->get('scope'));
        }

        // Filter by active status
        if ($request->filled('active')) {
            $query->where('active', $request->get('active') === 'yes');
        }

        $plans = $query->orderBy('name')->paginate(15);
        $plans->loadCrudRoutes(); // Load CRUD routes for each plan

        return view('admin.plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.plans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:plans,name',
            'description' => 'nullable|string|max:1000',
            'minutes' => 'required|integer|min:1',
            'price_cents' => 'required|integer|min:0',
            'scope' => 'required|string|in:public,private',
            'speed_limit_kbps' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        $plan = Plan::create($validated);

        \Alert::success('Plan created successfully!');
        return redirect()->route('admin.plans.show', $plan);
    }

    /**
     * Display the specified resource.
     */
    public function show(Plan $plan): View
    {
        $plan->loadCount(['vouchers', 'operatorPlanOverrides']);

        // Get statistics
        $stats = [
            'total_vouchers' => $plan->vouchers()->count(),
            'active_vouchers' => $plan->vouchers()->where('status_key', 'active')->count(),
            'total_revenue' => $plan->vouchers()
                ->join('payments', 'payments.voucher_id', '=', 'vouchers.id')
                ->sum('payments.amount_cents') / 100,
        ];

        return view('admin.plans.show', compact('plan', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plan $plan): View
    {
        return view('admin.plans.edit', compact('plan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:plans,name,' . $plan->id,
            'description' => 'nullable|string|max:1000',
            'minutes' => 'required|integer|min:1',
            'price_cents' => 'required|integer|min:0',
            'scope' => 'required|string|in:public,private',
            'speed_limit_kbps' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        $plan->update($validated);

        \Alert::success('Plan updated successfully!');
        return redirect()->route('admin.plans.show', $plan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plan $plan): RedirectResponse
    {
        $plan->delete();

        \Alert::success('Plan deleted successfully!');
        return redirect()->route('admin.plans.index');
    }
}
