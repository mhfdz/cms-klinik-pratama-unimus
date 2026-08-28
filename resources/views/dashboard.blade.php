<x-app-layout>

    <x-slot name="title">
        Dashboard
    </x-slot>


    {{-- =========================================================
         WELCOME HERO
    ========================================================== --}}
    <section class="relative overflow-hidden rounded-[2rem] border border-emerald-100 bg-white px-6 py-7 shadow-sm sm:px-8 sm:py-8">

        {{-- Background glow --}}
        <div class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-emerald-100/70 blur-3xl"></div>

        <div class="pointer-events-none absolute -bottom-32 -left-20 h-56 w-56 rounded-full bg-teal-50 blur-3xl"></div>


        <div class="relative flex flex-col gap-7 lg:flex-row lg:items-end lg:justify-between">

            <div class="max-w-2xl">

                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                    <span class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">
                        Ruang Kendali
                    </span>
                </div>


                <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                    Selamat datang,
                    <span class="text-emerald-700">
                        {{ str(auth()->user()->name)->before(' ') }}
                    </span>
                </h1>


                <p class="mt-3 max-w-xl text-sm leading-6 text-slate-600 sm:text-base">
                    Prioritaskan pekerjaan hari ini, pantau jadwal terdekat,
                    dan ikuti aktivitas terbaru tim Humas.
                </p>

            </div>


            {{-- Actions --}}
            <div class="flex flex-col gap-2.5 sm:flex-row">

                <a
                    href="{{ route('contents.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-700/20 transition hover:bg-emerald-800"
                >
                    <svg
                        class="h-4 w-4"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            d="M12 5v14m-7-7h14"
                        />
                    </svg>

                    Buat Konten
                </a>


                <a
                    href="{{ route('calendar.index') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700"
                >
                    Lihat Kalender
                </a>

            </div>

        </div>

    </section>


    {{-- =========================================================
         CONTENT OVERVIEW
    ========================================================== --}}
    <section
        class="mt-8"
        aria-labelledby="overview-heading"
    >

        <div class="mb-4">

            <h2
                id="overview-heading"
                class="text-base font-bold tracking-tight text-slate-900"
            >
                Ringkasan Konten
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Ringkasan workflow konten yang sedang dikelola.
            </p>

        </div>


        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">

            <x-admin.statistic-card
                label="Total Konten"
                :value="$statistics['totalContents']"
                description="Seluruh konten yang tercatat."
                icon="document"
                tone="emerald"
            />

            <x-admin.statistic-card
                label="Draft"
                :value="$statistics['draftContents']"
                description="Konten yang masih dalam tahap awal."
                icon="document"
                tone="sky"
            />

            <x-admin.statistic-card
                label="Review"
                :value="$statistics['reviewContents']"
                description="Menunggu peninjauan atau persetujuan."
                icon="chart"
                tone="amber"
            />

            <x-admin.statistic-card
                label="Terjadwal"
                :value="$statistics['scheduledContents']"
                description="Konten dengan jadwal publikasi."
                icon="chart"
                tone="teal"
            />

        </div>

    </section>


    {{-- =========================================================
         QUICK ACTIONS
    ========================================================== --}}
    <section
        class="mt-8"
        aria-labelledby="quick-actions-heading"
    >

        <div class="mb-4">

            <h2
                id="quick-actions-heading"
                class="text-base font-bold tracking-tight text-slate-900"
            >
                Aksi Cepat
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Akses cepat untuk pekerjaan utama tim Humas.
            </p>

        </div>


        <div class="grid gap-3 md:grid-cols-3">

            {{-- Create --}}
            <a
                href="{{ route('contents.create') }}"
                class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:bg-emerald-50/40 hover:shadow-md"
            >

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 transition group-hover:bg-emerald-100">
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            d="M12 5v14m-7-7h14"
                        />
                    </svg>
                </span>

                <span class="text-sm font-semibold text-slate-800">
                    Buat Konten
                </span>

            </a>


            {{-- Calendar --}}
            <a
                href="{{ route('calendar.index') }}"
                class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:bg-emerald-50/40 hover:shadow-md"
            >

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 transition group-hover:bg-emerald-100">
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <rect
                            x="3"
                            y="5"
                            width="18"
                            height="16"
                            rx="2"
                        />

                        <path
                            stroke-linecap="round"
                            d="M16 3v4M8 3v4M3 10h18"
                        />
                    </svg>
                </span>

                <span class="text-sm font-semibold text-slate-800">
                    Lihat Kalender
                </span>

            </a>


            {{-- All content --}}
            <a
                href="{{ route('contents.index') }}"
                class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:bg-emerald-50/40 hover:shadow-md"
            >

                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 transition group-hover:bg-emerald-100">
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M7 3h7l3 3v15H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"
                        />

                        <path
                            stroke-linecap="round"
                            d="M9 12h6m-6 4h6M14 3v4h4"
                        />
                    </svg>
                </span>

                <span class="text-sm font-semibold text-slate-800">
                    Semua Konten
                </span>

            </a>

        </div>

    </section>


    {{-- =========================================================
         ATTENTION + UPCOMING
    ========================================================== --}}
    <div class="mt-8 grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.15fr)]">

        {{-- Attention --}}
        <x-admin.dashboard.attention-list
            :review-queue="$reviewQueue"
            :design-deadlines="$designDeadlines"
            :overdue-contents="$overdueContents"
            :unread-notification-count="$unreadNotificationCount"
        />


        {{-- Upcoming --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">

                <div>

                    <h2 class="text-base font-bold tracking-tight text-slate-900">
                        Jadwal mendatang
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Lima publikasi terjadwal berikutnya.
                    </p>

                </div>

                <a
                    href="{{ route('calendar.index') }}"
                    class="text-sm font-semibold text-emerald-700 transition hover:text-emerald-800"
                >
                    Buka kalender
                </a>

            </div>


            <x-admin.dashboard.content-table
                :contents="$upcomingPosts"
                empty-message="Belum ada publikasi terjadwal mendatang."
            />

        </section>

    </div>


    {{-- =========================================================
         RECENT ACTIVITY
    ========================================================== --}}
    <section class="mt-8">

        <div class="mb-4">

            <h2 class="text-base font-bold tracking-tight text-slate-900">
                Aktivitas terbaru
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Aktivitas terbaru dari tim Humas.
            </p>

        </div>


        <x-admin.activity-log.timeline
            :activities="$latestActivities"
            empty-message="Belum ada aktivitas terbaru."
        />

    </section>

</x-app-layout>