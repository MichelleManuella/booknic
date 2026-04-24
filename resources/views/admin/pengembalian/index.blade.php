@extends('layouts.admin')

@section('title', 'Kelola Pengembalian')

@section('content')
    <div style="margin-bottom: 20px;">
        <h3>🔄 Manajemen Pengembalian & Denda</h3>
        <p>Daftar semua peminjaman yang sedang dalam proses pengembalian</p>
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
                    <th style="padding: 14px;">Denda</th>
                    <th style="padding: 14px;">Status</th>
                    <th style="padding: 14px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp

                {{-- PENGADAAN PENGEMBALIAN (status: pengembalian_diajukan) --}}
                @foreach ($pengajuan as $item)
                    <tr style="border-bottom: 1px solid #cdddb8;">
                        <td style="padding: 14px;">{{ $no++ }}</td>
                        <td style="padding: 14px;">{{ $item->user->name }}</td>
                        <td style="padding: 14px;">{{ $item->buku->judul }}</td>
                        <td style="padding: 14px;">{{ $item->jumlah }}</td>
                        <td style="padding: 14px;">{{ date('d/m/Y', strtotime($item->tanggal_pinjam)) }}</td>
                        <td style="padding: 14px;">{{ date('d/m/Y', strtotime($item->tanggal_kembali_rencana)) }}</td>
                        <td style="padding: 14px;">-</td>
                        <td style="padding: 14px;">
                            @if ($item->kondisi_buku == 'baik')
                                ✅ Baik
                            @elseif($item->kondisi_buku == 'rusak_ringan')
                                ⚠️ Rusak Ringan
                            @elseif($item->kondisi_buku == 'rusak_berat')
                                ❌ Rusak Berat
                            @elseif($item->kondisi_buku == 'hilang')
                                🚫 Hilang
                            @else
                                -
                            @endif
                        </td>
                        <td style="padding: 14px;">-</td>
                        <td style="padding: 14px;">
                            <span
                                style="background: #cce5ff; color: #004085; padding: 4px 10px; border-radius: 20px; font-size: 12px;">📤
                                Pengajuan Pengembalian</span>
                        </td>
                        <td style="padding: 14px;">
                            <a href="{{ route('admin.pengembalian.konfirmasi', $item->id) }}"
                                style="background: #5B7E3C; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px;">Konfirmasi</a>
                            <form action="{{ route('admin.pengembalian.destroy', $item->id) }}" method="POST"
                                style="display: inline; margin-left: 6px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    style="background: #C44545; color: white; padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer;"
                                    data-swal-confirm="Batalkan pengajuan pengembalian ini?"
                                    data-swal-title="Konfirmasi Batal" data-swal-icon="warning"
                                    data-swal-confirm-text="Ya, batalkan" data-swal-confirm-color="#C44545">
                                    Batal
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                {{-- DENDA MENUNGGU (status: denda_menunggu) --}}
                @foreach ($dendaMenunggu as $item)
                    <tr style="border-bottom: 1px solid #cdddb8; background: #fff3cd;">
                        <td style="padding: 14px;">{{ $no++ }}</td>
                        <td style="padding: 14px;">{{ $item->user->name }}</td>
                        <td style="padding: 14px;">{{ $item->buku->judul }}</td>
                        <td style="padding: 14px;">{{ $item->jumlah }}</td>
                        <td style="padding: 14px;">{{ date('d/m/Y', strtotime($item->tanggal_pinjam)) }}</td>
                        <td style="padding: 14px;">{{ date('d/m/Y', strtotime($item->tanggal_kembali_rencana)) }}</td>
                        <td style="padding: 14px;">{{ date('d/m/Y', strtotime($item->tanggal_kembali)) }}</td>
                        <td style="padding: 14px;">
                            @if ($item->kondisi_buku == 'baik')
                                ✅ Baik
                            @elseif($item->kondisi_buku == 'rusak_ringan')
                                ⚠️ Rusak Ringan
                            @elseif($item->kondisi_buku == 'rusak_berat')
                                ❌ Rusak Berat
                            @elseif($item->kondisi_buku == 'hilang')
                                🚫 Hilang
                            @endif
                        </td>
                        <td style="padding: 14px; color: red; font-weight: bold;">Rp
                            {{ number_format($item->denda_nominal, 0, ',', '.') }}</td>
                        <td style="padding: 14px;">
                            <span
                                style="background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 20px; font-size: 12px;">💰
                                Menunggu Bayar Denda</span>
                        </td>
                        <td style="padding: 14px;">
                            <a href="{{ route('admin.pengembalian.konfirmasi-denda', $item->id) }}"
                                style="background: #5B7E3C; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px;"
                                data-swal-confirm="Konfirmasi bahwa denda sudah dibayar?"
                                data-swal-title="Konfirmasi Pembayaran" data-swal-icon="question"
                                data-swal-confirm-text="Ya, sudah dibayar" data-swal-confirm-color="#5B7E3C">
                                ✅ Konfirmasi Bayar
                            </a>
                        </td>
                    </tr>
                @endforeach

                @if (count($pengajuan) == 0 && count($dendaMenunggu) == 0)
                    <tr>
                        <td colspan="11" style="text-align: center; padding: 60px; color: #999;">
                            Tidak ada pengajuan pengembalian atau denda yang menunggu.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
