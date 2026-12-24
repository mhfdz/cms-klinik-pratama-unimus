<aside
    x-cloak
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-slate-200 bg-white text-slate-700 shadow-xl shadow-slate-900/5 transition-transform duration-300 lg:static lg:translate-x-0 lg:shadow-none"
>
    {{-- =========================================================
         BRAND
    ========================================================== --}}
    <div class="flex h-20 items-center justify-between border-b border-slate-100 px-5">
        <a
            href="{{ route('dashboard') }}"
            class="flex items-center gap-3"
            aria-label="CMS Klinik Pratama Dashboard"
        >
            <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-emerald-100">
                <img
                    src="{{ asset('images/branding/logo-klinik-pratama.png') }}"
                    alt="Logo Klinik Pratama UNIMUS"
                    class="h-full w-full object-contain p-1"
                >
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-bold tracking-tight text-slate-900">
                    Klinik Pratama
                </p>

                <p class="truncate text-xs font-medium text-emerald-700">
                    UNIMUS · Humas
                </p>
            </div>
        </a>

        {{-- Mobile close --}}
        <button
            @click="sidebarOpen = false"
            class="rounded-lg p-2 text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700 lg:hidden"
            type="button"
            aria-label="Tutup navigasi"
        >
            <svg
                class="h-5 w-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                aria-hidden="true"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m6 6 12 12M18 6 6 18"
                />
            </svg>
        </button>
    </div>


    {{-- =========================================================
         NAVIGATION
    ========================================================== --}}
    <nav
        class="flex-1 space-y-1 overflow-y-auto px-4 py-6"
        aria-label="Navigasi utama"
    >
        <p class="px-3 pb-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">
            Menu utama
        </p>


        {{-- Dashboard --}}
        <a
            href="{{ route('dashboard') }}"
            @class([
                'group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition',
                'bg-emerald-50 text-emerald-800' => request()->routeIs('dashboard'),
                'text-slate-600 hover:bg-emerald-50/70 hover:text-emerald-800' => !request()->routeIs('dashboard'),
            ])
        >
            <span
                @class([
                    'flex h-9 w-9 items-center justify-center rounded-lg transition',
                    'bg-white text-emerald-700 shadow-sm' => request()->routeIs('dashboard'),
                    'bg-slate-50 text-slate-500 group-hover:bg-white group-hover:text-emerald-700' => !request()->routeIs('dashboard'),
                ])
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true"
                >
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
            </span>

            Dasbor
        </a>


        {{-- Content --}}
        <a
            href="{{ route('contents.index') }}"
            @class([
                'group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition',
                'bg-emerald-50 text-emerald-800' => request()->routeIs('contents.*'),
                'text-slate-600 hover:bg-emerald-50/70 hover:text-emerald-800' => !request()->routeIs('contents.*'),
            ])
        >
            <span
                @class([
                    'flex h-9 w-9 items-center justify-center rounded-lg transition',
                    'bg-white text-emerald-700 shadow-sm' => request()->routeIs('contents.*'),
                    'bg-slate-50 text-slate-500 group-hover:bg-white group-hover:text-emerald-700' => !request()->routeIs('contents.*'),
                ])
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true"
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

            Manajemen Konten
        </a>


        {{-- Calendar --}}
        <a
            href="{{ route('calendar.index') }}"
            @class([
                'group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition',
                'bg-emerald-50 text-emerald-800' => request()->routeIs('calendar.*'),
                'text-slate-600 hover:bg-emerald-50/70 hover:text-emerald-800' => !request()->routeIs('calendar.*'),
            ])
        >
            <span
                @class([
                    'flex h-9 w-9 items-center justify-center rounded-lg transition',
                    'bg-white text-emerald-700 shadow-sm' => request()->routeIs('calendar.*'),
                    'bg-slate-50 text-slate-500 group-hover:bg-white group-hover:text-emerald-700' => !request()->routeIs('calendar.*'),
                ])
            >
                <svg
                    class="h-5 w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true"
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

            Kalender Konten
        </a>


        {{-- Users (Admin only) --}}
        @if (auth()->user()?->isAdmin())
            <a
                href="{{ route('users.index') }}"
                @class([
                    'group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition',
                    'bg-emerald-50 text-emerald-800' => request()->routeIs('users.*'),
                    'text-slate-600 hover:bg-emerald-50/70 hover:text-emerald-800' => !request()->routeIs('users.*'),
                ])
            >
                <span
                    @class([
                        'flex h-9 w-9 items-center justify-center rounded-lg transition',
                        'bg-white text-emerald-700 shadow-sm' => request()->routeIs('users.*'),
                        'bg-slate-50 text-slate-500 group-hover:bg-white group-hover:text-emerald-700' => !request()->routeIs('users.*'),
                    ])
                >
                    <svg
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"
                        />
                        <circle cx="9" cy="7" r="4" />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"
                        />
                    </svg>
                </span>

                Manajemen Pengguna
            </a>
        @endif
    </nav>


    {{-- =========================================================
         PROFILE
    ========================================================== --}}
    <div class="border-t border-slate-100 p-4">
        <a
            href="{{ route('profile.edit') }}"
            @class([
                'group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
                'bg-emerald-50 text-emerald-800' => request()->routeIs('profile.*'),
                'text-slate-600 hover:bg-emerald-50/70 hover:text-emerald-800' => !request()->routeIs('profile.*'),
            ])
        >
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">
                {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
            </span>

            <span class="min-w-0 flex-1 truncate">
                Pengaturan profil
            </span>

            <svg
                class="h-4 w-4 text-slate-400 transition group-hover:text-emerald-600"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                aria-hidden="true"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m9 18 6-6-6-6"
                />
            </svg>
        </a>
    </div>
</aside>


{{-- Mobile overlay --}}
<div
    x-cloak
    x-show="sidebarOpen"
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-slate-950/40 backdrop-blur-sm lg:hidden"
    aria-hidden="true"
></div>