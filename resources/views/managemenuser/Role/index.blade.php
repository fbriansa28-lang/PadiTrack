<x-app-layout>
    <x-slot name="header">Role</x-slot>

    <div style="display: flex; flex-direction: column; gap: 20px;">

        <div>
            <p style="font-size: 14px; color: #0e0e0e; margin: 4px 0 0;">Kelola semua role sistem</p>
        </div>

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

        @can('create role')
        <div>
            <a href="{{ route('roles.create') }}" style="
                display: inline-flex; align-items: center; gap: 7px;
                padding: 10px 18px; border-radius: 8px;
                background: #2d6a0a; color: #ffffff;
                font-size: 13px; font-weight: 600; text-decoration: none;
                font-family: 'Figtree', sans-serif; white-space: nowrap;
                transition: background 0.15s;
            "
            onmouseover="this.style.background='#1e4a0e'"
            onmouseout="this.style.background='#2d6a0a'">
                <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Role
            </a>
        </div>
        @endcan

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
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em;">Permission</th>
                        <th style="padding: 12px 20px; text-align: left; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em; width: 180px;">Created</th>
                        <th style="padding: 12px 20px; text-align: center; font-size: 11px; font-weight: 700; color: #e8f5dc; text-transform: uppercase; letter-spacing: 0.08em; width: 160px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr style="border-bottom: 1px solid rgba(90, 160, 40, 0.08); transition: background 0.15s;"
                            onmouseover="this.style.background='#e8f5dc'"
                            onmouseout="this.style.background='transparent'">

                            <td style="padding: 13px 20px; font-size: 13px; color: #0e0e0e;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="padding: 13px 20px;">
                                <span style="
                                    display: inline-block; padding: 3px 10px;
                                    color: #0e0e0e; font-size: 14px; font-weight: 500;
                                ">{{ $role->name }}</span>
                            </td>

                            <td style="padding: 13px 20px;">
                                <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                    @forelse($role->permissions as $perm)
                                        <span style="
                                            display: inline-block; padding: 2px 8px;
                                            background: #eaf3de; color: #2d6a0a;
                                            border: 1px solid rgba(90,160,40,0.3);
                                            border-radius: 20px; font-size: 11px; font-weight: 500;
                                        ">{{ $perm->name }}</span>
                                    @empty
                                        <span style="font-size: 12px; color: #aac48a;">—</span>
                                    @endforelse
                                </div>
                            </td>

                            <td style="padding: 13px 20px; font-size: 12px; color: #0e0e0e;">
                                {{ $role->created_at->format('d M, Y') }}
                            </td>

                            <td style="padding: 13px 20px; text-align: center;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">

                                    @can('edit role')
                                    <a href="{{ route('roles.edit', $role->id) }}" style="
                                        display: flex; align-items: center; gap: 5px;
                                        padding: 6px 12px; border-radius: 6px;
                                        background: #eaf3de; color: #2d6a0a;
                                        border: 1px solid rgba(90, 160, 40, 0.35);
                                        font-size: 12px; font-weight: 500; text-decoration: none;
                                        transition: all 0.15s;
                                    "
                                    onmouseover="this.style.background='#d4eab8'; this.style.borderColor='#3d8a1a'"
                                    onmouseout="this.style.background='#eaf3de'; this.style.borderColor='rgba(90,160,40,0.35)'">
                                        <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    @endcan

                                    @can('delete role')
                                    <form action="{{ route('roles.destroy', $role->id) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="
                                            display: flex; align-items: center; gap: 5px;
                                            padding: 6px 12px; border-radius: 6px;
                                            background: #fef2f2; color: #b91c1c;
                                            border: 1px solid rgba(220, 38, 38, 0.3);
                                            font-size: 12px; font-weight: 500; cursor: pointer;
                                            font-family: 'Figtree', sans-serif; transition: all 0.15s;
                                        "
                                        onmouseover="this.style.background='#fee2e2'; this.style.borderColor='#dc2626'"
                                        onmouseout="this.style.background='#fef2f2'; this.style.borderColor='rgba(220,38,38,0.3)'">
                                            <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                    @endcan

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 48px; text-align: center;">
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                                    <svg style="width:32px;height:32px;color:#aac48a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span style="font-size: 13px; color: #7a9a60;">Belum ada role.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($roles->hasPages())
                <div style="padding: 14px 20px;">
                    {{ $roles->links() }}
                </div>
            @endif

        </div>

    </div>
</x-app-layout>