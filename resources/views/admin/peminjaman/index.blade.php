@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
    <div
        style="margin-bottom: 20px; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
        <div>
            <h3>📋 Kelola Peminjaman</h3>
            <p>Daftar peminjaman yang perlu diproses (menunggu / disetujui / denda menunggu). Pengembalian diajukan
                diproses di halaman pengembalian.</p>
        </div>
        <a href="{{ route('admin.peminjaman.create') }}"
            style="background: #5B7E3C; color: white; padding: 10px 16px; text-decoration: none; border-radius: 8px; font-weight: 600;">
            + Tambah Peminjaman
        </a>
    </div>

    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('admin.peminjaman.index') }}"
            style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="🔍 Cari peminjam atau judul buku..."
                style="flex: 2; min-width: 240px; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
            <select name="status" style="width: 220px; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                <option value="">-- Semua Status --</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="pengembalian_diajukan" {{ request('status') == 'pengembalian_diajukan' ? 'selected' : '' }}>
                    Pengembalian Diajukan</option>
                <option value="denda_menunggu" {{ request('status') == 'denda_menunggu' ? 'selected' : '' }}>Menunggu Denda
                </option>
                <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat Dikembalikan
                </option>
            </select>
            <select name="kondisi_buku" style="width: 220px; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                <option value="">-- Semua Kondisi --</option>
                <option value="baik" {{ request('kondisi_buku') == 'baik' ? 'selected' : '' }}>Baik</option>
                <option value="rusak_ringan" {{ request('kondisi_buku') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan
                </option>
                <option value="rusak_berat" {{ request('kondisi_buku') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat
                </option>
                <option value="hilang" {{ request('kondisi_buku') == 'hilang' ? 'selected' : '' }}>Hilang</option>
            </select>
            <div style="display: flex; gap: 10px;">
                <button type="submit"
                    style="background: #5B7E3C; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">🔍
                    Cari</button>
                <a href="{{ route('admin.peminjaman.index') }}"
                    style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; display: inline-block;">Reset</a>
            </div>
        </form>
    </div>

    <div
        style="background: white; border-radius: 14px; border: 1px solid #cdddb8; max-width: 100%; overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch;">
        <table style="width: 100%; min-width: 1280px; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #cdddb8;">
                    <th style="padding: 14px;">No</th>
                    <th style="padding: 14px;">Peminjam</th>
                    <th style="padding: 14px;">Buku</th>
                    <th style="padding: 14px;">Jumlah</th>
                    <th style="padding: 14px;">Tgl Pinjam</th>
                    <th style="padding: 14px;">Rencana Kembali</th>
                    <th style="padding: 14px;">Keperluan</th>
                    <th style="padding: 14px;">Kondisi</th>
                    <th style="padding: 14px;">Status</th>
                    <th style="padding: 14px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $index => $p)
                    <tr style="border-bottom: 1px solid #cdddb8;">
                        <td style="padding: 14px;">{{ $index + 1 }}</td>
                        <td style="padding: 14px;">{{ $p->user->name ?? '-' }}</td>
                        <td style="padding: 14px;">{{ $p->buku->judul ?? '-' }}</td>
                        <td style="padding: 14px;">{{ $p->jumlah }}</td>
                        <td style="padding: 14px;">
                            {{ $p->tanggal_pinjam ? date('d/m/Y', strtotime($p->tanggal_pinjam)) : '-' }}</td>
                        <td style="padding: 14px;">
                            {{ $p->tanggal_kembali_rencana ? date('d/m/Y', strtotime($p->tanggal_kembali_rencana)) : '-' }}
                        </td>
                        <td style="padding: 14px; max-width: 200px;">{{ $p->keperluan ?? '-' }}</td>
                        <td style="padding: 14px;">
                            {{ $p->kondisi_buku ? ucwords(str_replace('_', ' ', $p->kondisi_buku)) : '-' }}</td>
                        <td style="padding: 14px;">
                            @php
                                $isTerlambat =
                                    in_array($p->status, ['disetujui', 'dipinjam']) &&
                                    $p->tanggal_kembali_rencana &&
                                    $p->tanggal_kembali_rencana->lt(today());
                            @endphp
                            @if ($isTerlambat)
                                <span
                                    style="background: #ffe8d6; color: #a35400; padding: 4px 10px; border-radius: 20px; font-size: 12px;">⏰
                                    Terlambat Dikembalikan</span>
                            @elseif($p->status == 'menunggu')
                                <span
                                    style="background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 20px; font-size: 12px;">⏳
                                    Menunggu</span>
                            @elseif($p->status == 'disetujui')
                                <span
                                    style="background: #d4edda; color: #155724; padding: 4px 10px; border-radius: 20px; font-size: 12px;">✅
                                    Disetujui</span>
                            @elseif($p->status == 'pengembalian_diajukan')
                                <span
                                    style="background: #cce5ff; color: #004085; padding: 4px 10px; border-radius: 20px; font-size: 12px;">📤
                                    Pengembalian Diajukan</span>
                            @elseif($p->status == 'denda_menunggu')
                                <span
                                    style="background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 20px; font-size: 12px;">💰
                                    Menunggu Denda</span>
                            @else
                                <span>{{ $p->status }}</span>
                            @endif
                        </td>
                        <td style="padding: 14px;">
                            @if ($p->status == 'menunggu')
                                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                    <a href="{{ route('admin.peminjaman.edit', $p->id) }}"
                                        style="background: #eef4db; color: #5B7E3C; padding: 6px 12px; text-decoration: none; border-radius: 5px; border: 1px solid #cdddb8;">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.peminjaman.destroy', $p->id) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            style="background: #C44545; color: white; padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer;"
                                            data-swal-confirm="Hapus peminjaman ini?" data-swal-title="Konfirmasi Hapus"
                                            data-swal-icon="warning" data-swal-confirm-text="Ya, hapus"
                                            data-swal-confirm-color="#C44545">
                                            Hapus
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.peminjaman.approve', $p->id) }}"
                                        style="background: #5B7E3C; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px;"
                                        data-swal-confirm="Setujui peminjaman ini?" data-swal-title="Konfirmasi Approve"
                                        data-swal-icon="question" data-swal-confirm-text="Ya, setujui"
                                        data-swal-confirm-color="#5B7E3C">
                                        Approve
                                    </a>
                                    <a href="{{ route('admin.peminjaman.reject', $p->id) }}"
                                        style="background: #C44545; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px;"
                                        data-swal-confirm="Tolak peminjaman ini?" data-swal-title="Konfirmasi Tolak"
                                        data-swal-icon="warning" data-swal-confirm-text="Ya, tolak"
                                        data-swal-confirm-color="#C44545">
                                        Reject
                                    </a>
                                </div>
                            @elseif($p->status == 'pengembalian_diajukan')
                                <a href="{{ route('admin.pengembalian.index') }}"
                                    style="display: inline-flex; align-items: center; gap: 6px; background: #eef4db; color: #5B7E3C; border: 1px solid #cdddb8; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-weight: 600;">
                                    Buka Pengembalian
                                </a>
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 60px; color: #999;">
                            Tidak ada peminjaman yang perlu diproses.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
