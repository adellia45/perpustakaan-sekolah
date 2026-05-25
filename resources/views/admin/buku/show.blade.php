@extends('layouts.admin')
@section('page-title', 'Detail Buku')
@section('content')
<div style="display:flex;gap:12px;margin-bottom:24px">
    <a href="{{ route('admin.buku.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
</div>
<div style="display:grid;grid-template-columns:250px 1fr;gap:32px;max-width:900px">
    <div>
        @if ($buku->cover && $buku->cover !== 'no-cover.jpg')
            <img src="{{ Storage::url($buku->cover) }}" style="width:100%;border-radius:16px;border:1px solid var(--border)">
        @else
            <div style="width:100%;aspect-ratio:3/4;border-radius:16px;background:var(--card);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:60px;color:var(--border)"><i class="fas fa-book"></i></div>
        @endif
    </div>
    <div>
        <span class="badge" style="background:{{ $buku->kategori->warna }}22;color:{{ $buku->kategori->warna }};margin-bottom:12px;display:inline-flex">{{ $buku->kategori->nama }}</span>
        <h2 style="font-size:24px;font-weight:900;margin-bottom:16px;line-height:1.3">{{ $buku->judul }}</h2>
        <div style="display:grid;grid-template-columns:120px 1fr;gap:10px 20px;font-size:14px;margin-bottom:24px">
            <div style="color:var(--muted)">Penulis</div><div style="font-weight:600">{{ $buku->penulis }}</div>
            <div style="color:var(--muted)">Penerbit</div><div style="font-weight:600">{{ $buku->penerbit }}</div>
            <div style="color:var(--muted)">Tahun</div><div style="font-weight:600">{{ $buku->tahun }}</div>
            <div style="color:var(--muted)">ISBN</div><div style="font-weight:600">{{ $buku->isbn }}</div>
            <div style="color:var(--muted)">Jumlah</div><div style="font-weight:600">{{ $buku->jumlah }} eksemplar</div>
            <div style="color:var(--muted)">Tersedia</div><div style="font-weight:600;color:{{ $buku->jumlah_tersedia > 0 ? 'var(--accent)' : 'var(--danger)' }}">{{ $buku->jumlah_tersedia }}</div>
        </div>
        <div style="color:var(--muted);font-size:12px;font-weight:700;text-transform:uppercase;margin-bottom:8px;letter-spacing:0.5px">Deskripsi</div>
        <p style="font-size:14px;color:var(--fg);line-height:1.8">{{ $buku->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

        @if ($buku->peminjaman->count() > 0)
        <div style="margin-top:32px">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px">Riwayat Peminjaman</h3>
            <div class="table-wrapper">
                <table>
                    <thead><tr><th>Peminjam</th><th>Tgl Pinjam</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($buku->peminjaman->take(10) as $p)
                        <tr>
                            <td><div style="font-weight:600">{{ $p->user->name }}</div><div style="font-size:11px;color:var(--muted)">{{ $p->user->kelas }}</div></td>
                            <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                            <td><span class="badge {{ $p->status === 'dipinjam' ? 'badge-yellow' : 'badge-green' }}">{{ ucfirst($p->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection