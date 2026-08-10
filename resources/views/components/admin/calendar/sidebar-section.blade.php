@props([
    'title',
    'items',
    'emptyMessage',
])

<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm']) }}>
    <div class="border-b border-slate-200 px-5 py-4">
        <h2 class="text-sm font-semibold text-slate-900">{{ $title }}</h2>
    </div>

    @if ($items->isEmpty())
        <p class="px-5 py-7 text-sm text-slate-500">{{ $emptyMessage }}</p>
    @else
        <ul class="divide-y divide-slate-100">
            @foreach ($items as $content)
                <li class="px-5 py-4">
                    <a href="{{ route('contents.show', $content) }}"
                       class="block truncate text-sm font-semibold text-slate-800 transition hover:text-emerald-700">
                        {{ $content->title }}
                    </a>

                    <div class="mt-2 flex items-center justify-between gap-3">
                        <span class="text-xs text-slate-500">
                            {{ $content->posting_date->translatedFormat('d M') }}

                            @if ($content->posting_time)
                                · {{ substr($content->posting_time, 0, 5) }} WIB
                            @endif
                        </span>

                        <x-admin.content.status-badge :status="$content->status" />
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>