<x-app-layout>
    <x-slot name="title">Kalender Konten</x-slot>

    <x-admin.page-header
        eyebrow="Perencanaan Konten"
        title="Kalender Konten"
        description="Rencanakan dan pantau jadwal publikasi komunikasi Klinik Pratama UNIMUS."
    >
        <x-slot name="actions">
            <a href="{{ route('contents.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14" /></svg>
                Konten Baru
            </a>
        </x-slot>
    </x-admin.page-header>

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1fr)_20rem]">
        <section class="min-w-0">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="calendar-platform" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Platform</label>
                        <select id="calendar-platform" data-calendar-filter="platform" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Semua platform</option>
                            @foreach ($platforms as $platform)
                                <option value="{{ $platform }}">{{ $platform }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="calendar-workflow" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Workflow</label>
                        <select id="calendar-workflow" data-calendar-filter="status" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Semua workflow</option>
                            @foreach ($workflowStatuses as $workflow)
                                <option value="{{ $workflow->value }}">{{ $workflow->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="calendar-pic" class="text-xs font-semibold uppercase tracking-wide text-slate-500">PIC</label>
                        <select id="calendar-pic" data-calendar-filter="user_id" class="mt-2 block w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Semua PIC</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div data-calendar data-events-url="{{ route('calendar.events') }}" class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6"></div>
        </section>

        <aside class="space-y-5">
            <x-admin.calendar.sidebar-section title="Posting Hari Ini" :items="$calendarSummary['todayPosts']" empty-message="Tidak ada posting untuk hari ini." />
            <x-admin.calendar.sidebar-section title="Mendatang Minggu Ini" :items="$calendarSummary['upcomingThisWeek']" empty-message="Tidak ada jadwal posting minggu ini." />
            <x-admin.calendar.sidebar-section title="Konten Terlambat" :items="$calendarSummary['overdueContents']" empty-message="Tidak ada konten yang melewati jadwal." />
        </aside>
    </div>
</x-app-layout>
