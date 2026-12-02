<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stock_movements') && !Schema::hasColumn('stock_movements', 'store_id')) {
            $defaultStoreId = Schema::hasTable('stores') ? DB::table('stores')->value('id') : null;

            Schema::table('stock_movements', function (Blueprint $table) {
                $table->foreignId('store_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('stores')
                    ->cascadeOnDelete();
            });

            if ($defaultStoreId) {
                DB::table('stock_movements')
                    ->whereNull('store_id')
                    ->update(['store_id' => $defaultStoreId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_movements') && Schema::hasColumn('stock_movements', 'store_id')) {
            Schema::table('stock_movements', function (Blueprint $table) {
                $table->dropConstrainedForeignId('store_id');
            });
        }
    }
};