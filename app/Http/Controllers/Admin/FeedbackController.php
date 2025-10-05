<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Operator;
use App\Models\FeedbackCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Feedback::with(['operator', 'voucher', 'category']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                  ->orWhere('contact_phone', 'like', "%{$search}%")
                  ->orWhereHas('operator', function ($operatorQuery) use ($search) {
                      $operatorQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->get('rating'));
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        // Filter by privacy
        if ($request->filled('privacy')) {
            $privacy = $request->get('privacy');
            if ($privacy === 'public') {
                $query->where('private_to_admin', false);
            } elseif ($privacy === 'private') {
                $query->where('private_to_admin', true);
            }
        }

        $feedback = $query->orderBy('created_at', 'desc')->paginate(15);
        $feedback->loadCrudRoutes(); // Load CRUD routes for each feedback
        $categories = FeedbackCategory::orderBy('name')->get();

        return view('admin.feedback.index', compact('feedback', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $operators = Operator::orderBy('name')->get();
        $categories = FeedbackCategory::orderBy('name')->get();
        return view('admin.feedback.create', compact('operators', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'rating' => 'required|integer|min:1|max:5',
            'category_id' => 'nullable|exists:feedback_categories,id',
            'message' => 'nullable|string|max:1000',
            'contact_phone' => 'nullable|string|max:20',
            'private_to_admin' => 'boolean',
        ]);

        $feedback = Feedback::create($validated);

        \Alert::success('Feedback created successfully!');
        return redirect()->route('admin.feedback.show', $feedback);
    }

    /**
     * Display the specified resource.
     */
    public function show(Feedback $feedback): View
    {
        $feedback->load(['operator', 'voucher', 'category']);
        return view('admin.feedback.show', compact('feedback'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Feedback $feedback): View
    {
        $operators = Operator::orderBy('name')->get();
        $categories = FeedbackCategory::orderBy('name')->get();
        return view('admin.feedback.edit', compact('feedback', 'operators', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Feedback $feedback): RedirectResponse
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'rating' => 'required|integer|min:1|max:5',
            'category_id' => 'nullable|exists:feedback_categories,id',
            'message' => 'nullable|string|max:1000',
            'contact_phone' => 'nullable|string|max:20',
            'private_to_admin' => 'boolean',
        ]);

        $feedback->update($validated);

        \Alert::success('Feedback updated successfully!');
        return redirect()->route('admin.feedback.show', $feedback);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        \Alert::success('Feedback deleted successfully!');
        return redirect()->route('admin.feedback.index');
    }
}
