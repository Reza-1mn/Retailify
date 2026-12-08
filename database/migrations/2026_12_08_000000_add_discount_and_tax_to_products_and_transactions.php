<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('discount_percent', 5, 2)->default(0)->after('sell_price');
            $table->decimal('tax_percent', 5, 2)->default(0)->after('discount_percent');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('subtotal_amount', 12, 2)->default(0)->after('invoice_number');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('subtotal_amount');
            $table->decimal('tax_amount', 12, 2)->default(0)->after('discount_amount');
        });

        DB::table('transactions')->update([
            'subtotal_amount' => DB::raw('total_amount'),
        ]);

        Schema::table('transaction_details', function (Blueprint $table) {
            $table->decimal('discount_percent', 5, 2)->default(0)->after('price');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('discount_percent');
            $table->decimal('tax_percent', 5, 2)->default(0)->after('discount_amount');
            $table->decimal('tax_amount', 12, 2)->default(0)->after('tax_percent');
        });
    }

    public function down(): void
    {
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->dropColumn([
                'discount_percent',
                'discount_amount',
                'tax_percent',
                'tax_amount',
            ]);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'subtotal_amount',
                'discount_amount',
                'tax_amount',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['discount_percent', 'tax_percent']);
        });
    }
};
