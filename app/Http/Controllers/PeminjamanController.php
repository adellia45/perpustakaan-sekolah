<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // ==================== SISWA ====================

    public function pinjam(Buku $buku)
    {
        $user = Auth::user();

        // Cek stok
        if ($buku->jumlah_tersedia <= 0) {
            return back()->withErrors(['gagal' => 'Maaf, stok buku habis.']);
        }

        // Cek apakah sudah meminjam buku ini
        $sudahPinjam = Peminjaman::where('user_id', $user->id)
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjam) {
            return back()->withErrors(['gagal' => 'Anda masih meminjam buku ini.']);
        }

        // Cek max 2 buku
        $jumlahPinjam = Peminjaman::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->count();

        if ($jumlahPinjam >= 2) {
            return back()->withErrors(['gagal' => 'Maksimal meminjam 2 buku. Kembalikan buku yang lama terlebih dahulu.']);
        }

        Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => now()->addDays(7)->toDateString(),
            'status' => 'dipinjam',
        ]);

        $buku->decrement('jumlah_tersedia');

        return redirect()->route('siswa.peminjaman.index')->with('sukses', 'Buku "' . $buku->judul . '" berhasil dipinjam! Kembalikan sebelum ' . now()->addDays(7)->format('d M Y') . '.');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        if ($peminjaman->status !== 'dipinjam') {
            return back()->withErrors(['gagal' => 'Buku ini sudah dikembalikan.']);
        }

        $peminjaman->update([
            'tanggal_dikembalikan' => now()->toDateString(),
            'status' => 'dikembalikan',
        ]);

        $peminjaman->buku->increment('jumlah_tersedia');

        return back()->with('sukses', 'Buku berhasil dikembalikan!');
    }

    public function siswaIndex()
    {
        $peminjamen = Peminjaman::with('buku.kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.peminjaman.index', compact('peminjamen'));
    }

    // ==================== ADMIN ====================

    public function adminIndex(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku.kategori']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('user', fn($q2) => $q2->where('name', 'like', '%' . $request->cari . '%'))
                  ->orWhereHas('buku', fn($q2) => $q2->where('judul', 'like', '%' . $request->cari . '%'));
            });
        }

        $peminjamen = $query->latest()->paginate(15);

        return view('admin.peminjaman.index', compact('peminjamen'));
    }

    public function adminKembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return back()->withErrors(['gagal' => 'Buku ini sudah dikembalikan.']);
        }

        $peminjaman->update([
            'tanggal_dikembalikan' => now()->toDateString(),
            'status' => 'dikembalikan',
        ]);

        $peminjaman->buku->increment('jumlah_tersedia');

        return back()->with('sukses', 'Pengembalian buku berhasil dicatat!');
    }
}