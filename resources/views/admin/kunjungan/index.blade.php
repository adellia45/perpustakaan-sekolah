@extends('layouts.admin')
@section('page-title', 'Data Kunjungan')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-clipboard-list" style="color:var(--accent);margin-right:8px"></i>Data Kunjungan Perpustakaan</div>
        <form method="GET" style="display:flex;gap:8px">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-input" style="padding:8px 12px;font-size:13px">
            <select name="alasan" class="form-select" style="padding:8px 12px;font-size:13px;width:180px">
                <option value="">Semua Alasan</option>
                <option value="Membaca Buku" {{ request('alasan') === 'Membaca Buku' ? 'selected' : '' }}>Membaca Buku</option>
                <option value="Meminjam Buku" {{ request('alasan') === 'Meminjam Buku' ? 'selected' : '' }}>Meminjam Buku</option>
                <option value="Mengembalikan Buku" {{ request('alasan') === 'Mengembalikan Buku' ? 'selected' : '' }}>Mengembalikan Buku</option>
                <option value="Mengerjakan Tugas" {{ request('alasan') === 'Mengerjakan Tugas' ? 'selected' : '' }}>Mengerjakan Tugas</option>
                <option value="Belajar Kelompok" {{ request('alasan') === 'Belajar Kelompok' ? 'selected' : '' }}>Belajar Kelompok</option>
                <option value="Lainnya" {{ request('alasan') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Nama</th><th>NISN</th><th>Kelas</th><th>Tanggal</th><th>Waktu</th><th>Alasan</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    @forelse ($kunjungans as $k)
                    <tr>
                        <td style="font-weight:600">{{ $k->user->name }}</td>
                        <td>{{ $k->user->nisn ?? '-' }}</td>
                        <td>{{ $k->user->kelas ?? '-' }}</td>
                        <td>{{ $k->tanggal_masuk->format('d M Y') }}</td>
                        <td>{{ $k->waktu_masuk }}</td>
                        <td><span class="badge badge-blue">{{ $k->alasan_masuk }}</span></td>
                        <td style="color:var(--muted);font-size:13px">{{ $k->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:40px">Belum ada data kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $kunjungans->links() }}
@endsection