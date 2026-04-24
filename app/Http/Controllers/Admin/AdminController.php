<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // STATISTIK
        $totalUsers = User::count();
        $totalBuku = Buku::count();
        $totalDipinjamHariIni = Peminjaman::whereDate('tanggal_pinjam', today())
            ->where('status', 'disetujui')
            ->count();
        $totalSedangDipinjam = Peminjaman::whereNotIn('status', ['dikembalikan', 'ditolak'])
            ->count();
        $totalDendaMenunggu = Peminjaman::where('status', 'denda_menunggu')
            ->sum('denda_nominal');
        $riwayatQuery = Peminjaman::query();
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

        // AKTIVITAS TERBARU
        $aktivitas = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // REKOMENDASI BUKU (Top 4 paling sering dipinjam)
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

        // Jika kurang dari 4, tambahkan buku terbaru
        if ($rekomendasiBuku->count() < 4) {
            $existingIds = $rekomendasiBuku->pluck('id')->toArray();
            $newBooks = Buku::whereNotIn('id', $existingIds)
                ->orderBy('created_at', 'desc')
                ->limit(4 - $rekomendasiBuku->count())
                ->get();
            $rekomendasiBuku = $rekomendasiBuku->concat($newBooks);
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalBuku',
            'totalDipinjamHariIni',
            'totalSedangDipinjam',
            'totalDendaMenunggu',
            'totalRiwayat',
            'totalSelesai',
            'totalDitolak',
            'totalTerlambat',
            'aktivitas',
            'rekomendasiBuku'
        ));
    }
}
