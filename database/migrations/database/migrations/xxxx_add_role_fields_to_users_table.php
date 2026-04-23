<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'peminjam'])->default('peminjam')->after('email');
            $table->enum('status', ['siswa', 'guru'])->nullable()->after('role');
            $table->string('no_telp', 20)->nullable()->after('status');
            // Khusus siswa
            $table->string('kelas', 20)->nullable()->after('no_telp');
            $table->string('jurusan', 100)->nullable()->after('kelas');
            // Khusus guru
            $table->string('mata_pelajaran', 100)->nullable()->after('jurusan');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role','status','no_telp','kelas','jurusan','mata_pelajaran']);
        });
    }
};