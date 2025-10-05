<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\FeedbackCategoryResource;
use App\Http\Resources\API\V1\FeedbackResource;
use App\Models\Feedback;
use App\Models\FeedbackCategory;
use App\Models\Session;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    /**
     * Get feedback categories
     */
    public function categories(): JsonResponse
    {
        try {
            $categories = FeedbackCategory::where('active', true)
                ->orderBy('sort_order')
                ->get();

            return ResponseHelper::success([
                'categories' => FeedbackCategoryResource::collection($categories),
            ], 'Feedback categories retrieved successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve feedback categories: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Submit feedback (no auth required - QR form posts here)
     */
    public function submit(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'voucher_code' => 'nullable|string|size:8',
                'session_id' => 'nullable|string|uuid',
                'rating' => 'required|integer|min:1|max:5',
                'category_id' => [
                    'required',
                    'integer',
                    Rule::exists('feedback_categories', 'id')->where('active', true),
                ],
                'message' => 'nullable|string|max:1000',
                'contact_phone' => 'nullable|string|max:20',
                'private_to_admin' => 'boolean',
            ]);

            // Validate that either voucher_code or session_id is provided
            if (!$request->voucher_code && !$request->session_id) {
                return ResponseHelper::error('Either voucher_code or session_id is required', 400);
            }

            // Find session by voucher code or session_id
            if ($request->voucher_code) {
                $voucher = \App\Models\Voucher::where('code', $request->voucher_code)->first();
                if (!$voucher) {
                    return ResponseHelper::error('Invalid voucher code', 400);
                }
                $session = $voucher->sessions()->latest()->first();
                if (!$session) {
                    return ResponseHelper::error('No session found for this voucher', 400);
                }
            } else {
                $session = Session::findOrFail($request->session_id);
            }

            if ($session->ended_at && $session->ended_at->diffInDays(now()) > 7) {
                return ResponseHelper::error('Feedback period has expired', 400);
            }

            // Check if feedback already exists for this session
            $existingFeedback = Feedback::where('session_id', $session->id)->exists();
            if ($existingFeedback) {
                return ResponseHelper::error('Feedback already submitted for this session', 400);
            }

            // Create feedback
            $feedback = Feedback::create([
                'session_id' => $session->id,
                'rating' => $request->rating,
                'category_id' => $request->category_id,
                'message' => $request->message,
                'contact_phone' => $request->contact_phone,
                'private_to_admin' => $request->boolean('private_to_admin', true),
            ]);

            return ResponseHelper::success([
                'feedback' => new FeedbackResource($feedback->load(['session', 'category'])),
            ], 'Feedback submitted successfully');

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to submit feedback: ' . $e->getMessage(), 500);
        }
    }
}
