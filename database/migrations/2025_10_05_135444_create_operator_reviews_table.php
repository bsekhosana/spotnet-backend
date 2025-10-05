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
        Schema::create('operator_reviews', function (Blueprint $table) {
            $table->id();
            $table->uuid('operator_id');
            $table->integer('rating');
            $table->text('comment');
            $table->uuid('session_id')->nullable();
            $table->boolean('visible')->default(true);
            $table->timestamps();

            $table->index(['operator_id', 'created_at']);
            $table->index(['rating', 'created_at']);
            $table->index('visible');

            $table->foreign('operator_id')
                ->references('id')
                ->on('operators')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('session_id')
                ->references('id')
                ->on('sessions')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operator_reviews');
    }
};
