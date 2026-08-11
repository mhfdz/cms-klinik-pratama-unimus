<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CMS Klinik Pratama') }} | Masuk</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen bg-slate-50 lg:grid lg:grid-cols-2">
            <section class="relative hidden overflow-hidden bg-emerald-950 px-12 py-14 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(52,211,153,0.28),_transparent_42%)]"></div>
                <div class="relative flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-emerald-800 shadow-lg shadow-emerald-950/30"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14" /></svg></span>
                    <span><span class="block text-base font-bold tracking-tight">Klinik Pratama UNIMUS</span><span class="block text-sm text-emerald-200">Content Management System</span></span>
                </div>
                <div class="relative max-w-lg"><p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-300">Humas workspace</p><h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight">Kelola komunikasi kesehatan dengan lebih terarah.</h1><p class="mt-5 max-w-md text-base leading-7 text-emerald-100">Rencanakan konten, pantau progres produksi, dan jaga jadwal publikasi tim dalam satu ruang kerja.</p></div>
                <p class="relative text-sm text-emerald-200">Klinik Pratama UNIMUS &middot; Internal use only</p>
            </section>
            <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-12">
                <div class="w-full max-w-md">
                    <a href="/" class="mb-10 flex items-center gap-3 lg:hidden" aria-label="Klinik Pratama UNIMUS"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-sm"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14" /></svg></span><span><span class="block text-sm font-bold text-slate-900">Klinik Pratama UNIMUS</span><span class="block text-xs text-slate-500">Content Management System</span></span></a>
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
