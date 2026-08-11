<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <section class="relative overflow-hidden rounded-3xl bg-emerald-950 px-6 py-7 text-white shadow-sm sm:px-8 sm:py-9">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(52,211,153,0.28),_transparent_38%)]"></div>
        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-300">Command Center</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Selamat datang, {{ str(auth()->user()->name)->before(' ') }}</h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-100 sm:text-base">Prioritaskan pekerjaan hari ini, pantau jadwal terdekat, dan ikuti aktivitas terbaru tim Humas.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('contents.create') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-900 shadow-sm transition hover:bg-emerald-50">Buat Konten</a>
                <a href="{{ route('calendar.index') }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-300/50 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Lihat Kalender</a>
            </div>
        </div>
    </section>

    <section class="mt-8" aria-labelledby="overview-heading">
        <div class="mb-4"><h2 id="overview-heading" class="text-base font-semibold text-slate-900">Content overview</h2><p class="mt-1 text-sm text-slate-500">Ringkasan workflow konten yang sedang dikelola.</p></div>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <x-admin.statistic-card label="Total Konten" :value="$statistics['totalContents']" description="Seluruh konten yang tercatat." icon="document" tone="emerald" />
            <x-admin.statistic-card label="Draft" :value="$statistics['draftContents']" description="Konten yang masih dalam tahap awal." icon="document" tone="sky" />
            <x-admin.statistic-card label="Review" :value="$statistics['reviewContents']" description="Menunggu peninjauan atau persetujuan." icon="chart" tone="amber" />
            <x-admin.statistic-card label="Scheduled" :value="$statistics['scheduledContents']" description="Konten dengan jadwal publikasi." icon="chart" tone="teal" />
        </div>
    </section>

    <section class="mt-8" aria-labelledby="quick-actions-heading">
        <div class="mb-4"><h2 id="quick-actions-heading" class="text-base font-semibold text-slate-900">Quick actions</h2><p class="mt-1 text-sm text-slate-500">Akses cepat untuk pekerjaan utama tim Humas.</p></div>
        <div class="grid gap-3 md:grid-cols-3">
            <a href="{{ route('contents.create') }}" class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50/40"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-100"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14" /></svg></span><span class="text-sm font-semibold text-slate-800">Buat Konten</span></a>
            <a href="{{ route('calendar.index') }}" class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50/40"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-100"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18" /></svg></span><span class="text-sm font-semibold text-slate-800">Lihat Kalender</span></a>
            <a href="{{ route('contents.index') }}" class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50/40"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-emerald-100"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l3 3v15H7a2 2 0 0 1 2-2Z" /><path stroke-linecap="round" d="M9 12h6m-6 4h6M14 3v4h4" /></svg></span><span class="text-sm font-semibold text-slate-800">Semua Konten</span></a>
        </div>
    </section>

    <div class="mt-8 grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.15fr)]">
        <x-admin.dashboard.attention-list :review-queue="$reviewQueue" :design-deadlines="$designDeadlines" :overdue-contents="$overdueContents" :unread-notification-count="$unreadNotificationCount" />
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4"><div><h2 class="text-base font-semibold text-slate-900">Jadwal mendatang</h2><p class="mt-1 text-xs text-slate-500">Lima publikasi terjadwal berikutnya.</p></div><a href="{{ route('calendar.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Buka kalender</a></div>
            <x-admin.dashboard.content-table :contents="$upcomingPosts" empty-message="Belum ada publikasi terjadwal mendatang." />
        </section>
    </div>

    <section class="mt-8">
        <div class="mb-4"><h2 class="text-base font-semibold text-slate-900">Aktivitas terbaru</h2><p class="mt-1 text-sm text-slate-500">Aktivitas terbaru dari tim Humas.</p></div>
        <x-admin.activity-log.timeline :activities="$latestActivities" empty-message="Belum ada aktivitas terbaru." />
    </section>
</x-app-layout>
