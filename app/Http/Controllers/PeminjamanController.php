<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Untuk USER: lihat status peminjaman sendiri
   public function myPeminjaman()
{
    $peminjamans = Peminjaman::with('buku')
        ->where('user_id', Auth::id())
        ->whereNotIn('status', ['dikembalikan', 'ditolak', 'selesai'])
        ->orderBy('created_at', 'desc')
        ->get();
    
    return view('peminjaman.user', compact('peminjamans'));
}

    // Batalkan peminjaman (hanya jika status menunggu)
    public function batal($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);
        
        if (!$peminjaman->canBeCancelled()) {
            return redirect()->back()->with('error', 'Peminjaman tidak dapat dibatalkan!');
        }
        
        $peminjaman->update(['status' => 'ditolak']);
        
        return redirect()->back()->with('success', 'Peminjaman berhasil dibatalkan.');
    }

    // Form ajukan pengembalian (TAMBAHKAN INI)
    public function formPengembalian($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('id', $id)
            ->where('status', 'disetujui')
            ->firstOrFail();
        
        return view('peminjaman.pengembalian', compact('peminjaman'));
    }

    // Proses ajukan pengembalian (TAMBAHKAN INI)
    public function ajukanPengembalian(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('id', $id)
            ->where('status', 'disetujui')
            ->firstOrFail();
        
        $request->validate([
            'kondisi_buku' => 'required|in:baik,rusak_ringan,rusak_berat,hilang',
            'keterangan' => 'nullable|string',
        ]);
        
        $peminjaman->update([
            'status' => 'pengembalian_diajukan',
            'pengembalian_diajukan_pada' => now(),
            'kondisi_buku' => $request->kondisi_buku,
            'keterangan_pengembalian' => $request->keterangan,
        ]);
        
        return redirect()->route('peminjaman.saya')->with('success', 'Pengajuan pengembalian berhasil! Menunggu konfirmasi admin.');
    }
}