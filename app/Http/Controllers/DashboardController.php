<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $currentUser = Auth::user();
        $isAdmin = $currentUser instanceof User ? $currentUser->isAdmin() : false;
        $userId = Auth::id();
        $riwayatQuery = $isAdmin
            ? Peminjaman::query()
            : Peminjaman::where('user_id', $userId);

        // ========== STATISTIK ==========
        if ($isAdmin) {
            // ADMIN: lihat semua data
            $totalUsers = User::count();
            $totalDipinjamHariIni = Peminjaman::whereDate('tanggal_pinjam', today())
                ->where('status', 'disetujui')
                ->count();
            $totalSedangDipinjam = Peminjaman::whereNotIn('status', ['dikembalikan', 'ditolak'])
                ->count();
            $totalDendaMenunggu = Peminjaman::where('status', 'denda_menunggu')
                ->sum('denda_nominal');
        } else {
            // PEMINJAM: hanya lihat datanya sendiri
            $totalUsers = null; // tidak ditampilkan untuk peminjam
            $totalDipinjamHariIni = Peminjaman::where('user_id', $userId)
                ->whereDate('tanggal_pinjam', today())
                ->where('status', 'disetujui')
                ->count();
            $totalSedangDipinjam = Peminjaman::where('user_id', $userId)
                ->whereNotIn('status', ['dikembalikan', 'ditolak'])
                ->count();
            $totalDendaMenunggu = Peminjaman::where('user_id', $userId)
                ->where('status', 'denda_menunggu')
                ->sum('denda_nominal');
        }

        $totalRiwayat = (clone $riwayatQuery)->count();
        $totalSelesai = (clone $riwayatQuery)
            ->where('status', 'dikembalikan')
            ->count();
        $totalDitolak = (clone $riwayatQuery)
            ->where('status', 'ditolak')
            ->count();
        $totalTerlambat = (clone $riwayatQuery)
            ->where(function ($lateQuery) {
                $lateQuery->where(function ($activeLateQuery) {
                    $activeLateQuery->whereIn('status', ['disetujui', 'dipinjam'])
                        ->whereDate('tanggal_kembali_rencana', '<', today());
                })->orWhere(function ($returnedLateQuery) {
                    $returnedLateQuery->where('status', 'dikembalikan')
                        ->whereColumn('tanggal_kembali', '>', 'tanggal_kembali_rencana');
                });
            })
            ->count();

        // ========== AKTIVITAS TERBARU ==========
        if ($isAdmin) {
            // ADMIN: lihat semua aktivitas
            $aktivitas = ActivityLog::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } else {
            // PEMINJAM: lihat aktivitas sendiri
            $aktivitas = ActivityLog::with('user')
                ->where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        }

        // ========== REKOMENDASI BUKU (sama untuk semua role) ==========
        $rekomendasiBuku = Peminjaman::select('buku_id', DB::raw('count(*) as total'))
            ->with('buku')
            ->whereNotNull('buku_id')
            ->groupBy('buku_id')
            ->orderBy('total', 'desc')
            ->limit(4)
            ->get()
            ->map(function ($item) {
                return $item->buku;
            })->filter();

        if ($rekomendasiBuku->count() < 4) {
            $existingIds = $rekomendasiBuku->pluck('id')->toArray();
            $newBooks = Buku::whereNotIn('id', $existingIds)
                ->orderBy('created_at', 'desc')
                ->limit(4 - $rekomendasiBuku->count())
                ->get();
            $rekomendasiBuku = $rekomendasiBuku->concat($newBooks);
        }

        return view('dashboard', compact(
            'totalUsers',
            'totalDipinjamHariIni',
            'totalSedangDipinjam',
            'totalDendaMenunggu',
            'totalRiwayat',
            'totalSelesai',
            'totalDitolak',
            'totalTerlambat',
            'aktivitas',
            'rekomendasiBuku',
            'isAdmin'
        ));
    }
}
