<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    // Tampilkan semua pengajuan pengembalian
    public function index()
    {
        $pengajuan = Peminjaman::with(['user', 'buku'])
            ->where('status', 'pengembalian_diajukan')
            ->orderBy('pengembalian_diajukan_pada', 'desc')
            ->get();

        // Tambah untuk denda menunggu
        $dendaMenunggu = Peminjaman::with(['user', 'buku'])
            ->where('status', 'denda_menunggu')
            ->orderBy('tanggal_kembali', 'desc')
            ->get();

        return view('admin.pengembalian.index', compact('pengajuan', 'dendaMenunggu'));
    }

    // Form konfirmasi pengembalian
    public function konfirmasi($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);

        if (! in_array($peminjaman->status, ['pengembalian_diajukan', 'denda_menunggu'], true)) {
            return redirect()->route('admin.pengembalian.index')->with('error', 'Data pengembalian ini sudah selesai diproses.');
        }

        return view('admin.pengembalian.konfirmasi', compact('peminjaman'));
    }

    // Proses konfirmasi pengembalian
    public function prosesKonfirmasi(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'status_pengembalian' => 'required|in:diterima,ditolak',
            'kondisi_buku' => 'required_if:status_pengembalian,diterima|in:baik,rusak_ringan,rusak_berat,hilang',
            'tanggal_kembali' => 'required|date',
            'denda_nominal' => 'nullable|integer|min:0',
            'denda_keterangan' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $updateData = [
                'tanggal_kembali' => $request->tanggal_kembali,
                'catatan_admin' => $request->catatan,
                'dikonfirmasi_pengembalian_oleh' => Auth::id(),
                'kondisi_buku' => $request->kondisi_buku,
            ];

            if ($request->status_pengembalian == 'diterima') {
                // Jika ada denda, status jadi 'denda_menunggu'
                if ($request->denda_nominal > 0) {
                    $updateData['status'] = 'denda_menunggu';
                    $updateData['denda_nominal'] = $request->denda_nominal;
                    $updateData['denda_keterangan'] = $request->denda_keterangan;
                    $updateData['denda'] = $request->denda_nominal;
                } else {
                    // Tidak ada denda, langsung selesai
                    $updateData['status'] = 'dikembalikan';

                    // Kembalikan stok (kecuali hilang)
                    if ($request->kondisi_buku != 'hilang') {
                        $buku = Buku::find($peminjaman->buku_id);
                        $buku->increment('stok_tersedia', $peminjaman->jumlah);
                    }
                }
            } else {
                $updateData['status'] = 'disetujui';
                $updateData['pengembalian_diajukan_pada'] = null;
                $updateData['kondisi_buku'] = null;
                $updateData['keterangan_pengembalian'] = null;
            }

            $peminjaman->update($updateData);

            DB::commit();

            $message = $request->status_pengembalian == 'diterima'
                ? ($request->denda_nominal > 0 ? 'Pengembalian diterima dengan denda! Menunggu pembayaran.' : 'Pengembalian berhasil dikonfirmasi!')
                : 'Pengajuan pengembalian ditolak.';

            return redirect()->route('admin.pengembalian.index')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses pengembalian!');
        }
    }

    // Konfirmasi pembayaran denda
    public function konfirmasiDenda($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'denda_menunggu') {
            return redirect()->back()->with('error', 'Status tidak valid untuk konfirmasi denda!');
        }

        DB::beginTransaction();
        try {
            $peminjaman->update([
                'status' => 'dikembalikan',
                'denda_dibayar_pada' => now(),
                'dikonfirmasi_denda_oleh' => Auth::id(),
            ]);

            // Kembalikan stok (kecuali hilang)
            if ($peminjaman->kondisi_buku != 'hilang') {
                $buku = Buku::find($peminjaman->buku_id);
                $buku->increment('stok_tersedia', $peminjaman->jumlah);
            }

            DB::commit();
            return redirect()->route('admin.pengembalian.index')->with('success', 'Denda telah dibayar! Pengembalian selesai.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal konfirmasi denda!');
        }
    }

    // Batalkan pengajuan pengembalian yang belum diproses
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (! $peminjaman->canEditReturnRequest()) {
            return redirect()->route('admin.pengembalian.index')->with('error', 'Pengajuan pengembalian hanya bisa dibatalkan saat masih menunggu konfirmasi.');
        }

        $peminjaman->update([
            'status' => 'disetujui',
            'pengembalian_diajukan_pada' => null,
            'kondisi_buku' => null,
            'keterangan_pengembalian' => null,
            'tanggal_kembali' => null,
            'catatan_admin' => null,
            'denda_nominal' => 0,
            'denda_keterangan' => null,
            'denda_dibayar_pada' => null,
            'denda_dibayar' => false,
            'dikonfirmasi_pengembalian_oleh' => null,
            'dikonfirmasi_denda_oleh' => null,
        ]);

        return redirect()->route('admin.pengembalian.index')->with('success', 'Pengajuan pengembalian berhasil dibatalkan.');
    }
}
