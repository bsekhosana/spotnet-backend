<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceType;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DeviceTypeController extends Controller
{
    public function index(Request $request): View
    {
        $query = DeviceType::withCount('devices');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('label', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $deviceTypes = $query->orderBy('label')->paginate(15);
        $deviceTypes->loadCrudRoutes(); // Load CRUD routes for each device type

        return view('admin.device-types.index', compact('deviceTypes'));
    }

    public function create(): View
    {
        return view('admin.device-types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:device_types,code',
            'label' => 'required|string|max:255',
            'active' => 'boolean',
        ]);

        $deviceType = DeviceType::create($validated);

        \Alert::success('Device type created successfully!');
        return redirect()->route('admin.device-types.show', $deviceType);
    }

    public function show(DeviceType $deviceType): View
    {
        $deviceType->loadCount('devices');
        return view('admin.device-types.show', compact('deviceType'));
    }

    public function edit(DeviceType $deviceType): View
    {
        return view('admin.device-types.edit', compact('deviceType'));
    }

    public function update(Request $request, DeviceType $deviceType): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:device_types,code,' . $deviceType->id,
            'label' => 'required|string|max:255',
            'active' => 'boolean',
        ]);

        $deviceType->update($validated);

        \Alert::success('Device type updated successfully!');
        return redirect()->route('admin.device-types.show', $deviceType);
    }

    public function destroy(DeviceType $deviceType): RedirectResponse
    {
        $deviceType->delete();

        \Alert::success('Device type deleted successfully!');
        return redirect()->route('admin.device-types.index');
    }
}
