<x-app-layout>
    <x-slot name="header">Profile</x-slot>

    <div style="display: flex; justify-content: center; width: 100%;">

        <div style="width: 100%; max-width: 720px; display: flex; flex-direction: column; gap: 20px;">

            {{-- Alert Status --}}
            @if(session('status') === 'profile-updated')
                <div style="
                    padding: 12px 16px; border-radius: 8px;
                    background: #eaf3de; border: 1px solid rgba(90,160,40,0.35);
                    color: #2d6a0a; font-size: 13px; display: flex; align-items: center; gap: 8px;
                ">
                    <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Profil berhasil diperbarui.
                </div>
            @endif

            @if(session('status') === 'password-updated')
                <div style="
                    padding: 12px 16px; border-radius: 8px;
                    background: #eaf3de; border: 1px solid rgba(90,160,40,0.35);
                    color: #2d6a0a; font-size: 13px; display: flex; align-items: center; gap: 8px;
                ">
                    <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Password berhasil diperbarui.
                </div>
            @endif

            {{-- Section: Info Profil --}}
            <div style="
                background: #dbf0c3;
                border: 1px solid rgba(90,160,40,0.2);
                box-shadow: 0 4px 16px rgba(30,74,14,0.06);
                border-radius: 12px; overflow: hidden;
            ">
                <div style="padding: 16px 20px; border-bottom: 1px solid rgba(90,160,40,0.15); background: #2d6a0a;">
                    <h2 style="font-size: 14px; font-weight: 600; color: #f0fdf4; margin: 0;">Informasi Profil</h2>
                    <p style="font-size: 12px; color: #bbf7d0; margin: 4px 0 0;">Perbarui nama dan email akun Anda.</p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                    @csrf
                    @method('PATCH')

                    {{-- Avatar --}}
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="
                            width: 56px; height: 56px; border-radius: 50%;
                            background: linear-gradient(135deg, #4ade80, #16a34a);
                            display: flex; align-items: center; justify-content: center;
                            font-size: 20px; font-weight: 700; color: white; flex-shrink: 0;
                        ">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p style="font-size: 14px; font-weight: 600; color: #1e4a0e; margin: 0;">{{ Auth::user()->name }}</p>
                            <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-top: 4px;">
                                @foreach(Auth::user()->roles as $role)
                                    <span style="
                                        display: inline-block; padding: 2px 8px;
                                        background: #eaf3de; color: #2d6a0a;
                                        border: 1px solid rgba(90,160,40,0.3);
                                        border-radius: 20px; font-size: 11px; font-weight: 500;
                                    ">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Name --}}
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.06em;">Nama</label>
                        <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required
                            style="
                                background: #e7f0dd; border: 1px solid rgba(90,160,40,0.3);
                                border-radius: 8px; padding: 9px 14px;
                                font-size: 13px; color: #1e4a0e; outline: none;
                                font-family: 'Figtree', sans-serif; width: 100%; box-sizing: border-box;
                                transition: border-color 0.2s;
                            "
                            onfocus="this.style.borderColor='#3d8a1a'"
                            onblur="this.style.borderColor='rgba(90,160,40,0.3)'"
                        />
                        @error('name')
                            <span style="font-size: 12px; color: #b91c1c;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.06em;">Email</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required
                            style="
                                background: #e7f0dd; border: 1px solid rgba(90,160,40,0.3);
                                border-radius: 8px; padding: 9px 14px;
                                font-size: 13px; color: #1e4a0e; outline: none;
                                font-family: 'Figtree', sans-serif; width: 100%; box-sizing: border-box;
                                transition: border-color 0.2s;
                            "
                            onfocus="this.style.borderColor='#3d8a1a'"
                            onblur="this.style.borderColor='rgba(90,160,40,0.3)'"
                        />
                        @error('email')
                            <span style="font-size: 12px; color: #b91c1c;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: flex; justify-content: flex-end;">
                        <button type="submit" style="
                            padding: 8px 20px; border-radius: 8px;
                            background: #2d6a0a; color: #ffffff; border: none;
                            font-size: 13px; font-weight: 600; cursor: pointer;
                            font-family: 'Figtree', sans-serif; transition: background 0.2s;
                        "
                        onmouseover="this.style.background='#1e4a0e'"
                        onmouseout="this.style.background='#2d6a0a'">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Section: Ganti Password --}}
            <div style="
                background: #dbf0c3;
                border: 1px solid rgba(90,160,40,0.2);
                box-shadow: 0 4px 16px rgba(30,74,14,0.06);
                border-radius: 12px; overflow: hidden;
            ">
                <div style="padding: 16px 20px; border-bottom: 1px solid rgba(90,160,40,0.15); background: #2d6a0a;">
                    <h2 style="font-size: 14px; font-weight: 600; color: #f0fdf4; margin: 0;">Ganti Password</h2>
                    <p style="font-size: 12px; color: #bbf7d0; margin: 4px 0 0;">Gunakan password yang kuat dan unik.</p>
                </div>

                <form method="POST" action="{{ route('password.update') }}" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.06em;">Password Saat Ini</label>
                        <input type="password" name="current_password" autocomplete="current-password"
                            style="
                                background: #e7f0dd; border: 1px solid rgba(90,160,40,0.3);
                                border-radius: 8px; padding: 9px 14px;
                                font-size: 13px; color: #1e4a0e; outline: none;
                                font-family: 'Figtree', sans-serif; width: 100%; box-sizing: border-box;
                                transition: border-color 0.2s;
                            "
                            onfocus="this.style.borderColor='#3d8a1a'"
                            onblur="this.style.borderColor='rgba(90,160,40,0.3)'"
                        />
                        @error('current_password', 'updatePassword')
                            <span style="font-size: 12px; color: #b91c1c;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.06em;">Password Baru</label>
                        <input type="password" name="password" autocomplete="new-password"
                            style="
                                background: #e7f0dd; border: 1px solid rgba(90,160,40,0.3);
                                border-radius: 8px; padding: 9px 14px;
                                font-size: 13px; color: #1e4a0e; outline: none;
                                font-family: 'Figtree', sans-serif; width: 100%; box-sizing: border-box;
                                transition: border-color 0.2s;
                            "
                            onfocus="this.style.borderColor='#3d8a1a'"
                            onblur="this.style.borderColor='rgba(90,160,40,0.3)'"
                        />
                        @error('password', 'updatePassword')
                            <span style="font-size: 12px; color: #b91c1c;">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label style="font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.06em;">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password"
                            style="
                                background: #e7f0dd; border: 1px solid rgba(90,160,40,0.3);
                                border-radius: 8px; padding: 9px 14px;
                                font-size: 13px; color: #1e4a0e; outline: none;
                                font-family: 'Figtree', sans-serif; width: 100%; box-sizing: border-box;
                                transition: border-color 0.2s;
                            "
                            onfocus="this.style.borderColor='#3d8a1a'"
                            onblur="this.style.borderColor='rgba(90,160,40,0.3)'"
                        />
                        @error('password_confirmation', 'updatePassword')
                            <span style="font-size: 12px; color: #b91c1c;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: flex; justify-content: flex-end;">
                        <button type="submit" style="
                            padding: 8px 20px; border-radius: 8px;
                            background: #2d6a0a; color: #ffffff; border: none;
                            font-size: 13px; font-weight: 600; cursor: pointer;
                            font-family: 'Figtree', sans-serif; transition: background 0.2s;
                        "
                        onmouseover="this.style.background='#1e4a0e'"
                        onmouseout="this.style.background='#2d6a0a'">
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

</x-app-layout>