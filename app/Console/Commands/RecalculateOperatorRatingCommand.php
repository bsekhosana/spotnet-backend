<?php

namespace App\Console\Commands;

use App\Models\Operator;
use App\Models\OperatorReview;
use App\Services\ReviewService;
use Illuminate\Console\Command;

class RecalculateOperatorRatingCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'spotnet:recalculate-operator-rating {operatorId? : The UUID of the operator (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate operator ratings from reviews';

    /**
     * Execute the console command.
     */
    public function handle(ReviewService $reviewService)
    {
        $operatorId = $this->argument('operatorId');

        if ($operatorId) {
            // Recalculate for specific operator
            $operator = Operator::find($operatorId);

            if (!$operator) {
                $this->error("❌ Operator not found: {$operatorId}");
                return 1;
            }

            $this->recalculateSingleOperator($operator, $reviewService);
        } else {
            // Recalculate for all operators
            $this->recalculateAllOperators($reviewService);
        }

        return 0;
    }

    /**
     * Recalculate rating for a single operator
     */
    private function recalculateSingleOperator(Operator $operator, ReviewService $reviewService): void
    {
        $this->info("🔄 Recalculating rating for operator: {$operator->name}");

        // Get current stats
        $reviewsCount = $operator->reviews()->count();
        $this->line("   Reviews count: {$reviewsCount}");

        if ($reviewsCount === 0) {
            $this->warn('   ⚠️  No reviews found for this operator');
            return;
        }

        // Calculate new rating
        $ratingData = $reviewService->calculateOperatorRating($operator);

        // Update operator record (if you have a rating field)
        // $operator->update(['rating' => $ratingData['average_rating']]);

        $this->line("   Average Rating: {$ratingData['average_rating']}/5.0");
        $this->line("   Total Reviews: {$ratingData['total_reviews']}");
        $this->line("   Rating Distribution:");

        foreach ($ratingData['rating_distribution'] as $stars => $count) {
            $percentage = $count > 0 ? round(($count / $ratingData['total_reviews']) * 100, 1) : 0;
            $this->line("     {$stars} stars: {$count} ({$percentage}%)");
        }

        $this->info("✅ Rating recalculated successfully!");
    }

    /**
     * Recalculate ratings for all operators
     */
    private function recalculateAllOperators(ReviewService $reviewService): void
    {
        $this->info('🔄 Recalculating ratings for all operators...');

        $operators = Operator::withCount('reviews')->having('reviews_count', '>', 0)->get();

        if ($operators->isEmpty()) {
            $this->warn('⚠️  No operators with reviews found');
            return;
        }

        $this->line("Found {$operators->count()} operators with reviews");
        $this->line('');

        $progressBar = $this->output->createProgressBar($operators->count());
        $progressBar->start();

        $totalOperators = 0;
        $totalReviews = 0;

        foreach ($operators as $operator) {
            $ratingData = $reviewService->calculateOperatorRating($operator);

            // Update operator record (if you have a rating field)
            // $operator->update(['rating' => $ratingData['average_rating']]);

            $totalOperators++;
            $totalReviews += $ratingData['total_reviews'];

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->line('');
        $this->line('');
        $this->info("✅ Recalculation complete!");
        $this->line("   Operators processed: {$totalOperators}");
        $this->line("   Total reviews: {$totalReviews}");

        if ($totalOperators > 0) {
            $avgReviewsPerOperator = round($totalReviews / $totalOperators, 1);
            $this->line("   Average reviews per operator: {$avgReviewsPerOperator}");
        }
    }
}
