<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;   // ← tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // ==================== ADMIN ====================

    public function index()
    {
        $bukus = Buku::with('kategori')->latest()->paginate(10);
        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.buku.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|string|max:20|unique:bukus',
            'jumlah' => 'required|integer|min:1',
            'kategori_id' => 'required|exists:kategoris,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);
        $validated['jumlah_tersedia'] = $validated['jumlah'];

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($validated);

        return redirect()->route('admin.buku.index')->with('sukses', 'Buku berhasil ditambahkan!');
    }

    public function adminShow(Buku $buku)
    {
        $buku->load('kategori', 'peminjaman.user');
        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        $kategoris = Kategori::all();
        return view('admin.buku.edit', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|string|max:20|unique:bukus,isbn,' . $buku->id,
            'jumlah' => 'required|integer|min:1',
            'kategori_id' => 'required|exists:kategoris,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);

        // Hitung selisih jumlah
        $selisih = $validated['jumlah'] - $buku->jumlah;
        $sedangDipinjam = $buku->jumlah - $buku->jumlah_tersedia;
        $tersediaBaru = $buku->jumlah_tersedia + $selisih;

        if ($tersediaBaru < 0) {
            return back()->withErrors(['jumlah' => 'Jumlah tidak boleh kurang dari buku yang sedang dipinjam (' . $sedangDipinjam . ')'])->withInput();
        }

        $validated['jumlah_tersedia'] = $tersediaBaru;

        if ($request->hasFile('cover')) {
            if ($buku->cover && $buku->cover !== 'no-cover.jpg') {
                Storage::disk('public')->delete($buku->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($validated);

        return redirect()->route('admin.buku.index')->with('sukses', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->peminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->withErrors(['gagal' => 'Tidak bisa hapus buku yang sedang dipinjam!']);
        }

        if ($buku->cover && $buku->cover !== 'no-cover.jpg') {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();
        return redirect()->route('admin.buku.index')->with('sukses', 'Buku berhasil dihapus!');
    }

    // ==================== SISWA ====================

    public function siswaIndex(Request $request)
    {
        $query = Buku::with('kategori')->where('jumlah_tersedia', '>', 0);

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->cari . '%')
                  ->orWhere('penulis', 'like', '%' . $request->cari . '%')
                  ->orWhere('isbn', 'like', '%' . $request->cari . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $bukus = $query->latest()->paginate(12);
        $kategoris = Kategori::all();

        return view('user.buku.index', compact('bukus', 'kategoris'));
    }

    public function siswaShow(Buku $buku)
    {
        $buku->load('kategori');
        $user = auth()->user();
        $sedangMeminjam = Peminjaman::where('user_id', $user->id)
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();

        return view('user.buku.show', compact('buku', 'sedangMeminjam'));
    }
}