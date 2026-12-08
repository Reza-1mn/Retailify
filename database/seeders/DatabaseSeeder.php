<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::firstOrCreate(
            ['name' => 'Retailify'],
            ['name' => 'Retailify']
        );

        $password = Hash::make('password');

        User::updateOrCreate(
            ['email' => 'admin@retailify.test'],
            [
                'name' => 'Admin Retailify',
                'password' => $password,
                'role' => 'admin',
                'store_id' => $store->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@retailify.test'],
            [
                'name' => 'Kasir Retailify',
                'password' => $password,
                'role' => 'kasir',
                'store_id' => $store->id,
            ]
        );

        $minuman = Category::firstOrCreate(
            ['store_id' => $store->id, 'name' => 'Minuman'],
            ['store_id' => $store->id, 'name' => 'Minuman']
        );

        $makanan = Category::firstOrCreate(
            ['store_id' => $store->id, 'name' => 'Makanan Ringan'],
            ['store_id' => $store->id, 'name' => 'Makanan Ringan']
        );

        Supplier::firstOrCreate(
            ['store_id' => $store->id, 'name' => 'PT Sumber Makmur Jaya'],
            [
                'store_id' => $store->id,
                'name' => 'PT Sumber Makmur Jaya',
                'phone' => '081234567890',
                'address' => 'Jl. Lintas Timur, Jambi',
            ]
        );

        $seededFromApi = 0;

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'RetailifyPOS/1.0 (dev@retailify.test)',
            ])->timeout(15)->get('https://world.openfoodfacts.org/cgi/search.pl', [
                'action' => 'process',
                'tagtype_0' => 'countries',
                'tag_contains_0' => 'contains',
                'tag_0' => 'indonesia',
                'json' => 1,
                'page_size' => 25,
            ]);

            if ($response->successful()) {
                foreach ($response->json('products', []) as $item) {
                    $name = trim((string) ($item['product_name_id'] ?? $item['product_name'] ?? ''));
                    $barcode = preg_replace('/\D/', '', (string) ($item['code'] ?? ''));

                    if ($name === '' || $barcode === '') {
                        continue;
                    }

                    $categoriesText = strtolower((string) ($item['categories'] ?? ''));
                    $categoryId = (str_contains($categoriesText, 'beverage')
                        || str_contains($categoriesText, 'drink')
                        || str_contains($categoriesText, 'minuman')
                        || str_contains($categoriesText, 'milk')
                        || str_contains($categoriesText, 'tea')
                        || str_contains($categoriesText, 'coffee'))
                        ? $minuman->id
                        : $makanan->id;

                    $buyPrice = rand(3, 20) * 1000;
                    $sellPrice = $buyPrice + (rand(2, 6) * 500);

                    Product::updateOrCreate(
                        ['store_id' => $store->id, 'sku' => Str::limit($barcode, 50, '')],
                        [
                            'store_id' => $store->id,
                            'category_id' => $categoryId,
                            'name' => Str::limit($name, 100, ''),
                            'buy_price' => $buyPrice,
                            'sell_price' => $sellPrice,
                            'stock' => rand(10, 50),
                            'min_stock' => 5,
                        ]
                    );

                    $seededFromApi++;

                    if ($seededFromApi >= 15) {
                        break;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Lanjut ke fallback lokal jika API tidak dapat dijangkau
        }

        // Fallback jika API offline / gagal mengambil data
        if ($seededFromApi === 0) {
            Product::updateOrCreate(
                ['store_id' => $store->id, 'sku' => 'PRD-001'],
                [
                    'store_id' => $store->id,
                    'category_id' => $minuman->id,
                    'name' => 'Susu UHT Full Cream 250ml',
                    'buy_price' => 5000,
                    'sell_price' => 6500,
                    'stock' => 25,
                    'min_stock' => 5,
                ]
            );

            Product::updateOrCreate(
                ['store_id' => $store->id, 'sku' => 'PRD-002'],
                [
                    'store_id' => $store->id,
                    'category_id' => $makanan->id,
                    'name' => 'Roti Tawar Kupas',
                    'buy_price' => 11000,
                    'sell_price' => 14000,
                    'stock' => 15,
                    'min_stock' => 3,
                ]
            );
        }
    }
}