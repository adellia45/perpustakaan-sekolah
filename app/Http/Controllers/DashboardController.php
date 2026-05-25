<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Kunjungan;
use App\Models\Informasi;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalBuku = Buku::count();
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalPinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalKunjungan = Kunjungan::count();
        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->take(5)
            ->get();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_masuk', now())->count();
        $peminjamanTerbaru = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBuku', 'totalSiswa', 'totalPinjam',
            'totalKunjungan', 'bukuPopuler', 'kunjunganHariIni',
            'peminjamanTerbaru'
        ));
    }

    public function siswaDashboard()
    {
        $user = Auth::user();
        $informasis = Informasi::where('aktif', true)
            ->latest()
            ->take(3)
            ->get();
        $bukuTerbaru = Buku::with('kategori')
            ->latest()
            ->take(6)
            ->get();
        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->take(4)
            ->get();
        $jumlahPinjam = Peminjaman::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->count();
        $totalKunjungan = Kunjungan::where('user_id', $user->id)->count();

        // Cek apakah siswa sudah absen hari ini
        $sudahAbsen = Kunjungan::where('user_id', $user->id)
            ->whereDate('tanggal_masuk', now())
            ->exists();

        return view('user.dashboard', compact(
            'informasis', 'bukuTerbaru', 'bukuPopuler',
            'jumlahPinjam', 'totalKunjungan', 'sudahAbsen'
        ));
    }
}