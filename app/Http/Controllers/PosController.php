<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['products' => function ($query) {
            $query->where('is_active', true);
        }])->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $recentTransactions = Transaction::withCount('details')
            ->latest()
            ->take(4)
            ->get();

        return view('pos.index', compact('categories', 'products', 'recentTransactions'));
    }

    public function store(Request $request)
    {
        $storeId = Auth::user()->store_id;

        $productIdRule = ['required', 'integer'];
        if (!is_null($storeId)) {
            $productIdRule[] = Rule::exists('products', 'id')->where(
                fn ($query) => $query->where('store_id', $storeId)
            );
        } else {
            $productIdRule[] = 'exists:products,id';
        }

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => $productIdRule,
            'items.*.qty' => 'required|integer|min:1',
            'payment_amount' => 'required|numeric|min:0',
        ]);

        try {
            $transaction = DB::transaction(function () use ($validated, $request, $storeId) {
                $subtotalAmount = 0;
                $discountAmount = 0;
                $taxAmount = 0;
                $totalAmount = 0;
                $preparedItems = [];

                foreach ($validated['items'] as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                    if (!$product->is_active) {
                        throw new \Exception("Produk '{$product->name}' sedang dinonaktifkan dan tidak dapat dijual.");
                    }

                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Stok produk '{$product->name}' tidak mencukupi (tersisa {$product->stock}).");
                    }

                    $breakdown = $product->priceBreakdownForQuantity($item['qty']);
                    $subtotalAmount += $breakdown['subtotal_amount'];
                    $discountAmount += $breakdown['discount_amount'];
                    $taxAmount += $breakdown['tax_amount'];
                    $totalAmount += $breakdown['line_total'];

                    $preparedItems[] = [
                        'product' => $product,
                        'qty' => $item['qty'],
                        'price' => $product->sell_price,
                        'discount_percent' => $breakdown['discount_percent'],
                        'discount_amount' => $breakdown['discount_amount'],
                        'tax_percent' => $breakdown['tax_percent'],
                        'tax_amount' => $breakdown['tax_amount'],
                        'line_total' => $breakdown['line_total'],
                    ];
                }

                if ($validated['payment_amount'] < $totalAmount) {
                    throw new \Exception('Nominal pembayaran kurang dari total belanja.');
                }

                $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

                $transaction = Transaction::create([
                    'store_id' => $storeId ?? $request->user()->store_id,
                    'user_id' => $request->user()->id,
                    'invoice_number' => $invoiceNumber,
                    'subtotal_amount' => $subtotalAmount,
                    'discount_amount' => $discountAmount,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                    'payment_amount' => $validated['payment_amount'],
                    'change_amount' => $validated['payment_amount'] - $totalAmount,
                ]);

                foreach ($preparedItems as $item) {
                    $resolvedStoreId = $storeId ?? $item['product']->store_id ?? $request->user()->store_id;

                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item['product']->id,
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'discount_percent' => $item['discount_percent'],
                        'discount_amount' => $item['discount_amount'],
                        'tax_percent' => $item['tax_percent'],
                        'tax_amount' => $item['tax_amount'],
                        'subtotal' => $item['line_total'],
                    ]);

                    // Kurangi stok produk
                    $item['product']->decrement('stock', $item['qty']);

                    // Catat pergerakan stok keluar ke stock_logs
                    StockLog::create([
                        'store_id' => $resolvedStoreId,
                        'product_id' => $item['product']->id,
                        'user_id' => $request->user()->id,
                        'type' => 'out',
                        'qty' => $item['qty'],
                        'notes' => "Penjualan POS ({$invoiceNumber})",
                    ]);
                }

                return $transaction;
            });

            $transaction->load('details.product');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
                'invoice_number' => $transaction->invoice_number,
                'items' => $transaction->details->map(fn ($detail) => [
                    'product_id' => $detail->product_id,
                    'name' => $detail->product->name,
                    'qty' => $detail->qty,
                    'price' => (float) $detail->price,
                    'discount_percent' => (float) $detail->discount_percent,
                    'discount_amount' => (float) $detail->discount_amount,
                    'tax_percent' => (float) $detail->tax_percent,
                    'tax_amount' => (float) $detail->tax_amount,
                    'subtotal' => (float) $detail->subtotal,
                ])->values(),
                'subtotal_amount' => $transaction->subtotal_amount,
                'discount_amount' => $transaction->discount_amount,
                'tax_amount' => $transaction->tax_amount,
                'total_amount' => $transaction->total_amount,
                'payment_amount' => $transaction->payment_amount,
                'change_amount' => $transaction->change_amount,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}