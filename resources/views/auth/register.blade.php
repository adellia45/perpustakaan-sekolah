<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Perpustakaan SMKN 4 Bogor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root { --bg:#f0f4f8;--bg-card:#fff;--fg:#1e293b;--muted:#64748b;--accent:#2563eb;--accent-dark:#1d4ed8;--accent-light:#dbeafe;--border:#e2e8f0;--input-bg:#f8fafc; }
        * { margin:0;padding:0;box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--fg);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;position:relative; }
        .bg-dots { position:fixed;inset:0;z-index:0;background-image:radial-gradient(rgba(37,99,235,0.08) 1px,transparent 1px);background-size:24px 24px; }
        .bg-shape { position:fixed;border-radius:50%;opacity:0.5;z-index:0; }
        .s1 { width:500px;height:500px;top:-150px;right:-150px;background:radial-gradient(circle,rgba(37,99,235,0.08),transparent 70%); }
        .s2 { width:400px;height:400px;bottom:-100px;left:-100px;background:radial-gradient(circle,rgba(59,130,246,0.06),transparent 70%); }
        .register-container { position:relative;z-index:10;width:100%;max-width:520px; }
        .register-card { background:var(--bg-card);border:1px solid var(--border);border-radius:20px;padding:40px 36px;box-shadow:0 4px 6px -1px rgba(0,0,0,0.05),0 20px 50px -12px rgba(37,99,235,0.1); }
        .logo-section { text-align:center;margin-bottom:32px; }
        .logo-icon { width:56px;height:56px;margin:0 auto 12px;background:linear-gradient(135deg,var(--accent),#3b82f6);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;color:white;box-shadow:0 8px 24px rgba(37,99,235,0.25); }
        .logo-title { font-size:18px;font-weight:800; }
        .logo-sub { font-size:12px;color:var(--muted);margin-top:4px; }
        .form-row { display:grid;grid-template-columns:1fr 1fr;gap:16px; }
        .form-group { margin-bottom:18px; }
        .form-label { display:block;font-size:13px;font-weight:600;color:var(--fg);margin-bottom:6px; }
        .form-input,.form-select { width:100%;padding:12px 14px;font-size:14px;background:var(--input-bg);border:1.5px solid var(--border);border-radius:10px;color:var(--fg);font-family:inherit;transition:all 0.2s;outline:none; }
        .form-input:focus,.form-select:focus { border-color:var(--accent);box-shadow:0 0 0 3px rgba(37,99,235,0.1);background:#fff; }
        .form-input::placeholder { color:#94a3b8; }
        .btn-register { width:100%;padding:14px;font-size:14px;font-weight:700;background:linear-gradient(135deg,var(--accent),#3b82f6);color:white;border:none;border-radius:10px;cursor:pointer;font-family:inherit;transition:all 0.2s;margin-top:4px; }
        .btn-register:hover { transform:translateY(-1px);box-shadow:0 8px 25px rgba(37,99,235,0.3); }
        .login-link { text-align:center;margin-top:20px;font-size:13px;color:var(--muted); }
        .login-link a { color:var(--accent);text-decoration:none;font-weight:600; }
        .alert-error { background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:10px 14px;border-radius:10px;font-size:13px;margin-bottom:18px; }
        @media(max-width:500px){ .form-row{grid-template-columns:1fr;} }
    </style>
</head>
<body>
    <div class="bg-dots"></div><div class="bg-shape s1"></div><div class="bg-shape s2"></div>
    <div class="register-container">
        <div class="register-card">
            <div class="logo-section">
                <div class="logo-icon"><i class="fas fa-user-plus"></i></div>
                <div class="logo-title">Registrasi Siswa Baru</div>
                <div class="logo-sub">Perpustakaan SMKN 4 Bogor</div>
            </div>
            @if ($errors->any())<div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group"><label class="form-label">Nama Lengkap</label><input type="text" name="name" class="form-input" placeholder="Nama lengkap" value="{{ old('name') }}" required></div>
                    <div class="form-group"><label class="form-label">NISN</label><input type="text" name="nisn" class="form-input" placeholder="Nomor Induk Siswa" value="{{ old('nisn') }}" required></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @for ($x = 10; $x <= 12; $x++)
                            @foreach (['RPL 1','RPL 2','TKJ 1','TKJ 2','MM 1','MM 2','BC 1','BC 2'] as $jurusan)
                                <option value="{{ $x }} {{ $jurusan }}" {{ old('kelas') === "{$x} {$jurusan}" ? 'selected' : '' }}>{{ $x }} {{ $jurusan }}</option>
                            @endforeach
                        @endfor
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-input" placeholder="Email aktif" value="{{ old('email') }}" required></div>
                <div class="form-row">
                    <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-input" placeholder="Min. 8 karakter" required></div>
                    <div class="form-group"><label class="form-label">Konfirmasi</label><input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required></div>
                </div>
                <button type="submit" class="btn-register"><i class="fas fa-user-check" style="margin-right:8px"></i> Daftar Sekarang</button>
            </form>
            <div class="login-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
        </div>
    </div>
</body>
</html>