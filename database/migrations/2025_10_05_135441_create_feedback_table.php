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
        Schema::create('feedback', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('session_id');
            $table->integer('rating'); // 1-5
            $table->unsignedBigInteger('category_id');
            $table->text('message');
            $table->string('contact_phone')->nullable();
            $table->boolean('private_to_admin')->default(true);
            $table->timestamps();

            $table->index(['session_id', 'created_at']);
            $table->index(['category_id', 'rating']);
            $table->index(['rating', 'created_at']);
            $table->index('private_to_admin');

            $table->foreign('session_id')
                ->references('id')
                ->on('sessions')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('category_id')
                ->references('id')
                ->on('feedback_categories')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
