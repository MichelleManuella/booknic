<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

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
        'kategori_id',
        'cover',
    ];

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover) {
            return null;
        }

        return Storage::disk('public')->exists($this->cover)
            ? route('buku.cover', $this->id)
            : null;
    }

    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
