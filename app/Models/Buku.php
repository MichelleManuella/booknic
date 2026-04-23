<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'master_bukus';
    
    protected $fillable = [
    'judul',
    'penulis',
    'penerbit',
    'isbn',
    'stok',
    'stok_tersedia',
    'rak',
    'deskripsi',
    'kategori_id',  // TAMBAHKAN INI
    'cover',
];

    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    public function kategori()
{
    return $this->belongsTo(Kategori::class);
}
}