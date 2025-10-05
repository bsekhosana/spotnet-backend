<?php

namespace App\Services;

use App\Models\Operator;
use App\Models\OperatorReview;

class ReviewService
{
    /**
     * Get operator rating statistics
     */
    public function getOperatorRating(Operator $operator): array
    {
        $reviews = $operator->reviews()->where('visible', true);

        $totalReviews = $reviews->count();

        if ($totalReviews === 0) {
            return [
                'average_rating' => 0,
                'total_reviews' => 0,
                'rating_breakdown' => [
                    5 => 0,
                    4 => 0,
                    3 => 0,
                    2 => 0,
                    1 => 0,
                ],
                'rating_percentages' => [
                    5 => 0,
                    4 => 0,
                    3 => 0,
                    2 => 0,
                    1 => 0,
                ],
            ];
        }

        $averageRating = $reviews->avg('rating');

        // Get rating breakdown
        $ratingBreakdown = $reviews->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->toArray();

        // Ensure all ratings are represented
        $fullBreakdown = [
            5 => $ratingBreakdown[5] ?? 0,
            4 => $ratingBreakdown[4] ?? 0,
            3 => $ratingBreakdown[3] ?? 0,
            2 => $ratingBreakdown[2] ?? 0,
            1 => $ratingBreakdown[1] ?? 0,
        ];

        // Calculate percentages
        $ratingPercentages = array_map(function ($count) use ($totalReviews) {
            return $totalReviews > 0 ? round(($count / $totalReviews) * 100, 1) : 0;
        }, $fullBreakdown);

        return [
            'average_rating' => round($averageRating, 1),
            'total_reviews' => $totalReviews,
            'rating_breakdown' => $fullBreakdown,
            'rating_percentages' => $ratingPercentages,
        ];
    }

    /**
     * Get public operator reviews
     */
    public function getPublicReviews(Operator $operator, int $perPage = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $operator->reviews()
            ->where('visible', true)
            ->with(['session.voucher.plan'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Create a review
     */
    public function createReview(Operator $operator, array $data): OperatorReview
    {
        return $operator->reviews()->create([
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'session_id' => $data['session_id'] ?? null,
            'visible' => $data['visible'] ?? true,
        ]);
    }

    /**
     * Update review visibility
     */
    public function updateReviewVisibility(OperatorReview $review, bool $visible): OperatorReview
    {
        $review->update(['visible' => $visible]);
        return $review->fresh();
    }

    /**
     * Get operator ranking by rating
     */
    public function getOperatorRanking(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Operator::select('operators.*')
            ->selectSub(
                OperatorReview::selectRaw('AVG(rating)')
                    ->whereColumn('operator_id', 'operators.id')
                    ->where('visible', true),
                'average_rating'
            )
            ->selectSub(
                OperatorReview::selectRaw('COUNT(*)')
                    ->whereColumn('operator_id', 'operators.id')
                    ->where('visible', true),
                'total_reviews'
            )
            ->having('total_reviews', '>', 0)
            ->orderBy('average_rating', 'desc')
            ->orderBy('total_reviews', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent reviews across all operators
     */
    public function getRecentReviews(int $limit = 20): \Illuminate\Database\Eloquent\Collection
    {
        return OperatorReview::with(['operator', 'session.voucher.plan'])
            ->where('visible', true)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get review statistics for admin
     */
    public function getReviewStats(\Carbon\Carbon $from = null, \Carbon\Carbon $to = null): array
    {
        $from = $from ?? now()->subDays(30);
        $to = $to ?? now();

        $reviews = OperatorReview::whereBetween('created_at', [$from, $to]);

        $totalReviews = $reviews->count();
        $visibleReviews = $reviews->where('visible', true)->count();
        $averageRating = $reviews->where('visible', true)->avg('rating');

        return [
            'total_reviews' => $totalReviews,
            'visible_reviews' => $visibleReviews,
            'hidden_reviews' => $totalReviews - $visibleReviews,
            'average_rating' => round($averageRating, 1),
            'period' => [
                'from' => $from->toISOString(),
                'to' => $to->toISOString(),
            ],
        ];
    }

    /**
     * Check if operator can be reviewed publicly
     */
    public function canReviewPublicly(Operator $operator): bool
    {
        // Check if operator has enough reviews to be publicly reviewable
        $reviewCount = $operator->reviews()->where('visible', true)->count();

        // Minimum 5 reviews to be publicly reviewable
        return $reviewCount >= 5;
    }

    /**
     * Get top rated operators
     */
    public function getTopRatedOperators(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return Operator::select('operators.*')
            ->selectSub(
                OperatorReview::selectRaw('AVG(rating)')
                    ->whereColumn('operator_id', 'operators.id')
                    ->where('visible', true),
                'average_rating'
            )
            ->selectSub(
                OperatorReview::selectRaw('COUNT(*)')
                    ->whereColumn('operator_id', 'operators.id')
                    ->where('visible', true),
                'total_reviews'
            )
            ->having('total_reviews', '>=', 10) // Minimum 10 reviews
            ->having('average_rating', '>=', 4.0) // Minimum 4.0 rating
            ->orderBy('average_rating', 'desc')
            ->orderBy('total_reviews', 'desc')
            ->limit($limit)
            ->get();
    }
}
