<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\Device;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Session::with(['device', 'voucher.operator', 'voucher.plan']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                  ->orWhere('client_mac_suffix', 'like', "%{$search}%")
                  ->orWhereHas('voucher', function ($voucherQuery) use ($search) {
                      $voucherQuery->where('code', 'like', "%{$search}%");
                  })
                  ->orWhereHas('voucher.operator', function ($operatorQuery) use ($search) {
                      $operatorQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->get('status') === 'active') {
                $query->whereNull('ended_at');
            } elseif ($request->get('status') === 'completed') {
                $query->whereNotNull('ended_at');
            }
        }

        // Filter by device
        if ($request->filled('device_id')) {
            $query->where('device_id', $request->get('device_id'));
        }

        $sessions = $query->orderBy('created_at', 'desc')->paginate(15);
        $sessions->loadCrudRoutes(); // Load CRUD routes for each session
        $devices = Device::orderBy('imei')->get();

        return view('admin.sessions.index', compact('sessions', 'devices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $devices = Device::orderBy('imei')->get();
        $vouchers = Voucher::where('status_key', 'active')->orderBy('code')->get();
        return view('admin.sessions.create', compact('devices', 'vouchers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'voucher_id' => 'required|exists:vouchers,id',
            'client_mac_suffix' => 'required|string|max:10',
            'client_name' => 'nullable|string|max:255',
            'started_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
        ]);

        $session = Session::create($validated);

        \Alert::success('Session created successfully!');
        return redirect()->route('admin.sessions.show', $session);
    }

    /**
     * Display the specified resource.
     */
    public function show(Session $session): View
    {
        $session->load(['device', 'voucher.operator', 'voucher.plan']);

        // Get statistics
        $stats = [
            'duration_minutes' => $session->ended_at
                ? $session->started_at->diffInMinutes($session->ended_at)
                : ($session->started_at ? $session->started_at->diffInMinutes(now()) : 0),
            'is_active' => is_null($session->ended_at),
            'time_remaining' => $session->ends_at
                ? max(0, now()->diffInMinutes($session->ends_at, false))
                : null,
        ];

        return view('admin.sessions.show', compact('session', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Session $session): View
    {
        $devices = Device::orderBy('imei')->get();
        $vouchers = Voucher::where('status_key', 'active')->orderBy('code')->get();
        return view('admin.sessions.edit', compact('session', 'devices', 'vouchers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Session $session): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'voucher_id' => 'required|exists:vouchers,id',
            'client_mac_suffix' => 'required|string|max:10',
            'client_name' => 'nullable|string|max:255',
            'started_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'ended_at' => 'nullable|date',
            'end_reason_key' => 'nullable|string',
        ]);

        $session->update($validated);

        \Alert::success('Session updated successfully!');
        return redirect()->route('admin.sessions.show', $session);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Session $session): RedirectResponse
    {
        $session->delete();

        \Alert::success('Session deleted successfully!');
        return redirect()->route('admin.sessions.index');
    }
}
