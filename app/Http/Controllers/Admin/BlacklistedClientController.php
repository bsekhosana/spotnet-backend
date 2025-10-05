<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlacklistedClient;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BlacklistedClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlacklistedClient::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('client_mac_suffix', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%");
        }

        if ($request->filled('active')) {
            $query->where('active', $request->get('active') === 'yes');
        }

        $blacklistedClients = $query->orderBy('created_at', 'desc')->paginate(15);
        $blacklistedClients->loadCrudRoutes(); // Load CRUD routes for each client

        return view('admin.blacklisted-clients.index', compact('blacklistedClients'));
    }

    public function create(): View
    {
        return view('admin.blacklisted-clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_mac_suffix' => 'required|string|max:10|unique:blacklisted_clients,client_mac_suffix',
            'reason' => 'nullable|string|max:1000',
            'active' => 'boolean',
        ]);

        $client = BlacklistedClient::create($validated);

        \Alert::success('Blacklisted client created successfully!');
        return redirect()->route('admin.blacklisted-clients.show', $client);
    }

    public function show(BlacklistedClient $blacklistedClient): View
    {
        return view('admin.blacklisted-clients.show', compact('blacklistedClient'));
    }

    public function edit(BlacklistedClient $blacklistedClient): View
    {
        return view('admin.blacklisted-clients.edit', compact('blacklistedClient'));
    }

    public function update(Request $request, BlacklistedClient $blacklistedClient): RedirectResponse
    {
        $validated = $request->validate([
            'client_mac_suffix' => 'required|string|max:10|unique:blacklisted_clients,client_mac_suffix,' . $blacklistedClient->id,
            'reason' => 'nullable|string|max:1000',
            'active' => 'boolean',
        ]);

        $blacklistedClient->update($validated);

        \Alert::success('Blacklisted client updated successfully!');
        return redirect()->route('admin.blacklisted-clients.show', $blacklistedClient);
    }

    public function destroy(BlacklistedClient $blacklistedClient): RedirectResponse
    {
        $blacklistedClient->delete();

        \Alert::success('Blacklisted client deleted successfully!');
        return redirect()->route('admin.blacklisted-clients.index');
    }
}
