@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 24px; max-width: 600px;">
        <h3 style="margin-bottom: 20px;">Edit Buku</h3>
        <form method="POST" action="{{ route('admin.buku.update', $buku->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Judul Buku *</label>
                <input type="text" name="judul" value="{{ $buku->judul }}" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Penulis *</label>
                <input type="text" name="penulis" value="{{ $buku->penulis }}" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Penerbit</label>
                <input type="text" name="penerbit" value="{{ $buku->penerbit }}"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Sinopsis Buku</label>
                <textarea name="deskripsi" rows="4" placeholder="Tuliskan ringkasan cerita, isi, atau gambaran buku di sini..."
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px; resize: vertical;">{{ $buku->deskripsi }}</textarea>
                <small style="color: #666;">Kosongkan jika tidak ingin menambahkan sinopsis.</small>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Stok *</label>
                <input type="number" name="stok" min="1" value="{{ $buku->stok }}" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            </div>

            {{-- TAMBAHKAN FIELD KATEGORI DI SINI --}}
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Kategori</label>
                <select name="kategori_id"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ $buku->kategori_id == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Cover Buku</label>
                @if ($coverUrl = $buku->cover_url)
                    <div style="margin-bottom: 10px;">
                        <img src="{{ $coverUrl }}" alt="Cover {{ $buku->judul }}" loading="lazy" decoding="async"
                            style="width: 100px; height: 140px; object-fit: cover; object-position: center; border-radius: 8px; border: 1px solid #d6e1b9;">
                    </div>
                @endif
                <input type="file" name="cover" accept="image/*"
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                <small style="color: #666;">Kosongkan jika tidak ingin mengubah cover</small>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit"
                    style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">Update</button>
                <a href="{{ route('admin.buku.index') }}"
                    style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px;">Kembali</a>
            </div>
        </form>
    </div>
@endsection
