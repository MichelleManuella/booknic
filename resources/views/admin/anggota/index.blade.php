@extends('layouts.admin')

@section('title', 'Kelola Anggota')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>👥 Daftar Akun</h3>
        <a href="{{ route('admin.anggota.create') }}"
            style="background: #5B7E3C; color: white; padding: 8px 16px; text-decoration: none; border-radius: 8px;">+ Tambah
            Akun</a>
    </div>

    <div
        style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 14px 16px; margin-bottom: 20px; color: #7a8c6e; font-size: 13px; line-height: 1.6;">
        Admin bisa membuat akun admin lain langsung dari sini. Role admin dilindungi agar tidak bisa dihapus.
    </div>

    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #cdddb8;">
                    <th style="padding: 14px; text-align: left;">No</th>
                    <th style="padding: 14px; text-align: left;">Nama</th>
                    <th style="padding: 14px; text-align: left;">Email</th>
                    <th style="padding: 14px; text-align: left;">Role</th>
                    <th style="padding: 14px; text-align: left;">Status</th>
                    <th style="padding: 14px; text-align: left;">Bergabung</th>
                    <th style="padding: 14px; text-align: left;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($anggota as $index => $item)
                    <tr style="border-bottom: 1px solid #cdddb8;">
                        <td style="padding: 14px;">{{ $index + 1 }}</td>
                        <td style="padding: 14px;">{{ $item->name }}</td>
                        <td style="padding: 14px;">{{ $item->email }}</td>
                        <td style="padding: 14px;">
                            @if ($item->role === 'admin')
                                <span
                                    style="display: inline-block; background: rgba(91,126,60,0.12); color: #5B7E3C; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;">Admin</span>
                            @else
                                <span
                                    style="display: inline-block; background: rgba(122,140,110,0.12); color: #7a8c6e; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;">Peminjam</span>
                            @endif
                        </td>
                        <td style="padding: 14px;">
                            @if ($item->role === 'peminjam')
                                <span
                                    style="display: inline-block; background: rgba(232, 240, 219, 0.95); color: #5B7E3C; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; text-transform: capitalize;">{{ $item->status ?? '-' }}</span>
                            @else
                                <span style="color: #9aa58b;">-</span>
                            @endif
                        </td>
                        <td style="padding: 14px;">{{ $item->created_at->format('d/m/Y') }}</td>
                        <td style="padding: 14px;">
                            <a href="{{ route('admin.anggota.edit', $item->id) }}"
                                style="background: #ffc107; color: black; padding: 4px 10px; text-decoration: none; border-radius: 5px; display: inline-block;">Edit</a>
                            @if ($item->role === 'admin')
                                <span
                                    style="display: inline-block; margin-left: 6px; padding: 4px 10px; border-radius: 5px; background: #eef4db; color: #5B7E3C; font-size: 12px;">Dilindungi</span>
                            @else
                                <form action="{{ route('admin.anggota.destroy', $item->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" data-swal-confirm="Yakin hapus anggota ini?"
                                        data-swal-title="Hapus Anggota" data-swal-icon="warning"
                                        data-swal-confirm-text="Ya, hapus" data-swal-confirm-color="#C44545"
                                        style="background: #C44545; color: white; border: none; padding: 4px 10px; border-radius: 5px; cursor: pointer;">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
