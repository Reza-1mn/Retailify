<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <h1 class="text-base sm:text-lg font-extrabold text-slate-900">Restock &amp; Penyesuaian Stok</h1>
        </div>
    </x-slot>

    @php
        $productCatalog = $products->map(fn($p) => [
            'id' => (string) $p->id,
            'sku' => (string) $p->sku,
            'name' => (string) $p->name,
            'stock' => (int) $p->stock,
            'label' => '[' . $p->sku . '] ' . $p->name,
        ])->values();
    @endphp

    <div class="min-h-screen bg-slate-50/70 pb-12"
         x-data="{
             catalog: @js($productCatalog),
             filterCatalog(query) {
                 const q = (query || '').trim().toLowerCase();
                 const list = !q
                     ? this.catalog
                     : this.catalog.filter(item =>
                         item.name.toLowerCase().includes(q) ||
                         item.sku.toLowerCase().includes(q)
                     );
                 return list.slice(0, 8);
             }
         }">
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
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 bg-emerald-50/80 border border-emerald-200 text-emerald-900 rounded-2xl shadow-xs">
                    <div class="flex items-start sm:items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0 mt-1 sm:mt-0"></span>
                        <div class="text-xs sm:text-sm font-semibold">
                            <span class="font-extrabold">Berhasil:</span> {{ session('success') }}
                        </div>
                    </div>
                    <a href="{{ route('admin.inventory.logs') }}"
                       class="text-xs font-bold text-emerald-700 hover:text-emerald-900 underline shrink-0">
                        Cek Riwayat Stok &rarr;
                    </a>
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
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                <!-- Panel 1: Barang Masuk -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-visible">
                    <div class="px-6 py-4 border-b border-slate-100 rounded-t-2xl">
                        <h3 class="text-sm font-extrabold text-slate-900">Barang Masuk</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Ketik nama produk atau SKU untuk mencari cepat</p>
                    </div>

                    <form id="restockForm" action="{{ route('admin.inventory.restock.store') }}" method="POST" class="p-6 space-y-4"
                          x-data="{
                              rows: [{
                                  id: 0,
                                  productId: '',
                                  searchText: '',
                                  selectedStock: null,
                                  qty: '',
                                  open: false
                              }],
                              nextId: 1,
                              addRow() {
                                  this.rows.push({
                                      id: this.nextId++,
                                      productId: '',
                                      searchText: '',
                                      selectedStock: null,
                                      qty: '',
                                      open: false
                                  });
                              },
                              removeRow(index) {
                                  if (this.rows.length > 1) {
                                      this.rows.splice(index, 1);
                                  }
                              },
                              selectProduct(row, item) {
                                  row.productId = item.id;
                                  row.searchText = item.label;
                                  row.selectedStock = item.stock;
                                  row.open = false;
                              },
                              onInputSearch(row) {
                                  row.productId = '';
                                  row.selectedStock = null;
                                  row.open = true;
                              },
                              finalStock(row) {
                                  if (row.selectedStock === null) return null;
                                  return Number(row.selectedStock) + Math.max(0, Number(row.qty || 0));
                              }
                          }">
                        @csrf

                        <div class="space-y-3">
                            <template x-for="(row, index) in rows" :key="row.id">
                                <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-200/70 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-slate-700">
                                            Produk <span x-text="index + 1"></span>
                                        </span>
                                        <div class="flex items-center gap-2">
                                            <span x-show="finalStock(row) !== null"
                                                  class="text-[11px] font-semibold text-slate-500">
                                                Stok: <span x-text="row.selectedStock"></span> &rarr; <strong class="text-indigo-600" x-text="finalStock(row)"></strong>
                                            </span>
                                            <button type="button" x-show="rows.length > 1" @click="removeRow(index)"
                                                    class="btn-danger-soft px-2.5 py-1 rounded-lg text-[11px] font-bold">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-[1fr_115px] gap-2.5">
                                        <!-- Combobox Pencarian Produk -->
                                        <div class="relative" @click.outside="row.open = false">
                                            <input type="hidden" :name="'products[' + index + '][product_id]'" :value="row.productId" required>
                                            <input type="text"
                                                   x-model="row.searchText"
                                                   @focus="row.open = true"
                                                   @input="onInputSearch(row)"
                                                   placeholder="Ketik nama atau SKU..."
                                                   autocomplete="off"
                                                   class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400">

                                            <div x-show="row.open"
                                                 x-transition.opacity
                                                 style="display: none;"
                                                 class="absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg max-h-56 overflow-y-auto z-30 divide-y divide-slate-100">
                                                <template x-for="item in filterCatalog(row.searchText)" :key="item.id">
                                                    <button type="button"
                                                            @click="selectProduct(row, item)"
                                                            class="w-full px-3.5 py-2.5 text-left hover:bg-indigo-50 flex items-center justify-between gap-2 text-xs transition">
                                                        <div class="min-w-0">
                                                            <p class="font-bold text-slate-800 truncate" x-text="item.name"></p>
                                                            <p class="text-[11px] font-mono text-slate-400" x-text="item.sku"></p>
                                                        </div>
                                                        <span class="shrink-0 px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-600 border border-indigo-200 font-semibold text-[11px]">
                                                            Stok <span x-text="item.stock"></span>
                                                        </span>
                                                    </button>
                                                </template>
                                                <div x-show="filterCatalog(row.searchText).length === 0"
                                                     class="px-3.5 py-3 text-xs text-slate-400 text-center">
                                                    Produk tidak ditemukan.
                                                </div>
                                            </div>
                                        </div>

                                        <input type="number"
                                               :name="'products[' + index + '][qty]'"
                                               x-model="row.qty"
                                               min="1"
                                               required
                                               placeholder="Qty"
                                               class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400">
                                    </div>

                                    <div x-show="row.productId !== ''"
                                         style="display: none;"
                                         class="flex items-center justify-between gap-2 px-3 py-1.5 rounded-lg bg-indigo-50/80 border border-indigo-200/70 text-[11px]">
                                        <span class="font-semibold text-indigo-900 truncate">
                                            Terpilih: <strong x-text="row.searchText"></strong>
                                        </span>
                                        <span class="font-bold text-indigo-700 shrink-0" x-show="row.qty > 0">
                                            +<span x-text="row.qty"></span> pcs
                                        </span>
                                    </div>
                                </div>
                            </template>

                            <button type="button" @click="addRow()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-600 border border-indigo-200 text-xs font-bold transition">
                                <span>+ Tambah Produk Lain</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Supplier <span class="text-slate-400 font-medium">(Opsional)</span>
                                </label>
                                <select name="supplier_id"
                                        class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800">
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
                                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Pengiriman rutin"
                                       class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400">
                            </div>
                        </div>

                        <div class="pt-1">
                            <button type="submit" class="btn-primary-theme w-full py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold shadow-xs">
                                Simpan Barang Masuk
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Panel 2: Penyesuaian Stok Keluar -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-visible"
                     x-data="{
                         productId: @js((string) old('product_id', '')),
                         searchText: '',
                         selectedStock: null,
                         open: false,
                         reasonText: @js(old('notes', '')),
                         reasonPicked: false,
                         selectProduct(item) {
                             this.productId = item.id;
                             this.searchText = item.label;
                             this.selectedStock = item.stock;
                             this.open = false;
                         },
                         onInputSearch() {
                             this.productId = '';
                             this.selectedStock = null;
                             this.open = true;
                         },
                         pickReason(text) {
                             this.reasonText = text;
                             this.reasonPicked = true;
                         }
                     }">
                    <div class="px-6 py-4 border-b border-slate-100 rounded-t-2xl">
                        <h3 class="text-sm font-extrabold text-slate-900">Penyesuaian Stok Keluar</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Catat barang rusak, hilang, atau kedaluwarsa</p>
                    </div>

                    <form action="{{ route('admin.inventory.adjustment.store') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-[1fr_120px] gap-3">
                            <div class="relative" @click.outside="open = false">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Produk</label>
                                <input type="hidden" name="product_id" :value="productId" required>
                                <input type="text"
                                       x-model="searchText"
                                       @focus="open = true"
                                       @input="onInputSearch()"
                                       placeholder="Ketik nama atau SKU..."
                                       autocomplete="off"
                                       class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400">

                                <div x-show="open"
                                     x-transition.opacity
                                     style="display: none;"
                                     class="absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg max-h-56 overflow-y-auto z-30 divide-y divide-slate-100">
                                    <template x-for="item in filterCatalog(searchText)" :key="item.id">
                                        <button type="button"
                                                @click="selectProduct(item)"
                                                class="w-full px-3.5 py-2.5 text-left hover:bg-indigo-50 flex items-center justify-between gap-2 text-xs transition">
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-800 truncate" x-text="item.name"></p>
                                                <p class="text-[11px] font-mono text-slate-400" x-text="item.sku"></p>
                                            </div>
                                            <span class="shrink-0 px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-600 border border-indigo-200 font-semibold text-[11px]">
                                                Stok <span x-text="item.stock"></span>
                                            </span>
                                        </button>
                                    </template>
                                    <div x-show="filterCatalog(searchText).length === 0"
                                         class="px-3.5 py-3 text-xs text-slate-400 text-center">
                                        Produk tidak ditemukan.
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Keluar</label>
                                <input type="number" name="qty" min="1" value="{{ old('qty') }}" required placeholder="Qty"
                                       class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400">
                            </div>
                        </div>

                        <div x-show="productId !== ''"
                             style="display: none;"
                             class="flex items-center justify-between gap-2 px-3 py-1.5 rounded-lg bg-indigo-50/80 border border-indigo-200/70 text-[11px]">
                            <span class="font-semibold text-indigo-900 truncate">
                                Produk terpilih: <strong x-text="searchText"></strong>
                            </span>
                            <span class="font-semibold text-indigo-700 shrink-0" x-show="selectedStock !== null">
                                Stok saat ini: <strong x-text="selectedStock"></strong>
                            </span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Penyesuaian</label>
                            <input type="text" name="notes" x-model="reasonText" @input="reasonPicked = false" required placeholder="Contoh: Kemasan penyok / kedaluwarsa"
                                   class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800 placeholder:text-slate-400">
                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                <button type="button" @click="pickReason('Barang rusak / kemasan penyok')"
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-[11px] font-semibold text-slate-700 transition">
                                    Barang Rusak
                                </button>
                                <button type="button" @click="pickReason('Produk kedaluwarsa')"
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-[11px] font-semibold text-slate-700 transition">
                                    Kedaluwarsa
                                </button>
                                <button type="button" @click="pickReason('Selisih stok opname / hilang')"
                                        class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-[11px] font-semibold text-slate-700 transition">
                                    Selisih Stok
                                </button>
                                <span x-show="reasonPicked"
                                      style="display: none;"
                                      class="text-[11px] font-semibold text-indigo-600 ml-1">
                                    Alasan dipilih
                                </span>
                            </div>
                        </div>

                        <div class="pt-1">
                            <button type="submit"
                                    class="restock-adjust-btn w-full py-2.5 px-4 rounded-xl text-xs sm:text-sm font-bold transition">
                                Catat Penyesuaian Stok
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>