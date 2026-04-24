@extends('layouts.admin')

@section('title', 'Edit Anggota')

@section('content')
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 24px; max-width: 500px;">
        <h3 style="margin-bottom: 20px;">Edit Anggota</h3>
        <form method="POST" action="{{ route('admin.anggota.update', $anggota->id) }}">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $anggota->name) }}" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Email</label>
                <input type="email" name="email" value="{{ old('email', $anggota->email) }}" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Password (kosongkan jika tidak diubah)</label>
                <input type="password" name="password"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Role</label>
                <select name="role" id="roleSelect" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px; background: white;">
                    <option value="peminjam" {{ old('role', $anggota->role) === 'peminjam' ? 'selected' : '' }}>Peminjam
                    </option>
                    <option value="admin" {{ old('role', $anggota->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div id="statusWrapper"
                style="margin-bottom: 15px; display: {{ old('role', $anggota->role) === 'peminjam' ? 'block' : 'none' }};">
                <label style="display: block; margin-bottom: 5px;">Status</label>
                <select name="status" id="statusSelect"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px; background: white;">
                    <option value="">Pilih status</option>
                    <option value="siswa" {{ old('status', $anggota->status) === 'siswa' ? 'selected' : '' }}>Siswa
                    </option>
                    <option value="guru" {{ old('status', $anggota->status) === 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="lainnya" {{ old('status', $anggota->status) === 'lainnya' ? 'selected' : '' }}>Lainnya
                    </option>
                </select>
                <small style="display: block; margin-top: 6px; color: #7a8c6e;">Field ini hanya dipakai untuk role
                    peminjam.</small>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="submit"
                    style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">Update</button>
                <a href="{{ route('admin.anggota.index') }}"
                    style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px;">Kembali</a>
            </div>
        </form>
    </div>

    <script>
        (function() {
            const roleSelect = document.getElementById('roleSelect');
            const statusWrapper = document.getElementById('statusWrapper');
            const statusSelect = document.getElementById('statusSelect');

            function toggleStatusField() {
                const isPeminjam = roleSelect.value === 'peminjam';
                statusWrapper.style.display = isPeminjam ? 'block' : 'none';
                statusSelect.disabled = !isPeminjam;
                statusSelect.required = isPeminjam;
            }

            roleSelect.addEventListener('change', toggleStatusField);
            toggleStatusField();
        })();
    </script>
@endsection
