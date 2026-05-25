<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // ==================== SISWA ====================

    public function siswaProfil()
    {
        $user = Auth::user();
        return view('user.profil', compact('user'));
    }

    public function siswaUpdateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string|max:500',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password_lama' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Cek password lama kalau mau ganti password
        if ($request->filled('password')) {
            if (!Hash::check($request->password_lama, $user->password)) {
                return back()->withErrors(['password_lama' => 'Password lama salah!']);
            }
            $validated['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('foto')) {
            if ($user->foto && $user->foto !== 'default.png') {
                Storage::disk('public')->delete('fotos/' . $user->foto);
            }
            $fileName = time() . '_' . $request->file('foto')->getClientOriginalName();
            $request->file('foto')->storeAs('fotos', $fileName, 'public');
            $validated['foto'] = $fileName;
        }

        $user->update($validated);

        return back()->with('sukses', 'Profil berhasil diperbarui!');
    }

    // ==================== ADMIN ====================

    public function adminSiswaIndex(Request $request)
    {
        $query = User::where('role', 'siswa');

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->cari . '%')
                  ->orWhere('nisn', 'like', '%' . $request->cari . '%')
                  ->orWhere('kelas', 'like', '%' . $request->cari . '%');
            });
        }

        $siswas = $query->latest()->paginate(15);
        return view('admin.siswa.index', compact('siswas'));
    }

    public function adminSiswaUpdate(Request $request, User $user)
    {
        if ($user->role !== 'siswa') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:users,nisn,' . $user->id,
            'kelas' => 'required|string|max:50',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return back()->with('sukses', 'Data siswa berhasil diperbarui!');
    }

    public function adminSiswaDestroy(User $user)
    {
        if ($user->role !== 'siswa') {
            abort(404);
        }

        if ($user->peminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->withErrors(['gagal' => 'Tidak bisa hapus siswa yang masih memiliki buku dipinjam!']);
        }

        if ($user->foto && $user->foto !== 'default.png') {
            Storage::disk('public')->delete('fotos/' . $user->foto);
        }

        $user->delete();
        return back()->with('sukses', 'Siswa berhasil dihapus!');
    }
}