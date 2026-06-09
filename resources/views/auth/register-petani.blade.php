<x-guest-layout>

    <form method="POST" action="{{ route('register.petani') }}">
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
                    Buat Akun Petani
                </h2>
                <p style="font-size: 0.78rem; color: #5a8a3a; margin-top: 0.2rem;">
                    Daftar dan mulai kelola lahan Anda
                </p>
            </div>

            {{-- Name --}}
            <div class="mb-3">
                <x-input-label for="name" :value="__('Nama')" style="color: #3a6020; font-size: 0.75rem; font-weight: 500;" />
                <x-text-input
                    id="name"
                    class="block mt-1 w-full"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    style="border-color: rgba(90, 160, 40, 0.35); color: #1e3a10;"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <x-input-label for="email" :value="__('Email')" style="color: #3a6020; font-size: 0.75rem; font-weight: 500;" />
                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    style="border-color: rgba(90, 160, 40, 0.35); color: #1e3a10;"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <x-input-label for="password" :value="__('Password')" style="color: #3a6020; font-size: 0.75rem; font-weight: 500;" />
                <x-text-input
                    id="password"
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    style="border-color: rgba(90, 160, 40, 0.35); color: #1e3a10;"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            {{-- Confirm Password --}}
            <div class="mb-3">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" style="color: #3a6020; font-size: 0.75rem; font-weight: 500;" />
                <x-text-input
                    id="password_confirmation"
                    class="block mt-1 w-full"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    style="border-color: rgba(90, 160, 40, 0.35); color: #1e3a10;"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
            </div>

            {{-- Submit --}}
            <div class="mt-4">
                <x-primary-button class="w-full justify-center" style="background: #2d6a0a; border-color: #2d6a0a; color: #ffffff; padding-top: 0.65rem; padding-bottom: 0.65rem;">
                    {{ __('Daftar') }}
                </x-primary-button>
            </div>

            {{-- Login --}}
            <p class="mt-3 text-center text-sm" style="color: #4a7030;">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="color: #2d6a0a; font-weight: 500;">
                    Masuk sekarang
                </a>
            </p>

            <p class="mt-3 text-center text-sm" style="color: #4a7030;">
                Daftar sebagai
                <a href="{{ route('register.customer') }}" style="color: #2d6a0a; font-weight: 500;">
                    Customer
                </a>
            </p>
        </div>

    </form>

</x-guest-layout>