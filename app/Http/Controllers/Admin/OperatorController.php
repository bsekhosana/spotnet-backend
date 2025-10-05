<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Operator;
use App\Models\Circle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OperatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Operator::with('circle');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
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

        $operators = $query->orderBy('name')->paginate(15);
        $operators->loadCrudRoutes(); // Load CRUD routes for each operator
        $circles = Circle::orderBy('name')->get();

        return view('admin.operators.index', compact('operators', 'circles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $circles = Circle::orderBy('name')->get();
        return view('admin.operators.create', compact('circles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'circle_id' => 'required|exists:circles,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:operators,phone',
            'email' => 'required|email|max:255|unique:operators,email',
            'pin_hash' => 'required|string',
            'status_key' => 'required|string',
            'premium' => 'boolean',
            'verified_key' => 'required|string',
            'show_reviews_public' => 'boolean',
        ]);

        $operator = Operator::create($validated);

        \Alert::success('Operator created successfully!');
        return redirect()->route('admin.operators.show', $operator);
    }

    /**
     * Display the specified resource.
     */
    public function show(Operator $operator): View
    {
        $operator->load(['circle', 'vouchers', 'payments']);

        // Get statistics
        $stats = [
            'total_vouchers' => $operator->vouchers()->count(),
            'active_vouchers' => $operator->vouchers()->where('status_key', 'active')->count(),
            'total_revenue' => $operator->payments()->sum('amount_cents') / 100,
            'average_rating' => $operator->operatorReviews()->avg('rating'),
        ];

        return view('admin.operators.show', compact('operator', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Operator $operator): View
    {
        $circles = Circle::orderBy('name')->get();
        return view('admin.operators.edit', compact('operator', 'circles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Operator $operator): RedirectResponse
    {
        $validated = $request->validate([
            'circle_id' => 'required|exists:circles,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:operators,phone,' . $operator->id,
            'email' => 'required|email|max:255|unique:operators,email,' . $operator->id,
            'pin_hash' => 'required|string',
            'status_key' => 'required|string',
            'premium' => 'boolean',
            'verified_key' => 'required|string',
            'show_reviews_public' => 'boolean',
        ]);

        $operator->update($validated);

        \Alert::success('Operator updated successfully!');
        return redirect()->route('admin.operators.show', $operator);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Operator $operator): RedirectResponse
    {
        $operator->delete();

        \Alert::success('Operator deleted successfully!');
        return redirect()->route('admin.operators.index');
    }
}
