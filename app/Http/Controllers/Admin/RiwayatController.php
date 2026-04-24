<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RiwayatExport;

class RiwayatController extends Controller
{
    // Tampilkan semua riwayat peminjaman
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })->orWhereHas('buku', function ($bookQuery) use ($search) {
                    $bookQuery->where('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'terlambat') {
                $query->where(function ($lateQuery) {
                    $lateQuery->where(function ($activeLateQuery) {
                        $activeLateQuery->whereIn('status', ['disetujui', 'dipinjam'])
                            ->whereDate('tanggal_kembali_rencana', '<', today());
                    })->orWhere(function ($returnedLateQuery) {
                        $returnedLateQuery->where('status', 'dikembalikan')
                            ->whereColumn('tanggal_kembali', '>', 'tanggal_kembali_rencana');
                    });
                });
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('kondisi_buku')) {
            $query->where('kondisi_buku', $request->kondisi_buku);
        }

        $riwayat = $query->orderBy('created_at', 'desc')->get();

        return view('admin.riwayat.index', compact('riwayat'));
    }

    // Export ke Excel
    public function export()
    {
        return Excel::download(new RiwayatExport, 'riwayat_peminjaman_' . date('Y-m-d') . '.xlsx');
    }
}
