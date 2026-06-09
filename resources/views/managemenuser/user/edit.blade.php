<x-app-layout>
    <x-slot name="header">Edit User</x-slot>

    <div style="display: flex; flex-direction: column; gap: 20px;">

        <div style="display: flex; align-items: center; justify-content: space-between;">
            <p style="font-size: 14px; color: #0e0e0e; margin: 4px 0 0;">Edit data dan role pengguna</p>
            <a href="{{ route('users.index') }}" style="
                display: inline-flex; align-items: center; gap: 6px;
                padding: 8px 16px; border-radius: 8px;
                background: #f0f7e8; color: #5a8a3a;
                border: 1px solid rgba(90,160,40,0.3);
                font-size: 12px; font-weight: 500; text-decoration: none;
                font-family: 'Figtree', sans-serif; transition: all 0.15s;
            "
            onmouseover="this.style.background='#e8f5dc'; this.style.color='#2d6a0a'"
            onmouseout="this.style.background='#f0f7e8'; this.style.color='#5a8a3a'">
                <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back
            </a>
        </div>

        @if($errors->any())
            <div style="
                padding: 14px 16px; border-radius: 10px;
                background: #fef2f2; border: 1px solid rgba(220,38,38,0.3);
                color: #b91c1c; font-size: 13px;
            ">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-weight: 600;">
                    <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Ada masalah dengan input Anda:
                </div>
                <ul style="margin: 0; padding-left: 20px; display: flex; flex-direction: column; gap: 4px;">
                    @foreach($errors->all() as $error)
                        <li style="font-size: 12px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: flex; flex-direction: column; gap: 16px;">

                {{-- Name --}}
                <div style="background: #dbf0c3; border: 1px solid rgba(90,160,40,0.2); border-radius: 12px; padding: 20px;">
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px;">
                        Nama
                    </label>
                    <input type="text" name="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama..."
                        style="
                            background: #e7f0dd;
                            border: 1px solid {{ $errors->has('name') ? 'rgba(220,38,38,0.5)' : 'rgba(90,160,40,0.3)' }};
                            border-radius: 8px; padding: 10px 14px;
                            font-size: 13px; color: #1e4a0e; outline: none;
                            width: 100%; max-width: 420px; box-sizing: border-box;
                            font-family: 'Figtree', sans-serif; transition: border-color 0.15s;
                        "
                        onfocus="this.style.borderColor='#3d8a1a'"
                        onblur="this.style.borderColor='{{ $errors->has('name') ? 'rgba(220,38,38,0.5)' : 'rgba(90,160,40,0.3)' }}'">
                    @error('name')
                        <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#b91c1c;margin-top:6px;">
                            <svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Email --}}
                <div style="background: #dbf0c3; border: 1px solid rgba(90,160,40,0.2); border-radius: 12px; padding: 20px;">
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px;">
                        Email
                    </label>
                    <input type="text" name="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Masukkan email..."
                        style="
                            background: #e7f0dd;
                            border: 1px solid {{ $errors->has('email') ? 'rgba(220,38,38,0.5)' : 'rgba(90,160,40,0.3)' }};
                            border-radius: 8px; padding: 10px 14px;
                            font-size: 13px; color: #1e4a0e; outline: none;
                            width: 100%; max-width: 420px; box-sizing: border-box;
                            font-family: 'Figtree', sans-serif; transition: border-color 0.15s;
                        "
                        onfocus="this.style.borderColor='#3d8a1a'"
                        onblur="this.style.borderColor='{{ $errors->has('email') ? 'rgba(220,38,38,0.5)' : 'rgba(90,160,40,0.3)' }}'">
                    @error('email')
                        <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#b91c1c;margin-top:6px;">
                            <svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Role --}}
                <div style="background: #dbf0c3; border: 1px solid rgba(90,160,40,0.2); border-radius: 12px; padding: 20px;">
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 14px;">
                        Role
                    </label>

                    @if($roles->isNotEmpty())
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;" id="role-wrapper">
                            @foreach($roles as $role)
                                @php $isActive = $hasRoles->contains($role->id); @endphp
                                <label for="role-{{ $role->id }}"
                                    id="label-{{ $role->id }}"
                                    style="
                                        display: flex; align-items: center; gap: 8px;
                                        padding: 8px 16px; border-radius: 20px;
                                        background: {{ $isActive ? '#eaf3de' : '#e7f0dd' }};
                                        border: 1px solid {{ $isActive ? '#3d8a1a' : 'rgba(90,160,40,0.25)' }};
                                        cursor: pointer; transition: all 0.2s;
                                        font-size: 12px; font-weight: {{ $isActive ? '600' : '500' }};
                                        color: {{ $isActive ? '#2d6a0a' : '#7a9a60' }};
                                    ">
                                    <input
                                        type="radio"
                                        class="role-radio"
                                        id="role-{{ $role->id }}"
                                        name="role"
                                        value="{{ $role->name }}"
                                        {{ $isActive ? 'checked' : '' }}
                                        style="display: none;"
                                    >
                                    <svg id="check-{{ $role->id }}" style="
                                        width:13px; height:13px; flex-shrink:0;
                                        display: {{ $isActive ? 'block' : 'none' }};
                                        color: #2d6a0a;
                                    " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ ucfirst($role->name) }}
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Actions --}}
                <div style="display: flex; align-items: center; gap: 8px; justify-content: flex-end;">
                    <a href="{{ route('users.index') }}" style="
                        display: inline-flex; align-items: center; gap: 6px;
                        padding: 8px 16px; border-radius: 8px;
                        background: #f0f7e8; color: #5a8a3a;
                        border: 1px solid rgba(90,160,40,0.3);
                        font-size: 12px; font-weight: 500; text-decoration: none;
                        font-family: 'Figtree', sans-serif; transition: all 0.15s;
                    "
                    onmouseover="this.style.background='#e8f5dc'; this.style.color='#2d6a0a'"
                    onmouseout="this.style.background='#f0f7e8'; this.style.color='#5a8a3a'">
                        <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Batal
                    </a>

                    <button type="submit" style="
                        display: flex; align-items: center; gap: 7px;
                        padding: 10px 24px; border-radius: 8px; border: none;
                        background: #2d6a0a; color: #ffffff;
                        font-size: 13px; font-weight: 600; cursor: pointer;
                        font-family: 'Figtree', sans-serif; transition: background 0.15s;
                    "
                    onmouseover="this.style.background='#1e4a0e'"
                    onmouseout="this.style.background='#2d6a0a'">
                        <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update User
                    </button>
                </div>

            </div>
        </form>

    </div>

    <script>
        document.querySelectorAll('#role-wrapper label').forEach(function(label) {
            label.addEventListener('click', function() {
                const radio = this.querySelector('.role-radio');
                if (!radio) return;

                // Reset semua
                document.querySelectorAll('.role-radio').forEach(function(r) {
                    const rid = r.id.replace('role-', '');
                    const lbl = document.getElementById('label-' + rid);
                    const chk = document.getElementById('check-' + rid);
                    if (lbl) {
                        lbl.style.background   = '#e7f0dd';
                        lbl.style.borderColor  = 'rgba(90,160,40,0.25)';
                        lbl.style.color        = '#7a9a60';
                        lbl.style.fontWeight   = '500';
                    }
                    if (chk) chk.style.display = 'none';
                });

                // Aktifkan yang diklik
                const id = radio.id.replace('role-', '');
                const activeLbl = document.getElementById('label-' + id);
                const activeChk = document.getElementById('check-' + id);
                if (activeLbl) {
                    activeLbl.style.background  = '#eaf3de';
                    activeLbl.style.borderColor = '#3d8a1a';
                    activeLbl.style.color       = '#2d6a0a';
                    activeLbl.style.fontWeight  = '600';
                }
                if (activeChk) activeChk.style.display = 'block';
            });
        });
    </script>

</x-app-layout>