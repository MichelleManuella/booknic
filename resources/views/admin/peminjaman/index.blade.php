@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
<div style="margin-bottom: 20px;">
    <h3>📋 Kelola Peminjaman</h3>
    <p>Daftar peminjaman yang perlu diproses (menunggu / disetujui / pengembalian diajukan / denda menunggu)</p>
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
                <th style="padding: 14px;">Keperluan</th>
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
                <td style="padding: 14px;">{{ $p->tanggal_pinjam ? date('d/m/Y', strtotime($p->tanggal_pinjam)) : '-' }}</td>
                <td style="padding: 14px;">{{ $p->tanggal_kembali_rencana ? date('d/m/Y', strtotime($p->tanggal_kembali_rencana)) : '-' }}</td>
                <td style="padding: 14px; max-width: 200px;">{{ $p->keperluan ?? '-' }}</td>
                <td style="padding: 14px;">
                    @if($p->status == 'menunggu')
                        <span style="background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 20px; font-size: 12px;">⏳ Menunggu</span>
                    @elseif($p->status == 'disetujui')
                        <span style="background: #d4edda; color: #155724; padding: 4px 10px; border-radius: 20px; font-size: 12px;">✅ Disetujui</span>
                    @elseif($p->status == 'pengembalian_diajukan')
                        <span style="background: #cce5ff; color: #004085; padding: 4px 10px; border-radius: 20px; font-size: 12px;">📤 Pengembalian Diajukan</span>
                    @elseif($p->status == 'denda_menunggu')
                        <span style="background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 20px; font-size: 12px;">💰 Menunggu Denda</span>
                    @else
                        <span>{{ $p->status }}</span>
                    @endif
                </td>
                <td style="padding: 14px;">
                    @if($p->status == 'menunggu')
                        <div style="display: flex; gap: 5px;">
                            <a href="{{ route('admin.peminjaman.approve', $p->id) }}" 
                               style="background: #5B7E3C; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px;"
                               onclick="return confirm('Setujui peminjaman ini?')">
                                Approve
                            </a>
                            <a href="{{ route('admin.peminjaman.reject', $p->id) }}" 
                               style="background: #C44545; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px;"
                               onclick="return confirm('Tolak peminjaman ini?')">
                                Reject
                            </a>
                        </div>
                    @elseif($p->status == 'pengembalian_diajukan')
                        <a href="{{ route('admin.pengembalian.konfirmasi', $p->id) }}" 
                           style="background: #5B7E3C; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px;">
                            Proses Pengembalian
                        </a>
                    @else
                        <span style="color: #999;">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center; padding: 60px; color: #999;">
                    Tidak ada peminjaman yang perlu diproses.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection