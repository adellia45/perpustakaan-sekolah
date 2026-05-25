@extends('layouts.admin')
@section('page-title', 'Kelola Peminjaman')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-hand-holding" style="color:var(--accent);margin-right:8px"></i>Data Peminjaman</div>
        <form method="GET" style="display:flex;gap:8px">
            <select name="status" class="form-select" style="padding:8px 12px;font-size:13px;width:140px">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
            <input type="text" name="cari" class="form-input" placeholder="Cari nama/judul..." value="{{ request('cari') }}" style="width:200px;padding:8px 12px;font-size:13px">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Peminjam</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Dikembalikan</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($peminjamen as $p)
                    <tr>
                        <td>
                            <div style="font-weight:600">{{ $p->user->name }}</div>
                            <div style="font-size:11px;color:var(--muted)">{{ $p->user->nisn }} &middot; {{ $p->user->kelas }}</div>
                        </td>
                        <td style="font-size:13px">{{ Str::limit($p->buku->judul, 30) }}</td>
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
                                <form method="POST" action="{{ route('admin.peminjaman.kembalikan', $p) }}" onsubmit="return confirm('Catat pengembalian?')">
                                    @csrf @method('PUT')
                                    <button class="btn btn-primary btn-sm"><i class="fas fa-undo"></i> Kembalikan</button>
                                </form>
                            @else
                                <span style="color:var(--muted);font-size:12px">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:40px">Belum ada data peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $peminjamen->links() }}
@endsection