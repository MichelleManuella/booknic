@extends('layouts.admin')

@section('title', 'Data Buku')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>📖 Daftar Buku</h3>
        <a href="{{ route('admin.buku.create') }}"
            style="background: #5B7E3C; color: white; padding: 8px 16px; text-decoration: none; border-radius: 8px;">+ Tambah
            Buku</a>
    </div>

    <!-- FILTER & SEARCH -->
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('admin.buku.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap;">
            <div style="flex: 2;">
                <input type="text" name="search" placeholder="🔍 Cari judul atau penulis..."
                    value="{{ request()->get('search') }}"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="width: 200px;">
                <select name="kategori" style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                    <option value="">-- Semua Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}"
                            {{ request()->get('kategori') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit"
                    style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">🔍
                    Cari</button>
                <a href="{{ route('admin.buku.index') }}"
                    style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; display: inline-block;">Reset</a>
            </div>
        </form>
    </div>

    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #cdddb8;">
                    <th style="padding: 14px;">No</th>
                    <th style="padding: 14px;">Cover</th>
                    <th style="padding: 14px;">Judul</th>
                    <th style="padding: 14px;">Penulis</th>
                    <th style="padding: 14px;">Penerbit</th>
                    <th style="padding: 14px;">Kategori</th>
                    <th style="padding: 14px;">Stok</th>
                    <th style="padding: 14px;">Stok Tersedia</th>
                    <th style="padding: 14px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bukus as $index => $buku)
                    <tr style="border-bottom: 1px solid #cdddb8;">
                        <td style="padding: 14px;">{{ $index + 1 }}</td>
                        <td style="padding: 14px;">
                            @if ($coverUrl = $buku->cover_url)
                                <img src="{{ $coverUrl }}" alt="Cover {{ $buku->judul }}" loading="lazy"
                                    decoding="async"
                                    style="width: 64px; height: 88px; object-fit: cover; object-position: center; border-radius: 10px; border: 1px solid #d6e1b9; box-shadow: 0 8px 18px rgba(91,126,60,0.08);">
                            @else
                                <div
                                    style="width: 64px; height: 88px; background: linear-gradient(180deg, #eef4db, #f8fbe9); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; border: 1px solid #d6e1b9;">
                                    📖</div>
                            @endif
                        </td>
                        <td style="padding: 14px;">{{ $buku->judul }}</td>
                        <td style="padding: 14px;">{{ $buku->penulis }}</td>
                        <td style="padding: 14px;">{{ $buku->penerbit ?? '-' }}</td>
                        <td style="padding: 14px;">{{ $buku->kategori->nama ?? '-' }}</td>
                        <td style="padding: 14px;">{{ $buku->stok }}</td>
                        <td style="padding: 14px;">{{ $buku->stok_tersedia }}</td>
                        <td style="padding: 14px;">
                            <div style="display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                                <a href="{{ route('admin.buku.show', $buku->id) }}"
                                    style="background: #5B7E3C; color: white; padding: 4px 10px; text-decoration: none; border-radius: 5px;">Detail</a>
                                <a href="{{ route('admin.buku.edit', $buku->id) }}"
                                    style="background: #ffc107; color: black; padding: 4px 10px; text-decoration: none; border-radius: 5px;">Edit</a>
                                <form action="{{ route('admin.buku.destroy', $buku->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" data-swal-confirm="Yakin hapus buku ini?"
                                        data-swal-title="Hapus Buku" data-swal-icon="warning"
                                        data-swal-confirm-text="Ya, hapus" data-swal-confirm-color="#C44545"
                                        style="background: #C44545; color: white; border: none; padding: 4px 10px; border-radius: 5px; cursor: pointer;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div style="margin-top: 20px; display: flex; justify-content: center;">
        {{ $bukus->appends(request()->query())->links() }}
    </div>

@endsection
