<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RiwayatExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Peminjaman::with(['user', 'buku'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Peminjam',
            'Email Peminjam',
            'Judul Buku',
            'Jumlah',
            'Tanggal Pinjam',
            'Rencana Kembali',
            'Tanggal Kembali',
            'Status',
            'Denda',
            'Keperluan',
            'Tanggal Pengajuan'
        ];
    }

    public function map($peminjaman): array
    {
        return [
            $peminjaman->id,
            $peminjaman->user->name ?? '-',
            $peminjaman->user->email ?? '-',
            $peminjaman->buku->judul ?? '-',
            $peminjaman->jumlah,
            $peminjaman->tanggal_pinjam ?? '-',
            $peminjaman->tanggal_kembali_rencana ?? '-',
            $peminjaman->tanggal_kembali ?? '-',
            $peminjaman->status,
            $peminjaman->denda ?? 0,
            $peminjaman->keperluan ?? '-',
            $peminjaman->created_at ?? '-',
        ];
    }
}