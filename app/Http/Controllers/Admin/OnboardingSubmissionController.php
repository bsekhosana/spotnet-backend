<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OnboardingSubmission;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OnboardingSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $query = OnboardingSubmission::with(['operator']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('operator', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_key', $request->get('status'));
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(15);
        $submissions->loadCrudRoutes(); // Load CRUD routes for each submission

        return view('admin.onboarding-submissions.index', compact('submissions'));
    }

    public function create(): View
    {
        return view('admin.onboarding-submissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'status_key' => 'required|string|max:50',
            'data' => 'nullable|json',
            'notes' => 'nullable|string|max:1000',
        ]);

        $submission = OnboardingSubmission::create($validated);

        \Alert::success('Onboarding submission created successfully!');
        return redirect()->route('admin.onboarding-submissions.show', $submission);
    }

    public function show(OnboardingSubmission $onboardingSubmission): View
    {
        $onboardingSubmission->load(['operator']);
        return view('admin.onboarding-submissions.show', compact('onboardingSubmission'));
    }

    public function edit(OnboardingSubmission $onboardingSubmission): View
    {
        $onboardingSubmission->load(['operator']);
        return view('admin.onboarding-submissions.edit', compact('onboardingSubmission'));
    }

    public function update(Request $request, OnboardingSubmission $onboardingSubmission): RedirectResponse
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'status_key' => 'required|string|max:50',
            'data' => 'nullable|json',
            'notes' => 'nullable|string|max:1000',
        ]);

        $onboardingSubmission->update($validated);

        \Alert::success('Onboarding submission updated successfully!');
        return redirect()->route('admin.onboarding-submissions.show', $onboardingSubmission);
    }

    public function destroy(OnboardingSubmission $onboardingSubmission): RedirectResponse
    {
        $onboardingSubmission->delete();

        \Alert::success('Onboarding submission deleted successfully!');
        return redirect()->route('admin.onboarding-submissions.index');
    }
}
