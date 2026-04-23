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
                <th style="padding: 14px;">Status</th>
                <th style="padding: 14px;">Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($riwayat as $index => $r)
            <tr style="border-bottom: 1px solid #cdddb8;">
                <td style="padding: 14px;">{{ $index + 1 }}</td>
                <td style="padding: 14px;">{{ $r->user->name ?? '-' }}</td>
                <td style="padding: 14px;">{{ $r->buku->judul ?? '-' }}</td>
                <td style="padding: 14px;">{{ $r->jumlah }}</td>
                <td style="padding: 14px;">{{ $r->tanggal_pinjam ? date('d/m/Y', strtotime($r->tanggal_pinjam)) : '-' }}</td>
                <td style="padding: 14px;">{{ $r->tanggal_kembali_rencana ? date('d/m/Y', strtotime($r->tanggal_kembali_rencana)) : '-' }}</td>
                <td style="padding: 14px;">{{ $r->tanggal_kembali ? date('d/m/Y', strtotime($r->tanggal_kembali)) : '-' }}</td>
                <td style="padding: 14px;">
                    @if($r->status == 'menunggu') ⏳ Menunggu
                    @elseif($r->status == 'disetujui') ✅ Disetujui
                    @elseif($r->status == 'pengembalian_diajukan') 📤 Diajukan
                    @elseif($r->status == 'ditolak') ❌ Ditolak
                    @elseif($r->status == 'dikembalikan') 📚 Dikembalikan
                    @else {{ $r->status }}
                    @endif
                </td>
                <td style="padding: 14px;">{{ $r->denda ? 'Rp ' . number_format($r->denda, 0, ',', '.') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if(count($riwayat) == 0)
    <div style="text-align: center; padding: 60px; color: #999;">
        Belum ada data riwayat peminjaman.
    </div>
@endif
@endsection