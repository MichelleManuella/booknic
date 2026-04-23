<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_peminjamans', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi_peminjamans', 'pengembalian_diajukan_pada')) {
                $table->timestamp('pengembalian_diajukan_pada')->nullable();
            }
            if (!Schema::hasColumn('transaksi_peminjamans', 'kondisi_buku')) {
                $table->enum('kondisi_buku', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])->nullable();
            }
            if (!Schema::hasColumn('transaksi_peminjamans', 'keterangan_pengembalian')) {
                $table->text('keterangan_pengembalian')->nullable();
            }
            if (!Schema::hasColumn('transaksi_peminjamans', 'denda_dibayar')) {
                $table->boolean('denda_dibayar')->default(false);
            }
            if (!Schema::hasColumn('transaksi_peminjamans', 'dikonfirmasi_pengembalian_oleh')) {
                $table->foreignId('dikonfirmasi_pengembalian_oleh')->nullable()->constrained('users')->onDelete('set null');
            }
        });

        // Update enum status
        DB::statement("ALTER TABLE transaksi_peminjamans MODIFY COLUMN status ENUM('menunggu', 'disetujui', 'ditolak', 'pengembalian_diajukan', 'dikembalikan') DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        Schema::table('transaksi_peminjamans', function (Blueprint $table) {
            $table->dropColumn(['pengembalian_diajukan_pada', 'kondisi_buku', 'keterangan_pengembalian', 'denda_dibayar', 'dikonfirmasi_pengembalian_oleh']);
        });
    }
};