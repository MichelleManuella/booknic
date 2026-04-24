<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;



class BukuController extends Controller
{
    // Tampilkan semua buku (TETAP)
    public function index(Request $request)
    {
        $query = Buku::query();

        // Search berdasarkan judul, penulis, atau sinopsis
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        // Pagination (10 data per halaman)
        $bukus = $query->with('kategori')->paginate(10);

        // Ambil semua kategori untuk dropdown filter
        $kategoris = \App\Models\Kategori::all();

        return view('buku.index', compact('bukus', 'kategoris'));
    }

    public function show($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);

        return view('buku.show', compact('buku'));
    }

    public function cover($id)
    {
        $buku = Buku::findOrFail($id);

        if (! $buku->cover || ! Storage::disk('public')->exists($buku->cover)) {
            abort(404);
        }

        return response()->file(Storage::disk('public')->path($buku->cover));
    }

    // Proses pengajuan peminjaman buku (SUDAH DIGANTI)
    public function pinjam(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after:tanggal_pinjam',
            'jumlah' => 'required|integer|min:1',
            'keperluan' => 'nullable|string'
        ]);

        $buku = Buku::findOrFail($id);

        // Cek stok
        if ($buku->stok_tersedia < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $buku->stok_tersedia);
        }

        // Cek sudah punya peminjaman aktif
        $sudahPinjam = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $id)
            ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
            ->exists();

        if ($sudahPinjam) {
            return redirect()->back()->with('error', 'Anda sudah memiliki peminjaman aktif untuk buku ini!');
        }

        // Simpan ke database
        try {
            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'buku_id' => $id,
                'jumlah' => $request->jumlah,
                'keperluan' => $request->keperluan,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
                'status' => 'menunggu',
                'denda' => 0
            ]);

            return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil! Menunggu konfirmasi admin.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    // Tampilkan histori peminjaman user (TETAP)
    public function histori()
    {
        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('buku.histori', compact('peminjamans'));
    }
}
