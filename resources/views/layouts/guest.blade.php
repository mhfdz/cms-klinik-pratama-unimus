<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CMS Klinik Pratama') }} | Masuk</title>

    {{-- Favicon --}}
    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/branding/favicon.png') }}"
    >

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
        rel="stylesheet"
    >

    {{-- Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">

    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-10">

        {{-- =========================================================
             BACKGROUND
        ========================================================== --}}

        {{-- Main soft glow --}}
        <div
            class="pointer-events-none absolute left-1/2 top-1/2 h-[38rem] w-[38rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-emerald-100/60 blur-3xl"
        ></div>

        {{-- Top right glow --}}
        <div
            class="pointer-events-none absolute -right-32 -top-32 h-[30rem] w-[30rem] rounded-full bg-emerald-200/50 blur-3xl"
        ></div>

        {{-- Bottom left glow --}}
        <div
            class="pointer-events-none absolute -bottom-40 -left-40 h-[28rem] w-[28rem] rounded-full bg-teal-100/60 blur-3xl"
        ></div>


        {{-- =========================================================
             DECORATIVE ELEMENTS
        ========================================================== --}}

        <div
            class="pointer-events-none absolute left-[8%] top-[15%] h-24 w-24 rounded-full border border-emerald-200/40"
        ></div>

        <div
            class="pointer-events-none absolute bottom-[12%] right-[8%] h-32 w-32 rounded-full border border-emerald-200/30"
        ></div>

        <div
            class="pointer-events-none absolute left-[14%] top-[18%] h-2 w-2 rounded-full bg-emerald-400/60"
        ></div>

        <div
            class="pointer-events-none absolute bottom-[20%] right-[16%] h-2.5 w-2.5 rounded-full bg-emerald-500/40"
        ></div>


        {{-- =========================================================
             MAIN
        ========================================================== --}}

        <main class="relative z-10 w-full max-w-md">

            {{-- =====================================================
                 BRANDING
            ====================================================== --}}

            <div class="mb-7 text-center">

                {{-- Logo --}}
                <a
                    href="/"
                    class="group inline-flex"
                    aria-label="Klinik Pratama UNIMUS"
                >
                    <div
    class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white p-2 shadow-lg shadow-emerald-900/10 ring-1 ring-emerald-100 transition duration-300 group-hover:scale-[1.03] group-hover:shadow-xl"
    style="width: 80px; height: 80px;"
>
                        <img
                            src="{{ asset('images/branding/logo-klinik-pratama.png') }}"
                            alt="Logo Klinik Pratama UNIMUS"
                            class="h-full w-full object-contain"
                        >
                    </div>
                </a>

                {{-- Brand --}}
                <p class="mt-4 text-base font-bold tracking-tight text-slate-900">
                    Klinik Pratama UNIMUS
                </p>

                <p class="mt-1 text-xs font-medium uppercase tracking-[0.12em] text-slate-500">
                    Sistem Manajemen Konten
                </p>

            </div>


            {{-- =====================================================
                 LOGIN CARD
            ====================================================== --}}

            <div
                class="relative w-full overflow-hidden rounded-[2rem] border border-white/80 bg-white/80 p-7 shadow-2xl shadow-emerald-950/[0.08] backdrop-blur-xl sm:p-9"
            >

                {{-- Card glow --}}
                <div
                    class="pointer-events-none absolute -right-20 -top-20 h-48 w-48 rounded-full bg-emerald-100/70 blur-3xl"
                ></div>

                <div
                    class="pointer-events-none absolute -bottom-24 -left-20 h-48 w-48 rounded-full bg-teal-50/80 blur-3xl"
                ></div>

                {{-- Top accent --}}
                <div
                    class="absolute left-8 right-8 top-0 h-px bg-gradient-to-r from-transparent via-emerald-300/70 to-transparent"
                ></div>


                <div class="relative z-10">

                    {{-- =================================================
                         INTRO
                    ================================================== --}}

                    <div class="mb-7">

                        <div class="mb-3 flex items-center gap-2">

                            <span
                                class="h-2 w-2 rounded-full bg-emerald-500"
                            ></span>

                            <span
                                class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-700"
                            >
                                Selamat datang
                            </span>

                        </div>

                        <h1
                            class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[1.7rem]"
                        >
                            Masuk ke workspace Anda
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Gunakan akun terdaftar untuk mengelola komunikasi
                            Klinik Pratama UNIMUS.
                        </p>

                    </div>


                    {{-- =================================================
                         LOGIN FORM
                    ================================================== --}}

                    {{ $slot }}

                </div>

            </div>


            {{-- =====================================================
                 FOOTER
            ====================================================== --}}

            <div class="mt-6 text-center">

                <div class="inline-flex items-center gap-2 text-xs text-slate-400">

                    <svg
                        class="h-3.5 w-3.5 text-emerald-600"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 3 5 6v5.5c0 4.6 3 8.7 7 10.2 4-1.5 7-5.6 7-10.2V6l-7-3Z"
                        />
                    </svg>

                    <span>
                        Akses terbatas untuk pengguna terdaftar
                    </span>

                </div>

                <p class="mt-2 text-[11px] text-slate-400">
                    &copy; {{ date('Y') }} Klinik Pratama UNIMUS
                </p>

            </div>

        </main>

    </div>

</body>
</html>