<x-guest-layout>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="
            background: #ffffff;
            border: 1px solid rgba(90, 160, 40, 0.2);
            box-shadow: 0 8px 32px rgba(30, 74, 14, 0.12);
            border-radius: 1rem;
            padding: 1.25rem 1.5rem;
            position: relative;
        ">

            {{-- Tombol Back --}}
            <a
                href="{{ url('/') }}"
                style="
                    position: absolute;
                    top: 1.25rem;
                    left: 1.25rem;
                    color: #5a8a3a;
                    display: inline-flex;
                    align-items: center;
                "
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7 7-7m-7 7h18"/>
                </svg>
            </a>

            {{-- Judul --}}
            <div class="mb-4" style="border-bottom: 1px solid rgba(90, 160, 40, 0.15); padding-bottom: 1rem; padding-top: 1.25rem;">
                <h2 style="font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 600; color: #1e4a0e;">
                    Masuk ke Akun
                </h2>
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" style="color: #3a6020; font-size: 0.78rem; font-weight: 500;" />
                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username"
                    style="border-color: rgba(90, 160, 40, 0.35); color: #1e3a10;"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" style="color: #3a6020; font-size: 0.78rem; font-weight: 500;" />
                <x-text-input
                    id="password"
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    style="border-color: rgba(90, 160, 40, 0.35); color: #1e3a10;"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- Remember Me & Forgot Password --}}
            <div class="flex items-center justify-between mt-2 mb-6">
                <label for="remember_me" class="inline-flex items-center">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="rounded shadow-sm"
                        name="remember"
                        style="accent-color: #3d8a1a;"
                    >
                    <span class="ms-2 text-sm" style="color: #4a7030;">{{ __('Ingat saya') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm underline"
                        style="color: #3d8a1a;"
                    >
                        {{ __('Lupa password?') }}
                    </a>
                @endif
            </div>

            {{-- Submit --}}
            <x-primary-button class="w-full justify-center" style="background: #2d6a0a; border-color: #2d6a0a; color: #ffffff; padding-top: 0.65rem; padding-bottom: 0.65rem;">
                {{ __('Masuk') }}
            </x-primary-button>

            {{-- Register --}}
            <p class="mt-4 text-center text-sm" style="color: #4a7030;">
                Belum punya akun?
                <a href="{{ route('register.customer') }}" style="color: #2d6a0a; font-weight: 500;">
                    Daftar sekarang
                </a>
            </p>

        </div>

    </form>

</x-guest-layout>