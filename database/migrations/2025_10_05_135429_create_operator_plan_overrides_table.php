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
        Schema::create('operator_plan_overrides', function (Blueprint $table) {
            $table->id();
            $table->uuid('operator_id');
            $table->uuid('plan_id');
            $table->integer('markup_percent')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->unique(['operator_id', 'plan_id']);
            $table->index('active');

            $table->foreign('operator_id')
                ->references('id')
                ->on('operators')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('plan_id')
                ->references('id')
                ->on('plans')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operator_plan_overrides');
    }
};
