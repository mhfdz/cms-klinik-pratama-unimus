@props([
    'contents',
    'emptyMessage' => 'Belum ada konten untuk ditampilkan.',
])

<div class="overflow-x-auto">
    <table class="min-w-[720px] w-full text-left text-sm">
        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
            <tr>
                <th scope="col" class="px-5 py-3.5">Konten</th>
                <th scope="col" class="px-5 py-3.5">Platform</th>
                <th scope="col" class="px-5 py-3.5">Workflow</th>
                <th scope="col" class="px-5 py-3.5">Tanggal posting</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($contents as $content)
                <tr class="transition hover:bg-slate-50/80">
                    <td class="px-5 py-4">
                        <div class="flex min-w-64 items-center gap-3">
                            @if ($content->thumbnail)
                                <img src="{{ Storage::disk('public')->url($content->thumbnail) }}" alt="Thumbnail {{ $content->title }}" class="h-10 w-10 shrink-0 rounded-xl object-cover ring-1 ring-slate-200" />
                            @else
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l3 3v15H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" /></svg>
                                </span>
                            @endif
                            <a href="{{ route('contents.show', $content) }}" class="max-w-56 truncate font-semibold text-slate-800 transition hover:text-emerald-700">{{ $content->title }}</a>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-slate-600">{{ $content->platform }}</td>
                    <td class="px-5 py-4"><x-admin.content.status-badge :status="$content->status" /></td>
                    <td class="px-5 py-4 text-slate-600">
                        <span class="font-medium text-slate-700">{{ $content->posting_date->translatedFormat('d M Y') }}</span>
                        @if ($content->posting_time)
                            <span class="mt-0.5 block text-xs text-slate-500">{{ substr($content->posting_time, 0, 5) }} WIB</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">{{ $emptyMessage }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
