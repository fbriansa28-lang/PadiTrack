<x-app-layout>
    <x-slot name="header">Profile</x-slot>

    <div style="display: flex; justify-content: center; width: 100%;">

        <div style="width: 100%; max-width: 720px;">

            {{-- Header Card --}}
            <div style="
                background: #dbf0c3;
                border: 1px solid rgba(90,160,40,0.2);
                box-shadow: 0 4px 16px rgba(30,74,14,0.06);
                border-radius: 14px;
                overflow: hidden;
                margin-bottom: 20px;
            ">
                <div style="
                    background: #2d6a0a;
                    padding: 24px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 20px;
                    flex-wrap: wrap;
                ">
                    <div style="display: flex; align-items: center; gap: 18px;">

                        {{-- Avatar --}}
                        <div style="
                            width: 72px; height: 72px; border-radius: 50%;
                            background: linear-gradient(135deg, #4ade80, #16a34a);
                            display: flex; align-items: center; justify-content: center;
                            color: white; font-size: 26px; font-weight: 700; flex-shrink: 0;
                            border: 3px solid rgba(255,255,255,0.3);
                        ">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        {{-- Info --}}
                        <div>
                            <h2 style="margin: 0; font-size: 22px; font-weight: 700; color: #f0fdf4;">
                                {{ Auth::user()->name }}
                            </h2>
                            <p style="margin: 6px 0 0; font-size: 13px; color: #bbf7d0;">
                                {{ Auth::user()->email }}
                            </p>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px;">
                                @foreach(Auth::user()->roles as $role)
                                    <span style="
                                        padding: 4px 10px; border-radius: 999px;
                                        background: rgba(255,255,255,0.15);
                                        color: #f0fdf4;
                                        border: 1px solid rgba(255,255,255,0.25);
                                        font-size: 11px; font-weight: 600;
                                    ">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Button Edit --}}
                    <a href="{{ route('profile.edit') }}" style="
                        display: inline-flex; align-items: center; gap: 8px;
                        padding: 10px 18px; border-radius: 8px;
                        background: rgba(255,255,255,0.15); color: #f0fdf4;
                        border: 1px solid rgba(255,255,255,0.25);
                        text-decoration: none; font-size: 13px; font-weight: 600;
                        transition: 0.2s;
                    "
                    onmouseover="this.style.background='rgba(255,255,255,0.25)'"
                    onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Profile
                    </a>
                </div>

                {{-- Detail --}}
                <div style="padding: 24px; display: flex; flex-direction: column; gap: 14px;">

                    {{-- Nama --}}
                    <div style="
                        background: #e7f0dd;
                        border: 1px solid rgba(90,160,40,0.25);
                        border-radius: 10px; padding: 18px;
                    ">
                        <p style="margin: 0 0 6px; font-size: 11px; color: #3a6020; text-transform: uppercase; letter-spacing: .08em; font-weight: 600;">
                            Nama
                        </p>
                        <p style="margin: 0; font-size: 14px; font-weight: 500; color: #1e4a0e;">
                            {{ Auth::user()->name }}
                        </p>
                    </div>

                    {{-- Email --}}
                    <div style="
                        background: #e7f0dd;
                        border: 1px solid rgba(90,160,40,0.25);
                        border-radius: 10px; padding: 18px;
                    ">
                        <p style="margin: 0 0 6px; font-size: 11px; color: #3a6020; text-transform: uppercase; letter-spacing: .08em; font-weight: 600;">
                            Email
                        </p>
                        <p style="margin: 0; font-size: 14px; font-weight: 500; color: #1e4a0e;">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>