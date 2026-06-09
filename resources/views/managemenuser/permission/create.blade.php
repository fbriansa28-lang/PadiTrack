@can('create permission')
<div style="
    background: #dbf0c3;
    border: 1px solid rgba(90, 160, 40, 0.2);
    box-shadow: 0 4px 16px rgba(30, 74, 14, 0.06);
    border-radius: 12px;
    overflow: hidden;
">
    <form action="{{ route('permissions.store') }}" method="POST">
        @csrf
        <div style="padding: 20px; display: flex; align-items: flex-start; gap: 12px; flex-wrap: wrap;">

            <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 6px;">
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan Nama Permission, contoh: edit user"
                    style="
                        background: #e7f0dd;
                        border: 1px solid {{ $errors->has('name') ? 'rgba(220,38,38,0.5)' : 'rgba(90,160,40,0.3)' }};
                        border-radius: 8px; padding: 10px 14px;
                        font-size: 12px; color: #1e4a0e; outline: none;
                        width: 100%; box-sizing: border-box;
                        font-family: 'Figtree', sans-serif;
                    "
                    onfocus="this.style.borderColor='#3d8a1a'"
                    onblur="this.style.borderColor='{{ $errors->has('name') ? 'rgba(220,38,38,0.5)' : 'rgba(90,160,40,0.3)' }}'"
                />
                @error('name')
                    <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:#b91c1c;">
                        <svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" style="
                display: flex; align-items: center; gap: 7px;
                padding: 10px 18px; border-radius: 8px; border: none;
                background: #2d6a0a; color: #ffffff;
                font-size: 13px; font-weight: 600; cursor: pointer;
                font-family: 'Figtree', sans-serif; white-space: nowrap;
                transition: background 0.15s;
            "
            onmouseover="this.style.background='#1e4a0e'"
            onmouseout="this.style.background='#2d6a0a'">
                <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan
            </button>

        </div>
    </form>
</div>
@endcan