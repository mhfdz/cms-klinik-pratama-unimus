<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        {{ config('app.name', 'CMS Klinik Pratama UNIMUS') }}
        | {{ $title ?? 'Dashboard' }}
    </title>

    {{-- Favicon --}}
    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/branding/favicon.png') }}"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 font-sans text-slate-900 antialiased">

    <div
        x-data="{ sidebarOpen: false }"
        class="min-h-screen lg:flex"
    >

        {{-- Sidebar --}}
        <x-admin.sidebar />

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">

            {{-- Navbar --}}
            <x-admin.navbar />

            {{-- Main Content --}}
            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">

                <div class="mx-auto w-full max-w-7xl">

                    @isset($header)
                        <div class="mb-6">
                            {{ $header }}
                        </div>
                    @endisset

                    {{ $slot }}

                </div>

            </main>

        </div>

    </div>

</body>
</html>