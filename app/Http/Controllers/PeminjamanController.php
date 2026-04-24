<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Form tambah peminjaman untuk peminjam
    public function create()
    {
        $bukus = Buku::with('kategori')
            ->where('stok_tersedia', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('peminjaman.create', compact('bukus'));
    }

    // Simpan peminjaman baru dari halaman "Peminjaman Saya"
    public function store(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => ['required', 'exists:master_bukus,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after:tanggal_pinjam'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keperluan' => ['nullable', 'string'],
        ], [
            'buku_id.required' => 'Buku wajib dipilih.',
            'buku_id.exists' => 'Buku yang dipilih tidak valid.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_kembali_rencana.required' => 'Tanggal kembali rencana wajib diisi.',
            'tanggal_kembali_rencana.after' => 'Tanggal kembali rencana harus setelah tanggal pinjam.',
            'jumlah.required' => 'Jumlah peminjaman wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);

        $buku = Buku::findOrFail($validated['buku_id']);

        if ($buku->stok_tersedia < $validated['jumlah']) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $buku->stok_tersedia);
        }

        $sudahPinjam = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
            ->exists();

        if ($sudahPinjam) {
            return back()
                ->withInput()
                ->with('error', 'Anda sudah memiliki peminjaman aktif untuk buku ini!');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $buku->id,
            'jumlah' => $validated['jumlah'],
            'keperluan' => $validated['keperluan'] ?? null,
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
            'status' => 'menunggu',
            'denda' => 0,
        ]);

        return redirect()->route('peminjaman.saya')->with('success', 'Pengajuan peminjaman berhasil! Menunggu konfirmasi admin.');
    }

    // Daftar pengembalian milik peminjam
    public function pengembalianSaya(Request $request)
    {
        $query = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pengembalian_diajukan', 'denda_menunggu', 'dikembalikan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('buku', function ($bookQuery) use ($search) {
                $bookQuery->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengembalians = $query->orderBy('updated_at', 'desc')->get();

        return view('peminjaman.pengembalian-saya', compact('pengembalians'));
    }

    // Untuk USER: lihat status peminjaman sendiri
    public function myPeminjaman(Request $request)
    {
        $query = Peminjaman::with('buku')
            ->where('user_id', Auth::id());

        $query->whereNotIn('status', ['dikembalikan', 'ditolak', 'selesai']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('buku', function ($bookQuery) use ($search) {
                $bookQuery->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'terlambat') {
                $query->whereIn('status', ['disetujui', 'dipinjam'])
                    ->whereDate('tanggal_kembali_rencana', '<', today());
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('kondisi_buku')) {
            $query->where('kondisi_buku', $request->kondisi_buku);
        }

        $peminjamans = $query->orderBy('created_at', 'desc')->get();

        return view('peminjaman.user', compact('peminjamans'));
    }

    // Form edit untuk memperpanjang tanggal kembali
    public function edit($id)
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (! in_array($peminjaman->status, ['menunggu', 'disetujui', 'dipinjam'], true)) {
            return redirect()->route('peminjaman.saya')->with('error', 'Peminjaman ini tidak dapat diperpanjang.');
        }

        return view('peminjaman.edit', compact('peminjaman'));
    }

    // Update tanggal kembali agar peminjam bisa memperpanjang durasi
    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);

        if (! in_array($peminjaman->status, ['menunggu', 'disetujui', 'dipinjam'], true)) {
            return redirect()->route('peminjaman.saya')->with('error', 'Peminjaman ini tidak dapat diubah lagi.');
        }

        $minimumDate = $peminjaman->status === 'menunggu'
            ? $peminjaman->tanggal_pinjam->format('Y-m-d')
            : $peminjaman->tanggal_kembali_rencana->format('Y-m-d');

        $validated = $request->validate([
            'tanggal_kembali_rencana' => ['required', 'date', 'after:' . $minimumDate],
        ], [
            'tanggal_kembali_rencana.required' => 'Tanggal kembali rencana wajib diisi.',
            'tanggal_kembali_rencana.after' => 'Tanggal baru harus lebih besar dari batas minimal perpanjangan.',
        ]);

        $peminjaman->update([
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
        ]);

        return redirect()->route('peminjaman.saya')->with('success', 'Tanggal kembali berhasil diperpanjang.');
    }

    // Hapus peminjaman yang masih bisa dibatalkan
    public function destroy($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);

        if (! $peminjaman->canBeCancelled()) {
            return redirect()->route('peminjaman.saya')->with('error', 'Peminjaman ini hanya bisa dihapus saat masih menunggu persetujuan.');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.saya')->with('success', 'Peminjaman berhasil dihapus.');
    }

    // Batalkan peminjaman (hanya jika status menunggu)
    public function batal($id)
    {
        return $this->destroy($id);
    }

    // Form ajukan pengembalian (TAMBAHKAN INI)
    public function formPengembalian($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('id', $id)
            ->whereIn('status', ['disetujui', 'dipinjam'])
            ->firstOrFail();

        return view('peminjaman.pengembalian', compact('peminjaman'));
    }

    // Proses ajukan pengembalian (TAMBAHKAN INI)
    public function ajukanPengembalian(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('id', $id)
            ->whereIn('status', ['disetujui', 'dipinjam'])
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

    // Form edit pengajuan pengembalian
    public function editPengembalian($id)
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (! $peminjaman->canEditReturnRequest()) {
            return redirect()->route('peminjaman.pengembalian-saya')->with('error', 'Pengajuan pengembalian ini sudah diproses dan tidak bisa diubah.');
        }

        return view('peminjaman.pengembalian-edit', compact('peminjaman'));
    }

    // Update pengajuan pengembalian
    public function updatePengembalian(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);

        if (! $peminjaman->canEditReturnRequest()) {
            return redirect()->route('peminjaman.pengembalian-saya')->with('error', 'Pengajuan pengembalian ini sudah diproses dan tidak bisa diubah.');
        }

        $validated = $request->validate([
            'kondisi_buku' => ['required', 'in:baik,rusak_ringan,rusak_berat,hilang'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $peminjaman->update([
            'kondisi_buku' => $validated['kondisi_buku'],
            'keterangan_pengembalian' => $validated['keterangan'] ?? null,
            'pengembalian_diajukan_pada' => now(),
        ]);

        return redirect()->route('peminjaman.pengembalian-saya')->with('success', 'Pengajuan pengembalian berhasil diperbarui.');
    }

    // Batalkan pengajuan pengembalian
    public function destroyPengembalian($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);

        if (! $peminjaman->canEditReturnRequest()) {
            return redirect()->route('peminjaman.pengembalian-saya')->with('error', 'Pengajuan pengembalian ini sudah diproses dan tidak bisa dibatalkan.');
        }

        $peminjaman->update([
            'status' => 'disetujui',
            'pengembalian_diajukan_pada' => null,
            'kondisi_buku' => null,
            'keterangan_pengembalian' => null,
        ]);

        return redirect()->route('peminjaman.pengembalian-saya')->with('success', 'Pengajuan pengembalian berhasil dibatalkan.');
    }

    public function histori(Request $request)
    {
        $query = Peminjaman::with('buku')
            ->where('user_id', Auth::id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('buku', function ($bookQuery) use ($search) {
                $bookQuery->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%");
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

        $peminjamans = $query->orderBy('created_at', 'desc')->get();
        return view('buku.histori', compact('peminjamans'));
    }
}
