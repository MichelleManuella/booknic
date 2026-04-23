<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $bukus = [
            ['judul' => 'Laravel 11 untuk Pemula', 'penulis' => 'Sandhika Galih', 'penerbit' => 'UNPAS Press', 'stok' => 5, 'stok_tersedia' => 5],
            ['judul' => 'React JS Modern', 'penulis' => 'Miftahul Arifin', 'penerbit' => 'Infinite Learning', 'stok' => 3, 'stok_tersedia' => 3],
            ['judul' => 'UI/UX Design Principles', 'penulis' => 'Adi Nugroho', 'penerbit' => 'ANDI', 'stok' => 4, 'stok_tersedia' => 4],
            ['judul' => 'Database Design', 'penulis' => 'Rosa A.S.', 'penerbit' => 'Informatika', 'stok' => 2, 'stok_tersedia' => 2],
            ['judul' => 'Clean Code', 'penulis' => 'Robert C. Martin', 'penerbit' => 'Prentice Hall', 'stok' => 3, 'stok_tersedia' => 3],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }
    }
}