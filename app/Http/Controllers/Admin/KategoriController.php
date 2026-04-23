<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('bukus')->get();
        return view('admin.kategori.index', compact('kategoris'));
    }
    
    public function create()
    {
        return view('admin.kategori.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:kategoris,nama',
            'deskripsi' => 'nullable'
        ]);
        
        Kategori::create([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'deskripsi' => $request->deskripsi
        ]);
        
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }
    
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }
    
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|unique:kategoris,nama,' . $id,
            'deskripsi' => 'nullable'
        ]);
        
        $kategori->update([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'deskripsi' => $request->deskripsi
        ]);
        
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diupdate!');
    }
    
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        
        if ($kategori->bukus()->count() > 0) {
            return redirect()->back()->with('error', 'Kategori masih memiliki buku, tidak bisa dihapus!');
        }
        
        $kategori->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}