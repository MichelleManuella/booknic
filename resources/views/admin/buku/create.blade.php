@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 24px; max-width: 600px;">
        <h3 style="margin-bottom: 20px;">Tambah Buku Baru</h3>
        <form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Judul Buku *</label>
                <input type="text" name="judul" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Penulis *</label>
                <input type="text" name="penulis" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Penerbit</label>
                <input type="text" name="penerbit"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Sinopsis Buku</label>
                <textarea name="deskripsi" rows="4" placeholder="Tuliskan ringkasan cerita, isi, atau gambaran buku di sini..."
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px; resize: vertical;">{{ old('deskripsi') }}</textarea>
                <small style="color: #666;">Sinopsis akan tampil di halaman detail buku.</small>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Stok *</label>
                <input type="number" name="stok" min="1" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>

            {{-- TAMBAHKAN FIELD KATEGORI DI SINI --}}
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Kategori</label>
                <select name="kategori_id"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Cover Buku</label>
                <input type="file" name="cover" accept="image/*"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                <small style="color: #666;">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit"
                    style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">Simpan</button>
                <a href="{{ route('admin.buku.index') }}"
                    style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px;">Kembali</a>
            </div>
        </form>
    </div>
@endsection
