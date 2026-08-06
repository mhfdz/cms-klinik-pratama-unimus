<section {{ $attributes->merge(['class' => 'border-t border-slate-200 pt-6']) }} aria-labelledby="workflow-timeline-heading">
    <h2 id="workflow-timeline-heading" class="text-base font-semibold text-slate-900">Workflow produksi</h2>
    <ol class="mt-5 space-y-0">
        @foreach ($steps as $step)
            <li class="relative flex gap-4">
                <div class="flex w-8 flex-col items-center">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-bold ring-4 {{ $step['indicatorClasses'] }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
                    </span>
                    <span class="h-7 w-0.5 {{ $step['connectorClasses'] }}"></span>
                </div>
                <span class="pt-1.5 text-sm font-semibold {{ $step['labelClasses'] }}">{{ $step['label'] }}</span>
            </li>
        @endforeach
    </ol>
</section>
