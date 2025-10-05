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
        Schema::create('onboarding_submissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('operator_id');
            $table->string('selfie_path');
            $table->string('sim_proof_path');
            $table->string('data_contract_path');
            $table->string('status_key');
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->index(['operator_id', 'created_at']);
            $table->index(['status_key', 'created_at']);

            $table->foreign('operator_id')
                ->references('id')
                ->on('operators')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('onboarding_submissions');
    }
};
