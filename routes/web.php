<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// === AUTH ROUTES ===
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// === SISWA ===
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'siswaDashboard'])->name('dashboard');
    Route::get('/buku', [BukuController::class, 'siswaIndex'])->name('buku.index');
    Route::get('/buku/{buku}', [BukuController::class, 'siswaShow'])->name('buku.show');
    Route::post('/pinjam/{buku}', [PeminjamanController::class, 'pinjam'])->name('pinjam');
    Route::get('/peminjaman', [PeminjamanController::class, 'siswaIndex'])->name('peminjaman.index');
    Route::post('/kembalikan/{peminjaman}', [PeminjamanController::class, 'kembalikan'])->name('kembalikan');
    Route::get('/kunjungan', [KunjunganController::class, 'siswaIndex'])->name('kunjungan.index');
    Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
    Route::get('/profil', [UserController::class, 'siswaProfil'])->name('profil');
    Route::put('/profil', [UserController::class, 'siswaUpdateProfil'])->name('profil.update');
});

// === ADMIN ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
    Route::resource('buku', BukuController::class)->except(['show']);
    Route::get('/buku/{buku}', [BukuController::class, 'adminShow'])->name('buku.show');
    Route::resource('kategori', KategoriController::class);
    Route::get('/peminjaman', [PeminjamanController::class, 'adminIndex'])->name('peminjaman.index');
    Route::put('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'adminKembalikan'])->name('peminjaman.kembalikan');
    Route::get('/kunjungan', [KunjunganController::class, 'adminIndex'])->name('kunjungan.index');
    Route::resource('informasi', InformasiController::class);
    Route::get('/siswa', [UserController::class, 'adminSiswaIndex'])->name('siswa.index');
    Route::put('/siswa/{user}', [UserController::class, 'adminSiswaUpdate'])->name('siswa.update');
    Route::delete('/siswa/{user}', [UserController::class, 'adminSiswaDestroy'])->name('siswa.destroy');
});