<x-app-layout>
    <x-slot name="header">Roles</x-slot>

    <div style="display: flex; flex-direction: column; gap: 20px;">

        <div style="display: flex; align-items: center; justify-content: space-between;">
            <p style="font-size: 14px; color: #0e0e0e; margin: 4px 0 0;"> Ubah role sistem</p>
            <a href="{{ route('roles.index') }}" style="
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

        @if ($errors->any())
            <div style="
                padding: 14px 16px; border-radius: 10px;
                background: #fef2f2; border: 1px solid rgba(220,38,38,0.3); color: #b91c1c; font-size: 13px;
            ">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-weight: 600;">
                    <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Ada masalah dengan input Anda:
                </div>
                <ul style="margin: 0; padding-left: 20px; display: flex; flex-direction: column; gap: 4px;">
                    @foreach ($errors->all() as $error)
                        <li style="font-size: 12px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: flex; flex-direction: column; gap: 16px;">

                <div style="background: #dbf0c3; border: 1px solid rgba(90,160,40,0.2); border-radius: 12px; padding: 20px;">
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px;">
                        Nama Role
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $role->name) }}"
                        placeholder="Masukkan nama role"
                        style="
                            background: #e7f0dd;
                            border: 1px solid {{ $errors->has('name') ? 'rgba(220,38,38,0.5)' : 'rgba(90,160,40,0.3)' }};
                            border-radius: 8px; padding: 10px 14px;
                            font-size: 13px; color: #1e4a0e; outline: none;
                            width: 100%; box-sizing: border-box;
                            font-family: 'Figtree', sans-serif; transition: border-color 0.15s;
                        "
                        onfocus="this.style.borderColor='#3d8a1a'"
                        onblur="this.style.borderColor='{{ $errors->has('name') ? 'rgba(220,38,38,0.5)' : 'rgba(90,160,40,0.3)' }}'"
                    />
                    @error('name')
                        <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#b91c1c;margin-top:6px;">
                            <svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div style="background: #dbf0c3; border: 1px solid rgba(90,160,40,0.2); border-radius: 12px; padding: 20px;">

                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; flex-wrap: wrap;">
                        <label style="font-size: 12px; font-weight: 600; color: #3a6020; text-transform: uppercase; letter-spacing: 0.08em; white-space: nowrap;">
                            Permissions
                        </label>

                        <div style="display: flex; align-items: center; gap: 8px; flex: 1; justify-content: flex-end;">
                            <div style="position: relative; max-width: 240px; width: 100%;">
                                <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:13px;height:13px;color:#7a9a60;pointer-events:none;"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z"/>
                                </svg>
                                <input
                                    type="text"
                                    id="searchPermission"
                                    placeholder="Cari permission..."
                                    oninput="filterPermissions(this.value)"
                                    style="
                                        width: 100%; box-sizing: border-box;
                                        background: #e7f0dd; border: 1px solid rgba(90,160,40,0.3);
                                        border-radius: 8px; padding: 7px 14px 7px 32px;
                                        font-size: 12px; color: #1e4a0e; outline: none;
                                        font-family: 'Figtree', sans-serif; transition: border-color 0.15s;
                                    "
                                    onfocus="this.style.borderColor='#3d8a1a'"
                                    onblur="this.style.borderColor='rgba(90,160,40,0.3)'"
                                />
                            </div>

                            <button type="button" id="toggleAllBtn" onclick="toggleAll()" style="
                                padding: 7px 14px; border-radius: 8px;
                                background: #eaf3de; color: #2d6a0a;
                                border: 1px solid rgba(90,160,40,0.35);
                                font-size: 12px; cursor: pointer; white-space: nowrap;
                                font-family: 'Figtree', sans-serif; transition: all 0.15s;"
                            onmouseover="this.style.background='#d4eab8'"
                            onmouseout="this.style.background='#eaf3de'">
                                Select All
                            </button>
                        </div>
                    </div>

                    @error('permission')
                        <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#b91c1c;margin-bottom:12px;">
                            <svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror

                    @if ($permissions->isNotEmpty())
                        <div id="permissionGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 8px;">
                            @foreach ($permissions as $permission)
                                <label
                                    data-name="{{ strtolower($permission->name) }}"
                                    style="
                                        display: flex; align-items: center; gap: 10px;
                                        padding: 10px 14px; border-radius: 8px;
                                        background: #e7f0dd;
                                        border: 1px solid {{ $hasRoles->contains($permission->name) ? '#3d8a1a' : 'rgba(90,160,40,0.25)' }};
                                        cursor: pointer; transition: border-color 0.15s;
                                    "
                                    onmouseover="this.style.borderColor='#3d8a1a'"
                                    onmouseout="this.style.borderColor=this.querySelector('input').checked ? '#3d8a1a' : 'rgba(90,160,40,0.25)'">
                                    <input
                                        type="checkbox"
                                        name="permission[]"
                                        value="{{ $permission->name }}"
                                        id="permission-{{ $permission->id }}"
                                        class="perm-checkbox"
                                        {{ $hasRoles->contains($permission->name) ? 'checked' : '' }}
                                        style="width: 15px; height: 15px; cursor: pointer; accent-color: #2d6a0a; flex-shrink: 0;"
                                        onchange="this.closest('label').style.borderColor = this.checked ? '#3d8a1a' : 'rgba(90,160,40,0.25)'; syncBtn()"
                                    />
                                    <span style="font-size: 12px; color: #3a6020; font-weight: 500;">
                                        {{ $permission->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <div id="emptySearch" style="display:none; text-align: center; padding: 24px;">
                            <svg style="width:24px;height:24px;color:#aac48a;margin:0 auto 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z"/>
                            </svg>
                            <span style="font-size: 13px; color: #7a9a60;">Permission tidak ditemukan.</span>
                        </div>
                    @else
                        <div style="text-align: center; padding: 24px;">
                            <span style="font-size: 13px; color: #7a9a60;">Belum ada permission tersedia.</span>
                        </div>
                    @endif
                </div>

                <div style="display: flex; align-items: center; gap: 8px; justify-content: flex-end;">
                    <a href="{{ route('roles.index') }}" style="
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
                        Update Role
                    </button>
                </div>

            </div>
        </form>

    </div>

    <script>
        function syncBtn() {
            const checkboxes = document.querySelectorAll('.perm-checkbox');
            const btn = document.getElementById('toggleAllBtn');
            const allChecked = [...checkboxes].every(cb => cb.checked);
            btn.textContent = allChecked ? 'Deselect All' : 'Select All';
        }
        function toggleAll() {
            const visible = [...document.querySelectorAll('.perm-checkbox')].filter(cb => cb.closest('label').style.display !== 'none');
            const allChecked = visible.every(cb => cb.checked);
            visible.forEach(cb => {
                cb.checked = !allChecked;
                cb.closest('label').style.borderColor = cb.checked ? '#3d8a1a' : 'rgba(90,160,40,0.25)';
            });
            syncBtn();
        }
        function filterPermissions(query) {
            const labels = document.querySelectorAll('#permissionGrid label');
            const empty = document.getElementById('emptySearch');
            const q = query.toLowerCase().trim();
            let visible = 0;
            labels.forEach(label => {
                const match = (label.getAttribute('data-name') || '').includes(q);
                label.style.display = match ? 'flex' : 'none';
                if (match) visible++;
            });
            empty.style.display = visible === 0 ? 'block' : 'none';
            syncBtn();
        }
        document.querySelectorAll('.perm-checkbox').forEach(cb => {
            cb.closest('label').style.borderColor = cb.checked ? '#3d8a1a' : 'rgba(90,160,40,0.25)';
        });
        syncBtn();
    </script>

</x-app-layout>