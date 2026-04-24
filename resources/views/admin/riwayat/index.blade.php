@extends('layouts.admin')

@section('title', 'Riwayat Peminjaman')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>📊 Riwayat Semua Peminjaman</h3>
        <a href="{{ route('admin.riwayat.export') }}"
            style="background: #5B7E3C; color: white; padding: 8px 16px; text-decoration: none; border-radius: 8px;">
            📎 Export Excel
        </a>
    </div>

    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 16px; margin-bottom: 20px;">
        <form method="GET" action="{{ route('admin.riwayat.index') }}"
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
                <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan
                </option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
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
                <a href="{{ route('admin.riwayat.index') }}"
                    style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; display: inline-block;">Reset</a>
            </div>
        </form>
    </div>

    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid #cdddb8;">
                    <th style="padding: 14px;">No</th>
                    <th style="padding: 14px;">Peminjam</th>
                    <th style="padding: 14px;">Buku</th>
                    <th style="padding: 14px;">Jumlah</th>
                    <th style="padding: 14px;">Tgl Pinjam</th>
                    <th style="padding: 14px;">Rencana Kembali</th>
                    <th style="padding: 14px;">Tgl Kembali</th>
                    <th style="padding: 14px;">Kondisi</th>
                    <th style="padding: 14px;">Status</th>
                    <th style="padding: 14px;">Denda</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riwayat as $index => $r)
                    <tr style="border-bottom: 1px solid #cdddb8;">
                        <td style="padding: 14px;">{{ $index + 1 }}</td>
                        <td style="padding: 14px;">{{ $r->user->name ?? '-' }}</td>
                        <td style="padding: 14px;">{{ $r->buku->judul ?? '-' }}</td>
                        <td style="padding: 14px;">{{ $r->jumlah }}</td>
                        <td style="padding: 14px;">
                            {{ $r->tanggal_pinjam ? date('d/m/Y', strtotime($r->tanggal_pinjam)) : '-' }}</td>
                        <td style="padding: 14px;">
                            {{ $r->tanggal_kembali_rencana ? date('d/m/Y', strtotime($r->tanggal_kembali_rencana)) : '-' }}
                        </td>
                        <td style="padding: 14px;">
                            {{ $r->tanggal_kembali ? date('d/m/Y', strtotime($r->tanggal_kembali)) : '-' }}</td>
                        <td style="padding: 14px;">
                            {{ $r->kondisi_buku ? ucwords(str_replace('_', ' ', $r->kondisi_buku)) : '-' }}</td>
                        <td style="padding: 14px;">
                            @php
                                $isTerlambat =
                                    ($r->status === 'dikembalikan' &&
                                        $r->tanggal_kembali &&
                                        $r->tanggal_kembali_rencana &&
                                        $r->tanggal_kembali->gt($r->tanggal_kembali_rencana)) ||
                                    (in_array($r->status, ['disetujui', 'dipinjam']) &&
                                        $r->tanggal_kembali_rencana &&
                                        $r->tanggal_kembali_rencana->lt(today()));
                            @endphp
                            @if ($isTerlambat)
                                ⏰ Terlambat Dikembalikan
                            @elseif($r->status == 'menunggu')
                                ⏳ Menunggu
                            @elseif($r->status == 'disetujui')
                                ✅ Disetujui
                            @elseif($r->status == 'pengembalian_diajukan')
                                📤 Diajukan
                            @elseif($r->status == 'denda_menunggu')
                                💰 Menunggu Denda
                            @elseif($r->status == 'ditolak')
                                ❌ Ditolak
                            @elseif($r->status == 'dikembalikan')
                                📚 Dikembalikan
                            @else
                                {{ $r->status }}
                            @endif
                        </td>
                        <td style="padding: 14px;">{{ $r->denda ? 'Rp ' . number_format($r->denda, 0, ',', '.') : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if (count($riwayat) == 0)
        <div style="text-align: center; padding: 60px; color: #999;">
            Belum ada data riwayat peminjaman.
        </div>
    @endif
@endsection
