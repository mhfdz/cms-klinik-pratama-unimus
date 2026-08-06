<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm']) }}>
    @if ($hasItems)
        <ol class="divide-y divide-slate-100">
            @foreach ($items as $item)
                <li class="flex gap-4 px-5 py-4 sm:px-6">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-sm font-bold text-white ring-4 ring-emerald-50">
                        {{ $item['userInitial'] }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $item['userName'] }}</p>
                            <time datetime="{{ $item['dateTime'] }}" class="shrink-0 text-xs text-slate-500">{{ $item['relativeTime'] }}</time>
                        </div>
                        <div class="mt-2 flex items-start gap-2.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg ring-1 {{ $item['iconClasses'] }}">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['iconPath'] }}" /></svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $item['action'] }}</p>
                                <p class="mt-1 text-sm leading-6 text-slate-600">{{ $item['description'] }}</p>
                            </div>
                        </div>
                    </div>
                </li>
            @endforeach
        </ol>
    @else
        <div class="px-5 py-10 text-center text-sm text-slate-500">{{ $emptyMessage }}</div>
    @endif
</section>
