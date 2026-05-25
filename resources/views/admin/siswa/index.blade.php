@extends('layouts.admin')
@section('page-title', 'Data Siswa')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-users" style="color:var(--accent);margin-right:8px"></i>Data Siswa ({{ $siswas->total() }})</div>
        <form method="GET" style="display:flex;gap:8px">
            <input type="text" name="cari" class="form-input" placeholder="Cari nama/NISN/kelas..." value="{{ request('cari') }}" style="width:250px;padding:8px 12px;font-size:13px">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body" style="padding:0">
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Nama</th><th>NISN</th><th>Kelas</th><th>Email</th><th>No HP</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($siswas as $s)
                    <tr>
                        <td style="font-weight:600">{{ $s->name }}</td>
                        <td>{{ $s->nisn ?? '-' }}</td>
                        <td>{{ $s->kelas ?? '-' }}</td>
                        <td style="font-size:13px">{{ $s->email }}</td>
                        <td style="font-size:13px">{{ $s->no_hp ?? '-' }}</td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="#" onclick="editSiswa({{ $s->id }}, '{{ $s->name }}', '{{ $s->nisn }}', '{{ $s->kelas }}', '{{ $s->email }}', '{{ $s->no_hp }}')" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.siswa.destroy', $s) }}" onsubmit="return confirm('Hapus siswa ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:40px">Tidak ada data siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $siswas->links() }}

<!-- Modal Edit -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:200;align-items:center;justify-content:center">
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:16px;padding:32px;width:90%;max-width:500px">
        <h3 style="font-size:18px;font-weight:700;margin-bottom:20px">Edit Data Siswa</h3>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="form-group"><label class="form-label">Nama</label><input type="text" name="name" id="eName" class="form-input" required></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div class="form-group"><label class="form-label">NISN</label><input type="text" name="nisn" id="eNisn" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Kelas</label><input type="text" name="kelas" id="eKelas" class="form-input" required></div>
            </div>
            <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" id="eEmail" class="form-input" required></div>
            <div class="form-group"><label class="form-label">No HP</label><input type="text" name="no_hp" id="eHp" class="form-input"></div>
            <div style="display:flex;gap:12px"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><button type="button" onclick="closeModal()" class="btn btn-outline">Batal</button></div>
        </form>
    </div>
</div>

<script>
function editSiswa(id, name, nisn, kelas, email, hp) {
    document.getElementById('editForm').action = '/admin/siswa/' + id;
    document.getElementById('eName').value = name;
    document.getElementById('eNisn').value = nisn;
    document.getElementById('eKelas').value = kelas;
    document.getElementById('eEmail').value = email;
    document.getElementById('eHp').value = hp;
    document.getElementById('editModal').style.display = 'flex';
}
function closeModal() { document.getElementById('editModal').style.display = 'none'; }
document.getElementById('editModal').addEventListener('click', function(e) { if (e.target === this) closeModal(); });
</script>
@endsection