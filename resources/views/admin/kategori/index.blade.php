@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>📂 Kelola Kategori Buku</h3>
        <a href="{{ route('admin.kategori.create') }}"
            style="background: #5B7E3C; color: white; padding: 8px 16px; text-decoration: none; border-radius: 8px;">+ Tambah
            Kategori</a>
    </div>

    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #cdddb8;">
                    <th style="padding: 14px;">No</th>
                    <th style="padding: 14px;">Nama Kategori</th>
                    <th style="padding: 14px;">Slug</th>
                    <th style="padding: 14px;">Jumlah Buku</th>
                    <th style="padding: 14px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategoris as $index => $kategori)
                    <tr style="border-bottom: 1px solid #cdddb8;">
                        <td style="padding: 14px;">{{ $index + 1 }}</td>
                        <td style="padding: 14px;">{{ $kategori->nama }}</td>
                        <td style="padding: 14px;">{{ $kategori->slug }}</td>
                        <td style="padding: 14px;">{{ $kategori->bukus_count }}</td>
                        <td style="padding: 14px;">
                            <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                                style="background: #ffc107; color: black; padding: 4px 10px; text-decoration: none; border-radius: 5px;">Edit</a>
                            <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" data-swal-confirm="Yakin hapus kategori ini?"
                                    data-swal-title="Hapus Kategori" data-swal-icon="warning"
                                    data-swal-confirm-text="Ya, hapus" data-swal-confirm-color="#C44545"
                                    style="background: #C44545; color: white; border: none; padding: 4px 10px; border-radius: 5px; cursor: pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
