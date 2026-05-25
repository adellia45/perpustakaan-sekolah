@extends('layouts.admin')
@section('page-title', 'Tambah Informasi')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><div class="card-title"><i class="fas fa-plus-circle" style="color:var(--accent);margin-right:8px"></i>Tambah Informasi</div></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.informasi.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group"><label class="form-label">Judul</label><input type="text" name="judul" class="form-input" value="{{ old('judul') }}" required></div>
            <div class="form-group"><label class="form-label">Isi</label><textarea name="isi" class="form-textarea" required>{{ old('isi') }}</textarea></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label class="form-label">Tipe</label>
                    <select name="tipe" class="form-select" required>
                        <option value="info_perpus" {{ old('tipe') === 'info_perpus' ? 'selected' : '' }}>Info Perpustakaan</option>
                        <option value="pengumuman" {{ old('tipe') === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        <option value="aturan" {{ old('tipe') === 'aturan' ? 'selected' : '' }}>Aturan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="aktif" class="form-select">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="form-group"><label class="form-label">Gambar (opsional)</label><input type="file" name="gambar" class="form-input" accept="image/*"></div>
            <div style="display:flex;gap:12px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><a href="{{ route('admin.informasi.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection