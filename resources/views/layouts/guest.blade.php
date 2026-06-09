<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AgriSistem') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:500,600|dm-sans:400,500&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .auth-bg {
            background-color: #f0f7eb;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(90, 160, 40, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(60, 130, 20, 0.06) 0%, transparent 40%);
            font-family: 'DM Sans', sans-serif;
        }

        .auth-logo-img {
            width: 250px;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.1));
        }

        .auth-footer {
            font-size: 0.82rem;
            color: rgba(30, 74, 14, 0.5);
            letter-spacing: 1px;
        }
    </style>
</head>

<body class="font-sans text-gray-900 antialiased">

    <div class="auth-bg min-h-screen flex flex-col sm:justify-center items-center py-10 px-4 sm:py-16 relative">

        <div class="relative z-10 w-full flex flex-col sm:justify-center items-center">

            <div class="flex flex-col items-center mb-6">
                <img
                    src="{{ asset('image/logo-moto.png') }}"
                    alt="{{ config('app.name') }} Logo"
                    class="auth-logo-img"
                >
            </div>

            <div class="w-full sm:max-w-md px-4 sm:px-0 overflow-hidden sm:rounded-2xl relative">
                {{ $slot }}
            </div>

            <p class="auth-footer mt-16 relative z-10">
                &copy; {{ date('Y') }} {{ config('app.name', 'AgriSistem') }} &middot; Sistem Pertanian Cerdas
            </p>

        </div>

    </div>

</body>
</html>