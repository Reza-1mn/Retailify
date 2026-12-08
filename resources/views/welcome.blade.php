<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Retailify — Solusi Point of Sale &amp; Inventori Modern</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        @view-transition {
            navigation: auto;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="min-h-screen w-full bg-white text-zinc-950 selection:bg-zinc-950 selection:text-white overflow-x-hidden">
    <div id="scrollProgress" class="scroll-progress-bar" aria-hidden="true"></div>
    <x-page-loader />

    <!-- HEADER BERSIH FULL WIDTH -->
    <header class="w-full bg-white border-b border-zinc-100 sticky top-0 z-30">
        <nav class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 h-20 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8 lg:gap-10">
                <a href="/" class="shrink-0">
                    <x-retailify-logo variant="dark" />
                </a>

                <div class="hidden lg:flex items-center gap-7 text-sm font-medium text-zinc-600">
                    <a href="#fitur" class="hover:text-zinc-950 transition">Fitur Utama</a>
                    <a href="#modul" class="hover:text-zinc-950 transition">Modul Sistem</a>
                    <a href="#alur" class="hover:text-zinc-950 transition">Alur Kerja</a>
                    <a href="#peran" class="hover:text-zinc-950 transition">Peran &amp; Akses</a>
                    <a href="#faq" class="hover:text-zinc-950 transition">FAQ</a>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="px-5 py-2.5 rounded-full bg-zinc-950 hover:bg-zinc-800 text-white text-xs sm:text-sm font-bold transition">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="hidden sm:inline-block text-sm font-semibold text-zinc-700 hover:text-zinc-950 px-3 py-2 transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-5 py-2.5 rounded-full bg-zinc-950 hover:bg-zinc-800 text-white text-xs sm:text-sm font-bold transition">
                                Mulai gratis
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>
    </header>

    <!-- HERO SECTION FULL WIDTH -->
    <section class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 pt-12 pb-16 lg:pt-16 lg:pb-20 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        <div class="lg:col-span-6 space-y-5">
            <h1 class="text-4xl sm:text-5xl xl:text-[56px] font-extrabold tracking-tight leading-[1.08] text-zinc-950">
                Kasir dan stok toko lebih rapi dari hari pertama
            </h1>

            <p class="text-zinc-600 text-base sm:text-lg leading-relaxed max-w-2xl">
                Retailify adalah sistem Point of Sale dan manajemen inventori terpadu untuk mempercepat transaksi kasir, memotong stok otomatis, dan memantau operasional toko secara real-time.
            </p>

            <div class="pt-2">
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ auth()->check() ? url('/pos') : (Route::has('register') ? route('register') : route('login')) }}"
                       class="px-6 py-3.5 rounded-full bg-zinc-950 hover:bg-zinc-800 text-white text-sm font-bold transition shrink-0">
                        Mulai uji coba gratis
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-5 py-3.5 rounded-full border border-zinc-300 hover:border-zinc-950 text-zinc-800 hover:text-zinc-950 text-sm font-semibold transition">
                        Masuk ke akun
                    </a>
                </div>
                <p class="text-xs text-zinc-400 mt-3">
                    Akses penuh untuk pendaftaran akun Admin dan pengelolaan kasir terpusat.
                </p>
            </div>
        </div>

        <!-- Pratinjau Antarmuka POS & Ringkasan Transaksi -->
        <div class="lg:col-span-6 w-full">
            <div class="w-full rounded-3xl bg-zinc-100 border border-zinc-200/80 p-5 sm:p-7">
                <div class="w-full rounded-2xl bg-white border border-zinc-200/90 shadow-sm overflow-hidden">
                    <div class="px-4 py-3 border-b border-zinc-100 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-zinc-200"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-zinc-200"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-zinc-200"></span>
                        </div>
                        <span class="font-mono text-[11px] font-semibold text-zinc-500">Retailify POS • Real-Time</span>
                    </div>

                    <div class="p-5 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                        <div class="sm:col-span-7 space-y-3">
                            <div class="rounded-xl bg-zinc-950 text-white p-4 space-y-1">
                                <p class="text-[11px] uppercase tracking-wider text-zinc-400">Ringkasan Penjualan</p>
                                <p class="text-2xl font-extrabold">Rp 2.450.000</p>
                                <p class="text-xs text-zinc-300">38 transaksi • Stok tersinkronisasi</p>
                            </div>
                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                <div class="rounded-xl bg-zinc-50 border border-zinc-200/70 p-3">
                                    <p class="text-zinc-500">Restock Masuk</p>
                                    <p class="text-sm font-extrabold text-zinc-900 mt-0.5">+25 pcs</p>
                                </div>
                                <div class="rounded-xl bg-zinc-50 border border-zinc-200/70 p-3">
                                    <p class="text-zinc-500">Metode Bayar</p>
                                    <p class="text-sm font-extrabold text-zinc-900 mt-0.5">Tunai &amp; QRIS</p>
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-5 rounded-2xl bg-zinc-50 border border-zinc-200/80 p-4 space-y-3 text-xs">
                            <div class="flex items-center justify-between border-b border-zinc-200/70 pb-2">
                                <span class="font-bold text-zinc-900">Keranjang POS</span>
                                <span class="px-2 py-0.5 rounded-md bg-zinc-900 text-white text-[10px] font-bold">3 item</span>
                            </div>
                            <div class="space-y-1.5 text-zinc-600">
                                <div class="flex justify-between"><span>Subtotal</span><span class="font-semibold text-zinc-900">Rp 124.500</span></div>
                                <div class="flex justify-between"><span>Bayar</span><span>Rp 150.000</span></div>
                                <div class="flex justify-between font-extrabold text-zinc-950 pt-1.5 border-t border-zinc-200/70">
                                    <span>Kembalian</span><span>Rp 25.500</span>
                                </div>
                            </div>
                            <a href="{{ auth()->check() ? url('/pos') : route('login') }}"
                               class="block w-full text-center py-2 rounded-full bg-zinc-950 hover:bg-zinc-800 text-white font-bold text-[11px] transition">
                                Buka Kasir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STRIP KEUNGGULAN UTAMA FULL WIDTH -->
    <section class="w-full border-y border-zinc-100 bg-white py-10">
        <div class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            <div data-reveal style="--reveal-delay: 0ms;" class="flex items-start gap-3.5">
                <div class="w-9 h-9 rounded-lg bg-zinc-100 text-zinc-900 font-extrabold text-xs flex items-center justify-center shrink-0">01</div>
                <div>
                    <h2 class="text-sm font-bold text-zinc-950">Potong Stok Otomatis</h2>
                    <p class="text-xs text-zinc-500 mt-0.5 leading-relaxed">Stok berkurang real-time setiap transaksi selesai.</p>
                </div>
            </div>
            <div data-reveal style="--reveal-delay: 80ms;" class="flex items-start gap-3.5">
                <div class="w-9 h-9 rounded-lg bg-zinc-100 text-zinc-900 font-extrabold text-xs flex items-center justify-center shrink-0">02</div>
                <div>
                    <h2 class="text-sm font-bold text-zinc-950">Transaksi ACID Safe</h2>
                    <p class="text-xs text-zinc-500 mt-0.5 leading-relaxed">Penguncian stok mencegah pembelian melebihi sisa barang.</p>
                </div>
            </div>
            <div data-reveal style="--reveal-delay: 160ms;" class="flex items-start gap-3.5">
                <div class="w-9 h-9 rounded-lg bg-zinc-100 text-zinc-900 font-extrabold text-xs flex items-center justify-center shrink-0">03</div>
                <div>
                    <h2 class="text-sm font-bold text-zinc-950">Kontrol Peran Multi-Role</h2>
                    <p class="text-xs text-zinc-500 mt-0.5 leading-relaxed">Pemisahan akses Admin dan Kasir yang jelas dan terkelola.</p>
                </div>
            </div>
            <div data-reveal style="--reveal-delay: 240ms;" class="flex items-start gap-3.5">
                <div class="w-9 h-9 rounded-lg bg-zinc-100 text-zinc-900 font-extrabold text-xs flex items-center justify-center shrink-0">04</div>
                <div>
                    <h2 class="text-sm font-bold text-zinc-950">Audit Log Lengkap</h2>
                    <p class="text-xs text-zinc-500 mt-0.5 leading-relaxed">Riwayat barang masuk, keluar, dan invoice tersimpan rapi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: FITUR UTAMA FULL WIDTH -->
    <section id="fitur" class="w-full py-16 sm:py-20 bg-white scroll-mt-16">
        <div class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 space-y-10">
            <div data-reveal class="max-w-3xl space-y-2">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-zinc-950">
                    Semua kebutuhan kasir dan stok dalam satu sistem
                </h2>
                <p class="text-sm sm:text-base text-zinc-600">
                    Dirancang agar kasir bekerja cepat saat antrean dan admin mudah mengontrol persediaan barang.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <div data-reveal="scale" style="--reveal-delay: 0ms;" class="rounded-2xl bg-zinc-50 border border-zinc-200/80 p-7 space-y-3">
                    <span class="inline-block text-xs font-extrabold text-zinc-950 bg-white border border-zinc-200 px-2.5 py-1 rounded-md">Kasir POS</span>
                    <h3 class="text-lg font-extrabold text-zinc-950">Checkout Cepat &amp; Akurat</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed">
                        Cari produk lewat nama atau SKU, pilih metode Tunai maupun QRIS, hitung kembalian otomatis, dan cetak struk.
                    </p>
                </div>

                <div data-reveal="scale" style="--reveal-delay: 90ms;" class="rounded-2xl bg-zinc-50 border border-zinc-200/80 p-7 space-y-3">
                    <span class="inline-block text-xs font-extrabold text-zinc-950 bg-white border border-zinc-200 px-2.5 py-1 rounded-md">Inventori</span>
                    <h3 class="text-lg font-extrabold text-zinc-950">Sinkronisasi Stok Otomatis</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed">
                        Setiap penjualan otomatis mengurangi stok dan mencatat mutasi keluar-masuk barang beserta operatornya.
                    </p>
                </div>

                <div data-reveal="scale" style="--reveal-delay: 180ms;" class="rounded-2xl bg-zinc-50 border border-zinc-200/80 p-7 space-y-3">
                    <span class="inline-block text-xs font-extrabold text-zinc-950 bg-white border border-zinc-200 px-2.5 py-1 rounded-md">Akses &amp; Peran</span>
                    <h3 class="text-lg font-extrabold text-zinc-950">Manajemen Admin &amp; Kasir</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed">
                        Admin mengelola master produk, supplier, restock, dan akun kasir, sementara kasir fokus pada transaksi harian.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: EKSPLORASI MODUL FULL WIDTH -->
    <section id="modul" class="w-full py-16 sm:py-20 bg-zinc-950 text-white scroll-mt-16"
             x-data="{ activeTab: 'pos' }">
        <div class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 space-y-10">
            <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl space-y-2">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                        Penjualan yang lebih tertata dimulai di sini
                    </h2>
                    <p class="text-sm sm:text-base text-zinc-400">
                        Jelajahi modul utama Retailify untuk kasir, pencatatan stok, dan pengaturan hak akses.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="activeTab = 'pos'"
                            :class="activeTab === 'pos' ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-300 border border-zinc-800 hover:border-zinc-600'"
                            class="px-4 py-2 rounded-full text-xs font-bold transition">
                        Kasir (POS)
                    </button>
                    <button type="button" @click="activeTab = 'stok'"
                            :class="activeTab === 'stok' ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-300 border border-zinc-800 hover:border-zinc-600'"
                            class="px-4 py-2 rounded-full text-xs font-bold transition">
                        Inventori &amp; Restock
                    </button>
                    <button type="button" @click="activeTab = 'akses'"
                            :class="activeTab === 'akses' ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-300 border border-zinc-800 hover:border-zinc-600'"
                            class="px-4 py-2 rounded-full text-xs font-bold transition">
                        Role &amp; Keamanan
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <div data-reveal="scale" style="--reveal-delay: 0ms;"
                     @click="activeTab = 'pos'"
                     :class="activeTab === 'pos' ? 'border-white/40 bg-zinc-900' : 'border-zinc-800 bg-zinc-900/60 hover:border-zinc-700'"
                     class="rounded-2xl border p-6 flex flex-col justify-between space-y-6 cursor-pointer transition">
                    <div class="rounded-xl bg-white text-zinc-950 p-4 space-y-2 text-xs">
                        <div class="flex justify-between font-bold"><span>Total Belanja</span><span>Rp 27.000</span></div>
                        <div class="flex justify-between text-zinc-500"><span>Pembayaran</span><span>Rp 50.000</span></div>
                        <div class="flex justify-between font-extrabold pt-1.5 border-t border-zinc-200"><span>Kembalian</span><span>Rp 23.000</span></div>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-extrabold text-white">Validasi stok saat checkout</h3>
                        <p class="text-xs sm:text-sm text-zinc-400 leading-relaxed">
                            Penguncian transaksi database memastikan jumlah pembelian tidak pernah melampaui stok tersedia.
                        </p>
                    </div>
                </div>

                <div data-reveal="scale" style="--reveal-delay: 90ms;"
                     @click="activeTab = 'stok'"
                     :class="activeTab === 'stok' ? 'border-white/40 bg-zinc-900' : 'border-zinc-800 bg-zinc-900/60 hover:border-zinc-700'"
                     class="rounded-2xl border p-6 flex flex-col justify-between space-y-6 cursor-pointer transition">
                    <div class="rounded-xl bg-zinc-950 border border-zinc-800 p-4 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-zinc-400">Penjualan POS</span>
                            <span class="font-bold text-white">-2 pcs</span>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-zinc-800">
                            <span class="text-zinc-400">Restock Supplier</span>
                            <span class="font-bold text-white">+30 pcs</span>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-extrabold text-white">Log barang masuk &amp; keluar</h3>
                        <p class="text-xs sm:text-sm text-zinc-400 leading-relaxed">
                            Setiap restock pemasok maupun transaksi POS tercatat otomatis lengkap dengan waktu dan operator.
                        </p>
                    </div>
                </div>

                <div data-reveal="scale" style="--reveal-delay: 180ms;"
                     @click="activeTab = 'akses'"
                     :class="activeTab === 'akses' ? 'border-white/40 bg-zinc-900' : 'border-zinc-800 bg-zinc-900/60 hover:border-zinc-700'"
                     class="rounded-2xl border p-6 flex flex-col justify-between space-y-6 cursor-pointer transition">
                    <div class="rounded-xl bg-zinc-950 border border-zinc-800 p-4 flex flex-col items-center justify-center text-center py-5">
                        <span class="text-2xl font-extrabold text-white">2 Peran</span>
                        <span class="text-xs text-zinc-400 mt-1">Admin (Penuh) &amp; Kasir (POS)</span>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-lg font-extrabold text-white">Pemisahan hak akses aman</h3>
                        <p class="text-xs sm:text-sm text-zinc-400 leading-relaxed">
                            Middleware membatasi master data, restock, dan akun kasir pada Admin agar operasional tetap terkendali.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: ALUR KERJA 3 LANGKAH FULL WIDTH -->
    <section id="alur" class="w-full py-16 sm:py-20 bg-white scroll-mt-16">
        <div class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 space-y-10">
            <div data-reveal class="max-w-3xl space-y-2">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-zinc-950">
                    Mulai operasional dalam 3 langkah
                </h2>
                <p class="text-sm sm:text-base text-zinc-600">
                    Alur kerja sederhana dari input katalog produk hingga pemantauan transaksi harian.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <div data-reveal style="--reveal-delay: 0ms;" class="rounded-2xl border border-zinc-200/90 p-6 space-y-2.5">
                    <span class="text-xs font-extrabold text-zinc-400">LANGKAH 1</span>
                    <h3 class="text-base font-extrabold text-zinc-950">Kelola Master Produk &amp; Kasir</h3>
                    <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                        Admin menambahkan kategori, SKU, harga modal &amp; jual, batas stok minimum, serta akun kasir.
                    </p>
                </div>

                <div data-reveal style="--reveal-delay: 90ms;" class="rounded-2xl border border-zinc-200/90 p-6 space-y-2.5">
                    <span class="text-xs font-extrabold text-zinc-400">LANGKAH 2</span>
                    <h3 class="text-base font-extrabold text-zinc-950">Proses Transaksi di POS</h3>
                    <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                        Kasir memilih item belanja pelanggan, memilih metode bayar, dan mencetak struk secara instan.
                    </p>
                </div>

                <div data-reveal style="--reveal-delay: 180ms;" class="rounded-2xl border border-zinc-200/90 p-6 space-y-2.5">
                    <span class="text-xs font-extrabold text-zinc-400">LANGKAH 3</span>
                    <h3 class="text-base font-extrabold text-zinc-950">Pantau Stok &amp; Laporan</h3>
                    <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                        Stok berkurang otomatis, notifikasi stok minimum terpantau, dan rekap penjualan tampil di dashboard.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4B: BLOK METRIK & PERBANDINGAN FULL WIDTH -->
    <section id="peran" class="w-full py-16 sm:py-20 bg-white border-t border-zinc-100 scroll-mt-16">
        <div class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 space-y-10">
            <div data-reveal class="max-w-3xl space-y-2">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-zinc-950">
                    Lebih tertata dibanding catatan manual
                </h2>
                <p class="text-sm sm:text-base text-zinc-600">
                    Mengurangi selisih stok akibat pencatatan terpisah serta menjaga batas hak akses pengguna.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div data-reveal style="--reveal-delay: 0ms;" class="rounded-2xl bg-zinc-100 p-7 sm:p-8 space-y-2">
                    <p class="text-2xl sm:text-3xl font-extrabold text-zinc-950">Otomatis &amp; Real-Time</p>
                    <p class="text-sm text-zinc-600 leading-relaxed">
                        Setiap checkout langsung memotong stok produk dan mencatat mutasi tanpa rekap ulang manual.
                    </p>
                </div>

                <div data-reveal style="--reveal-delay: 90ms;" class="rounded-2xl bg-zinc-100 p-7 sm:p-8 space-y-2">
                    <p class="text-2xl sm:text-3xl font-extrabold text-zinc-950">Admin &amp; Kasir Terpisah</p>
                    <p class="text-sm text-zinc-600 leading-relaxed">
                        Pendaftaran akun penuh diperuntukkan bagi Admin, sedangkan akun Kasir dibuat oleh Admin untuk transaksi POS.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <div data-reveal style="--reveal-delay: 0ms;" class="rounded-2xl border border-zinc-200 p-6 space-y-2.5">
                    <h3 class="text-base font-extrabold text-zinc-950">Tanpa Retailify (Manual)</h3>
                    <ul class="space-y-1.5 text-xs sm:text-sm text-zinc-600">
                        <li>• Hitung total dan kembalian berisiko keliru saat antrean padat.</li>
                        <li>• Selisih stok baru disadari saat barang habis di rak.</li>
                        <li>• Riwayat restock dan penjualan sulit dicocokkan kembali.</li>
                    </ul>
                </div>

                <div data-reveal style="--reveal-delay: 90ms;" class="rounded-2xl border border-zinc-950 p-6 space-y-2.5">
                    <h3 class="text-base font-extrabold text-zinc-950">Dengan Retailify</h3>
                    <ul class="space-y-1.5 text-xs sm:text-sm text-zinc-700">
                        <li>• Kalkulasi otomatis, input nominal rapi, dan struk siap cetak.</li>
                        <li>• Stok tersinkronisasi otomatis dengan log keluar-masuk barang.</li>
                        <li>• Setiap invoice dan aktivitas tercatat jelas per transaksi.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4C: FAQ FULL WIDTH -->
    <section id="faq" class="w-full py-16 sm:py-20 bg-white border-t border-zinc-100 scroll-mt-16"
             x-data="{ openFaq: 1 }">
        <div class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 space-y-8">
            <h2 data-reveal class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-950">
                Pertanyaan yang sering diajukan
            </h2>

            <div data-reveal="fade" class="rounded-2xl border border-zinc-200 divide-y divide-zinc-200 overflow-hidden">
                <div>
                    <button type="button" @click="openFaq = openFaq === 1 ? null : 1"
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 text-sm font-bold text-zinc-950">
                        <span>Bagaimana alur pendaftaran akun Admin dan Kasir?</span>
                        <span class="text-zinc-500 text-lg" x-text="openFaq === 1 ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === 1" class="px-6 pb-4 text-xs sm:text-sm text-zinc-600 leading-relaxed">
                        Pendaftaran akun penuh diperuntukkan bagi Admin, sedangkan akun Kasir dibuat dan dikelola langsung oleh Admin agar kontrol akses toko tetap terjaga.
                    </div>
                </div>

                <div>
                    <button type="button" @click="openFaq = openFaq === 2 ? null : 2"
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 text-sm font-bold text-zinc-950">
                        <span>Apakah stok produk langsung berkurang setelah kasir checkout?</span>
                        <span class="text-zinc-500 text-lg" x-text="openFaq === 2 ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === 2" style="display: none;" class="px-6 pb-4 text-xs sm:text-sm text-zinc-600 leading-relaxed">
                        Ya. Setiap transaksi yang berhasil diproses memotong stok produk secara otomatis dan mencatat mutasinya ke log inventori.
                    </div>
                </div>

                <div>
                    <button type="button" @click="openFaq = openFaq === 3 ? null : 3"
                            class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 text-sm font-bold text-zinc-950">
                        <span>Metode pembayaran apa saja yang tersedia di kasir POS?</span>
                        <span class="text-zinc-500 text-lg" x-text="openFaq === 3 ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === 3" style="display: none;" class="px-6 pb-4 text-xs sm:text-sm text-zinc-600 leading-relaxed">
                        Kasir mendukung pembayaran Tunai (dengan hitung kembalian otomatis) dan QRIS, lengkap dengan tampilan struk transaksi yang bisa dicetak.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CLOSING CTA FULL WIDTH -->
    <section class="w-full py-16 bg-zinc-100 border-t border-zinc-200/80">
        <div data-reveal class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1.5">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-950">
                    Siap mencoba Retailify untuk operasional toko Anda?
                </h2>
                <p class="text-sm text-zinc-600">
                    Masuk ke sistem untuk mengelola produk, memantau stok, dan menjalankan transaksi kasir.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('login') }}"
                   class="px-6 py-3 rounded-full bg-zinc-950 hover:bg-zinc-800 text-white text-xs sm:text-sm font-bold transition">
                    Masuk ke Aplikasi
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="px-6 py-3 rounded-full bg-white hover:bg-zinc-50 border border-zinc-300 text-zinc-900 text-xs sm:text-sm font-bold transition">
                        Daftar Akun Admin
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- FOOTER BERSIH FULL WIDTH -->
    <footer class="w-full bg-white border-t border-zinc-200 pt-14 pb-10">
        <div data-reveal="fade" class="w-full px-6 sm:px-10 lg:px-16 2xl:px-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 pb-10 border-b border-zinc-200">
                <div class="lg:col-span-4 space-y-3">
                    <x-retailify-logo variant="dark" />
                    <p class="text-xs text-zinc-500 leading-relaxed max-w-sm">
                        Sistem Point of Sale &amp; Manajemen Inventori terintegrasi untuk transaksi ritel yang cepat dan akurat.
                    </p>
                </div>

                <div class="lg:col-span-4 space-y-2.5 text-xs">
                    <p class="font-bold text-zinc-950">Navigasi</p>
                    <ul class="space-y-2 text-zinc-600">
                        <li><a href="#fitur" class="hover:text-zinc-950 transition">Fitur Utama</a></li>
                        <li><a href="#modul" class="hover:text-zinc-950 transition">Modul Sistem</a></li>
                        <li><a href="#alur" class="hover:text-zinc-950 transition">Alur Kerja</a></li>
                        <li><a href="#peran" class="hover:text-zinc-950 transition">Peran &amp; Akses</a></li>
                        <li><a href="#faq" class="hover:text-zinc-950 transition">FAQ</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4 space-y-2.5 text-xs">
                    <p class="font-bold text-zinc-950">Akses Sistem</p>
                    <ul class="space-y-2 text-zinc-600">
                        <li><a href="{{ route('login') }}" class="hover:text-zinc-950 transition">Masuk Kasir / Admin</a></li>
                        @if (Route::has('register'))
                            <li><a href="{{ route('register') }}" class="hover:text-zinc-950 transition">Registrasi Akun Admin</a></li>
                        @endif
                        <li><a href="{{ url('/pos') }}" class="hover:text-zinc-950 transition">Halaman Kasir POS</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-zinc-400 gap-3">
                <p>&copy; 2026 <strong>Retailify</strong>. Hak Cipta Dilindungi.</p>
                <p>Proyek Rekayasa Perangkat Lunak &mdash; Smart POS &amp; Inventory System</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const progressEl = document.getElementById('scrollProgress');
            const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));

            function updateScrollProgress() {
                if (!progressEl || prefersReduced) return;
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                const pct = docHeight > 0 ? Math.min(100, Math.max(0, (window.scrollY / docHeight) * 100)) : 0;
                progressEl.style.width = pct + '%';
            }

            window.addEventListener('scroll', updateScrollProgress, { passive: true });
            window.addEventListener('resize', updateScrollProgress, { passive: true });
            updateScrollProgress();

            if (prefersReduced || !('IntersectionObserver' in window)) {
                revealEls.forEach((el) => el.classList.add('is-revealed'));
                return;
            }

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                {
                    root: null,
                    rootMargin: '0px 0px -8% 0px',
                    threshold: 0.1
                }
            );

            revealEls.forEach((el) => observer.observe(el));

            window.addEventListener('scroll', () => {
                const viewBottom = window.scrollY + window.innerHeight;
                revealEls.forEach((el) => {
                    if (!el.classList.contains('is-revealed') && el.offsetTop < viewBottom) {
                        el.classList.add('is-revealed');
                        observer.unobserve(el);
                    }
                });
            }, { passive: true });
        })();
    </script>
</body>
</html>