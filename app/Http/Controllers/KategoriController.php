<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('bukus')->latest()->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:kategoris',
            'warna' => 'nullable|string|max:7',
        ]);

        Kategori::create($validated);

        return back()->with('sukses', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:kategoris,nama,' . $kategori->id,
            'warna' => 'nullable|string|max:7',
        ]);

        $kategori->update($validated);

        return back()->with('sukses', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->bukus()->exists()) {
            return back()->withErrors(['gagal' => 'Tidak bisa hapus kategori yang masih memiliki buku!']);
        }

        $kategori->delete();
        return back()->with('sukses', 'Kategori berhasil dihapus!');
    }
}