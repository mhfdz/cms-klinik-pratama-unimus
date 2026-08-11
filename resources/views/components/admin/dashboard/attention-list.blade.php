@props([
    'reviewQueue',
    'designDeadlines',
    'overdueContents',
    'unreadNotificationCount' => 0,
])

<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm']) }}>
    <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-semibold text-slate-900">Perlu perhatian</h2>
            <p class="mt-1 text-xs text-slate-500">Prioritas workflow dan tenggat kerja tim Humas.</p>
        </div>
        <a href="{{ route('notifications.index') }}" class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
            {{ $unreadNotificationCount }} notifikasi belum dibaca
        </a>
    </div>

    @if ($reviewQueue->isEmpty() && $designDeadlines->isEmpty() && $overdueContents->isEmpty())
        <div class="px-5 py-12 text-center">
            <p class="text-sm font-semibold text-slate-700">Semua terkendali.</p>
            <p class="mt-1 text-sm text-slate-500">Tidak ada konten yang membutuhkan perhatian saat ini.</p>
        </div>
    @else
        <div class="divide-y divide-slate-100">
            @if ($reviewQueue->isNotEmpty())
                <div class="px-5 py-4"><p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Menunggu review</p><ul class="mt-3 space-y-3">@foreach ($reviewQueue as $content)<li class="flex items-center justify-between gap-4"><a href="{{ route('contents.show', $content) }}" class="min-w-0 truncate text-sm font-semibold text-slate-800 transition hover:text-emerald-700">{{ $content->title }}</a><x-admin.content.status-badge :status="$content->status" /></li>@endforeach</ul></div>
            @endif
            @if ($designDeadlines->isNotEmpty())
                <div class="px-5 py-4"><p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Deadline desain hari ini</p><ul class="mt-3 space-y-3">@foreach ($designDeadlines as $content)<li class="flex items-center justify-between gap-4"><a href="{{ route('contents.show', $content) }}" class="min-w-0 truncate text-sm font-semibold text-slate-800 transition hover:text-emerald-700">{{ $content->title }}</a><x-admin.content.status-badge :status="$content->status" /></li>@endforeach</ul></div>
            @endif
            @if ($overdueContents->isNotEmpty())
                <div class="px-5 py-4"><p class="text-xs font-semibold uppercase tracking-wide text-rose-700">Melewati jadwal posting</p><ul class="mt-3 space-y-3">@foreach ($overdueContents as $content)<li class="flex items-center justify-between gap-4"><a href="{{ route('contents.show', $content) }}" class="min-w-0 truncate text-sm font-semibold text-slate-800 transition hover:text-emerald-700">{{ $content->title }}</a><span class="shrink-0 text-xs font-medium text-rose-700">{{ $content->posting_date->translatedFormat('d M') }}</span></li>@endforeach</ul></div>
            @endif
        </div>
    @endif
</section>
