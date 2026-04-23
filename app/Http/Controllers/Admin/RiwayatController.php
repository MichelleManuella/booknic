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
    public function index()
    {
        $riwayat = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.riwayat.index', compact('riwayat'));
    }

    // Export ke Excel
    public function export()
    {
        return Excel::download(new RiwayatExport, 'riwayat_peminjaman_' . date('Y-m-d') . '.xlsx');
    }
}