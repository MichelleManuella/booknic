<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BukuController as AdminBukuController;

require __DIR__ . '/test.php';

Route::get('/', fn() => redirect()->route('login'));

// ─── AUTH (BELUM LOGIN) ────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ─── PROTECTED (SUDAH LOGIN) ───────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ─── ROUTE BUKU ───────────────────────────────────
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/{id}/cover', [BukuController::class, 'cover'])->name('buku.cover')->whereNumber('id');
    Route::get('/buku/{id}', [BukuController::class, 'show'])->name('buku.show')->whereNumber('id');
    Route::post('/buku/pinjam/{id}', [BukuController::class, 'pinjam'])->name('buku.pinjam');
    Route::get('/histori', [PeminjamanController::class, 'histori'])->name('buku.histori');

    // ─── ROUTE PEMINJAMAN ─────────────────────────────
    Route::get('/peminjaman/saya', [PeminjamanController::class, 'myPeminjaman'])->name('peminjaman.saya');
    Route::get('/peminjaman/saya/tambah', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman/saya', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/saya/{id}/edit', [PeminjamanController::class, 'edit'])->name('peminjaman.edit')->whereNumber('id');
    Route::put('/peminjaman/saya/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update')->whereNumber('id');
    Route::delete('/peminjaman/saya/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy')->whereNumber('id');
    Route::delete('/peminjaman/{id}/batal', [PeminjamanController::class, 'destroy'])->name('peminjaman.batal')->whereNumber('id');

    // ─── ROUTE PENGEMBALIAN (TAMBAHKAN INI) ───────────
    Route::get('/peminjaman/{id}/form-pengembalian', [PeminjamanController::class, 'formPengembalian'])->name('peminjaman.form-pengembalian');
    Route::post('/peminjaman/{id}/ajukan-pengembalian', [PeminjamanController::class, 'ajukanPengembalian'])->name('peminjaman.ajukan-pengembalian');
    Route::get('/peminjaman/pengembalian-saya', [PeminjamanController::class, 'pengembalianSaya'])->name('peminjaman.pengembalian-saya');
    Route::get('/peminjaman/{id}/pengembalian/edit', [PeminjamanController::class, 'editPengembalian'])->name('peminjaman.pengembalian-edit')->whereNumber('id');
    Route::put('/peminjaman/{id}/pengembalian', [PeminjamanController::class, 'updatePengembalian'])->name('peminjaman.pengembalian-update')->whereNumber('id');
    Route::delete('/peminjaman/{id}/pengembalian', [PeminjamanController::class, 'destroyPengembalian'])->name('peminjaman.pengembalian-destroy')->whereNumber('id');

    // ─── ROUTE ADMIN ──────────────────────────────────
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/buku', [AdminBukuController::class, 'index'])->name('buku.index');
        Route::get('/buku/{id}', [AdminBukuController::class, 'show'])->name('buku.show')->whereNumber('id');
        Route::get('/buku/create', [AdminBukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [AdminBukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{id}/edit', [AdminBukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{id}', [AdminBukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{id}', [AdminBukuController::class, 'destroy'])->name('buku.destroy');

        Route::resource('anggota', App\Http\Controllers\Admin\AnggotaController::class);

        Route::get('/peminjaman', [App\Http\Controllers\Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/create', [App\Http\Controllers\Admin\PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [App\Http\Controllers\Admin\PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::get('/peminjaman/{id}/edit', [App\Http\Controllers\Admin\PeminjamanController::class, 'edit'])->name('peminjaman.edit')->whereNumber('id');
        Route::put('/peminjaman/{id}', [App\Http\Controllers\Admin\PeminjamanController::class, 'update'])->name('peminjaman.update')->whereNumber('id');
        Route::delete('/peminjaman/{id}', [App\Http\Controllers\Admin\PeminjamanController::class, 'destroy'])->name('peminjaman.destroy')->whereNumber('id');
        Route::get('/peminjaman/{id}/approve', [App\Http\Controllers\Admin\PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::get('/peminjaman/{id}/reject', [App\Http\Controllers\Admin\PeminjamanController::class, 'reject'])->name('peminjaman.reject');

        Route::get('/pengembalian', [App\Http\Controllers\Admin\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('/pengembalian/{id}/konfirmasi', [App\Http\Controllers\Admin\PengembalianController::class, 'konfirmasi'])->name('pengembalian.konfirmasi');
        Route::post('/pengembalian/{id}/proses', [App\Http\Controllers\Admin\PengembalianController::class, 'prosesKonfirmasi'])->name('pengembalian.proses');
        Route::delete('/pengembalian/{id}', [App\Http\Controllers\Admin\PengembalianController::class, 'destroy'])->name('pengembalian.destroy')->whereNumber('id');

        Route::get('/riwayat', [App\Http\Controllers\Admin\RiwayatController::class, 'index'])->name('riwayat.index');
        Route::get('/riwayat/export', [App\Http\Controllers\Admin\RiwayatController::class, 'export'])->name('riwayat.export');
        Route::get('/pengembalian/{id}/konfirmasi-denda', [App\Http\Controllers\Admin\PengembalianController::class, 'konfirmasiDenda'])->name('pengembalian.konfirmasi-denda');
        Route::resource('kategori', App\Http\Controllers\Admin\KategoriController::class);
    });
});
