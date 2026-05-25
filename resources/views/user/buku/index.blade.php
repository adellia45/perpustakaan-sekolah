@extends('layouts.user')
@section('title', 'Katalog Buku')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:24px">
    <div class="section-title"><i class="fas fa-book" style="color:var(--accent);margin-right:8px"></i>Katalog Buku</div>
    <form method="GET" action="{{ route('siswa.buku.index') }}" style="display:flex;gap:10px;flex-wrap:wrap">
        <input type="text" name="cari" class="form-input" placeholder="Cari judul/penulis..." value="{{ request('cari') }}" style="width:220px;padding:10px 14px">
        <select name="kategori" class="form-select" style="width:160px;padding:10px 14px">
            <option value="">Semua Kategori</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
        @if (request('cari') || request('kategori'))
            <a href="{{ route('siswa.buku.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-times"></i> Reset</a>
        @endif
    </form>
</div>

<div class="buku-grid">
    @forelse ($bukus as $buku)
    <a href="{{ route('siswa.buku.show', $buku) }}" class="buku-card">
        <div class="buku-card-cover">
            @if ($buku->cover && $buku->cover !== 'no-cover.jpg')
                <img src="{{ Storage::url($buku->cover) }}" alt="{{ $buku->judul }}">
            @else
                <i class="fas fa-book"></i>
            @endif
            <span class="buku-card-badge" style="background:{{ $buku->kategori->warna }}22;color:{{ $buku->kategori->warna }}">{{ $buku->kategori->nama }}</span>
        </div>
        <div class="buku-card-body">
            <div class="buku-card-title">{{ $buku->judul }}</div>
            <div class="buku-card-author">{{ $buku->penulis }} &middot; {{ $buku->tahun }}</div>
            <div class="buku-card-stok {{ $buku->jumlah_tersedia > 0 ? 'badge-green' : 'badge-red' }}">
                {{ $buku->jumlah_tersedia > 0 ? 'Tersedia: ' . $buku->jumlah_tersedia : 'Habis' }}
            </div>
        </div>
    </a>
    @empty
        <div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:var(--muted)">
            <i class="fas fa-search" style="font-size:40px;margin-bottom:16px;display:block"></i>
            Tidak ada buku ditemukan.
        </div>
    @endforelse
</div>

{{ $bukus->links() }}

@endsection