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
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('circle_id');
            $table->uuid('operator_id');
            $table->uuid('device_id')->nullable();
            $table->uuid('voucher_id')->nullable();
            $table->string('method_key');
            $table->integer('amount_cents');
            $table->string('status_key');
            $table->string('ref');
            $table->string('receipt_path')->nullable();
            $table->timestamps();

            $table->index(['circle_id', 'created_at']);
            $table->index(['operator_id', 'created_at']);
            $table->index(['status_key', 'created_at']);
            $table->index(['method_key', 'created_at']);
            $table->index('ref');

            $table->foreign('circle_id')
                ->references('id')
                ->on('circles')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('operator_id')
                ->references('id')
                ->on('operators')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('device_id')
                ->references('id')
                ->on('devices')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->foreign('voucher_id')
                ->references('id')
                ->on('vouchers')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
