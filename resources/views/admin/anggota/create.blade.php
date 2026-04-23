@extends('layouts.admin')

@section('title', 'Tambah Anggota')

@section('content')
<div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 24px; max-width: 500px;">
    <h3 style="margin-bottom: 20px;">Tambah Anggota Baru</h3>
    <form method="POST" action="{{ route('admin.anggota.store') }}">
        @csrf
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Nama Lengkap</label>
            <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">Simpan</button>
            <a href="{{ route('admin.anggota.index') }}" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px;">Kembali</a>
        </div>
    </form>
</div>
@endsection