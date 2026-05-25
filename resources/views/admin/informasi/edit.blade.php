@extends('layouts.admin')
@section('page-title', 'Edit Informasi')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header"><div class="card-title"><i class="fas fa-edit" style="color:var(--warning);margin-right:8px"></i>Edit Informasi</div></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.informasi.update', $informasi) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-group"><label class="form-label">Judul</label><input type="text" name="judul" class="form-input" value="{{ old('judul', $informasi->judul) }}" required></div>
            <div class="form-group"><label class="form-label">Isi</label><textarea name="isi" class="form-textarea" required>{{ old('isi', $informasi->isi) }}</textarea></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group">
                    <label class="form-label">Tipe</label>
                    <select name="tipe" class="form-select" required>
                        <option value="info_perpus" {{ old('tipe', $informasi->tipe) === 'info_perpus' ? 'selected' : '' }}>Info Perpustakaan</option>
                        <option value="pengumuman" {{ old('tipe', $informasi->tipe) === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        <option value="aturan" {{ old('tipe', $informasi->tipe) === 'aturan' ? 'selected' : '' }}>Aturan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="aktif" class="form-select">
                        <option value="1" {{ !$informasi->aktif ? '' : 'selected' }}>Aktif</option>
                        <option value="0" {{ $informasi->aktif ? '' : 'selected' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="form-group"><label class="form-label">Gambar (kosongkan jika tidak diganti)</label><input type="file" name="gambar" class="form-input" accept="image/*"></div>
            <div style="display:flex;gap:12px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button><a href="{{ route('admin.informasi.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </form>
    </div>
</div>
@endsection