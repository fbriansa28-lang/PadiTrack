{{-- resources/views/managemenuser/permission/edit.blade.php --}}
<style>
    #editModal {
        display: none; position: fixed; inset: 0; z-index: 9999;
        align-items: center; justify-content: center;
    }
    #editModal.open { display: flex; }
    #editModalBackdrop {
        position: absolute; inset: 0;
        background: rgba(14, 40, 5, 0.45);
        backdrop-filter: blur(3px);
        animation: fadeIn 0.18s ease;
    }
    #editModalBox {
        position: relative; z-index: 1;
        width: 100%; max-width: 520px; margin: 16px;
        animation: slideUp 0.2s ease;
    }
    @keyframes fadeIn  { from { opacity: 0 } to { opacity: 1 } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(16px) } to { opacity: 1; transform: translateY(0) } }
</style>

<div id="editModal" role="dialog" aria-modal="true">
    <div id="editModalBackdrop" onclick="closeEditModal()"></div>

    <div id="editModalBox">

        {{-- Error area --}}
        <div id="editModalError" style="
            display: none; padding: 14px 16px; border-radius: 10px; margin-bottom: 20px;
            background: #fef2f2; border: 1px solid rgba(220, 38, 38, 0.3); color: #b91c1c;
            font-size: 13px;
        ">
            <div style="display: flex; align-items: center; gap: 8px; font-weight: 600; margin-bottom: 8px;">
                <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Ada masalah dengan input Anda:
            </div>
            <ul id="editModalErrorList" style="margin: 0; padding-left: 20px; display: flex; flex-direction: column; gap: 4px;"></ul>
        </div>

        <div style="
            background: #f0f7e8;
            border: 1px solid rgba(90, 160, 40, 0.2);
            box-shadow: 0 4px 16px rgba(30, 74, 14, 0.06);
            border-radius: 12px; overflow: hidden;
        ">
            <div style="padding: 16px 20px; border-bottom: 1px solid rgba(90, 160, 40, 0.15); display: flex; align-items: center; gap: 10px;">
                <div style="
                    width: 32px; height: 32px; border-radius: 8px;
                    background: #eaf3de; display: flex; align-items: center; justify-content: center;
                ">
                    <svg style="width:16px;height:16px;color:#2d6a0a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </div>
                <span style="font-size: 14px; font-weight: 600; color: #0e0e0e;">Form Edit Permission</span>
            </div>

            <div style="padding: 24px;">
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label style="font-size: 13px; font-weight: 600; color: #3a6020; letter-spacing: 0.03em;">
                        Nama Permission
                    </label>
                    <input
                        type="text"
                        id="editPermissionName"
                        placeholder="Contoh: create-user, edit-post, delete-comment"
                        style="
                            background: #e7f0dd;
                            border: 1px solid rgba(90,160,40,0.3);
                            border-radius: 8px; padding: 10px 14px;
                            font-size: 13px; color: #1e4a0e; outline: none;
                            width: 100%; box-sizing: border-box;
                            font-family: 'Figtree', sans-serif; transition: border-color 0.15s;
                        "
                        onfocus="this.style.borderColor='#3d8a1a'"
                        onblur="this.style.borderColor='rgba(90,160,40,0.3)'"
                    />
                    <p style="font-size: 11px; color: #7a9a60; margin: 0;">
                        Minimal 3 karakter. Gunakan format lowercase dengan tanda hubung (contoh: <span style="color:#3a6020;">edit-user</span>).
                    </p>
                </div>
            </div>

            <div style="
                padding: 16px 24px; border-top: 1px solid rgba(90, 160, 40, 0.15);
                display: flex; align-items: center; gap: 10px;
            ">
                <button id="editModalSubmit" onclick="submitEditModal()" type="button" style="
                    display: flex; align-items: center; gap: 7px;
                    padding: 9px 20px; border-radius: 8px; border: none;
                    background: #2d6a0a; color: #e7f0dd;
                    font-size: 13px; font-weight: 600; cursor: pointer;
                    font-family: 'Figtree', sans-serif; transition: background 0.15s;
                "
                onmouseover="this.style.background='#1e4a0e'"
                onmouseout="this.style.background='#2d6a0a'">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span id="editModalSubmitText">Update Permission</span>
                </button>

                <button onclick="closeEditModal()" type="button" style="
                    display: flex; align-items: center; gap: 7px;
                    padding: 9px 16px; border-radius: 8px;
                    background: transparent; color: #7a9a60;
                    border: 1px solid rgba(90, 160, 40, 0.25);
                    font-size: 13px; font-weight: 500; cursor: pointer;
                    font-family: 'Figtree', sans-serif; transition: all 0.15s;
                "
                onmouseover="this.style.background='#eaf3de'; this.style.color='#2d6a0a'"
                onmouseout="this.style.background='transparent'; this.style.color='#7a9a60'">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Batal
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    let _editId = null;

    function openEditModal(id, name) {
        _editId = id;
        document.getElementById('editPermissionName').value = name;
        document.getElementById('editModalError').style.display = 'none';
        document.getElementById('editModalErrorList').innerHTML = '';
        document.getElementById('editModal').classList.add('open');
        setTimeout(() => document.getElementById('editPermissionName').focus(), 150);
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.remove('open');
        _editId = null;
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeEditModal(); });

    async function submitEditModal() {
        const name    = document.getElementById('editPermissionName').value.trim();
        const btn     = document.getElementById('editModalSubmit');
        const label   = document.getElementById('editModalSubmitText');
        const errBox  = document.getElementById('editModalError');
        const errList = document.getElementById('editModalErrorList');

        errBox.style.display = 'none';
        errList.innerHTML = '';

        if (name.length < 3) {
            errList.innerHTML = '<li>Nama permission minimal 3 karakter.</li>';
            errBox.style.display = 'block';
            return;
        }

        btn.disabled = true;
        label.textContent = 'Menyimpan…';

        try {
            const token = document.querySelector('meta[name="csrf-token"]').content;

            const res = await fetch(`{{ url('permissions') }}/${_editId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new URLSearchParams({ _method: 'PUT', name }),
            });

            if (res.ok) {
                window.location.reload();
            } else {
                const data = await res.json().catch(() => ({}));
                const errors = data.errors
                    ? Object.values(data.errors).flat()
                    : [data.message || 'Terjadi kesalahan. Coba lagi.'];
                errList.innerHTML = errors.map(e => `<li>${e}</li>`).join('');
                errBox.style.display = 'block';
            }
        } catch {
            errList.innerHTML = '<li>Koneksi gagal. Periksa jaringan Anda.</li>';
            errBox.style.display = 'block';
        } finally {
            btn.disabled = false;
            label.textContent = 'Update Permission';
        }
    }
</script>