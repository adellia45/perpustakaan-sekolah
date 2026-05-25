@extends('layouts.admin')
@section('page-title', 'Tambah Buku')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-plus-circle" style="color:var(--accent);margin-right:8px"></i>Tambah Buku Baru</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-input" placeholder="Judul buku lengkap" value="{{ old('judul') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-input" placeholder="Nama penulis" value="{{ old('penulis') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-input" placeholder="Nama penerbit" value="{{ old('penerbit') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-input" placeholder="2024" min="1900" max="{{ date('Y') }}" value="{{ old('tahun', date('Y')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-input" placeholder="978-xxx-xxx-xxx" value="{{ old('isbn') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Eksemplar</label>
                    <input type="number" name="jumlah" class="form-input" placeholder="1" min="1" value="{{ old('jumlah', 1) }}" required>
                </div>
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Cover Buku</label>
                    <input type="file" name="cover" class="form-input" accept="image/jpeg,image/png,image/jpg">
                </div>
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-textarea" placeholder="Deskripsi singkat tentang buku...">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Buku</button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection