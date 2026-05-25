@extends('layouts.admin')
@section('page-title', 'Kelola Informasi')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-bullhorn" style="color:var(--accent);margin-right:8px"></i>Daftar Informasi</div>
        <a href="{{ route('admin.informasi.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</a>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Judul</th><th>Tipe</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($informasis as $info)
                    <tr>
                        <td style="font-weight:600">{{ Str::limit($info->judul, 40) }}</td>
                        <td>
                            <span class="badge
                                @if($info->tipe === 'pengumuman') badge-yellow
                                @elseif($info->tipe === 'aturan') badge-red
                                @else badge-green
                                @endif
                            ">{{ ucfirst($info->tipe) }}</span>
                        </td>
                        <td>
                            @if ($info->aktif)
                                <span class="badge badge-green">Aktif</span>
                            @else
                                <span class="badge" style="background:rgba(107,138,122,0.15);color:var(--muted)">Nonaktif</span>
                            @endif
                        </td>
                        <td style="font-size:13px;color:var(--muted)">{{ $info->created_at->format('d M Y') }}</td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="{{ route('admin.informasi.edit', $info) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.informasi.destroy', $info) }}" onsubmit="return confirm('Hapus?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:40px">Belum ada informasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection