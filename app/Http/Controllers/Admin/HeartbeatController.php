<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Heartbeat;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class HeartbeatController extends Controller
{
    public function index(Request $request): View
    {
        $query = Heartbeat::with(['device']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('device', function ($q) use ($search) {
                $q->where('imei', 'like', "%{$search}%")
                  ->orWhere('make', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $heartbeats = $query->orderBy('created_at', 'desc')->paginate(15);
        $heartbeats->loadCrudRoutes(); // Load CRUD routes for each heartbeat

        return view('admin.heartbeats.index', compact('heartbeats'));
    }

    public function create(): View
    {
        return view('admin.heartbeats.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // Heartbeats are typically auto-generated, but allow manual creation for testing
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'battery_percent' => 'nullable|integer|min:0|max:100',
            'network_type' => 'nullable|string|max:50',
            'gps_lat' => 'nullable|numeric',
            'gps_lng' => 'nullable|numeric',
            'data' => 'nullable|json',
        ]);

        $heartbeat = Heartbeat::create($validated);

        \Alert::success('Heartbeat created successfully!');
        return redirect()->route('admin.heartbeats.show', $heartbeat);
    }

    public function show(Heartbeat $heartbeat): View
    {
        $heartbeat->load(['device']);
        return view('admin.heartbeats.show', compact('heartbeat'));
    }

    public function edit(Heartbeat $heartbeat): View
    {
        $heartbeat->load(['device']);
        return view('admin.heartbeats.edit', compact('heartbeat'));
    }

    public function update(Request $request, Heartbeat $heartbeat): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'battery_percent' => 'nullable|integer|min:0|max:100',
            'network_type' => 'nullable|string|max:50',
            'gps_lat' => 'nullable|numeric',
            'gps_lng' => 'nullable|numeric',
            'data' => 'nullable|json',
        ]);

        $heartbeat->update($validated);

        \Alert::success('Heartbeat updated successfully!');
        return redirect()->route('admin.heartbeats.show', $heartbeat);
    }

    public function destroy(Heartbeat $heartbeat): RedirectResponse
    {
        $heartbeat->delete();

        \Alert::success('Heartbeat deleted successfully!');
        return redirect()->route('admin.heartbeats.index');
    }
}
