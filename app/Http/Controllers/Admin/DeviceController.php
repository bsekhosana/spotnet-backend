<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Circle;
use App\Models\DeviceType;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DeviceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Device::with(['circle', 'deviceType']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('imei', 'like', "%{$search}%")
                  ->orWhere('make', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('msisdn', 'like', "%{$search}%");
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

        $devices = $query->orderBy('created_at', 'desc')->paginate(15);
        $devices->loadCrudRoutes(); // Load CRUD routes for each device
        $circles = Circle::orderBy('name')->get();

        return view('admin.devices.index', compact('devices', 'circles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $circles = Circle::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('label')->get();
        return view('admin.devices.create', compact('circles', 'deviceTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'circle_id' => 'required|exists:circles,id',
            'device_type_id' => 'required|exists:device_types,id',
            'imei' => 'required|string|max:20|unique:devices,imei',
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'android_version' => 'required|string|max:50',
            'sim_carrier' => 'nullable|string|max:255',
            'iccid' => 'nullable|string|max:50',
            'msisdn' => 'nullable|string|max:20',
            'app_version' => 'nullable|string|max:50',
            'max_concurrent' => 'required|integer|min:1',
            'status_key' => 'required|string',
        ]);

        $device = Device::create($validated);

        \Alert::success('Device created successfully!');
        return redirect()->route('admin.devices.show', $device);
    }

    /**
     * Display the specified resource.
     */
    public function show(Device $device): View
    {
        $device->load(['circle', 'deviceType', 'sessions']);

        // Get statistics
        $stats = [
            'total_sessions' => $device->sessions()->count(),
            'active_sessions' => $device->sessions()->whereNull('ended_at')->count(),
            'total_uptime' => $device->sessions()
                ->whereNotNull('ended_at')
                ->selectRaw('SUM(TIMESTAMPDIFF(MINUTE, started_at, ended_at)) as total_minutes')
                ->value('total_minutes') ?? 0,
            'last_heartbeat' => $device->last_heartbeat_at ? $device->last_heartbeat_at->diffForHumans() : 'Never',
        ];

        return view('admin.devices.show', compact('device', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Device $device): View
    {
        $circles = Circle::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('label')->get();
        return view('admin.devices.edit', compact('device', 'circles', 'deviceTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Device $device): RedirectResponse
    {
        $validated = $request->validate([
            'circle_id' => 'required|exists:circles,id',
            'device_type_id' => 'required|exists:device_types,id',
            'imei' => 'required|string|max:20|unique:devices,imei,' . $device->id,
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'android_version' => 'required|string|max:50',
            'sim_carrier' => 'nullable|string|max:255',
            'iccid' => 'nullable|string|max:50',
            'msisdn' => 'nullable|string|max:20',
            'app_version' => 'nullable|string|max:50',
            'max_concurrent' => 'required|integer|min:1',
            'status_key' => 'required|string',
        ]);

        $device->update($validated);

        \Alert::success('Device updated successfully!');
        return redirect()->route('admin.devices.show', $device);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Device $device): RedirectResponse
    {
        $device->delete();

        \Alert::success('Device deleted successfully!');
        return redirect()->route('admin.devices.index');
    }
}
