<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_peminjamans', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksi_peminjamans', 'denda_nominal')) {
                $table->integer('denda_nominal')->default(0)->after('denda');
            }
            if (!Schema::hasColumn('transaksi_peminjamans', 'denda_keterangan')) {
                $table->text('denda_keterangan')->nullable()->after('denda_nominal');
            }
            if (!Schema::hasColumn('transaksi_peminjamans', 'denda_dibayar_pada')) {
                $table->timestamp('denda_dibayar_pada')->nullable();
            }
            if (!Schema::hasColumn('transaksi_peminjamans', 'dikonfirmasi_denda_oleh')) {
                $table->foreignId('dikonfirmasi_denda_oleh')->nullable()->constrained('users')->onDelete('set null');
            }
        });

        // Update enum status
        DB::statement("ALTER TABLE transaksi_peminjamans MODIFY COLUMN status ENUM('menunggu', 'disetujui', 'ditolak', 'pengembalian_diajukan', 'denda_menunggu', 'dikembalikan') DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        Schema::table('transaksi_peminjamans', function (Blueprint $table) {
            $table->dropColumn(['denda_nominal', 'denda_keterangan', 'denda_dibayar_pada', 'dikonfirmasi_denda_oleh']);
        });
    }
};