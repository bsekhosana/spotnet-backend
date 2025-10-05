<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Circle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CircleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Circle::withCount(['operators', 'devices']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status_key', $request->get('status'));
        }

        $circles = $query->orderBy('name')->paginate(15);
        $circles->loadCrudRoutes(); // Load CRUD routes for each circle

        return view('admin.circles.index', compact('circles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.circles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:circles,name',
            'description' => 'nullable|string|max:1000',
            'status_key' => 'required|string',
            'premium_allowed' => 'boolean',
        ]);

        $circle = Circle::create($validated);

        \Alert::success('Circle created successfully!');
        return redirect()->route('admin.circles.show', $circle);
    }

    /**
     * Display the specified resource.
     */
    public function show(Circle $circle): View
    {
        $circle->load(['operators', 'devices']);

        // Get statistics
        $stats = [
            'total_operators' => $circle->operators()->count(),
            'active_operators' => $circle->operators()->where('status_key', 'active')->count(),
            'total_devices' => $circle->devices()->count(),
            'active_devices' => $circle->devices()->where('status_key', 'active')->count(),
        ];

        return view('admin.circles.show', compact('circle', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Circle $circle): View
    {
        return view('admin.circles.edit', compact('circle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Circle $circle): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:circles,name,' . $circle->id,
            'description' => 'nullable|string|max:1000',
            'status_key' => 'required|string',
            'premium_allowed' => 'boolean',
        ]);

        $circle->update($validated);

        \Alert::success('Circle updated successfully!');
        return redirect()->route('admin.circles.show', $circle);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Circle $circle): RedirectResponse
    {
        $circle->delete();

        \Alert::success('Circle deleted successfully!');
        return redirect()->route('admin.circles.index');
    }
}
