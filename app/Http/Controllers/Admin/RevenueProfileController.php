<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RevenueProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RevenueProfileController extends Controller
{
    public function index(Request $request): View
    {
        $query = RevenueProfile::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('model_key', 'like', "%{$search}%");
        }

        $profiles = $query->orderBy('model_key')->paginate(15);
        $profiles->loadCrudRoutes(); // Load CRUD routes for each profile

        return view('admin.revenue-profiles.index', compact('profiles'));
    }

    public function create(): View
    {
        return view('admin.revenue-profiles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'circle_id' => 'required|exists:circles,id',
            'model_key' => 'required|string|max:255|in:split,daily',
            'split_percent' => 'nullable|integer|min:0|max:100',
            'daily_fee_cents' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        $profile = RevenueProfile::create($validated);

        \Alert::success('Revenue profile created successfully!');
        return redirect()->route('admin.revenue-profiles.show', $profile);
    }

    public function show(RevenueProfile $revenueProfile): View
    {
        return view('admin.revenue-profiles.show', compact('revenueProfile'));
    }

    public function edit(RevenueProfile $revenueProfile): View
    {
        return view('admin.revenue-profiles.edit', compact('revenueProfile'));
    }

    public function update(Request $request, RevenueProfile $revenueProfile): RedirectResponse
    {
        $validated = $request->validate([
            'circle_id' => 'required|exists:circles,id',
            'model_key' => 'required|string|max:255|in:split,daily',
            'split_percent' => 'nullable|integer|min:0|max:100',
            'daily_fee_cents' => 'nullable|integer|min:0',
            'active' => 'boolean',
        ]);

        $revenueProfile->update($validated);

        \Alert::success('Revenue profile updated successfully!');
        return redirect()->route('admin.revenue-profiles.show', $revenueProfile);
    }

    public function destroy(RevenueProfile $revenueProfile): RedirectResponse
    {
        $revenueProfile->delete();

        \Alert::success('Revenue profile deleted successfully!');
        return redirect()->route('admin.revenue-profiles.index');
    }
}
