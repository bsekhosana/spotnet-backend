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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code')->unique();
            $table->uuid('plan_id');
            $table->uuid('circle_id');
            $table->uuid('issued_by_operator_id');
            $table->string('status_key');
            $table->timestamp('issued_at');
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['status_key', 'issued_at']);
            $table->index(['circle_id', 'status_key']);
            $table->index(['plan_id', 'status_key']);
            $table->index(['issued_by_operator_id', 'issued_at']);
            $table->index('expires_at');

            $table->foreign('plan_id')
                ->references('id')
                ->on('plans')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('circle_id')
                ->references('id')
                ->on('circles')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('issued_by_operator_id')
                ->references('id')
                ->on('operators')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
