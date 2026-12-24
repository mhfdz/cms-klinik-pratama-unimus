<x-app-layout>
    <x-slot name="title">Manajemen Pengguna</x-slot>

    <x-admin.page-header
        eyebrow="Administrasi Sistem"
        title="Manajemen Pengguna"
        description="Kelola akun admin dan staf Humas Klinik Pratama UNIMUS."
    >
        <x-slot name="actions">
            <a href="{{ route('users.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14" /></svg>
                Tambah Pengguna
            </a>
        </x-slot>
    </x-admin.page-header>

    @if (session('success'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z" /></svg>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-[720px] w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-6 py-4">Pengguna</th>
                        <th scope="col" class="px-6 py-4">Peran</th>
                        <th scope="col" class="px-6 py-4">Status</th>
                        <th scope="col" class="px-6 py-4">Terdaftar</th>
                        <th scope="col" class="px-6 py-4 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                                        {{ str($user->name)->substr(0, 1)->upper() }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-800">{{ $user->name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if ($user->isSuperAdmin())
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                        Admin Utama
                                    </span>
                                @elseif ($user->isBackupAdmin())
                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-200">
                                        Admin Backup
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                                        Staf Humas
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($user->email_verified_at !== null)
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Belum Terverifikasi
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $user->created_at?->translatedFormat('d M Y') ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                @php
                                    $actor = auth()->user();
                                    $canDelete = ! $user->isSuperAdmin()
                                        && $user->id !== $actor?->id
                                        && ($actor?->isSuperAdmin() || ! $user->isBackupAdmin());
                                @endphp

                                <div class="flex items-center justify-end gap-3">
                                    @if ($actor?->isSuperAdmin() && ! $user->isSuperAdmin())
                                        <form method="POST" action="{{ route('users.toggle-backup', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            @if ($user->isBackupAdmin())
                                                <button type="submit" class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 transition hover:bg-amber-100">
                                                    Cabut Backup
                                                </button>
                                            @else
                                                <button type="submit" class="rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                                    Jadikan Admin Backup
                                                </button>
                                            @endif
                                        </form>
                                    @endif

                                    @if ($canDelete)
                                        <div x-data="{ confirmDelete: false }" class="inline-flex">
                                            <button type="button" @click="confirmDelete = true" class="text-sm font-semibold text-rose-600 transition hover:text-rose-700">
                                                Hapus
                                            </button>

                                            <div x-show="confirmDelete" x-cloak @keydown.escape.window="confirmDelete = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4 text-left backdrop-blur-sm" role="dialog" aria-modal="true">
                                                <div @click.outside="confirmDelete = false" class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                                                    <h3 class="text-base font-semibold text-slate-900">Hapus akun pengguna?</h3>
                                                    <p class="mt-2 text-sm leading-6 text-slate-600">Akun <span class="font-semibold text-slate-800">{{ $user->name }}</span> ({{ $user->email }}) akan dihapus dan tidak dapat digunakan untuk login lagi.</p>
                                                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                        <button type="button" @click="confirmDelete = false" class="inline-flex justify-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Batal</button>
                                                        <form method="POST" action="{{ route('users.destroy', $user) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">Ya, Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs font-medium text-slate-400">Dilindungi</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-200 px-4 py-4 sm:px-6">
                {{ $users->onEachSide(1)->links() }}
            </div>
        @endif
    </section>
</x-app-layout>
