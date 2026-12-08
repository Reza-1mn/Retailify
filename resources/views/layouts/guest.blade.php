<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Retailify') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/themes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    <style>
        @view-transition {
            navigation: auto;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        @keyframes formEnter {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-form-enter {
            animation: formEnter 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-white text-zinc-950 antialiased">
    <x-page-loader />
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2 bg-white">

        <!-- SISI KIRI: Logo Retailify & Form Autentikasi -->
        <div class="bg-white flex flex-col justify-between px-6 py-6 sm:px-10 lg:px-14 xl:px-16">
            <!-- Header Logo -->
            <div class="flex items-center justify-between">
                <a href="/" class="inline-flex items-center">
                    <x-retailify-logo variant="dark" />
                </a>
                <a href="/" class="text-xs font-semibold text-zinc-500 hover:text-zinc-950 transition lg:hidden">
                    Beranda
                </a>
            </div>

            <!-- Wadah Form Utama -->
            <div class="w-full max-w-md mx-auto my-8 animate-form-enter">
                {{ $slot }}
            </div>

            <!-- Footer Kiri -->
            <div class="flex items-center justify-between text-xs text-zinc-400 border-t border-zinc-100 pt-4">
                <span>&copy; 2026 Retailify POS</span>
                <a href="/" class="hover:text-zinc-950 font-medium transition">&larr; Kembali ke Beranda</a>
            </div>
        </div>

        <!-- SISI KANAN: Blok Editorial Bersih & Ringkas -->
        <div class="hidden lg:flex bg-zinc-100 border-l border-zinc-200/80 text-zinc-950 px-12 xl:px-16 py-12 flex-col justify-between"
             style="view-transition-name: auth-brand-panel;">
            <div class="flex items-center justify-between text-xs font-medium text-zinc-500">
                <span>Point of Sale &amp; Inventori</span>
                <span>Multi-Toko &bull; Multi-Peran</span>
            </div>

            <div class="max-w-lg w-full space-y-6">
                <h2 class="text-3xl xl:text-4xl font-extrabold leading-[1.12] tracking-tight text-zinc-950">
                    Kelola transaksi kasir dan stok toko dalam satu ruang kerja.
                </h2>

                <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                    Masuk untuk menjalankan kasir harian, memperbarui stok barang, dan memantau riwayat transaksi secara langsung.
                </p>

                <div class="space-y-3 pt-2 border-t border-zinc-200/90 text-xs sm:text-sm text-zinc-700">
                    <div class="flex items-center justify-between py-1.5 border-b border-zinc-200/70">
                        <span class="font-semibold text-zinc-900">Kasir POS</span>
                        <span class="text-zinc-500">Tunai, QRIS &amp; cetak struk</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-zinc-200/70">
                        <span class="font-semibold text-zinc-900">Stok &amp; Log</span>
                        <span class="text-zinc-500">Potong otomatis saat checkout</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="font-semibold text-zinc-900">Hak Akses</span>
                        <span class="text-zinc-500">Admin penuh &amp; kasir operasional</span>
                    </div>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <a href="/"
                       class="px-5 py-2.5 rounded-full bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-bold transition">
                        Lihat Ringkasan Fitur
                    </a>
                </div>
            </div>

            <div class="text-xs text-zinc-500">
                Struktur terpisah untuk akun Admin dan akun Kasir toko.
            </div>
        </div>

    </div>
</body>
</html>