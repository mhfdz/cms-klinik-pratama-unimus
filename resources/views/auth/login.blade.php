<x-guest-layout>

    {{-- Session Status --}}
    <x-auth-session-status
        class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"
        :status="session('status')"
    />

    {{-- Login Form --}}
    <form
        method="POST"
        action="{{ route('login') }}"
        x-data="{
            showPassword: false,
            submitting: false
        }"
        @submit="submitting = true"
        class="space-y-5"
    >
        @csrf

        {{-- Email --}}
        <div>
            <x-input-label
                for="email"
                :value="__('Alamat email')"
                class="text-sm font-semibold text-slate-700"
            />

            <x-text-input
                id="email"
                class="mt-2 block w-full rounded-xl border-slate-300 px-3.5 py-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 transition focus:border-emerald-600 focus:ring-emerald-600"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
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
            <div class="flex items-center justify-between gap-4">

                <x-input-label
                    for="password"
                    :value="__('Password')"
                    class="text-sm font-semibold text-slate-700"
                />

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm font-semibold text-emerald-700 transition hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    >
                        Lupa password?
                    </a>
                @endif

            </div>

            <div class="relative mt-2">

                <x-text-input
                    id="password"
                    class="block w-full rounded-xl border-slate-300 py-3 pl-3.5 pr-12 text-sm text-slate-900 shadow-sm transition focus:border-emerald-600 focus:ring-emerald-600"
                    x-bind:type="showPassword ? 'text' : 'password'"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                />

                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500"
                    x-bind:aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                >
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
                            d="M10.6 5.7A9.8 9.8 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a16.4 16.4 0 0 1-3 3.8"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6.2 6.2A16.7 16.7 0 0 0 2.5 12S6 18.5 12 18.5a9.6 9.6 0 0 0 3.1-.5"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9.9 9.9a3 3 0 0 0 4.2 4.2"
                        />
                    </svg>
                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2 text-sm text-rose-600"
            />
        </div>


        {{-- Remember Me --}}
        <div>
            <label
                for="remember_me"
                class="inline-flex cursor-pointer items-center gap-2.5"
            >
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-emerald-700 shadow-sm focus:ring-emerald-600"
                >

                <span class="text-sm text-slate-600">
                    Ingat saya di perangkat ini
                </span>
            </label>
        </div>


        {{-- Login Button --}}
        <div class="pt-1">

            <button
                type="submit"
                class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-700 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-emerald-700/15 transition hover:bg-emerald-800 hover:shadow-xl hover:shadow-emerald-700/20 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70"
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

                <span x-text="submitting ? 'Memproses...' : 'Masuk ke CMS'">
                    Masuk ke CMS
                </span>
            </button>

        </div>

    </form>


    {{-- Register --}}
    @if (Route::has('register'))
        <div class="mt-6 border-t border-slate-100 pt-5 text-center">

            <p class="text-sm text-slate-500">
                Belum memiliki akun?

                <a
                    href="{{ route('register') }}"
                    class="ml-1 font-semibold text-emerald-700 transition hover:text-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                >
                    Daftar sekarang
                </a>
            </p>

        </div>
    @endif

</x-guest-layout>