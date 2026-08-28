<x-guest-layout>

    <form
        method="POST"
        action="{{ route('register') }}"
        x-data="{ showPassword: false, showPasswordConfirmation: false, submitting: false }"
        @submit="submitting = true"
        class="space-y-5"
    >
        @csrf

        {{-- Intro --}}
        <div class="mb-7">
            <div class="mb-3 flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-700">
                    Buat akun
                </span>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[1.7rem]">
                Daftarkan akun Anda
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Buat akun untuk mengakses dan mengelola
                Content Management System Klinik Pratama UNIMUS.
            </p>
        </div>


        {{-- Name --}}
        <div>
            <x-input-label
                for="name"
                :value="__('Nama lengkap')"
                class="text-sm font-semibold text-slate-700"
            />

            <x-text-input
                id="name"
                class="mt-2 block w-full rounded-xl border-slate-300 px-3.5 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:ring-emerald-600"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Nama lengkap"
            />

            <x-input-error
                :messages="$errors->get('name')"
                class="mt-2 text-sm text-rose-600"
            />
        </div>


        {{-- Email --}}
        <div>
            <x-input-label
                for="email"
                :value="__('Alamat email')"
                class="text-sm font-semibold text-slate-700"
            />

            <x-text-input
                id="email"
                class="mt-2 block w-full rounded-xl border-slate-300 px-3.5 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-600 focus:ring-emerald-600"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="nama@unimus.ac.id"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2 text-sm text-rose-600"
            />
        </div>


        {{-- Password --}}
        <div>
            <x-input-label
                for="password"
                :value="__('Password')"
                class="text-sm font-semibold text-slate-700"
            />

            <div class="relative mt-2">

                <x-text-input
                    id="password"
                    class="block w-full rounded-xl border-slate-300 py-3 pl-3.5 pr-12 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Masukkan password"
                />

                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500"
                    x-bind:aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                >
                    {{-- Eye --}}
                    <svg
                        x-show="!showPassword"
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
                            d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"
                        />

                        <circle
                            cx="12"
                            cy="12"
                            r="2.5"
                        />
                    </svg>

                    {{-- Eye off --}}
                    <svg
                        x-cloak
                        x-show="showPassword"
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
                            d="m3 3 18 18"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10.6 5.7A9.8 9.8 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a16.4 16.4 0 0 1-3 3.8M6.2 6.2A16.7 16.7 0 0 0 2.5 12S6 18.5 12 18.5a9.6 9.6 0 0 0 3.1-.5"
                        />
                    </svg>
                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2 text-sm text-rose-600"
            />
        </div>


        {{-- Confirm Password --}}
        <div>
            <x-input-label
                for="password_confirmation"
                :value="__('Konfirmasi password')"
                class="text-sm font-semibold text-slate-700"
            />

            <div class="relative mt-2">

                <x-text-input
                    id="password_confirmation"
                    class="block w-full rounded-xl border-slate-300 py-3 pl-3.5 pr-12 text-sm text-slate-900 shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                    x-bind:type="showPasswordConfirmation ? 'text' : 'password'"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                />

                <button
                    type="button"
                    @click="showPasswordConfirmation = !showPasswordConfirmation"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500"
                    x-bind:aria-label="showPasswordConfirmation ? 'Sembunyikan password' : 'Tampilkan password'"
                >
                    <svg
                        x-show="!showPasswordConfirmation"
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
                            d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"
                        />

                        <circle
                            cx="12"
                            cy="12"
                            r="2.5"
                        />
                    </svg>

                    <svg
                        x-cloak
                        x-show="showPasswordConfirmation"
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
                            d="m3 3 18 18"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10.6 5.7A9.8 9.8 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a16.4 16.4 0 0 1-3 3.8M6.2 6.2A16.7 16.7 0 0 0 2.5 12S6 18.5 12 18.5a9.6 9.6 0 0 0 3.1-.5"
                        />
                    </svg>
                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2 text-sm text-rose-600"
            />
        </div>


        {{-- Action --}}
        <div class="pt-1">

            <button
                type="submit"
                class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-700/15 transition duration-200 hover:bg-emerald-800 hover:shadow-xl hover:shadow-emerald-700/20 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70"
                x-bind:disabled="submitting"
            >

                <svg
                    x-cloak
                    x-show="submitting"
                    class="mr-2 h-4 w-4 animate-spin"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        d="M12 3a9 9 0 1 0 9 9"
                    />
                </svg>

                <span x-text="submitting ? 'Mendaftarkan...' : 'Buat akun'">
                    Buat akun
                </span>

            </button>

        </div>


        {{-- Login link --}}
        <div class="border-t border-slate-100 pt-5 text-center">

            <p class="text-sm text-slate-500">
                Sudah memiliki akun?

                <a
                    href="{{ route('login') }}"
                    class="font-semibold text-emerald-700 transition hover:text-emerald-800 focus:outline-none focus:underline"
                >
                    Masuk di sini
                </a>
            </p>

        </div>

    </form>

</x-guest-layout>