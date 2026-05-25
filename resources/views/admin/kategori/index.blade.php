@extends('layouts.admin')
@section('page-title', 'Kelola Kategori')
@section('content')
<div class="card" style="max-width:700px">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-tags" style="color:var(--accent);margin-right:8px"></i>Daftar Kategori</div>
    </div>
    <div class="card-body">
        <!-- Form Tambah -->
        <form method="POST" action="{{ route('admin.kategori.store') }}" style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap">
            @csrf
            <input type="text" name="nama" class="form-input" placeholder="Nama kategori baru" style="flex:1;min-width:200px" required>
            <input type="color" name="warna" value="#22c55e" style="width:50px;height:44px;border:1px solid var(--border);border-radius:10px;background:var(--card);cursor:pointer;padding:4px">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah</button>
        </form>

        <!-- Daftar -->
        @foreach ($kategoris as $kat)
        <form method="POST" action="{{ route('admin.kategori.update', $kat) }}" style="display:flex;align-items:center;gap:12px;padding:14px 0;border-bottom:1px solid var(--border);flex-wrap:wrap">
            @csrf @method('PUT')
            <span class="badge" style="background:{{ $kat->warna }}22;color:{{ $kat->warna }};min-width:24px;justify-content:center">{{ $kat->bukus_count }}</span>
            <input type="text" name="nama" value="{{ $kat->nama }}" class="form-input" style="flex:1;min-width:180px;padding:8px 12px" required>
            <input type="color" name="warna" value="{{ $kat->warna }}" style="width:40px;height:36px;border:1px solid var(--border);border-radius:8px;background:var(--card);cursor:pointer;padding:3px">
            <button type="submit" class="btn btn-warning btn-sm"><i class="fas fa-save"></i></button>
            <form method="POST" action="{{ route('admin.kategori.destroy', $kat) }}" onsubmit="return confirm('Hapus kategori ini?')" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
            </form>
        </form>
        @endforeach
    </div>
</div>
@endsection