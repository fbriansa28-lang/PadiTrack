<x-app-layout>
    <x-slot name="header">Users</x-slot>

    <div style="display: flex; flex-direction: column; gap: 20px;">

        <div>
            <p style="font-size: 14px; color: #0e0e0e; margin: 4px 0 0;">Kelola semua pengguna sistem</p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div style="
                padding: 12px 16px; border-radius: 8px;
                background: #eaf3de; border: 1px solid rgba(90, 160, 40, 0.35);
                color: #2d6a0a; font-size: 13px; display: flex; align-items: center; gap: 8px;
            ">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <div style="
                padding: 12px 16px; border-radius: 8px;
                background: #fef2f2; border: 1px solid rgba(220, 38, 38, 0.3);
                color: #b91c1c; font-size: 13px; display: flex; align-items: center; gap: 8px;
            ">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- Search --}}
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
            <div style="position: relative; max-width: 260px; width: 100%;">
                <svg style="
                    position:absolute; left:10px; top:50%; transform:translateY(-50%);
                    width:13px; height:13px; color:#5a8a3a; pointer-events:none;
                " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z"/>
                </svg>
                <input
                    type="text"
                    id="searchUser"
                    placeholder="Cari user..."
                    oninput="filterUsers()"
                    style="
                        width: 100%; box-sizing: border-box;
                        background: #f4f7f0;
                        border: 1px solid rgba(90, 160, 40, 0.3);
                        border-radius: 8px;
                        padding: 9px 14px 9px 32px;
                        font-size: 12px; color: #1e3a10; outline: none;
                        font-family: 'Figtree', sans-serif;
                    "
                    onfocus="this.style.borderColor='#2d6a0a'"
                    onblur="this.style.borderColor='rgba(90, 160, 40, 0.3)'"
                />
            </div>
        </div>

        <style>
            nav[aria-label="Pagination Navigation"] span,
            nav[aria-label="Pagination Navigation"] a {
                background: #f4f7f0 !important;
                border-color: rgba(90, 160, 40, 0.25) !important;
                color: #5a8a3a !important;
            }
            nav[aria-label="Pagination Navigation"] a:hover {
                background: #eaf3de !important;
                border-color: rgba(90, 160, 40, 0.45) !important;
                color: #2d6a0a !important;
            }
            nav[aria-label="Pagination Navigation"] span[aria-current="page"] > span {
                background: #2d6a0a !important;
                border-color: #2d6a0a !important;
                color: #ffffff !important;
            }
            nav[aria-label="Pagination Navigation"] svg { color: #5a8a3a !important; }
            nav[aria-label="Pagination Navigation"] p   { color: #7a9a60 !important; font-size: 13px !important; }
        </style>

        {{-- Table --}}
        <div style="
            background: #dbf0c3;
            border: 1px solid rgba(90, 160, 40, 0.2);
            box-shadow: 0 4px 16px rgba(30, 74, 14, 0.06);
            border-radius: 12px;
            overflow: hidden;
        ">
            <table style="width: 100%; border-collapse: collapse;">

                <thead>
                    <tr style="background: #2d6a0a; border-bottom: 1px solid rgba(90, 160, 40, 0.2);">
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em; width: 60px;">#</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em;">Name</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em;">Role</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em;">Email</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em; width: 180px;">Created</th>
                        <th style="padding: 12px 20px; text-align: center; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em; width: 180px;">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($users as $user)
                        <tr
                            class="user-row"
                            data-name="{{ strtolower($user->name) }}"
                            data-email="{{ strtolower($user->email) }}"
                            data-role="{{ strtolower($user->roles->pluck('name')->implode(' ')) }}"
                            style="border-bottom: 1px solid rgba(90, 160, 40, 0.08); transition: background 0.15s;"
                            onmouseover="this.style.background='#e8f5dc'"
                            onmouseout="this.style.background='transparent'"
                        >

                            <td style="padding: 13px 20px; font-size: 13px; color: #0e0e0e;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="padding: 13px 20px; font-size: 13px; color: #0e0e0e;">
                                {{ $user->name }}
                            </td>

                            <td style="padding: 13px 20px;">
                                @foreach($user->roles as $role)
                                    <span style="
                                        display: inline-block; padding: 3px 10px;
                                        background: #eaf3de; color: #2d6a0a;
                                        border: 1px solid rgba(90,160,40,0.3);
                                        border-radius: 20px; font-size: 12px; font-weight: 500;
                                    ">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </td>

                            <td style="padding: 13px 20px; font-size: 13px; color: #3a6020;">
                                {{ $user->email }}
                            </td>

                            <td style="padding: 13px 20px; font-size: 12px; color: #0e0e0e;">
                                {{ $user->created_at->format('d M, Y') }}
                            </td>

                            <td style="padding: 13px 20px; text-align: center;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">

                                    @if(!$user->hasRole('Admin'))

                                        @can('edit user')
                                        <a
                                            href="{{ route('users.edit', $user->id) }}"
                                            style="
                                                display: flex; align-items: center; gap: 5px;
                                                padding: 6px 12px; border-radius: 6px;
                                                background: #eaf3de; color: #2d6a0a;
                                                border: 1px solid rgba(90, 160, 40, 0.35);
                                                font-size: 12px; font-weight: 500; text-decoration: none;
                                                transition: all 0.15s;
                                            "
                                            onmouseover="this.style.background='#d4eab8'; this.style.borderColor='#3d8a1a'"
                                            onmouseout="this.style.background='#eaf3de'; this.style.borderColor='rgba(90,160,40,0.35)'"
                                        >
                                            <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit
                                        </a>
                                        @endcan

                                        @can('delete user')
                                        <button
                                            onclick="deleteUser({{ $user->id }})"
                                            style="
                                                display: flex; align-items: center; gap: 5px;
                                                padding: 6px 12px; border-radius: 6px;
                                                background: #fef2f2; color: #b91c1c;
                                                border: 1px solid rgba(220, 38, 38, 0.3);
                                                font-size: 12px; font-weight: 500; cursor: pointer;
                                                font-family: 'Figtree', sans-serif; transition: all 0.15s;
                                            "
                                            onmouseover="this.style.background='#fee2e2'; this.style.borderColor='#dc2626'"
                                            onmouseout="this.style.background='#fef2f2'; this.style.borderColor='rgba(220,38,38,0.3)'"
                                        >
                                            <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                        @endcan

                                    @else

                                        <span style="
                                            display: flex; align-items: center; gap: 5px;
                                            padding: 6px 12px; border-radius: 6px;
                                            background: #f4f7f0; color: #7a9a60;
                                            border: 1px solid rgba(90, 160, 40, 0.2);
                                            font-size: 12px; font-weight: 500;
                                        ">
                                            Protected
                                        </span>

                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 48px; text-align: center;">
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                                    <svg style="width:32px;height:32px;color:#aac48a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span style="font-size: 13px; color: #7a9a60;">Belum ada user.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    {{-- Empty Search --}}
                    <tr id="emptyUsers" style="display:none;">
                        <td colspan="6" style="padding: 48px; text-align: center;">
                            <div style="display:flex; flex-direction:column; align-items:center; gap:8px;">
                                <svg style="width:28px;height:28px;color:#aac48a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M21 21l-4.35-4.35M17 11A6 6 0 111 11a6 6 0 0116 0z"/>
                                </svg>
                                <span style="font-size:13px; color:#7a9a60;">User tidak ditemukan.</span>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>

            @if ($users->hasPages())
                <div style="padding: 14px 20px;">
                    {{ $users->links() }}
                </div>
            @endif

        </div>

    </div>

    <script>
    function filterUsers() {
        const search = document.getElementById('searchUser').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.user-row');
        const empty = document.getElementById('emptyUsers');
        let visible = 0;

        rows.forEach(row => {
            const name  = row.dataset.name  || '';
            const email = row.dataset.email || '';
            const match = name.includes(search) || email.includes(search);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        empty.style.display = visible === 0 ? '' : 'none';
    }
    </script>

</x-app-layout>