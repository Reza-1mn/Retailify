<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('stores')) {
            Schema::create('stores', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('address')->nullable();
                $table->string('phone')->nullable();
                $table->timestamps();
            });
        }

        $defaultStoreId = DB::table('stores')->value('id');
        if (!$defaultStoreId) {
            $defaultStoreId = DB::table('stores')->insertGetId([
                'name' => 'Retailify',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'store_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('store_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('stores')
                    ->nullOnDelete();
            });

            DB::table('users')
                ->whereNull('store_id')
                ->update(['store_id' => $defaultStoreId]);
        }

        $operationalTables = [
            'products',
            'categories',
            'suppliers',
            'transactions',
            'stock_logs',
        ];

        foreach ($operationalTables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'store_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('store_id')
                        ->nullable()
                        ->after('id')
                        ->constrained('stores')
                        ->cascadeOnDelete();
                });

                DB::table($tableName)
                    ->whereNull('store_id')
                    ->update(['store_id' => $defaultStoreId]);
            }
        }

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'sku') && Schema::hasColumn('products', 'store_id')) {
            $indexExists = DB::select(
                "SHOW INDEX FROM `products` WHERE Key_name = ?",
                ['products_store_id_sku_unique']
            );
            if (empty($indexExists)) {
                Schema::table('products', function (Blueprint $table) {
                    $table->unique(['store_id', 'sku'], 'products_store_id_sku_unique');
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropUnique('products_store_id_sku_unique');
            });
        }

        $operationalTables = [
            'stock_logs',
            'transactions',
            'suppliers',
            'categories',
            'products',
        ];

        foreach ($operationalTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'store_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('store_id');
                });
            }
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'store_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('store_id');
            });
        }

        Schema::dropIfExists('stores');
    }
};