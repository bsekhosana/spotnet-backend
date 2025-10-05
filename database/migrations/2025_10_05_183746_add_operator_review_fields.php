<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('operator_reviews', function (Blueprint $table) {
            // Add new columns only if they don't exist
            if (!Schema::hasColumn('operator_reviews', 'feedback_id')) {
                $table->uuid('feedback_id')->nullable()->after('operator_id');
            }
            if (!Schema::hasColumn('operator_reviews', 'review_text')) {
                $table->text('review_text')->nullable()->after('rating');
            }
            if (!Schema::hasColumn('operator_reviews', 'is_public')) {
                $table->boolean('is_public')->default(false)->after('review_text');
            }

            // Rename comment to review_text if it exists
            if (Schema::hasColumn('operator_reviews', 'comment') && !Schema::hasColumn('operator_reviews', 'review_text')) {
                $table->renameColumn('comment', 'review_text');
            }

            // Rename visible to is_public if it exists
            if (Schema::hasColumn('operator_reviews', 'visible') && !Schema::hasColumn('operator_reviews', 'is_public')) {
                $table->renameColumn('visible', 'is_public');
            }

            // Drop session_id foreign key and column if it exists
            if (Schema::hasColumn('operator_reviews', 'session_id')) {
                $table->dropForeign(['session_id']);
                $table->dropColumn('session_id');
            }

            // Add index for feedback_id if column exists
            if (Schema::hasColumn('operator_reviews', 'feedback_id')) {
                $table->index(['feedback_id']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('operator_reviews', function (Blueprint $table) {
            $table->dropIndex(['feedback_id']);
            $table->dropColumn(['feedback_id', 'review_text', 'is_public']);

            // Restore old columns
            $table->text('comment')->nullable();
            $table->uuid('session_id')->nullable();
            $table->boolean('visible')->default(true);
        });
    }
};
