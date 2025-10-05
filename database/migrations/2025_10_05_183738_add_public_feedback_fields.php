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
        Schema::table('feedback', function (Blueprint $table) {
            $table->uuid('voucher_id')->nullable()->after('session_id');
            $table->uuid('operator_id')->nullable()->after('voucher_id');
            $table->string('ip_address', 45)->nullable()->after('contact_phone');
            $table->text('user_agent')->nullable()->after('ip_address');

            $table->index(['operator_id']);
            $table->index(['voucher_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feedback', function (Blueprint $table) {
            $table->dropIndex(['operator_id']);
            $table->dropIndex(['voucher_id']);
            $table->dropColumn(['voucher_id', 'operator_id', 'ip_address', 'user_agent']);
        });
    }
};
