<header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
    <div class="flex items-center gap-3">
        <button @click="sidebarOpen = true" class="rounded-xl p-2 text-slate-600 hover:bg-emerald-50 hover:text-emerald-800 lg:hidden" type="button" aria-label="Buka navigasi">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>
        <div class="hidden sm:block">
            <p class="text-sm font-medium text-slate-700">CMS Klinik Pratama UNIMUS</p>
            <p class="text-xs text-slate-500">Ruang kerja tim Humas</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <span class="hidden rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800 sm:inline-flex">Sesi aman</span>

        <x-dropdown align="right" width="56">
            <x-slot name="trigger">
                <button class="flex items-center gap-3 rounded-xl p-1.5 text-left transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-700 text-sm font-bold text-white">{{ str(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                    <span class="hidden min-w-0 sm:block">
                        <span class="block max-w-36 truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                        <span class="block max-w-36 truncate text-xs text-slate-500">{{ auth()->user()->email }}</span>
                    </span>
                    <svg class="hidden h-4 w-4 text-slate-400 sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                </button>
            </x-slot>

            <x-slot name="content">
                <x-dropdown-link :href="route('profile.edit')">Profil saya</x-dropdown-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</header>
