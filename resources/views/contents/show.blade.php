<x-app-layout>
    <x-slot name="title">{{ $content->title }}</x-slot>

    <x-admin.page-header
        eyebrow="Content Management"
        :title="$content->title"
        description="Detail materi komunikasi dan status produksinya."
    >
        <x-slot name="actions">
            <a href="{{ route('contents.index') }}" class="inline-flex rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Daftar konten</a>
            <a href="{{ route('contents.edit', $content) }}" class="inline-flex rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">Ubah konten</a>
            <div x-data="{ confirmDelete: false }" class="inline-flex">
                <button type="button" @click="confirmDelete = true" class="inline-flex rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">Hapus Konten</button>

                <div x-show="confirmDelete" x-cloak @keydown.escape.window="confirmDelete = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="delete-content-title">
                    <div @click.outside="confirmDelete = false" class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                        <h3 id="delete-content-title" class="text-base font-semibold text-slate-900">Hapus konten ini?</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Konten <span class="font-semibold text-slate-800">"{{ $content->title }}"</span> akan dihapus permanen beserta thumbnail-nya. Tindakan ini tidak dapat dibatalkan.</p>
                        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <button type="button" @click="confirmDelete = false" class="inline-flex justify-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Batal</button>
                            <form method="POST" action="{{ route('contents.destroy', $content) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex w-full justify-center rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">Ya, Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </x-slot>
    </x-admin.page-header>

    @if (session('success'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @if ($content->thumbnail)
                <img src="{{ Storage::disk('public')->url($content->thumbnail) }}" alt="Thumbnail {{ $content->title }}" class="max-h-[32rem] w-full bg-slate-50 object-contain" />
            @else
                <div class="flex h-64 items-center justify-center bg-slate-50 text-sm text-slate-500">Thumbnail belum ditambahkan.</div>
            @endif

            <div class="p-5 sm:p-7">
                <h2 class="text-base font-semibold text-slate-900">Deskripsi</h2>
                <div class="mt-3 text-sm leading-7 text-slate-600">{{ $content->description ?: 'Belum ada deskripsi.' }}</div>

                <x-admin.content.workflow-timeline :status="$content->status" class="mt-8" />

                <div class="mt-8 border-t border-slate-200 pt-6">
                    <h2 class="text-base font-semibold text-slate-900">Catatan internal</h2>
                    <div class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">{{ $content->notes ?: 'Belum ada catatan.' }}</div>
                </div>
            </div>
        </section>

        <aside class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Status konten</h2>
                <dl class="mt-5 space-y-5">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Workflow</dt>
                        <dd class="mt-2"><x-admin.content.status-badge :status="$content->status" /></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Desain</dt>
                        <dd class="mt-2"><x-admin.content.status-badge :status="$content->design_status" type="design" /></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Upload</dt>
                        <dd class="mt-2"><x-admin.content.status-badge :status="$content->upload_status" type="upload" /></dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Informasi publikasi</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Platform</dt><dd class="text-right font-semibold text-slate-800">{{ $content->platform }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Jenis</dt><dd class="text-right font-semibold text-slate-800">{{ $content->content_type }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">PIC</dt><dd class="text-right font-semibold text-slate-800">{{ $content->user?->name ?? 'User tidak ditemukan' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Tenggat desain</dt><dd class="text-right font-semibold text-slate-800">{{ $content->design_deadline?->translatedFormat('d M Y') ?? '—' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Posting</dt><dd class="text-right font-semibold text-slate-800">{{ $content->posting_date->translatedFormat('d M Y') }}{{ $content->posting_time ? ' · '.substr($content->posting_time, 0, 5).' WIB' : '' }}</dd></div>
                    @if ($content->post_url)
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Link publikasi</dt>
                            <dd class="min-w-0 text-right font-semibold">
                                <a href="{{ $content->post_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 break-all text-emerald-700 underline decoration-emerald-300 underline-offset-2 hover:text-emerald-800">
                                    Buka tautan
                                </a>
                            </dd>
                        </div>
                    @endif
                </dl>
            </section>
        </aside>
    </div>

    <section class="mt-6">
        <div class="mb-4">
            <h2 class="text-base font-semibold text-slate-900">Activity History</h2>
            <p class="mt-1 text-sm text-slate-500">Riwayat perubahan konten, terbaru terlebih dahulu.</p>
        </div>
        <x-admin.activity-log.timeline :activities="$activityLogs" empty-message="Belum ada aktivitas untuk konten ini." />
    </section>
</x-app-layout>
