<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Tampilkan semua peminjaman
    public function index()
{
    $peminjamans = Peminjaman::with(['user', 'buku'])
        ->whereNotIn('status', ['dikembalikan', 'ditolak'])  // Hanya yang belum selesai
        ->orderBy('created_at', 'desc')
        ->get();
    
    return view('admin.peminjaman.index', compact('peminjamans'));
}

    // Approve peminjaman
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses!');
        }
        
        $buku = Buku::findOrFail($peminjaman->buku_id);
        
        if ($buku->stok_tersedia < $peminjaman->jumlah) {
            return redirect()->back()->with('error', 'Stok buku tidak mencukupi!');
        }
        
        DB::beginTransaction();
        try {
            // Update status peminjaman
            $peminjaman->update([
                'status' => 'disetujui',
                'dikonfirmasi_oleh' => auth()->id(),
                'tanggal_disetujui' => now(),
            ]);
            
            // Kurangi stok buku
            $buku->decrement('stok_tersedia', $peminjaman->jumlah);
            
            DB::commit();
            return redirect()->back()->with('success', 'Peminjaman disetujui! Stok berkurang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyetujui peminjaman!');
        }
    }
    
    // Reject peminjaman
    public function reject($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses!');
        }
        
        $peminjaman->update([
            'status' => 'ditolak',
            'dikonfirmasi_oleh' => auth()->id(),
            'tanggal_disetujui' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Peminjaman ditolak.');
    }
}