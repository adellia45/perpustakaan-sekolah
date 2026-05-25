@extends('layouts.user')
@section('title', 'Peminjaman Saya')
@section('content')

<div class="section-header">
    <div class="section-title"><i class="fas fa-hand-holding" style="color:var(--accent);margin-right:8px"></i>Riwayat Peminjaman</div>
</div>

<div class="card">
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Dikembalikan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjamen as $p)
                    <tr>
                        <td>
                            <div style="font-weight:600">{{ Str::limit($p->buku->judul, 30) }}</div>
                            <div style="font-size:11px;color:var(--muted)">{{ $p->buku->penulis }}</div>
                        </td>
                        <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                        <td>{{ $p->tanggal_kembali->format('d M Y') }}</td>
                        <td>{{ $p->tanggal_dikembalikan ? $p->tanggal_dikembalikan->format('d M Y') : '-' }}</td>
                        <td>
                            @if ($p->status === 'dipinjam')
                                <span class="badge badge-yellow">Dipinjam</span>
                            @else
                                <span class="badge badge-green">Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            @if ($p->status === 'dipinjam')
                                <form method="POST" action="{{ route('siswa.kembalikan', $p) }}" onsubmit="return confirm('Kembalikan buku ini?')">
                                    @csrf
                                    <button class="btn btn-primary btn-sm"><i class="fas fa-undo"></i> Kembalikan</button>
                                </form>
                            @else
                                <span style="color:var(--muted);font-size:13px">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:40px">Belum ada riwayat peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection