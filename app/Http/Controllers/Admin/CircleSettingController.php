<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CircleSetting;
use App\Models\Circle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CircleSettingController extends Controller
{
    public function index(Request $request): View
    {
        $query = CircleSetting::with(['circle']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('key', 'like', "%{$search}%")
                  ->orWhereHas('circle', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        $settings = $query->orderBy('circle_id')->orderBy('key')->paginate(15);
        $settings->loadCrudRoutes(); // Load CRUD routes for each setting

        return view('admin.circle-settings.index', compact('settings'));
    }

    public function create(): View
    {
        $circles = Circle::orderBy('name')->get();
        return view('admin.circle-settings.create', compact('circles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'circle_id' => 'required|exists:circles,id',
            'key' => 'required|string|max:255',
            'value' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:500',
        ]);

        $setting = CircleSetting::create($validated);

        \Alert::success('Circle setting created successfully!');
        return redirect()->route('admin.circle-settings.show', $setting);
    }

    public function show(CircleSetting $circleSetting): View
    {
        $circleSetting->load(['circle']);
        return view('admin.circle-settings.show', compact('circleSetting'));
    }

    public function edit(CircleSetting $circleSetting): View
    {
        $circles = Circle::orderBy('name')->get();
        return view('admin.circle-settings.edit', compact('circleSetting', 'circles'));
    }

    public function update(Request $request, CircleSetting $circleSetting): RedirectResponse
    {
        $validated = $request->validate([
            'circle_id' => 'required|exists:circles,id',
            'key' => 'required|string|max:255',
            'value' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:500',
        ]);

        $circleSetting->update($validated);

        \Alert::success('Circle setting updated successfully!');
        return redirect()->route('admin.circle-settings.show', $circleSetting);
    }

    public function destroy(CircleSetting $circleSetting): RedirectResponse
    {
        $circleSetting->delete();

        \Alert::success('Circle setting deleted successfully!');
        return redirect()->route('admin.circle-settings.index');
    }
}
