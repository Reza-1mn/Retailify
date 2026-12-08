<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <h1 class="text-base sm:text-lg font-extrabold text-slate-900">Restock &amp; Penyesuaian Stok</h1>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50/70 pb-12">
        <div class="w-full px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

            <!-- Header Bar Konten -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-400">
                        <span>Manajemen Toko</span>
                        <span>/</span>
                        <span class="text-indigo-600 font-semibold">Inventori</span>
                    </div>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">Restock &amp; Penyesuaian Stok</h2>
                </div>

                <a href="{{ route('admin.inventory.logs') }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold shadow-xs transition shrink-0">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Lihat Riwayat Stok</span>
                </a>
            </div>

            @if(session('success'))
                <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 text-slate-800 rounded-2xl shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="text-xs sm:text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-white border border-rose-200 text-rose-700 rounded-2xl shadow-xs">
                    <ul class="text-xs sm:text-sm font-semibold list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 3 Kartu Ringkasan Inventori -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Total Produk</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $products->count() }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Supplier Aktif</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $suppliers->count() }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Perlu Restock</p>
                        <p class="text-2xl font-extrabold {{ $lowStockProducts->isNotEmpty() ? 'text-rose-600' : 'text-slate-900' }} mt-2">
                            {{ $lowStockProducts->count() }}
                        </p>
                    </div>
                    <div class="w-9 h-9 rounded-lg {{ $lowStockProducts->isNotEmpty() ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-600' }} flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
            </div>

            @if($lowStockProducts->isNotEmpty())
                <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        <p class="text-sm font-bold text-slate-900">Peringatan Stok Menipis</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($lowStockProducts as $item)
                            <span class="px-3 py-1.5 text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200 rounded-xl">
                                <span class="font-mono text-slate-500">{{ $item->sku }}</span> &bull; {{ $item->name }}
                                <span class="text-rose-600 font-bold">(Sisa {{ $item->stock }} / Min {{ $item->min_stock }})</span>
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Dua Panel Form: Barang Masuk & Penyesuaian Stok Keluar -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Panel Barang Masuk -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="px-6 py-4 border-b border-slate-100">
                            <h3 class="text-sm font-extrabold text-slate-900">Barang Masuk</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Tambah stok produk dari supplier atau restock toko</p>
                        </div>

                        <form id="restockForm" action="{{ route('admin.inventory.restock.store') }}" method="POST" class="p-6 space-y-4"
                              x-data="{ rows: [0], nextRow: 1 }">
                            @csrf
                            <div class="space-y-3">
                                <template x-for="(row, index) in rows" :key="row">
                                    <div class="grid grid-cols-1 sm:grid-cols-[1fr_110px_auto] gap-2.5 items-end">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Produk</label>
                                            <select :name="'products[' + row + '][product_id]'" required
                                                    class="w-full rounded-xl border-slate-200 bg-white text-xs sm:text-sm text-slate-800 focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="">-- Pilih Produk --</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}">
                                                        [{{ $product->sku }}] {{ $product->name }} (Stok: {{ $product->stock }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah</label>
                                            <input type="number" :name="'products[' + row + '][qty]'" min="1" required placeholder="Qty"
                                                   class="w-full rounded-xl border-slate-200 bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                        <button type="button" x-show="rows.length > 1" @click="rows.splice(index, 1)"
                                                class="btn-danger-soft px-3 py-2.5 rounded-xl text-xs font-bold">
                                            Hapus
                                        </button>
                                    </div>
                                </template>

                                <button type="button" @click="rows.push(nextRow++)"
                                        class="text-xs font-bold text-indigo-600 hover:underline">
                                    + Tambah Produk
                                </button>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Supplier <span class="text-slate-400 font-medium">(Opsional)</span>
                                </label>
                                <select name="supplier_id"
                                        class="w-full rounded-xl border-slate-200 bg-white text-xs sm:text-sm text-slate-800 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">-- Tanpa Supplier --</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Catatan <span class="text-slate-400 font-medium">(Opsional)</span>
                                </label>
                                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Pengiriman rutin mingguan"
                                       class="w-full rounded-xl border-slate-200 bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="btn-primary-theme w-full py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold shadow-xs">
                                    Simpan Barang Masuk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Panel Penyesuaian Stok Keluar -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="px-6 py-4 border-b border-slate-100">
                            <h3 class="text-sm font-extrabold text-slate-900">Penyesuaian Stok Keluar</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Catat barang rusak, hilang, atau kedaluwarsa</p>
                        </div>

                        <form action="{{ route('admin.inventory.adjustment.store') }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Produk</label>
                                <select name="product_id" required
                                        class="w-full rounded-xl border-slate-200 bg-white text-xs sm:text-sm text-slate-800 focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                            [{{ $product->sku }}] {{ $product->name }} (Stok: {{ $product->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Dikurangi (Qty)</label>
                                <input type="number" name="qty" min="1" value="{{ old('qty') }}" required placeholder="Contoh: 2"
                                       class="w-full rounded-xl border-slate-200 bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Penyesuaian</label>
                                <input type="text" name="notes" value="{{ old('notes') }}" required placeholder="Contoh: Kemasan penyok / kedaluwarsa"
                                       class="w-full rounded-xl border-slate-200 bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="btn-danger-outline w-full py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold">
                                    Catat Penyesuaian Stok
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>