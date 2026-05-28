@extends('layouts.user')
@section('title', 'Beranda')
@section('content')

<!-- Hero -->
<div class="hero animate-in">
    <div class="hero-title">Selamat Datang, <span>{{ auth()->user()->name }}</span></div>
    <p class="hero-desc">Jelajahi koleksi buku perpustakaan SMKN 4 Bogor, pinjam buku yang kamu butuhkan, dan catat kunjunganmu di sini.</p>
</div>

<!-- Stats -->
<div class="stats-mini">
    <div class="stat-mini animate-in delay-1">
        <div class="stat-mini-icon"><i class="fas fa-hand-holding"></i></div>
        <div class="stat-mini-value">{{ $jumlahPinjam }}</div>
        <div class="stat-mini-label">Buku Dipinjam</div>
    </div>
    <div class="stat-mini animate-in delay-2">
        <div class="stat-mini-icon"><i class="fas fa-clipboard-check"></i></div>
        <div class="stat-mini-value">{{ $totalKunjungan }}</div>
        <div class="stat-mini-label">Total Kunjungan</div>
    </div>
    <div class="stat-mini animate-in delay-3">
        <div class="stat-mini-icon"><i class="fas fa-book"></i></div>
        <div class="stat-mini-value">{{ App\Models\Buku::count() }}</div>
        <div class="stat-mini-label">Total Koleksi</div>
    </div>
</div>

<!-- Absen -->
<div class="absen-card animate-in delay-2">
    @if ($sudahAbsen)
        <div style="color:var(--success);font-size:40px;margin-bottom:12px"><i class="fas fa-check-circle"></i></div>
        <h3 style="margin-bottom:8px">Kamu Sudah Mencatat Kunjungan Hari Ini</h3>
        <p style="color:var(--muted);font-size:14px">Terima kasih sudah berkunjung ke perpustakaan. Sampai jumpa besok!</p>
    @else
        <h3 style="margin-bottom:16px"><i class="fas fa-sign-in-alt" style="color:var(--accent);margin-right:8px"></i>Catat Kunjungan Hari Ini</h3>
        <form method="POST" action="{{ route('siswa.kunjungan.store') }}" style="max-width:400px;margin:0 auto">
            @csrf
            <div style="display:flex;gap:12px;align-items:end;flex-wrap:wrap;justify-content:center">
                <div style="flex:1;min-width:200px">
                    <label class="form-label">Alasan Masuk</label>
                    <select name="alasan_masuk" class="form-select" required>
                        <option value="">-- Pilih Alasan --</option>
                        <option value="Membaca Buku">Membaca Buku</option>
                        <option value="Meminjam Buku">Meminjam Buku</option>
                        <option value="Mengembalikan Buku">Mengembalikan Buku</option>
                        <option value="Mengerjakan Tugas">Mengerjakan Tugas</option>
                        <option value="Belajar Kelompok">Belajar Kelompok</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Catat</button>
            </div>
        </form>
    @endif
</div>

<!-- Buku Terbaru -->
<div class="section-header">
    <div class="section-title"><i class="fas fa-star" style="color:var(--accent);margin-right:8px"></i>Buku Terbaru</div>
    <a href="{{ route('siswa.buku.index') }}" class="section-link">Lihat Semua <i class="fas fa-arrow-right" style="margin-left:4px"></i></a>
</div>
<div class="buku-grid">
    @foreach ($bukuTerbaru as $buku)
    @php $warna = $buku->kategori->warna; @endphp
    <a href="{{ route('siswa.buku.show', $buku) }}" class="buku-card">
        <div class="buku-card-cover">
            @if ($buku->cover && $buku->cover !== 'no-cover.jpg')
                <img src="{{ Storage::url($buku->cover) }}" alt="{{ $buku->judul }}">
            @else
                <i class="fas fa-book"></i>
            @endif
            <span class="buku-card-badge" style="background:{{ $warna }}">{{ $buku->kategori->nama }}</span>
        </div>
        <div class="buku-card-body">
            <div class="buku-card-title">{{ $buku->judul }}</div>
            <div class="buku-card-author">{{ $buku->penulis }}</div>
            <div class="buku-card-stok {{ $buku->jumlah_tersedia > 0 ? 'badge-green' : 'badge-red' }}">
                {{ $buku->jumlah_tersedia > 0 ? 'Tersedia: ' . $buku->jumlah_tersedia : 'Habis' }}
            </div>
        </div>
    </a>
    @endforeach
</div>

<!-- Buku Populer -->
<div class="section-header">
    <div class="section-title"><i class="fas fa-fire" style="color:var(--warning);margin-right:8px"></i>Buku Populer</div>
</div>
<div class="buku-grid" style="margin-bottom:32px">
    @foreach ($bukuPopuler as $buku)
    <a href="{{ route('siswa.buku.show', $buku) }}" class="buku-card">
        <div class="buku-card-cover">
            @if ($buku->cover && $buku->cover !== 'no-cover.jpg')
                <img src="{{ Storage::url($buku->cover) }}" alt="{{ $buku->judul }}">
            @else
                <i class="fas fa-book"></i>
            @endif
            <span class="buku-card-badge" style="background:var(--warning)"><i class="fas fa-fire" style="margin-right:4px"></i>{{ $buku->peminjaman_count }}x</span>
        </div>
        <div class="buku-card-body">
            <div class="buku-card-title">{{ $buku->judul }}</div>
            <div class="buku-card-author">{{ $buku->penulis }}</div>
        </div>
    </a>
    @endforeach
</div>

<!-- Informasi -->
<div class="section-header">
    <div class="section-title"><i class="fas fa-bullhorn" style="color:var(--accent);margin-right:8px"></i>Informasi Perpustakaan</div>
</div>
<div class="info-grid">
    @foreach ($informasis as $info)
    <div class="info-card">
        <div class="info-card-type" style="color:
            @if($info->tipe === 'pengumuman') var(--warning)
            @elseif($info->tipe === 'aturan') var(--danger)
            @else var(--accent)
            @endif
        ">
            @if($info->tipe === 'pengumuman') <i class="fas fa-bullhorn"></i> Pengumuman
            @elseif($info->tipe === 'aturan') <i class="fas fa-gavel"></i> Aturan
            @else <i class="fas fa-info-circle"></i> Info Perpus
            @endif
        </div>
        <div class="info-card-title">{{ $info->judul }}</div>
        <div class="info-card-text">{{ $info->isi }}</div>
    </div>
    @endforeach
</div>

@endsection