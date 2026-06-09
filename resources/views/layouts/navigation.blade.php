<aside class="app-sidebar" style="
    background: #1e4a0e;
    border-right: 1px solid rgba(255, 255, 255, 0.08);
    display: flex;
    flex-direction: column;
">

    <style>
        .menu-item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 11px;
            min-height: 38px;
            border-radius: 7px;
            border: none;
            outline: none;
            text-decoration: none;
            box-sizing: border-box;
            font-size: 13px;
            font-weight: 500;
            line-height: 1;
            transition: all .15s ease;
            font-family: 'Figtree', sans-serif;
            cursor: pointer;
        }
        .menu-left { display: flex; align-items: center; gap: 9px; }
        .menu-icon { width: 15px; height: 15px; flex-shrink: 0; opacity: .9; }

        .menu-default { color: #b8dfa0; border-left: 3px solid transparent; background: transparent; }
        .menu-default:hover { background: rgba(255, 255, 255, 0.1); color: #e8f5dc; }

        .menu-active { background: rgba(255, 255, 255, 0.15); color: #f0fce8; border-left: 3px solid #a3e07a; }

        .submenu-item {
            display: flex; align-items: center; gap: 8px;
            padding: 7px 10px; min-height: 34px; border-radius: 6px;
            text-decoration: none; font-size: 12px; font-weight: 500;
            line-height: 1; transition: all .15s ease; color: #b8dfa0;
        }
        .submenu-item:hover { background: rgba(255, 255, 255, 0.1); color: #e8f5dc; }
        .submenu-active { background: rgba(255, 255, 255, 0.15) !important; color: #f0fce8 !important; }

        .submenu-dot {
            width: 5px; height: 5px; border-radius: 9999px;
            background: currentColor; opacity: .6; flex-shrink: 0;
        }
        .menu-arrow {
            width: 15px; height: 15px; flex-shrink: 0;
            opacity: .9; transition: transform .2s ease;
        }
    </style>

    <nav style="flex: 1; padding: 16px 12px; display: flex; flex-direction: column; gap: 4px;">

        <p style="font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.35); letter-spacing: .12em; text-transform: uppercase; padding: 0 10px; margin: 0 0 10px 0;">
            Menu
        </p>

        <a href="{{ route('dashboard') }}"
        class="menu-item {{ request()->routeIs('dashboard') ? 'menu-active' : 'menu-default' }}">
            <div class="menu-left">
                <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Dashboard</span>
            </div>
        </a>

        @can ('kelola managemen user')
        @php
            $userMenuActive = request()->routeIs('users.*')
                        || request()->routeIs('permissions.*')
                        || request()->routeIs('roles.*');

            $permActive  = request()->routeIs('permissions.*');
            $roleActive  = request()->routeIs('roles.*');
            $usersActive = request()->routeIs('users.*');
        @endphp

        <div x-data="{ open: {{ $userMenuActive ? 'true' : 'false' }} }">

            <button @click="open = !open"
                    class="menu-item {{ $userMenuActive ? 'menu-active' : 'menu-default' }}">
                <div style="width: 100%; display: flex; align-items: center; justify-content: space-between;">
                    <div class="menu-left">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Manajemen User</span>
                    </div>
                    <svg :style="open ? 'transform:rotate(180deg)' : 'transform:rotate(0deg)'"
                        class="menu-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10l3 3 3-3"/>
                    </svg>
                </div>
            </button>

            <div x-show="open" x-transition
                style="margin-top: 4px; margin-left: 16px; padding-left: 12px; border-left: 1px solid rgba(255, 255, 255, 0.15); display: flex; flex-direction: column; gap: 3px;">

                @can ('view permission')
                <a href="{{ route('permissions.index') }}"
                class="submenu-item {{ $permActive ? 'submenu-active' : '' }}">
                    <span class="submenu-dot"></span>
                    <span>Permission</span>
                </a>
                @endcan

                @can('view role')
                <a href="{{ route('roles.index') }}"
                class="submenu-item {{ $roleActive ? 'submenu-active' : '' }}">
                    <span class="submenu-dot"></span>
                    <span>Role</span>
                </a>
                @endcan

                @can ('view user')
                <a href="{{ route('users.index') }}"
                class="submenu-item {{ $usersActive ? 'submenu-active' : '' }}">
                    <span class="submenu-dot"></span>
                    <span>Data User</span>
                </a>
                @endcan

            </div>
        </div>
        @endcan

        {{-- Kelola padi --}}
        <a
        class="menu-item {{ request()->routeIs('') ? 'menu-active' : 'menu-default' }}">

        <div class="menu-left">
            <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6M8 4h8a2 2 0 012 2v12a2 2 0 01-2 2H8a2 2 0 01-2-2V6a2 2 0 012-2z"/>
            </svg>
            <span>Kelola padi</span>
        </div>
        </a>

        {{-- hasil panen --}}
        <a
        class="menu-item {{ request()->routeIs('') ? 'menu-active' : 'menu-default' }}">

        <div class="menu-left">
            <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 21h8M12 17v4M7 4h10l-1 5a4 4 0 01-4 3 4 4 0 01-4-3L7 4z"/>
            </svg>
            <span>hasil panen</span>
        </div>
        </a>

    </nav>

</aside>