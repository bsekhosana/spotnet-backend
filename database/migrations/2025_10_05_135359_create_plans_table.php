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
        Schema::create('plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->integer('minutes');
            $table->integer('price_cents');
            $table->string('scope'); // GLOBAL, INNER, OUTER
            $table->integer('speed_limit_kbps')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['scope', 'active']);
            $table->index('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
