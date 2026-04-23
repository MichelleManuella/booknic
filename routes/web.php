<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BukuController as AdminBukuController;

require __DIR__.'/test.php';

// ─── AUTH (BELUM LOGIN) ────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

// ─── PROTECTED (SUDAH LOGIN) ───────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // ─── ROUTE BUKU ───────────────────────────────────
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::post('/buku/pinjam/{id}', [BukuController::class, 'pinjam'])->name('buku.pinjam');
    Route::get('/histori', [BukuController::class, 'histori'])->name('buku.histori');
    
    // ─── ROUTE PEMINJAMAN ─────────────────────────────
    Route::get('/peminjaman/saya', [PeminjamanController::class, 'myPeminjaman'])->name('peminjaman.saya');
    Route::delete('/peminjaman/{id}/batal', [PeminjamanController::class, 'batal'])->name('peminjaman.batal');
    
    // ─── ROUTE PENGEMBALIAN (TAMBAHKAN INI) ───────────
    Route::get('/peminjaman/{id}/form-pengembalian', [PeminjamanController::class, 'formPengembalian'])->name('peminjaman.form-pengembalian');
    Route::post('/peminjaman/{id}/ajukan-pengembalian', [PeminjamanController::class, 'ajukanPengembalian'])->name('peminjaman.ajukan-pengembalian');
    
    // ─── ROUTE ADMIN ──────────────────────────────────
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/buku', [AdminBukuController::class, 'index'])->name('buku.index');
        Route::get('/buku/create', [AdminBukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [AdminBukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{id}/edit', [AdminBukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{id}', [AdminBukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{id}', [AdminBukuController::class, 'destroy'])->name('buku.destroy');
        
        Route::resource('anggota', App\Http\Controllers\Admin\AnggotaController::class);
        
        Route::get('/peminjaman', [App\Http\Controllers\Admin\PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::get('/peminjaman/{id}/approve', [App\Http\Controllers\Admin\PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::get('/peminjaman/{id}/reject', [App\Http\Controllers\Admin\PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        
        Route::get('/pengembalian', [App\Http\Controllers\Admin\PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('/pengembalian/{id}/konfirmasi', [App\Http\Controllers\Admin\PengembalianController::class, 'konfirmasi'])->name('pengembalian.konfirmasi');
        Route::post('/pengembalian/{id}/proses', [App\Http\Controllers\Admin\PengembalianController::class, 'prosesKonfirmasi'])->name('pengembalian.proses');

        Route::get('/riwayat', [App\Http\Controllers\Admin\RiwayatController::class, 'index'])->name('riwayat.index');
        Route::get('/riwayat/export', [App\Http\Controllers\Admin\RiwayatController::class, 'export'])->name('riwayat.export');
        Route::get('/pengembalian/{id}/konfirmasi-denda', [App\Http\Controllers\Admin\PengembalianController::class, 'konfirmasiDenda'])->name('pengembalian.konfirmasi-denda');
        Route::resource('kategori', App\Http\Controllers\Admin\KategoriController::class);
        

    });
});