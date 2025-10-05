<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeedbackCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FeedbackCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = FeedbackCategory::withCount('feedback');

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('active')) {
            $query->where('active', $request->get('active') === 'yes');
        }

        $categories = $query->orderBy('sort_order')->orderBy('name')->paginate(15);
        $categories->loadCrudRoutes(); // Load CRUD routes for each category

        return view('admin.feedback-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.feedback-categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:feedback_categories,name',
            'sort_order' => 'required|integer|min:0',
            'active' => 'boolean',
        ]);

        $category = FeedbackCategory::create($validated);

        \Alert::success('Feedback category created successfully!');
        return redirect()->route('admin.feedback-categories.show', $category);
    }

    public function show(FeedbackCategory $feedbackCategory): View
    {
        $feedbackCategory->loadCount('feedback');
        return view('admin.feedback-categories.show', compact('feedbackCategory'));
    }

    public function edit(FeedbackCategory $feedbackCategory): View
    {
        return view('admin.feedback-categories.edit', compact('feedbackCategory'));
    }

    public function update(Request $request, FeedbackCategory $feedbackCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:feedback_categories,name,' . $feedbackCategory->id,
            'sort_order' => 'required|integer|min:0',
            'active' => 'boolean',
        ]);

        $feedbackCategory->update($validated);

        \Alert::success('Feedback category updated successfully!');
        return redirect()->route('admin.feedback-categories.show', $feedbackCategory);
    }

    public function destroy(FeedbackCategory $feedbackCategory): RedirectResponse
    {
        $feedbackCategory->delete();

        \Alert::success('Feedback category deleted successfully!');
        return redirect()->route('admin.feedback-categories.index');
    }
}
