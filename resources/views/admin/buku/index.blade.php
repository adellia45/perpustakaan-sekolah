@extends('layouts.admin')
@section('page-title', 'Kelola Buku')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-book" style="color:var(--accent);margin-right:8px"></i>Daftar Buku ({{ $bukus->total() }})</div>
        <a href="{{ route('admin.buku.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Buku</a>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Tersedia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukus as $buku)
                    <tr>
                        <td>
                            @if ($buku->cover && $buku->cover !== 'no-cover.jpg')
                                <img src="{{ Storage::url($buku->cover) }}" class="buku-cover" alt="{{ $buku->judul }}">
                            @else
                                <div class="buku-cover" style="display:flex;align-items:center;justify-content:center"><i class="fas fa-book" style="font-size:18px;color:var(--border)"></i></div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight:600">{{ Str::limit($buku->judul, 35) }}</div>
                            <div style="font-size:11px;color:var(--muted)">{{ $buku->isbn }}</div>
                        </td>
                        <td style="font-size:13px">{{ $buku->penulis }}</td>
                        <td>
                            <span class="badge" style="background:{{ $buku->kategori->warna }}22;color:{{ $buku->kategori->warna }}">{{ $buku->kategori->nama }}</span>
                        </td>
                        <td style="font-weight:700">{{ $buku->jumlah }}</td>
                        <td>
                            <span class="badge {{ $buku->jumlah_tersedia > 0 ? 'badge-green' : 'badge-red' }}">
                                {{ $buku->jumlah_tersedia }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="{{ route('admin.buku.show', $buku) }}" class="btn btn-info btn-sm" title="Detail"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.buku.destroy', $buku) }}" onsubmit="return confirm('Hapus buku ini?')" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:40px">Belum ada buku. Klik "Tambah Buku" untuk menambahkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $bukus->links() }}
@endsection