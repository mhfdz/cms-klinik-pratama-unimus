<x-app-layout>
    <x-slot name="title">Notifikasi</x-slot>

    <x-admin.page-header
        eyebrow="Notification Center"
        title="Notifikasi"
        description="Pengingat jadwal, deadline, dan perubahan workflow konten Anda."
    >
        <x-slot name="actions">
            @if ($hasUnreadNotifications)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Tandai semua dibaca</button>
                </form>
            @endif
        </x-slot>
    </x-admin.page-header>

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @forelse ($notifications as $notification)
            <x-admin.notification.item :notification="$notification" class="border-b border-slate-100 last:border-b-0" />
        @empty
            <div class="flex flex-col items-center px-6 py-16 text-center">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg>
                </span>
                <h2 class="mt-4 text-base font-semibold text-slate-900">Belum ada notifikasi</h2>
                <p class="mt-1 text-sm text-slate-500">Pengingat dan pembaruan workflow akan tampil di sini.</p>
            </div>
        @endforelse
    </section>

    @if ($notifications->hasPages())
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
</x-app-layout>
