<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'CMS Klinik Pratama UNIMUS') }}</title>

    <meta
        name="description"
        content="Sistem Manajemen Konten Klinik Pratama UNIMUS"
    >

    {{-- Favicon --}}
    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/branding/favicon.png') }}"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    <div class="relative min-h-screen overflow-hidden">

        {{-- =========================================================
             DECORATIVE BACKGROUND
        ========================================================== --}}

        <div
            class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-emerald-100/70 blur-3xl"
        ></div>

        <div
            class="pointer-events-none absolute -bottom-40 -left-40 h-96 w-96 rounded-full bg-emerald-50 blur-3xl"
        ></div>


        {{-- =========================================================
             HEADER
        ========================================================== --}}

        <header class="relative z-10">

            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8"
            >

                {{-- Brand --}}
                <div class="flex items-center gap-3">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-white shadow-sm ring-1 ring-slate-200"
                    >
                        <img
                            src="{{ asset('images/branding/logo-klinik-pratama.png') }}"
                            alt="Logo Klinik Pratama UNIMUS"
                            class="h-9 w-9 object-contain"
                        >
                    </div>

                    <div>
                        <p class="text-sm font-bold tracking-tight text-slate-900">
                            Klinik Pratama UNIMUS
                        </p>

                        <p class="text-xs text-slate-500">
                            Sistem Manajemen Konten
                        </p>
                    </div>

                </div>


                {{-- Login --}}
                @if (Route::has('login'))

                    @auth

                        <a
                            href="{{ url('/dashboard') }}"
                            class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                        >
                            Dashboard
                        </a>

                    @else

                        <a
                            href="{{ route('login') }}"
                            class="hidden rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700 sm:inline-flex"
                        >
                            Masuk
                        </a>

                    @endauth

                @endif

            </div>

        </header>


        {{-- =========================================================
             MAIN
        ========================================================== --}}

        <main class="relative z-10">

            <div
                class="mx-auto grid min-h-[calc(100vh-88px)] max-w-7xl items-center gap-16 px-6 py-16 lg:grid-cols-2 lg:px-8 lg:py-20"
            >

                {{-- =================================================
                     LEFT CONTENT
                ================================================== --}}

                <section class="max-w-2xl">

                    {{-- Eyebrow --}}
                    <div
                        class="mb-6 inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-3.5 py-2 text-sm font-medium text-emerald-700"
                    >
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                        Sistem Informasi Klinik
                    </div>


                    {{-- Heading --}}
                    <h1
                        class="text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl lg:text-6xl"
                    >
                        Kelola informasi klinik

                        <span class="text-emerald-700">
                            dengan lebih mudah.
                        </span>
                    </h1>


                    {{-- Description --}}
                    <p
                        class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg"
                    >
                        Platform internal Klinik Pratama UNIMUS untuk membantu
                        tim Humas mengelola, menjadwalkan, dan memantau konten
                        komunikasi secara terpusat.
                    </p>


                    {{-- CTA --}}
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                        @if (Route::has('login'))

                            @auth

                                <a
                                    href="{{ url('/dashboard') }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-700/20 transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                                >
                                    Buka Dashboard

                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5 12h14m-6-6 6 6-6 6"
                                        />
                                    </svg>
                                </a>

                            @else

                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-700/20 transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                                >
                                    Masuk ke Sistem

                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5 12h14m-6-6 6 6-6 6"
                                        />
                                    </svg>
                                </a>

                            @endauth

                        @endif

                    </div>


                    {{-- Small info --}}
                    <div
                        class="mt-10 flex flex-wrap gap-x-8 gap-y-4 border-t border-slate-200 pt-6 text-sm text-slate-500"
                    >

                        {{-- Terpusat --}}
                        <div class="flex items-center gap-2">

                            <svg
                                class="h-5 w-5 text-emerald-600"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 3 4.5 6v5.25c0 4.65 3.15 8.97 7.5 10.5 4.35-1.53 7.5-5.85 7.5-10.5V6L12 3Z"
                                />
                            </svg>

                            Terpusat

                        </div>


                        {{-- Terjadwal --}}
                        <div class="flex items-center gap-2">

                            <svg
                                class="h-5 w-5 text-emerald-600"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"
                                />
                            </svg>

                            Terjadwal

                        </div>


                        {{-- Terorganisir --}}
                        <div class="flex items-center gap-2">

                            <svg
                                class="h-5 w-5 text-emerald-600"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 12a9 9 0 1 0 18 0 9 9 0 1 0-18 0Z"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 7v5l3 2"
                                />
                            </svg>

                            Terorganisir

                        </div>

                    </div>

                </section>


                {{-- =================================================
                     RIGHT VISUAL
                ================================================== --}}

                <section class="relative hidden lg:block">

                    <div class="relative mx-auto max-w-lg">

                        {{-- Glow --}}
                        <div
                            class="absolute inset-10 rounded-[3rem] bg-emerald-200/50 blur-3xl"
                        ></div>


                        {{-- Main Card --}}
                        <div
                            class="relative overflow-hidden rounded-[2rem] border border-white/80 bg-white p-10 shadow-2xl shadow-slate-900/10"
                        >

                            {{-- Top decoration --}}
                            <div
                                class="absolute right-0 top-0 h-40 w-40 rounded-bl-[5rem] bg-emerald-50"
                            ></div>


                            {{-- Logo --}}
                            <div class="relative flex justify-center">

                                <div
                                    class="flex h-64 w-64 items-center justify-center rounded-full bg-emerald-50 p-8 shadow-inner ring-8 ring-white"
                                >
                                    <img
                                        src="{{ asset('images/branding/logo-klinik-pratama.png') }}"
                                        alt="Logo Klinik Pratama UNIMUS"
                                        class="h-full w-full object-contain"
                                    >
                                </div>

                            </div>


                            {{-- Card content --}}
                            <div class="relative mt-8 text-center">

                                <p
                                    class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-600"
                                >
                                    Klinik Pratama UNIMUS
                                </p>

                                <h2
                                    class="mt-2 text-2xl font-bold tracking-tight text-slate-900"
                                >
                                    Sistem Manajemen Konten
                                </h2>

                                <p
                                    class="mt-3 text-sm leading-6 text-slate-500"
                                >
                                    Satu ruang kerja untuk mengelola
                                    komunikasi dan publikasi klinik.
                                </p>

                            </div>


                            {{-- Bottom status --}}
                            <div
                                class="relative mt-8 flex items-center justify-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700"
                            >
                                <span
                                    class="h-2 w-2 rounded-full bg-emerald-500"
                                ></span>

                                Sistem siap digunakan
                            </div>

                        </div>

                    </div>

                </section>

            </div>

        </main>


        {{-- =========================================================
             FOOTER
        ========================================================== --}}

        <footer class="relative z-10 border-t border-slate-200/80">

            <div
                class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-5 text-center text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between sm:text-left lg:px-8"
            >

                <p>
                    &copy; {{ date('Y') }} Klinik Pratama UNIMUS
                </p>

                <p>
                    Sistem Manajemen Konten Internal
                </p>

            </div>

        </footer>

    </div>

</body>
</html>