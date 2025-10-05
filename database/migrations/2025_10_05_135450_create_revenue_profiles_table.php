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
        Schema::create('revenue_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('circle_id');
            $table->string('model_key'); // split, daily
            $table->integer('split_percent')->nullable();
            $table->integer('daily_fee_cents')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['circle_id', 'active']);
            $table->index(['model_key', 'active']);

            $table->foreign('circle_id')
                ->references('id')
                ->on('circles')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revenue_profiles');
    }
};
