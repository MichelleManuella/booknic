<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah tabel transaksi_peminjamans ada
        if (Schema::hasTable('transaksi_peminjamans')) {
            
            // Tambah kolom satu per satu dengan pengecekan
            if (!Schema::hasColumn('transaksi_peminjamans', 'jumlah')) {
                Schema::table('transaksi_peminjamans', function (Blueprint $table) {
                    $table->integer('jumlah')->default(1);
                });
            }
            
            if (!Schema::hasColumn('transaksi_peminjamans', 'keperluan')) {
                Schema::table('transaksi_peminjamans', function (Blueprint $table) {
                    $table->text('keperluan')->nullable();
                });
            }
            
            if (!Schema::hasColumn('transaksi_peminjamans', 'tanggal_kembali_rencana')) {
                Schema::table('transaksi_peminjamans', function (Blueprint $table) {
                    $table->date('tanggal_kembali_rencana')->nullable();
                });
            }
            
            if (!Schema::hasColumn('transaksi_peminjamans', 'dikonfirmasi_oleh')) {
                Schema::table('transaksi_peminjamans', function (Blueprint $table) {
                    $table->unsignedBigInteger('dikonfirmasi_oleh')->nullable();
                    $table->foreign('dikonfirmasi_oleh')->references('id')->on('users')->onDelete('set null');
                });
            }
            
            if (!Schema::hasColumn('transaksi_peminjamans', 'tanggal_disetujui')) {
                Schema::table('transaksi_peminjamans', function (Blueprint $table) {
                    $table->timestamp('tanggal_disetujui')->nullable();
                });
            }
            
            if (!Schema::hasColumn('transaksi_peminjamans', 'catatan_admin')) {
                Schema::table('transaksi_peminjamans', function (Blueprint $table) {
                    $table->text('catatan_admin')->nullable();
                });
            }
        }

        // Ubah enum status (pakai try-catch biar aman)
        try {
            DB::statement("ALTER TABLE transaksi_peminjamans MODIFY COLUMN status ENUM('menunggu', 'disetujui', 'dipinjam', 'ditolak', 'dikembalikan', 'terlambat') DEFAULT 'menunggu'");
        } catch (\Exception $e) {
            // Kolom status mungkin belum ada atau sudah terlanjur diubah
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('transaksi_peminjamans')) {
            Schema::table('transaksi_peminjamans', function (Blueprint $table) {
                $columns = ['jumlah', 'keperluan', 'tanggal_kembali_rencana', 'dikonfirmasi_oleh', 'tanggal_disetujui', 'catatan_admin'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('transaksi_peminjamans', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};