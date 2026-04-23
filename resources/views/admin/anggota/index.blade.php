@extends('layouts.admin')

@section('title', 'Kelola Anggota')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3>👥 Daftar Anggota (Peminjam)</h3>
    <a href="{{ route('admin.anggota.create') }}" style="background: #5B7E3C; color: white; padding: 8px 16px; text-decoration: none; border-radius: 8px;">+ Tambah Anggota</a>
</div>

<div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid #cdddb8;">
                <th style="padding: 14px; text-align: left;">No</th>
                <th style="padding: 14px; text-align: left;">Nama</th>
                <th style="padding: 14px; text-align: left;">Email</th>
                <th style="padding: 14px; text-align: left;">Bergabung</th>
                <th style="padding: 14px; text-align: left;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($anggota as $index => $item)
            <tr style="border-bottom: 1px solid #cdddb8;">
                <td style="padding: 14px;">{{ $index + 1 }}</td>
                <td style="padding: 14px;">{{ $item->name }}</td>
                <td style="padding: 14px;">{{ $item->email }}</td>
                <td style="padding: 14px;">{{ $item->created_at->format('d/m/Y') }}</td>
                <td style="padding: 14px;">
                    <a href="{{ route('admin.anggota.edit', $item->id) }}" style="background: #ffc107; color: black; padding: 4px 10px; text-decoration: none; border-radius: 5px; display: inline-block;">Edit</a>
                    <form action="{{ route('admin.anggota.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin hapus anggota ini?')" style="background: #C44545; color: white; border: none; padding: 4px 10px; border-radius: 5px; cursor: pointer;">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection