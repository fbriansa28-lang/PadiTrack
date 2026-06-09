<header class="app-topbar" style="
    background: #1e4a0e;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 1px 8px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px 0 0;
    position: relative;
    z-index: 50;
    height: 56px;
">

    <div style="display: flex; align-items: center; flex-shrink: 0;">

        {{-- Hamburger Button --}}
        <button class="hamburger-btn" id="hamburgerBtn" onclick="toggleSidebar()" title="Toggle Sidebar">
            <span></span>
            <span></span>
            <span></span>
        </button>

        {{-- Logo --}}
        <a style="display: flex; align-items: center; margin-left: 8px;">
            <img
                src="{{ asset('image/logo.png') }}"
                alt="{{ config('app.name') }} Logo"
                style="height: 48px; width: auto; display: block; filter: brightness(0) invert(1);"
            >
        </a>
    </div>

    <div style="flex: 1; max-width: 360px; margin: 0 48px;">
        <div style="
            display: flex; align-items: center;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px; padding: 0 12px; gap: 8px;
        ">
            <svg style="width:15px; height:15px; color:#a3e07a; flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" placeholder="Search..." style="
                background: transparent; border: none; outline: none;
                color: #e8f5dc; font-size: 13px; padding: 8px 0;
                width: 100%; font-family: 'Figtree', sans-serif;
            "/>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 16px;">

        <button style="
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px; width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: #a3e07a; transition: all 0.2s;
        "
        onmouseover="this.style.background='rgba(255,255,255,0.18)'; this.style.borderColor='rgba(255,255,255,0.35)'"
        onmouseout="this.style.background='rgba(255,255,255,0.08)'; this.style.borderColor='rgba(255,255,255,0.15)'">
            <svg style="width:16px; height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
        </button>

        <div style="width: 1px; height: 24px; background: rgba(255, 255, 255, 0.15);"></div>

        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button style="
                    display: flex; align-items: center; gap: 10px;
                    background: transparent; border: none; cursor: pointer;
                    padding: 6px 10px; border-radius: 8px; transition: background 0.2s;
                "
                onmouseover="this.style.background='rgba(255,255,255,0.1)'"
                onmouseout="this.style.background='transparent'">
                    <div style="
                        width: 32px; height: 32px; border-radius: 50%;
                        background: linear-gradient(135deg, #5ab529, #a3e07a);
                        display: flex; align-items: center; justify-content: center;
                        font-size: 13px; font-weight: 700; color: #1e4a0e; flex-shrink: 0;
                    ">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span style="font-size: 13px; font-weight: 600; color: #f0fce8; white-space: nowrap;">
                        {{ Auth::user()->name }}
                    </span>
                    <svg style="width:14px; height:14px; color:#a3e07a;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd"/>
                    </svg>
                </button>
            </x-slot>
            <x-slot name="content">
                <x-dropdown-link :href="route('profile.index')">Profile</x-dropdown-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>

    </div>

</header>