<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    // Tampilkan semua akun
    public function index()
    {
        $anggota = User::latest()->get();
        return view('admin.anggota.index', compact('anggota'));
    }

    // Form tambah anggota
    public function create()
    {
        return view('admin.anggota.create');
    }

    // Simpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,peminjam',
            'status' => 'nullable|required_if:role,peminjam|in:siswa,guru,lainnya',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->role === 'peminjam' ? $request->status : null,
        ]);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    // Form edit anggota
    public function edit($id)
    {
        $anggota = User::findOrFail($id);
        return view('admin.anggota.edit', compact('anggota'));
    }

    // Update anggota
    public function update(Request $request, $id)
    {
        $anggota = User::findOrFail($id);
        $effectiveRole = $anggota->id === Auth::id() ? 'admin' : $request->role;

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,peminjam',
            'status' => 'nullable|required_if:role,peminjam|in:siswa,guru,lainnya',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $effectiveRole,
            'status' => $effectiveRole === 'peminjam' ? $request->status : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil diupdate!');
    }

    // Hapus anggota
    public function destroy($id)
    {
        $anggota = User::findOrFail($id);

        // Jangan hapus admin
        if ($anggota->role === 'admin') {
            return redirect()->back()->with('error', 'Tidak bisa menghapus admin!');
        }

        $anggota->delete();
        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil dihapus!');
    }
}
