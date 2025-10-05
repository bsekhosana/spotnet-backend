<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OperatorPlanOverride;
use App\Models\Operator;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OperatorPlanOverrideController extends Controller
{
    public function index(Request $request): View
    {
        $query = OperatorPlanOverride::with(['operator', 'plan']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('operator', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('plan', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $overrides = $query->orderBy('created_at', 'desc')->paginate(15);
        $overrides->loadCrudRoutes(); // Load CRUD routes for each override

        return view('admin.operator-plan-overrides.index', compact('overrides'));
    }

    public function create(): View
    {
        $operators = Operator::orderBy('name')->get();
        $plans = Plan::orderBy('name')->get();
        return view('admin.operator-plan-overrides.create', compact('operators', 'plans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'plan_id' => 'required|exists:plans,id',
            'price_override_cents' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        $override = OperatorPlanOverride::create($validated);

        \Alert::success('Operator plan override created successfully!');
        return redirect()->route('admin.operator-plan-overrides.show', $override);
    }

    public function show(OperatorPlanOverride $operatorPlanOverride): View
    {
        $operatorPlanOverride->load(['operator', 'plan']);
        return view('admin.operator-plan-overrides.show', compact('operatorPlanOverride'));
    }

    public function edit(OperatorPlanOverride $operatorPlanOverride): View
    {
        $operators = Operator::orderBy('name')->get();
        $plans = Plan::orderBy('name')->get();
        $operatorPlanOverride->load(['operator', 'plan']);
        return view('admin.operator-plan-overrides.edit', compact('operatorPlanOverride', 'operators', 'plans'));
    }

    public function update(Request $request, OperatorPlanOverride $operatorPlanOverride): RedirectResponse
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'plan_id' => 'required|exists:plans,id',
            'price_override_cents' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        $operatorPlanOverride->update($validated);

        \Alert::success('Operator plan override updated successfully!');
        return redirect()->route('admin.operator-plan-overrides.show', $operatorPlanOverride);
    }

    public function destroy(OperatorPlanOverride $operatorPlanOverride): RedirectResponse
    {
        $operatorPlanOverride->delete();

        \Alert::success('Operator plan override deleted successfully!');
        return redirect()->route('admin.operator-plan-overrides.index');
    }
}
