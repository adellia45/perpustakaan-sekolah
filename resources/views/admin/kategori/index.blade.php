@extends('layouts.admin')
@section('page-title', 'Kelola Kategori')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-tags" style="color:var(--accent);margin-right:8px"></i>Daftar Kategori</div>
    </div>
    <div class="card-body">
        <!-- Form Tambah -->
        <form method="POST" action="{{ route('admin.kategori.store') }}" style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;align-items:end">
            @csrf
            <div style="flex:1;min-width:200px">
                <label class="form-label">Nama Kategori Baru</label>
                <input type="text" name="nama" class="form-input" placeholder="Contoh: Sains" required>
            </div>
            <div>
                <label class="form-label">Warna</label>
                <input type="color" name="warna" value="#2563eb" style="width:50px;height:42px;border:1px solid var(--border);border-radius:10px;background:var(--input-bg);cursor:pointer;padding:4px">
            </div>
            <button type="submit" class="btn btn-primary btn-sm" style="height:42px"><i class="fas fa-plus"></i> Tambah</button>
        </form>

        <!-- Daftar Kategori -->
        @foreach ($kategoris as $kat)
        <div style="display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid var(--border);flex-wrap:wrap">
            <span class="badge badge-blue" style="min-width:28px;justify-content:center">{{ $kat->bukus_count }}</span>

            <!-- Form Edit -->
            <form method="POST" action="{{ route('admin.kategori.update', $kat) }}" style="display:flex;gap:10px;flex:1;min-width:0;align-items:center;flex-wrap:wrap">
                @csrf @method('PUT')
                <input type="text" name="nama" value="{{ $kat->nama }}" class="form-input" style="flex:1;min-width:160px;padding:8px 12px" required>
                <input type="color" name="warna" value="{{ $kat->warna }}" style="width:38px;height:36px;border:1px solid var(--border);border-radius:8px;background:var(--input-bg);cursor:pointer;padding:3px">
                <button type="submit" class="btn btn-warning btn-sm"><i class="fas fa-save"></i> Simpan</button>
            </form>

            <!-- Form Hapus (terpisah, bukan nested) -->
            <form method="POST" action="{{ route('admin.kategori.destroy', $kat) }}" onsubmit="return confirm('Hapus kategori ini?')" style="flex-shrink:0">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection