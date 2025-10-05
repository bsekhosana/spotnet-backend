<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\OperatorReview;
use App\Models\Session;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PublicFeedbackController extends Controller
{
    /**
     * Show the feedback form for a voucher or session
     */
    public function show(string $code): View
    {
        // Find the voucher or session by code
        $voucher = Voucher::where('code', $code)->first();
        $session = null;
        if ($voucher) {
            $session = Session::where('voucher_id', $voucher->id)->first();
        }

        if (!$voucher && !$session) {
            abort(404, 'Voucher or session not found');
        }

        // Get the operator info
        $operator = null;
        $operatorReviews = collect();

        if ($voucher) {
            $operator = $voucher->operator;
        } elseif ($session) {
            // For sessions, get operator through voucher
            $operator = $session->voucher?->operator;
        }

        // Get public operator reviews if available
        if ($operator && $operator->show_reviews_public) {
            $operatorReviews = OperatorReview::where('operator_id', $operator->id)
                ->where('is_public', true)
                ->with('feedback')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        }

        return view('guest.feedback.form', compact('code', 'operator', 'operatorReviews', 'voucher', 'session'));
    }

    /**
     * Store the feedback submission
     */
    public function store(Request $request, string $code): RedirectResponse
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'category_id' => 'nullable|integer|exists:feedback_categories,id',
            'message' => 'nullable|string|max:1000',
            'contact_phone' => 'nullable|string|max:20',
            'is_public' => 'boolean',
        ]);

        // Find the voucher or session by code
        $voucher = Voucher::where('code', $code)->first();
        $session = null;
        if ($voucher) {
            $session = Session::where('voucher_id', $voucher->id)->first();
        }

        if (!$voucher && !$session) {
            abort(404, 'Voucher or session not found');
        }

        $operator = null;
        if ($voucher) {
            $operator = $voucher->operator;
        } elseif ($session) {
            // For sessions, get operator through voucher
            $operator = $session->voucher?->operator;
        }

        if (!$operator) {
            abort(404, 'Operator not found');
        }

        DB::transaction(function () use ($request, $code, $voucher, $session, $operator) {
            // Create the feedback record
            $feedback = Feedback::create([
                'session_id' => $session?->id,
                'voucher_id' => $voucher?->id,
                'operator_id' => $operator->id,
                'rating' => $request->rating,
                'category_id' => $request->category_id,
                'message' => $request->message,
                'contact_phone' => $request->contact_phone,
                'private_to_admin' => !$request->boolean('is_public', false),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // If the feedback is marked as public, create a public review
            if ($request->boolean('is_public', false)) {
                OperatorReview::create([
                    'operator_id' => $operator->id,
                    'feedback_id' => $feedback->id,
                    'is_public' => true,
                    'rating' => $request->rating,
                    'review_text' => $request->message,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        // Calculate average rating for the operator
        $averageRating = Feedback::where('operator_id', $operator->id)
            ->avg('rating');

        $totalReviews = Feedback::where('operator_id', $operator->id)
            ->count();

        return redirect()->route('feedback.thanks', [
            'code' => $code,
            'rating' => round($averageRating, 1),
            'total' => $totalReviews,
        ]);
    }

    /**
     * Show the thanks page with rating summary
     */
    public function thanks(Request $request): View
    {
        $rating = $request->query('rating', 0);
        $total = $request->query('total', 0);

        return view('guest.feedback.thanks', compact('rating', 'total'));
    }
}
