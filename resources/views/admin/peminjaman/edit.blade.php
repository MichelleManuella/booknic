@extends('layouts.admin')

@section('title', 'Edit Peminjaman')

@section('content')
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 24px; max-width: 760px;">
        <h3 style="margin-bottom: 12px;">Edit Peminjaman</h3>
        <p style="margin-bottom: 20px; color: #7a8c6e;">Hanya peminjaman yang masih menunggu bisa diubah.</p>

        @if ($errors->any())
            <div
                style="background: #f8d7da; border: 1px solid #f1b0b7; color: #842029; padding: 12px 14px; border-radius: 10px; margin-bottom: 18px;">
                <strong>Periksa input:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div
                style="background: #f8d7da; border: 1px solid #f1b0b7; color: #842029; padding: 12px 14px; border-radius: 10px; margin-bottom: 18px;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.peminjaman.update', $peminjaman->id) }}">
            @csrf
            @method('PUT')

            @php
                $selectedUserId = (int) old('user_id', $peminjaman->user_id);
                $selectedBukuId = (int) old('buku_id', $peminjaman->buku_id);
            @endphp

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Peminjam *</label>
                <select name="user_id" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px; background: white;">
                    <option value="">-- Pilih Peminjam --</option>
                    @foreach ($peminjams as $peminjamUser)
                        <option value="{{ $peminjamUser->id }}"
                            {{ $selectedUserId === $peminjamUser->id ? 'selected' : '' }}>
                            {{ $peminjamUser->name }} - {{ $peminjamUser->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Buku *</label>
                <select name="buku_id" required
                    style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px; background: white;">
                    <option value="">-- Pilih Buku --</option>
                    @foreach ($bukus as $buku)
                        <option value="{{ $buku->id }}" {{ $selectedBukuId === $buku->id ? 'selected' : '' }}
                            @if ($buku->stok_tersedia < 1 && $selectedBukuId !== $buku->id) disabled @endif>
                            {{ $buku->judul }}
                            @if ($buku->kategori)
                                - {{ $buku->kategori->nama }}
                            @endif
                            (Stok tersedia: {{ $buku->stok_tersedia }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Tanggal Pinjam *</label>
                    <input type="date" name="tanggal_pinjam"
                        value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam?->format('Y-m-d')) }}" required
                        style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Tanggal Kembali Rencana *</label>
                    <input type="date" name="tanggal_kembali_rencana"
                        value="{{ old('tanggal_kembali_rencana', $peminjaman->tanggal_kembali_rencana?->format('Y-m-d')) }}"
                        required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                </div>
            </div>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-top: 15px;">
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Jumlah *</label>
                    <input type="number" name="jumlah" min="1" value="{{ old('jumlah', $peminjaman->jumlah) }}"
                        required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 500;">Keperluan</label>
                    <input type="text" name="keperluan" value="{{ old('keperluan', $peminjaman->keperluan) }}"
                        placeholder="Contoh: tugas sekolah, penelitian, dll"
                        style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                </div>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap;">
                <button type="submit"
                    style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">Update</button>
                <a href="{{ route('admin.peminjaman.index') }}"
                    style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px;">Kembali</a>
            </div>
        </form>
    </div>
@endsection
