<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Rename the id column to inventory_id
        if (Schema::hasTable('inventories')
            && Schema::hasColumn('inventories', 'id')
            && !Schema::hasColumn('inventories', 'inventory_id')) {
            Schema::table('inventories', function (Blueprint $table) {
                $table->renameColumn('id', 'inventory_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op: the primary key is created as inventory_id in the create migration.
    }
};
