<header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-xl sm:px-6 lg:px-8">

    {{-- Left --}}
    <div class="flex items-center gap-3">

        {{-- Mobile menu --}}
        <button
            @click="sidebarOpen = true"
            class="rounded-xl p-2 text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700 lg:hidden"
            type="button"
            aria-label="Buka navigasi"
        >
            <svg
                class="h-6 w-6"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                aria-hidden="true"
            >
                <path
                    stroke-linecap="round"
                    d="M4 6h16M4 12h16M4 18h16"
                />
            </svg>
        </button>


        <div class="hidden sm:block">
            <p class="text-sm font-bold tracking-tight text-slate-800">
                CMS Klinik Pratama UNIMUS
            </p>

            <p class="mt-0.5 text-xs text-slate-500">
                Ruang kerja tim Humas
            </p>
        </div>
    </div>


    {{-- Right --}}
    <div class="flex items-center gap-2 sm:gap-3">

        {{-- Session --}}
        <span class="hidden items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 sm:inline-flex">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            Sesi aman
        </span>


        {{-- Notification --}}
        <x-dropdown
            align="right"
            width="w-[min(24rem,calc(100vw-2rem))]"
            content-classes="overflow-hidden bg-white py-0"
        >
            <x-slot name="trigger">
                <button
                    type="button"
                    class="relative rounded-xl p-2.5 text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    aria-label="Buka notifikasi"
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
                            d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"
                        />
                    </svg>

                    @if ($unreadCount > 0)
                        <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </button>
            </x-slot>


            <x-slot name="content">

                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">
                            Notifikasi
                        </p>

                        <p class="text-xs text-slate-500">
                            {{ $unreadCount }} belum dibaca
                        </p>
                    </div>

                    <a
                        href="{{ route('notifications.index') }}"
                        class="text-xs font-semibold text-emerald-700 hover:text-emerald-800"
                    >
                        Lihat semua
                    </a>
                </div>

                @forelse ($notifications as $notification)
                    <x-admin.notification.item :notification="$notification" />
                @empty
                    <p class="px-4 py-8 text-center text-sm text-slate-500">
                        Tidak ada notifikasi baru.
                    </p>
                @endforelse

            </x-slot>
        </x-dropdown>


        {{-- User --}}
        <x-dropdown align="right" width="56">

            <x-slot name="trigger">

                <button
                    class="flex items-center gap-2.5 rounded-xl p-1.5 text-left transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                >

                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-700 text-sm font-bold text-white shadow-sm">
                        {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
                    </span>

                    <span class="hidden min-w-0 sm:block">
                        <span class="block max-w-36 truncate text-sm font-semibold text-slate-800">
                            {{ auth()->user()->name }}
                        </span>

                        <span class="block max-w-36 truncate text-xs text-slate-500">
                            {{ auth()->user()->email }}
                        </span>
                    </span>

                    <svg
                        class="hidden h-4 w-4 text-slate-400 sm:block"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m6 9 6 6 6-6"
                        />
                    </svg>

                </button>

            </x-slot>


            <x-slot name="content">

                <x-dropdown-link :href="route('profile.edit')">
                    Profil saya
                </x-dropdown-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-dropdown-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Keluar
                    </x-dropdown-link>
                </form>

            </x-slot>

        </x-dropdown>

    </div>

</header>