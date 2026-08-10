<aside
    x-cloak
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-emerald-950/10 bg-emerald-950 text-emerald-50 shadow-2xl transition-transform duration-300 lg:static lg:translate-x-0 lg:shadow-none"
>
    <div class="flex h-20 items-center justify-between border-b border-white/10 px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3" aria-label="CMS Klinik Pratama Dashboard">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-emerald-800 shadow-lg shadow-emerald-950/20">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
            </span>
            <span>
                <span class="block text-sm font-bold tracking-tight text-white">Klinik Pratama</span>
                <span class="block text-xs text-emerald-200">UNIMUS · Humas</span>
            </span>
        </a>

        <button @click="sidebarOpen = false" class="rounded-lg p-2 text-emerald-100 hover:bg-white/10 lg:hidden" type="button" aria-label="Tutup navigasi">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" /></svg>
        </button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6" aria-label="Navigasi utama">
        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-emerald-300">Menu utama</p>

        <a href="{{ route('dashboard') }}" @class([
            'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
            'bg-white text-emerald-900 shadow-sm' => request()->routeIs('dashboard'),
            'text-emerald-100 hover:bg-white/10 hover:text-white' => !request()->routeIs('dashboard'),
        ])>
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" /><rect x="3" y="14" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" /></svg>
            Dashboard
        </a>

        <a href="{{ route('contents.index') }}" @class([
            'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
            'bg-white text-emerald-900 shadow-sm' => request()->routeIs('contents.*'),
            'text-emerald-100 hover:bg-white/10 hover:text-white' => !request()->routeIs('contents.*'),
        ])>
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l3 3v15H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" /><path stroke-linecap="round" d="M9 12h6m-6 4h6M14 3v4h4" /></svg>
            Manajemen Konten
        </a>

        <a href="{{ route('calendar.index') }}" @class([
            'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
            'bg-white text-emerald-900 shadow-sm' => request()->routeIs('calendar.*'),
            'text-emerald-100 hover:bg-white/10 hover:text-white' => !request()->routeIs('calendar.*'),
        ])>
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18" /></svg>
            Content Calendar
        </a>
    </nav>

    <div class="border-t border-white/10 p-4">
        <a href="{{ route('profile.edit') }}" @class([
            'flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition',
            'bg-white text-emerald-900 shadow-sm' => request()->routeIs('profile.*'),
            'text-emerald-100 hover:bg-white/10 hover:text-white' => !request()->routeIs('profile.*'),
        ])>
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-800 text-xs font-bold text-white">{{ str(auth()->user()->name)->substr(0, 1)->upper() }}</span>
            <span class="min-w-0 flex-1 truncate">Pengaturan profil</span>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" /></svg>
        </a>
    </div>
</aside>

<div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" aria-hidden="true"></div>
