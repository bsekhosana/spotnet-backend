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
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $modelMorphKey = $columnNames['model_morph_key'];

        // Modify model_has_permissions table to support UUIDs
        Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($modelMorphKey) {
            $table->string($modelMorphKey)->change();
        });

        // Modify model_has_roles table to support UUIDs
        Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($modelMorphKey) {
            $table->string($modelMorphKey)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $modelMorphKey = $columnNames['model_morph_key'];

        // Revert model_has_permissions table
        Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($modelMorphKey) {
            $table->unsignedBigInteger($modelMorphKey)->change();
        });

        // Revert model_has_roles table
        Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($modelMorphKey) {
            $table->unsignedBigInteger($modelMorphKey)->change();
        });
    }
};
