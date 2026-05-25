@extends('layouts.admin')
@section('page-title', 'Edit Buku')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-edit" style="color:var(--warning);margin-right:8px"></i>Edit Buku</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.buku.update', $buku) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-input" value="{{ old('judul', $buku->judul) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-input" value="{{ old('penulis', $buku->penulis) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-input" value="{{ old('penerbit', $buku->penerbit) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-input" value="{{ old('tahun', $buku->tahun) }}" min="1900" max="{{ date('Y') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-input" value="{{ old('isbn', $buku->isbn) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id', $buku->kategori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Eksemplar (Total: {{ $buku->jumlah }}, Dipinjam: {{ $buku->jumlah - $buku->jumlah_tersedia }})</label>
                    <input type="number" name="jumlah" class="form-input" value="{{ old('jumlah', $buku->jumlah) }}" min="{{ $buku->jumlah - $buku->jumlah_tersedia }}" required>
                </div>
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Cover Buku (kosongkan jika tidak diganti)</label>
                    <input type="file" name="cover" class="form-input" accept="image/jpeg,image/png,image/jpg">
                </div>
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-textarea">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                </div>
            </div>
            <div style="display:flex;gap:12px;margin-top:8px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection