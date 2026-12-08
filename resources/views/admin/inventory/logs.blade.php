<x-app-layout>
    <div class="min-h-screen bg-slate-50/70 pb-12">
        {{-- Header Bar --}}
        <div class="bg-white border-b border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-1">
                            <span>Inventori</span>
                            <span>/</span>
                            <span class="text-slate-700 font-semibold">Riwayat Pergerakan Stok</span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Pergerakan Stok</h1>
                    </div>

                    <a href="{{ route('admin.inventory.restock') }}"
                       class="btn-primary-theme inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-xs transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Restock / Penyesuaian</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 space-y-5">
            @php
                $incomingCount = $logs->where('type', 'in')->count();
                $outgoingCount = $logs->where('type', 'out')->count();
            @endphp

            {{-- Ringkasan Metrik --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-slate-200/90 px-5 py-4 shadow-2xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Total Catatan Mutasi</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1 tabular-nums">{{ number_format($logs->total(), 0, ',', '.') }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold">Semua Periode</span>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/90 px-5 py-4 shadow-2xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Mutasi Masuk (Halaman Ini)</p>
                        <p class="text-2xl font-extrabold text-emerald-700 mt-1 tabular-nums">+{{ $incomingCount }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-bold">Stok Bertambah</span>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/90 px-5 py-4 shadow-2xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">Mutasi Keluar (Halaman Ini)</p>
                        <p class="text-2xl font-extrabold text-rose-700 mt-1 tabular-nums">-{{ $outgoingCount }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200/70 text-[11px] font-bold">Stok Berkurang</span>
                </div>
            </div>

            {{-- Kontainer Tabel & Filter Menyatu ala Shopify --}}
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
                {{-- Filter Bar --}}
                <form method="GET" action="{{ route('admin.inventory.logs') }}"
                      class="p-4 border-b border-slate-200/80 bg-slate-50/50 flex flex-col lg:flex-row lg:items-center gap-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 flex-1">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Jenis Mutasi</label>
                            <select name="type" class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800 py-2 px-3">
                                <option value="">Semua Mutasi</option>
                                <option value="in" @selected(request('type') === 'in')>Masuk (+IN)</option>
                                <option value="out" @selected(request('type') === 'out')>Keluar (-OUT)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Produk</label>
                            <select name="product_id" class="restock-input w-full rounded-xl bg-white text-xs sm:text-sm text-slate-800 py-2 px-3">
                                <option value="">Semua Produk</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>
                                        {{ $product->name }} ({{ $product->sku }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 lg:self-end">
                        <button type="submit"
                                class="btn-primary-theme inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                            </svg>
                            <span>Terapkan</span>
                        </button>
                        <a href="{{ route('admin.inventory.logs') }}"
                           class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition">
                            Reset
                        </a>
                    </div>
                </form>

                {{-- Tabel Riwayat --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">Waktu</th>
                                <th class="py-3 px-5">Produk &amp; SKU</th>
                                <th class="py-3 px-5">Alasan / Sumber</th>
                                <th class="py-3 px-5">Supplier</th>
                                <th class="py-3 px-5">Petugas</th>
                                <th class="py-3 px-5 text-right">Perubahan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                            @forelse($logs as $log)
                                @php
                                    $isIncoming = $log->type === 'in';
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-3.5 px-5 text-slate-500 whitespace-nowrap tabular-nums text-xs">
                                        {{ $log->created_at->format('d M Y, H:i') }}
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <p class="font-bold text-slate-900">{{ $log->product->name ?? 'Produk Terhapus' }}</p>
                                        @if($log->product)
                                            <p class="text-[11px] font-mono text-slate-400 mt-0.5">{{ $log->product->sku }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-700 max-w-xs">
                                        <span class="line-clamp-2">{{ $log->notes ?? ($isIncoming ? 'Restock barang masuk' : 'Penyesuaian stok keluar') }}</span>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                        {{ $log->supplier->name ?? '—' }}
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600 whitespace-nowrap">
                                        {{ $log->user->name ?? '—' }}
                                    </td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        @if($isIncoming)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200/80 tabular-nums">
                                                +{{ $log->qty }} masuk
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-rose-50 text-rose-700 border border-rose-200/80 tabular-nums">
                                                -{{ $log->qty }} keluar
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-14 px-6 text-center">
                                        <p class="text-slate-700 font-bold text-sm">Belum ada riwayat pergerakan stok</p>
                                        <p class="text-slate-400 text-xs mt-1">Setiap barang masuk, penjualan kasir, atau penyesuaian stok akan tercatat di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($logs->hasPages())
                    <div class="px-5 py-3.5 border-t border-slate-200/80 bg-slate-50/40 flex items-center justify-between gap-4">
                        <p class="text-xs text-slate-500">
                            Menampilkan <span class="font-bold text-slate-700">{{ $logs->firstItem() }}</span>–<span class="font-bold text-slate-700">{{ $logs->lastItem() }}</span> dari <span class="font-bold text-slate-700">{{ $logs->total() }}</span> catatan
                        </p>
                        <div>
                            {{ $logs->withQueryString()->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>