@props([
    'label',
    'value',
    'description' => null,
    'icon' => 'chart',
    'tone' => 'emerald',
])

@php
    $tones = [
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'teal' => 'bg-teal-50 text-teal-700 ring-teal-100',
        'sky' => 'bg-sky-50 text-sky-700 ring-sky-100',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-100',
    ];
    $toneClasses = $tones[$tone] ?? $tones['emerald'];
@endphp

<article {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white p-5 shadow-sm']) }}>
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-600">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
        </div>
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ring-1 {{ $toneClasses }}">
            @if ($icon === 'shield')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 5 6v5c0 5 3.5 8.5 7 10 3.5-1.5 7-5 7-10V6l-7-3Z" /><path stroke-linecap="round" d="m9.5 12 1.5 1.5 3.5-4" /></svg>
            @elseif ($icon === 'user')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="3" /><path stroke-linecap="round" d="M5 21a7 7 0 0 1 14 0" /></svg>
            @elseif ($icon === 'document')
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l3 3v15H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" /><path stroke-linecap="round" d="M9 12h6m-6 4h6M14 3v4h4" /></svg>
            @else
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16" /><path stroke-linecap="round" stroke-linejoin="round" d="m7 15 3-3 3 2 4-5" /></svg>
            @endif
        </span>
    </div>

    @if ($description)
        <p class="mt-4 border-t border-slate-100 pt-3 text-xs leading-5 text-slate-500">{{ $description }}</p>
    @endif
</article>
