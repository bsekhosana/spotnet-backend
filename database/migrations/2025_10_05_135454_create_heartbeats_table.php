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
        Schema::create('heartbeats', function (Blueprint $table) {
            $table->id();
            $table->uuid('device_id');
            $table->integer('battery_percent');
            $table->integer('temperature_c')->nullable();
            $table->string('net_type');
            $table->integer('signal_dbm')->nullable();
            $table->integer('storage_free_mb')->nullable();
            $table->string('app_version');
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->timestamp('created_at');

            $table->index(['device_id', 'created_at']);
            $table->index('created_at');
            $table->index('battery_percent');

            $table->foreign('device_id')
                ->references('id')
                ->on('devices')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heartbeats');
    }
};
