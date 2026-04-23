@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 24px; max-width: 500px;">
    <h3 style="margin-bottom: 20px;">Tambah Kategori Baru</h3>
    <form method="POST" action="{{ route('admin.kategori.store') }}">
        @csrf
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Nama Kategori</label>
            <input type="text" name="nama" required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Deskripsi</label>
            <textarea name="deskripsi" rows="3" style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;"></textarea>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">Simpan</button>
            <a href="{{ route('admin.kategori.index') }}" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px;">Kembali</a>
        </div>
    </form>
</div>
@endsection