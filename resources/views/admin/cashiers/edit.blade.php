<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-extrabold text-slate-900 tracking-tight">Edit Akun Kasir</h1>
            <p class="text-xs text-slate-500">Perbarui profil atau reset password untuk {{ $cashier->name }}</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50/70 pb-12">
        <div class="p-4 sm:p-6 lg:p-8 max-w-2xl mx-auto space-y-6">
            {{-- Header Halaman & Breadcrumb --}}
            <div>
                <nav class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-1">
                    <span>Manajemen Toko</span>
                    <span>/</span>
                    <a href="{{ route('admin.cashiers.index') }}" class="hover:text-slate-600 transition">Manajemen Akun Kasir</a>
                    <span>/</span>
                    <span class="font-semibold text-indigo-600">Edit Akun Kasir</span>
                </nav>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Akun Kasir</h2>
                <p class="text-xs text-slate-500 mt-1">Perbarui profil atau reset password untuk {{ $cashier->name }}</p>
            </div>

            {{-- Form Edit Kasir --}}
            <form action="{{ route('admin.cashiers.update', $cashier) }}" method="POST"
                  class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-2">Nama Lengkap Kasir</label>
                    <input type="text" name="name" value="{{ old('name', $cashier->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-2">Email Login</label>
                    <input type="email" name="email" value="{{ old('email', $cashier->email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600">
                    Kosongkan kolom password di bawah ini jika tidak ingin mengganti password kasir.
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-2">Password Baru (Opsional)</label>
                        <input type="password" name="password" placeholder="Minimal 8 karakter"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.cashiers.index') }}"
                       class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-bold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm shadow-indigo-200 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>