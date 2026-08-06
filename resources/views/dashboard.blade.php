<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <x-admin.page-header
        eyebrow="Ikhtisar"
        title="Selamat datang, {{ str(auth()->user()->name)->before(' ') }}"
        description="Pantau jadwal publikasi dan progres komunikasi Klinik Pratama UNIMUS."
    />

    <section class="mt-8" aria-labelledby="quick-actions-heading">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 id="quick-actions-heading" class="text-base font-semibold text-slate-900">Quick Actions</h2>
                <p class="mt-1 text-sm text-slate-500">Akses cepat untuk pekerjaan Humas.</p>
            </div>
        </div>
        <div class="grid gap-3 sm:grid-cols-3">
            <a href="{{ route('contents.create') }}" class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50/40">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-100"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14" /></svg></span>
                <span class="text-sm font-semibold text-slate-800">New Content</span>
            </a>
            <button type="button" disabled aria-disabled="true" title="Rute kalender belum tersedia" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-left opacity-70">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-500"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18" /></svg></span>
                <span><span class="block text-sm font-semibold text-slate-600">Content Calendar</span><span class="mt-0.5 block text-xs text-slate-400">Segera tersedia</span></span>
            </button>
            <a href="{{ route('contents.index') }}" class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50/40">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-100"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l3 3v15H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" /><path stroke-linecap="round" d="M9 12h6m-6 4h6M14 3v4h4" /></svg></span>
                <span class="text-sm font-semibold text-slate-800">View All Contents</span>
            </a>
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Statistik konten">
        <x-admin.statistic-card label="Total Contents" :value="$statistics['totalContents']" description="Seluruh konten yang tercatat di CMS." icon="document" tone="emerald" />
        <x-admin.statistic-card label="Published Contents" :value="$statistics['publishedContents']" description="Konten dengan workflow Published." icon="chart" tone="teal" />
        <x-admin.statistic-card label="Contents in Revision" :value="$statistics['contentsInRevision']" description="Konten yang membutuhkan penyesuaian." icon="chart" tone="amber" />
        <x-admin.statistic-card label="Ready Upload" :value="$statistics['readyUploadContents']" description="Konten yang siap dipublikasikan." icon="document" tone="sky" />
        <x-admin.statistic-card label="Today's Scheduled Posts" :value="$statistics['todaysScheduledPosts']" description="Posting terjadwal untuk hari ini." icon="chart" tone="emerald" />
        <x-admin.statistic-card label="This Month's Contents" :value="$statistics['thisMonthsContents']" description="Konten dengan jadwal posting bulan ini." icon="document" tone="teal" />
    </section>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div><h2 class="text-base font-semibold text-slate-900">Recent Contents</h2><p class="mt-1 text-xs text-slate-500">Diurutkan berdasarkan jadwal posting terbaru.</p></div>
                <a href="{{ route('contents.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Lihat semua</a>
            </div>
            <x-admin.dashboard.content-table :contents="$recentContents" empty-message="Belum ada konten yang dapat ditampilkan." />
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div><h2 class="text-base font-semibold text-slate-900">Upcoming Posts</h2><p class="mt-1 text-xs text-slate-500">Lima publikasi terjadwal berikutnya.</p></div>
                <a href="{{ route('contents.index', ['status' => $scheduledWorkflow]) }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Lihat konten</a>
            </div>
            <x-admin.dashboard.content-table :contents="$upcomingPosts" empty-message="Belum ada publikasi terjadwal mendatang." />
        </section>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[minmax(0,1.5fr)_minmax(18rem,0.75fr)]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4"><h2 class="text-base font-semibold text-slate-900">Today's Reminder</h2><p class="mt-1 text-xs text-slate-500">Tenggat desain atau jadwal posting hari ini.</p></div>
            @if ($todaysReminders->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada pengingat untuk hari ini.</div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($todaysReminders as $content)
                        <li class="flex items-center justify-between gap-4 px-5 py-4">
                            <div class="min-w-0">
                                <a href="{{ route('contents.show', $content) }}" class="block truncate font-semibold text-slate-800 hover:text-emerald-700">{{ $content->title }}</a>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @if ($content->has_posting_today)<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Posting hari ini</span>@endif
                                    @if ($content->has_design_deadline_today)<span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800">Tenggat desain hari ini</span>@endif
                                </div>
                            </div>
                            <x-admin.content.status-badge :status="$content->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Dashboard Performance</h2>
            <p class="mt-1 text-xs text-slate-500">Ringkasan distribusi konten saat ini.</p>
            <dl class="mt-6 space-y-5">
                <div class="rounded-xl bg-emerald-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Most used platform</dt>
                    <dd class="mt-2 flex items-end justify-between gap-3"><span class="text-lg font-bold text-emerald-950">{{ $mostUsedPlatform?->platform ?? '—' }}</span><span class="text-sm font-semibold text-emerald-700">{{ $mostUsedPlatform?->total ?? 0 }} konten</span></dd>
                </div>
                <div class="rounded-xl bg-sky-50 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-sky-700">Most common content type</dt>
                    <dd class="mt-2 flex items-end justify-between gap-3"><span class="text-lg font-bold text-sky-950">{{ $mostCommonContentType?->content_type ?? '—' }}</span><span class="text-sm font-semibold text-sky-700">{{ $mostCommonContentType?->total ?? 0 }} konten</span></dd>
                </div>
            </dl>
        </section>
    </div>

    <section class="mt-8">
        <div class="mb-4">
            <h2 class="text-base font-semibold text-slate-900">Latest Activities</h2>
            <p class="mt-1 text-sm text-slate-500">Aktivitas terbaru dari tim Humas.</p>
        </div>
        <x-admin.activity-log.timeline :activities="$latestActivities" empty-message="Belum ada aktivitas terbaru." />
    </section>
</x-app-layout>
