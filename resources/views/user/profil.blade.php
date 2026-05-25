@extends('layouts.user')
@section('title', 'Profil Saya')
@section('content')

<div class="card" style="max-width:700px">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-user" style="color:var(--accent);margin-right:8px"></i>Profil Saya</div>
    </div>
    <div class="card-body">
        <div class="profil-header">
            <div class="profil-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            <div>
                <div class="profil-name">{{ $user->name }}</div>
                <div class="profil-info-item">NISN: <span>{{ $user->nisn ?? '-' }}</span></div>
                <div class="profil-info-item">Kelas: <span>{{ $user->kelas ?? '-' }}</span></div>
                <div class="profil-info-item">Email: <span>{{ $user->email }}</span></div>
            </div>
        </div>

        <form method="POST" action="{{ route('siswa.profil.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" value="{{ $user->name }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-input" value="{{ $user->no_hp }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-textarea" placeholder="Alamat lengkap">{{ $user->alamat }}</textarea>
                </div>
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Foto Profil</label>
                    <input type="file" name="foto" class="form-input" accept="image/jpeg,image/png,image/jpg">
                    <div style="font-size:12px;color:var(--muted);margin-top:4px">Kosongkan jika tidak ingin mengganti</div>
                </div>
            </div>

            <hr style="border-color:var(--border);margin:24px 0">

            <h3 style="font-size:15px;font-weight:700;margin-bottom:16px">Ganti Password (Opsional)</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label class="form-label">Password Lama</label>
                    <input type="password" name="password_lama" class="form-input" placeholder="Isi jika ingin ganti">
                </div>
                <div class="form-group"></div>
                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter">
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top:8px"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </form>
    </div>
</div>

@endsection