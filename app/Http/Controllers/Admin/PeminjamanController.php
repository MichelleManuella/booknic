<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Tampilkan semua peminjaman
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku'])
            ->whereNotIn('status', ['dikembalikan', 'ditolak']);  // Hanya yang belum selesai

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

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    // Form tambah peminjaman
    public function create()
    {
        $bukus = Buku::with('kategori')
            ->orderBy('judul')
            ->get();

        $peminjams = User::where('role', 'peminjam')
            ->orderBy('name')
            ->get();

        return view('admin.peminjaman.create', compact('bukus', 'peminjams'));
    }

    // Simpan peminjaman baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'buku_id' => ['required', 'exists:master_bukus,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after:tanggal_pinjam'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keperluan' => ['nullable', 'string'],
        ], [
            'user_id.required' => 'Peminjam wajib dipilih.',
            'buku_id.required' => 'Buku wajib dipilih.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_kembali_rencana.required' => 'Tanggal kembali rencana wajib diisi.',
            'tanggal_kembali_rencana.after' => 'Tanggal kembali rencana harus setelah tanggal pinjam.',
            'jumlah.required' => 'Jumlah peminjaman wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);

        $anggota = User::findOrFail($validated['user_id']);

        if ($anggota->role !== 'peminjam') {
            return back()->withInput()->with('error', 'User yang dipilih harus berrole peminjam.');
        }

        $buku = Buku::findOrFail($validated['buku_id']);

        if ($buku->stok_tersedia < $validated['jumlah']) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $buku->stok_tersedia);
        }

        $sudahPinjam = Peminjaman::where('user_id', $anggota->id)
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
            ->exists();

        if ($sudahPinjam) {
            return back()
                ->withInput()
                ->with('error', 'Peminjam ini sudah memiliki peminjaman aktif untuk buku yang sama!');
        }

        Peminjaman::create([
            'user_id' => $anggota->id,
            'buku_id' => $buku->id,
            'jumlah' => $validated['jumlah'],
            'keperluan' => $validated['keperluan'] ?? null,
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
            'status' => 'menunggu',
            'denda' => 0,
            'denda_nominal' => 0,
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan!');
    }

    // Form edit peminjaman
    public function edit($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);

        if (! $peminjaman->canBeCancelled()) {
            return redirect()->route('admin.peminjaman.index')->with('error', 'Peminjaman hanya bisa diubah saat masih menunggu.');
        }

        $bukus = Buku::with('kategori')
            ->orderBy('judul')
            ->get();

        $peminjams = User::where('role', 'peminjam')
            ->orderBy('name')
            ->get();

        return view('admin.peminjaman.edit', compact('peminjaman', 'bukus', 'peminjams'));
    }

    // Update peminjaman
    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (! $peminjaman->canBeCancelled()) {
            return redirect()->route('admin.peminjaman.index')->with('error', 'Peminjaman hanya bisa diubah saat masih menunggu.');
        }

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'buku_id' => ['required', 'exists:master_bukus,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali_rencana' => ['required', 'date', 'after:tanggal_pinjam'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keperluan' => ['nullable', 'string'],
        ], [
            'user_id.required' => 'Peminjam wajib dipilih.',
            'buku_id.required' => 'Buku wajib dipilih.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_kembali_rencana.required' => 'Tanggal kembali rencana wajib diisi.',
            'tanggal_kembali_rencana.after' => 'Tanggal kembali rencana harus setelah tanggal pinjam.',
            'jumlah.required' => 'Jumlah peminjaman wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);

        $anggota = User::findOrFail($validated['user_id']);

        if ($anggota->role !== 'peminjam') {
            return back()->withInput()->with('error', 'User yang dipilih harus berrole peminjam.');
        }

        $buku = Buku::findOrFail($validated['buku_id']);

        if ($buku->stok_tersedia < $validated['jumlah']) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $buku->stok_tersedia);
        }

        $sudahPinjam = Peminjaman::where('user_id', $anggota->id)
            ->where('buku_id', $buku->id)
            ->where('id', '!=', $peminjaman->id)
            ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
            ->exists();

        if ($sudahPinjam) {
            return back()
                ->withInput()
                ->with('error', 'Peminjam ini sudah memiliki peminjaman aktif untuk buku yang sama!');
        }

        $peminjaman->update([
            'user_id' => $anggota->id,
            'buku_id' => $buku->id,
            'jumlah' => $validated['jumlah'],
            'keperluan' => $validated['keperluan'] ?? null,
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil diupdate!');
    }

    // Hapus peminjaman
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (! $peminjaman->canBeCancelled()) {
            return redirect()->route('admin.peminjaman.index')->with('error', 'Peminjaman hanya bisa dihapus saat masih menunggu.');
        }

        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil dihapus!');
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
                'dikonfirmasi_oleh' => Auth::id(),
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
            'dikonfirmasi_oleh' => Auth::id(),
            'tanggal_disetujui' => now(),
        ]);

        return redirect()->back()->with('success', 'Peminjaman ditolak.');
    }
}
