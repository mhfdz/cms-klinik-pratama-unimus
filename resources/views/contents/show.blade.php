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
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">PIC</dt><dd class="text-right font-semibold text-slate-800">{{ $content->user->name }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Tenggat desain</dt><dd class="text-right font-semibold text-slate-800">{{ $content->design_deadline?->translatedFormat('d M Y') ?? '—' }}</dd></div>
                    <div class="flex items-start justify-between gap-4"><dt class="text-slate-500">Posting</dt><dd class="text-right font-semibold text-slate-800">{{ $content->posting_date->translatedFormat('d M Y') }}{{ $content->posting_time ? ' · '.substr($content->posting_time, 0, 5).' WIB' : '' }}</dd></div>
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
