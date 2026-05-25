<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KunjunganController extends Controller
{
    public function siswaIndex()
    {
        $kunjungans = Kunjungan::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('user.kunjungan.index', compact('kunjungans'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'alasan_masuk' => 'required|in:Membaca Buku,Meminjam Buku,Mengembalikan Buku,Mengerjakan Tugas,Belajar Kelompok,Lainnya',
        'keterangan' => 'nullable|string|max:255',
    ]);

    // Cek apakah sudah absen hari ini
    $sudahAbsen = Kunjungan::where('user_id', Auth::id())
        ->whereDate('tanggal_masuk', now())
        ->exists();

    if ($sudahAbsen) {
        return back()->withErrors(['gagal' => 'Anda sudah mencatat kunjungan hari ini.']);
    }

    Kunjungan::create([
        'user_id' => Auth::id(),
        'tanggal_masuk' => now()->toDateString(),
        'waktu_masuk' => now()->format('H:i:s'),
        'alasan_masuk' => $validated['alasan_masuk'],
        'keterangan' => $validated['keterangan'] ?? null,
    ]);

    return back()->with('sukses', 'Kunjungan berhasil dicatat!');
}

    public function adminIndex(Request $request)
    {
        $query = Kunjungan::with('user');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_masuk', $request->tanggal);
        }

        if ($request->filled('alasan')) {
            $query->where('alasan_masuk', $request->alasan);
        }

        $kunjungans = $query->latest()->paginate(20);

        return view('admin.kunjungan.index', compact('kunjungans'));
    }
}