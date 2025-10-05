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
        Schema::create('devices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('circle_id');
            $table->unsignedBigInteger('device_type_id');
            $table->string('imei')->unique();
            $table->string('make');
            $table->string('model');
            $table->string('android_version');
            $table->string('sim_carrier');
            $table->string('iccid')->nullable();
            $table->string('msisdn')->nullable();
            $table->string('app_version');
            $table->integer('max_concurrent')->default(1);
            $table->string('status_key');
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index('imei');
            $table->index(['circle_id', 'status_key']);
            $table->index('status_key');
            $table->index('last_heartbeat_at');

            $table->foreign('circle_id')
                ->references('id')
                ->on('circles')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('device_type_id')
                ->references('id')
                ->on('device_types')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
