<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'transaksi_peminjamans';  // ← pakai S

    protected $fillable = [
        'user_id',
        'buku_id',
        'jumlah',
        'keperluan',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali',
        'status',
        'denda',
        'denda_nominal',
        'denda_keterangan',
        'denda_dibayar_pada',
        'dikonfirmasi_oleh',
        'tanggal_disetujui',
        'catatan_admin',
        'pengembalian_diajukan_pada',
        'kondisi_buku',
        'keterangan_pengembalian',
        'denda_dibayar',
        'dikonfirmasi_pengembalian_oleh',
        'dikonfirmasi_denda_oleh',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_rencana' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function canBeCancelled(): bool
    {
        return $this->status === 'menunggu';
    }

    public function canEditReturnRequest(): bool
    {
        return $this->status === 'pengembalian_diajukan';
    }
}
