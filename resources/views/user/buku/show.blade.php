@extends('layouts.user')
@section('title', $buku->judul)
@section('content')

<div style="margin-bottom:24px">
    <a href="{{ route('siswa.buku.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali ke Katalog</a>
</div>

<div class="buku-detail-grid">
    <div class="buku-detail-cover">
        @if ($buku->cover && $buku->cover !== 'no-cover.jpg')
            <img src="{{ Storage::url($buku->cover) }}" alt="{{ $buku->judul }}">
        @else
            <i class="fas fa-book"></i>
        @endif
    </div>
    <div>
        <span class="badge" style="background:{{ $buku->kategori->warna }}22;color:{{ $buku->kategori->warna };margin-bottom:12px;display:inline-flex">{{ $buku->kategori->nama }}</span>
        <h1 style="font-size:26px;font-weight:900;margin-bottom:16px;line-height:1.3">{{ $buku->judul }}</h1>

        <div style="display:grid;grid-template-columns:120px 1fr;gap:10px 20px;font-size:14px;margin-bottom:24px">
            <div style="color:var(--muted)">Penulis</div><div style="font-weight:600">{{ $buku->penulis }}</div>
            <div style="color:var(--muted)">Penerbit</div><div style="font-weight:600">{{ $buku->penerbit }}</div>
            <div style="color:var(--muted)">Tahun</div><div style="font-weight:600">{{ $buku->tahun }}</div>
            <div style="color:var(--muted)">ISBN</div><div style="font-weight:600">{{ $buku->isbn }}</div>
            <div style="color:var(--muted)">Stok Tersedia</div>
            <div>
                <span class="badge {{ $buku->jumlah_tersedia > 0 ? 'badge-green' : 'badge-red' }}">
                    {{ $buku->jumlah_tersedia }} dari {{ $buku->jumlah }} eksemplar
                </span>
            </div>
        </div>

        <div style="color:var(--muted);font-size:12px;font-weight:700;text-transform:uppercase;margin-bottom:8px;letter-spacing:0.5px">Deskripsi</div>
        <p style="font-size:14px;color:var(--fg);line-height:1.8;margin-bottom:28px">{{ $buku->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

        @if ($buku->jumlah_tersedia > 0 && !$sedangMeminjam)
            <form method="POST" action="{{ route('siswa.pinjam', $buku) }}" onsubmit="return confirm('Pinjam buku ini? Maksimal 7 hari.')">
                @csrf
                <button type="submit" class="btn btn-primary" style="font-size:15px;padding:14px 28px">
                    <i class="fas fa-hand-holding"></i> Pinjam Buku Ini
                </button>
            </form>
        @elseif ($sedangMeminjam)
            <div style="padding:14px 20px;background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);border-radius:12px;display:inline-flex;align-items:center;gap:10px;color:#fcd34d;font-size:14px;font-weight:600">
                <i class="fas fa-info-circle"></i> Kamu sedang meminjam buku ini
            </div>
        @else
            <div style="padding:14px 20px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:12px;display:inline-flex;align-items:center;gap:10px;color:#fca5a5;font-size:14px;font-weight:600">
                <i class="fas fa-times-circle"></i> Stok buku sedang habis
            </div>
        @endif
    </div>
</div>

@endsection