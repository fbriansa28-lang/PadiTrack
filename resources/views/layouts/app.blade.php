<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AgriSistem') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:500,600|dm-sans:400,500&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body { height: 100%; margin: 0; padding: 0; }

        .app-shell {
            display: grid;
            grid-template-rows: 56px 1fr;
            grid-template-columns: 240px 1fr;
            grid-template-areas:
                "topbar topbar"
                "sidebar main";
            height: 100vh;
            overflow: hidden;
            background: #f0f7eb;
            transition: grid-template-columns 0.25s ease;
        }

        .app-shell.sidebar-collapsed {
            grid-template-columns: 0px 1fr;
        }

        .app-topbar { grid-area: topbar; }

        .app-sidebar {
            grid-area: sidebar;
            overflow-y: auto;
            overflow-x: hidden;
            min-height: 0;
            background: #1e4a0e;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: width 0.25s ease, opacity 0.25s ease;
            width: 240px;
        }

        .app-shell.sidebar-collapsed .app-sidebar {
            width: 0;
            opacity: 0;
            pointer-events: none;
        }

        .app-main {
            grid-area: main;
            overflow-y: auto;
            min-height: 0;
            background: #f0f7eb;
        }

        .app-sidebar::-webkit-scrollbar { width: 4px; }
        .app-sidebar::-webkit-scrollbar-track { background: transparent; }
        .app-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }

        .app-main::-webkit-scrollbar { width: 6px; }
        .app-main::-webkit-scrollbar-track { background: transparent; }
        .app-main::-webkit-scrollbar-thumb { background: rgba(60, 130, 20, 0.25); border-radius: 4px; }

        .hamburger-btn {
            background: transparent;
            border: none;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            flex-shrink: 0;
            transition: background 0.2s;
            padding: 0;
            margin-left: 12px;
        }
        .hamburger-btn:hover { background: rgba(255,255,255,0.1); }
        .hamburger-btn span {
            display: block;
            width: 18px;
            height: 2px;
            background: #a3e07a;
            border-radius: 2px;
            transition: all 0.25s ease;
            transform-origin: center;
        }

        /* active = sidebar TERBUKA → tampilkan X (untuk menutup) */
        .hamburger-btn.active span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }
        .hamburger-btn.active span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }
        .hamburger-btn.active span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }
    </style>
</head>
<body style="font-family: 'DM Sans', sans-serif; background: #f0f7eb;">

<div class="app-shell" id="appShell">

    @include('layouts.navbar')

    @include('layouts.navigation')

    <div class="app-main">
        @isset($header)
            <header style="background: #e4f2d8; border-bottom: 1px solid rgba(90, 160, 40, 0.2); padding: 16px 24px;">
                <div style="color: #2d6a0a; font-size: 20px; font-weight: 500; letter-spacing: 0.05em; text-transform: uppercase; font-family: 'DM Sans', sans-serif;">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main style="padding: 24px;">
            {{ $slot }}
        </main>
    </div>

</div>

<script>
    const shell       = document.getElementById('appShell');
    const hamburger   = document.getElementById('hamburgerBtn');
    const STORAGE_KEY = 'sidebar_open';

    const savedState = localStorage.getItem(STORAGE_KEY);

    if (savedState === 'false') {
        // Sidebar tertutup → garis 3 (tidak ada class active)
        shell.classList.add('sidebar-collapsed');
    } else {
        // Sidebar terbuka (default) → X (ada class active)
        hamburger.classList.add('active');
    }

    function toggleSidebar() {
        const isCollapsed = shell.classList.toggle('sidebar-collapsed');
        // isCollapsed true  = sidebar baru ditutup → garis 3 (hapus active)
        // isCollapsed false = sidebar baru dibuka  → X (tambah active)
        hamburger.classList.toggle('active', !isCollapsed);
        localStorage.setItem(STORAGE_KEY, isCollapsed ? 'false' : 'true');
    }
</script>

</body>
</html>