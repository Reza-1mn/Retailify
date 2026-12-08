<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-extrabold text-slate-900 tracking-tight">Manajemen Akun Kasir</h1>
            <p class="text-xs text-slate-500">Kelola akun akses kasir yang beroperasi di sistem POS</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50/70 pb-12">
        <div class="p-4 sm:p-6 lg:p-8 max-w-6xl mx-auto space-y-6">
            {{-- Header Halaman & Breadcrumb --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-1">
                        <span>Manajemen Toko</span>
                        <span>/</span>
                        <span class="font-semibold text-indigo-600">Manajemen Akun Kasir</span>
                    </nav>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen Akun Kasir</h2>
                </div>

                <a href="{{ route('admin.cashiers.create') }}"
                   class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm shadow-indigo-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Akun Kasir</span>
                </a>
            </div>

            {{-- Notifikasi Sukses --}}
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold flex items-center justify-between shadow-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Panel Ringkasan Akun Kasir --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center gap-2 mb-4">
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full border border-slate-300 text-xs font-bold text-slate-500">i</span>
                    <h3 class="text-sm font-bold text-slate-800">Ringkasan Akses Kasir</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-xl border border-slate-200/80 bg-white p-4 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kasir Terdaftar</p>
                            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $cashiers->count() }}</p>
                            <p class="text-xs text-slate-500 mt-1">Akun aktif untuk operasional kasir POS</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kebijakan Pendaftaran</p>
                        <p class="text-sm font-bold text-slate-900 mt-1.5">Registrasi Publik Dinonaktifkan</p>
                        <p class="text-xs text-slate-500 mt-1">Hanya Admin yang dapat menambah, mengedit, atau mereset password kasir.</p>
                    </div>
                </div>
            </section>

            {{-- Tabel Daftar Kasir --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Daftar Kasir Terdaftar ({{ $cashiers->count() }})</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/80 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5">Nama Kasir</th>
                                <th class="py-3.5 px-5">Email Login</th>
                                <th class="py-3.5 px-5">Role</th>
                                <th class="py-3.5 px-5">Dibuat Pada</th>
                                <th class="py-3.5 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($cashiers as $cashier)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-9 h-9 rounded-full bg-indigo-50 text-indigo-600 font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($cashier->name, 0, 1)) }}
                                            </div>
                                            <span class="font-bold text-slate-900">{{ $cashier->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-600 font-medium">{{ $cashier->email }}</td>
                                    <td class="py-3.5 px-5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 uppercase">
                                            {{ $cashier->role }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-slate-500 text-xs">
                                        {{ $cashier->created_at?->format('d M Y, H:i') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-right">
                                        <div class="inline-flex items-center space-x-2">
                                            <a href="{{ route('admin.cashiers.edit', $cashier) }}"
                                               class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                                                Edit / Reset Password
                                            </a>
                                            <form action="{{ route('admin.cashiers.destroy', $cashier) }}" method="POST"
                                                  onsubmit="return confirm('Hapus akun kasir {{ $cashier->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-50 text-rose-600 hover:bg-rose-100 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                                        Belum ada akun kasir. Klik <strong>Tambah Akun Kasir</strong> untuk membuat akun baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>