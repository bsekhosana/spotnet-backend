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
        Schema::create('operators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('circle_id');
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('pin_hash');
            $table->string('status_key');
            $table->boolean('premium')->default(false);
            $table->string('verified_key');
            $table->timestamps();

            $table->index(['circle_id', 'status_key']);
            $table->index('status_key');
            $table->index('premium');
            $table->index('verified_key');
            $table->index('phone');
            $table->index('email');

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
        Schema::dropIfExists('operators');
    }
};
