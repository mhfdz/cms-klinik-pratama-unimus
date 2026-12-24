<x-app-layout>
    <x-slot name="title">Manajemen Konten</x-slot>

    <x-admin.page-header
        eyebrow="Content Management"
        title="Manajemen konten"
        description="Pantau dan kelola seluruh materi komunikasi Klinik Pratama UNIMUS."
    >
        <x-slot name="actions">
            <a href="{{ route('contents.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14" /></svg>
                Tambah konten
            </a>
        </x-slot>
    </x-admin.page-header>

    @if (session('success'))
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" /></svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <form method="GET" action="{{ route('contents.index') }}" class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_repeat(3,11rem)_auto]">
            <div>
                <label for="search" class="sr-only">Cari judul</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6" /><path stroke-linecap="round" d="m20 20-4-4" /></svg>
                    <input id="search" name="search" type="search" value="{{ request('search') }}" placeholder="Cari berdasarkan judul konten" class="block w-full rounded-xl border-slate-300 py-2.5 pl-10 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500" />
                </div>
            </div>

            <div>
                <label for="platform" class="sr-only">Platform</label>
                <select id="platform" name="platform" class="block w-full rounded-xl border-slate-300 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua platform</option>
                    @foreach ($platforms as $platform)
                        <option value="{{ $platform }}" @selected(request('platform') === $platform)>{{ $platform }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="sr-only">Status workflow</label>
                <select id="status" name="status" class="block w-full rounded-xl border-slate-300 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua status</option>
                    @foreach ($workflowStatuses as $workflow)
                        <option value="{{ $workflow->value }}" @selected(request('status') === $workflow->value)>{{ $workflow->value }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="upload_status" class="sr-only">Status upload</label>
                <select id="upload_status" name="upload_status" class="block w-full rounded-xl border-slate-300 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua upload</option>
                    @foreach ($uploadStatuses as $uploadStatus)
                        <option value="{{ $uploadStatus }}" @selected(request('upload_status') === $uploadStatus)>{{ $uploadStatus }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">Terapkan</button>
                @if (request()->hasAny(['search', 'platform', 'status', 'upload_status']))
                    <a href="{{ route('contents.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Reset</a>
                @endif
            </div>
        </form>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if ($contents->isEmpty())
            <div class="flex flex-col items-center px-6 py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l3 3v15H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" /><path stroke-linecap="round" d="M9 12h6m-6 4h6M14 3v4h4" /></svg>
                </span>
                <h2 class="mt-4 text-base font-semibold text-slate-900">Belum ada konten ditemukan</h2>
                <p class="mt-2 max-w-md text-sm leading-6 text-slate-500">Mulai kelola materi komunikasi Klinik Pratama dengan membuat konten pertama Anda.</p>
                <a href="{{ route('contents.create') }}" class="mt-5 inline-flex rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">Tambah konten</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-[860px] w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-4">Konten</th>
                            <th scope="col" class="px-6 py-4">Platform</th>
                            <th scope="col" class="px-6 py-4">PIC</th>
                            <th scope="col" class="px-6 py-4">Workflow</th>
                            <th scope="col" class="px-6 py-4">Jadwal posting</th>
                            <th scope="col" class="px-6 py-4"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($contents as $content)
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="px-6 py-4">
                                    <div class="flex min-w-72 items-center gap-3">
                                        @if ($content->thumbnail)
                                            <img src="{{ Storage::disk('public')->url($content->thumbnail) }}" alt="Thumbnail {{ $content->title }}" class="h-11 w-11 shrink-0 rounded-xl object-cover ring-1 ring-slate-200" />
                                        @else
                                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l3 3v15H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" /></svg></span>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('contents.show', $content) }}" class="block truncate font-semibold text-slate-800 hover:text-emerald-700">{{ $content->title }}</a>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $content->content_type }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $content->platform }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $content->user?->name ?? 'User tidak ditemukan' }}</td>
                                <td class="px-6 py-4"><x-admin.content.status-badge :status="$content->status" /></td>
                                <td class="px-6 py-4 text-slate-600">
                                    <span class="block font-medium text-slate-700">{{ $content->posting_date->translatedFormat('d M Y') }}</span>
                                    @if ($content->posting_time)<span class="mt-0.5 block text-xs text-slate-500">{{ substr($content->posting_time, 0, 5) }} WIB</span>@endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('contents.show', $content) }}" class="text-sm font-semibold text-slate-600 transition hover:text-emerald-700">Detail</a>
                                        <a href="{{ route('contents.edit', $content) }}" class="text-sm font-semibold text-emerald-700 transition hover:text-emerald-800">Ubah</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-4 py-4 sm:px-6">
                {{ $contents->onEachSide(1)->links() }}
            </div>
        @endif
    </section>
</x-app-layout>
