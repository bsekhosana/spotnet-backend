<?php

namespace App\Http\Controllers\API\V1;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\ReviewResource;
use App\Models\Operator;
use App\Models\OperatorReview;
use App\Services\SettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    public function __construct(
        private SettingsService $settingsService
    ) {}

    /**
     * Get reviews for an operator (public if setting enabled)
     */
    public function indexForOperator(Request $request, string $operatorId): JsonResponse
    {
        try {
            $operator = Operator::findOrFail($operatorId);

            // Check if public reviews are enabled
            if (!$this->settingsService->showOperatorReviewsPublic()) {
                return ResponseHelper::error('Operator reviews are not publicly available', 403);
            }

            $reviews = $operator->reviews()
                ->where('visible', true)
                ->with(['session.voucher.plan'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            // Calculate average rating
            $averageRating = $operator->reviews()
                ->where('visible', true)
                ->avg('rating');

            $totalReviews = $operator->reviews()
                ->where('visible', true)
                ->count();

            return ResponseHelper::paginated(
                ReviewResource::collection($reviews),
                $reviews,
                'Operator reviews retrieved successfully',
                [
                    'operator' => [
                        'id' => $operator->id,
                        'name' => $operator->name,
                        'average_rating' => round($averageRating, 1),
                        'total_reviews' => $totalReviews,
                    ],
                ]
            );

        } catch (\Exception $e) {
            return ResponseHelper::error('Failed to retrieve operator reviews: ' . $e->getMessage(), 500);
        }
    }
}
