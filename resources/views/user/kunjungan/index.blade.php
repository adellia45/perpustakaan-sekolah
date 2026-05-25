@extends('layouts.user')
@section('title', 'Riwayat Kunjungan')
@section('content')

<div class="section-header">
    <div class="section-title"><i class="fas fa-clipboard-list" style="color:var(--accent);margin-right:8px"></i>Riwayat Kunjungan</div>
</div>

<div class="card">
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Alasan Masuk</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjungans as $k)
                    <tr>
                        <td style="font-weight:600">{{ $k->tanggal_masuk->format('d M Y') }}</td>
                        <td>{{ $k->waktu_masuk }}</td>
                        <td><span class="badge badge-blue">{{ $k->alasan_masuk }}</span></td>
                        <td style="color:var(--muted);font-size:13px">{{ $k->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:40px">Belum ada riwayat kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{ $kunjungans->links() }}

@endsection