@extends('layouts.admin')
@section('page-title', 'Dashboard')
@section('content')
<div class="stat-grid">
    <div class="stat-card animate-in delay-1">
        <div class="stat-icon" style="background:rgba(34,197,94,0.15);color:#4ade80"><i class="fas fa-book"></i></div>
        <div class="stat-value">{{ $totalBuku }}</div>
        <div class="stat-label">Total Buku</div>
    </div>
    <div class="stat-card animate-in delay-2">
        <div class="stat-icon" style="background:rgba(59,130,246,0.15);color:#93c5fd"><i class="fas fa-users"></i></div>
        <div class="stat-value">{{ $totalSiswa }}</div>
        <div class="stat-label">Total Siswa</div>
    </div>
    <div class="stat-card animate-in delay-3">
        <div class="stat-icon" style="background:rgba(245,158,11,0.15);color:#fcd34d"><i class="fas fa-hand-holding"></i></div>
        <div class="stat-value">{{ $totalPinjam }}</div>
        <div class="stat-label">Sedang Dipinjam</div>
    </div>
    <div class="stat-card animate-in delay-4">
        <div class="stat-icon" style="background:rgba(168,85,247,0.15);color:#c4b5fd"><i class="fas fa-clipboard-list"></i></div>
        <div class="stat-value">{{ $kunjunganHariIni }}</div>
        <div class="stat-label">Kunjungan Hari Ini</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
    <!-- Peminjaman Terbaru -->
    <div class="card animate-in delay-2">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-clock" style="color:var(--accent);margin-right:8px"></i>Peminjaman Terbaru</div>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Siswa</th><th>Buku</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($peminjamanTerbaru as $p)
                        <tr>
                            <td>
                                <div style="font-weight:600">{{ $p->user->name }}</div>
                                <div style="font-size:11px;color:var(--muted)">{{ $p->user->kelas }}</div>
                            </td>
                            <td style="font-size:13px">{{ Str::limit($p->buku->judul, 25) }}</td>
                            <td>
                                @if ($p->status === 'dipinjam')
                                    <span class="badge badge-yellow">Dipinjam</span>
                                @else
                                    <span class="badge badge-green">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:32px">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Buku Populer -->
    <div class="card animate-in delay-3">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-fire" style="color:var(--warning);margin-right:8px"></i>Buku Terpopuler</div>
        </div>
        <div class="card-body" style="padding:0">
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>#</th><th>Judul Buku</th><th>Dipinjam</th></tr></thead>
                    <tbody>
                        @forelse ($bukuPopuler as $i => $b)
                        <tr>
                            <td style="font-weight:700;color:var(--accent)">{{ $i + 1 }}</td>
                            <td style="font-size:13px">{{ $b->judul }}</td>
                            <td><span class="badge badge-blue">{{ $b->peminjaman_count }}x</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:32px">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 900px) {
        div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns: 1fr !important; }
    }
</style>
@endsection