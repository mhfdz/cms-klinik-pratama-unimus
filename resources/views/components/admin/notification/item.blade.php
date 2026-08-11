@props(['notification'])

<a {{ $attributes->class([
        'group flex gap-3 px-4 py-3 transition hover:bg-emerald-50',
        'bg-emerald-50/60' => $notification->read_at === null,
    ]) }} href="{{ route('notifications.open', $notification) }}">
    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg>
    </span>
    <span class="min-w-0 flex-1">
        <span class="flex items-start justify-between gap-3">
            <span class="truncate text-sm font-semibold text-slate-800">{{ $notification->title }}</span>
            @if ($notification->read_at === null)
                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-emerald-600" aria-label="Belum dibaca"></span>
            @endif
        </span>
        <span class="mt-1 block text-sm leading-5 text-slate-600">{{ $notification->message }}</span>
        <span class="mt-1.5 block text-xs text-slate-500">{{ $notification->created_at->setTimezone('Asia/Jakarta')->diffForHumans() }}</span>
    </span>
</a>
