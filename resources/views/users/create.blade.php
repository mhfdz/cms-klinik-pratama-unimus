<x-app-layout>
    <x-slot name="title">Tambah Pengguna</x-slot>

    <x-admin.page-header
        eyebrow="Administrasi Sistem"
        title="Tambah Pengguna"
        description="Buat akun staf Humas baru agar dapat masuk dan mengelola konten CMS."
    >
        <x-slot name="actions">
            <a href="{{ route('users.index') }}" class="inline-flex rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Kembali</a>
        </x-slot>
    </x-admin.page-header>

    <form method="POST" action="{{ route('users.store') }}" class="mt-6 max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf

        <div class="space-y-6">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Informasi Akun Staf</h2>
                <p class="mt-1 text-sm text-slate-500">Akun yang dibuat otomatis terverifikasi dan langsung dapat digunakan untuk login.</p>
            </div>

            <div>
                <label for="name" class="text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-600">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Contoh: Budi Santoso" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="email" class="text-sm font-semibold text-slate-700">Alamat Email <span class="text-rose-600">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="staf@klinikpratama.unimus.ac.id" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="text-sm font-semibold text-slate-700">Kata Sandi <span class="text-rose-600">*</span></label>
                    <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Minimal 8 karakter" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <label for="password_confirmation" class="text-sm font-semibold text-slate-700">Konfirmasi Kata Sandi <span class="text-rose-600">*</span></label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" placeholder="Ulangi kata sandi" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('users.index') }}" class="inline-flex justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Batal</a>
            <button type="submit" class="inline-flex justify-center rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">Simpan Pengguna</button>
        </div>
    </form>
</x-app-layout>
