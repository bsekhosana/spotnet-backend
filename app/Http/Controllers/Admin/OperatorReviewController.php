<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OperatorReview;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OperatorReviewController extends Controller
{
    public function index(Request $request): View
    {
        $query = OperatorReview::with(['operator', 'feedback']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('operator', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->get('rating'));
        }

        if ($request->filled('is_public')) {
            $query->where('is_public', $request->get('is_public') === 'yes');
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(15);
        $reviews->loadCrudRoutes(); // Load CRUD routes for each review

        return view('admin.operator-reviews.index', compact('reviews'));
    }

    public function create(): View
    {
        return view('admin.operator-reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'feedback_id' => 'nullable|exists:feedback,id',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
            'is_public' => 'boolean',
        ]);

        $review = OperatorReview::create($validated);

        \Alert::success('Operator review created successfully!');
        return redirect()->route('admin.operator-reviews.show', $review);
    }

    public function show(OperatorReview $operatorReview): View
    {
        $operatorReview->load(['operator', 'feedback']);
        return view('admin.operator-reviews.show', compact('operatorReview'));
    }

    public function edit(OperatorReview $operatorReview): View
    {
        return view('admin.operator-reviews.edit', compact('operatorReview'));
    }

    public function update(Request $request, OperatorReview $operatorReview): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'nullable|string|max:1000',
            'is_public' => 'boolean',
        ]);

        $operatorReview->update($validated);

        \Alert::success('Operator review updated successfully!');
        return redirect()->route('admin.operator-reviews.show', $operatorReview);
    }

    public function destroy(OperatorReview $operatorReview): RedirectResponse
    {
        $operatorReview->delete();

        \Alert::success('Operator review deleted successfully!');
        return redirect()->route('admin.operator-reviews.index');
    }
}
