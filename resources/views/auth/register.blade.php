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
        :root {
            --bg: #0a0f0d; --bg-card: #111a16; --fg: #e8f0ec; --muted: #6b8a7a;
            --accent: #22c55e; --accent-dark: #16a34a; --border: #1e3a2c; --card: #152019;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg);
            color: var(--fg); min-height: 100vh; display: flex; align-items: center;
            justify-content: center; padding: 40px 20px; position: relative;
        }
        .bg-pattern { position: fixed; inset: 0; z-index: 0;
            background: radial-gradient(ellipse 600px 400px at 20% 30%, rgba(34,197,94,0.08), transparent),
                        radial-gradient(ellipse 500px 500px at 80% 70%, rgba(16,185,129,0.06), transparent); }
        .bg-grid { position: fixed; inset: 0; z-index: 0;
            background-image: linear-gradient(rgba(34,197,94,0.04) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(34,197,94,0.04) 1px, transparent 1px);
            background-size: 60px 60px; animation: gridMove 20s linear infinite; }
        @keyframes gridMove { 0% { transform: translate(0,0); } 100% { transform: translate(60px,60px); } }

        .register-container { position: relative; z-index: 10; width: 100%; max-width: 500px; }
        .register-card {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: 20px; padding: 40px 36px; backdrop-filter: blur(20px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        }
        .logo-section { text-align: center; margin-bottom: 32px; }
        .logo-icon {
            width: 56px; height: 56px; margin: 0 auto 12px;
            background: linear-gradient(135deg, var(--accent), #059669);
            border-radius: 14px; display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: white; box-shadow: 0 8px 24px rgba(34,197,94,0.3);
        }
        .logo-title { font-size: 18px; font-weight: 800; }
        .logo-sub { font-size: 12px; color: var(--muted); margin-top: 4px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-input {
            width: 100%; padding: 12px 14px; font-size: 14px; background: var(--card);
            border: 1px solid var(--border); border-radius: 10px; color: var(--fg);
            font-family: inherit; transition: all 0.3s; outline: none;
        }
        .form-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(34,197,94,0.15); }
        .form-input::placeholder { color: #3d5a4a; }
        .btn-register {
            width: 100%; padding: 14px; font-size: 14px; font-weight: 700;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: white; border: none; border-radius: 10px; cursor: pointer;
            font-family: inherit; transition: all 0.3s; margin-top: 4px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(34,197,94,0.4); }
        .login-link { text-align: center; margin-top: 20px; font-size: 13px; color: var(--muted); }
        .login-link a { color: var(--accent); text-decoration: none; font-weight: 600; }
        .alert-error {
            background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5; padding: 10px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 18px;
        }
        @media (max-width: 500px) { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-grid"></div>
    <div class="register-container">
        <div class="register-card">
            <div class="logo-section">
                <div class="logo-icon"><i class="fas fa-user-plus"></i></div>
                <div class="logo-title">Registrasi Siswa Baru</div>
                <div class="logo-sub">Perpustakaan SMKN 4 Bogor</div>
            </div>

            @if ($errors->any())
                <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-input" placeholder="Nama lengkap" value="{{ old('name') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NISN</label>
                        <input type="text" name="nisn" class="form-input" placeholder="Nomor Induk Siswa" value="{{ old('nisn') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-input" required>
                        <option value="">-- Pilih Kelas --</option>
                        @for ($x = 10; $x <= 12; $x++)
                            @foreach (['RPL 1','RPL 2','TKJ 1','TKJ 2','MM 1','MM 2','BC 1','BC 2'] as $jurusan)
                                <option value="X{{ $jurusan }}" {{ old('kelas') === "X{$jurusan}" ? 'selected' : '' }}>X {{ $jurusan }}</option>
                                @if ($x > 10)
                                <option value="{{ $x }}{{ $jurusan }}" {{ old('kelas') === "{$x}{$jurusan}" ? 'selected' : '' }}>{{ $x }} {{ $jurusan }}</option>
                                @endif
                            @endforeach
                        @endfor
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" placeholder="Email aktif" value="{{ old('email') }}" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
                    </div>
                </div>
                <button type="submit" class="btn-register">
                    <i class="fas fa-user-check" style="margin-right:8px"></i> Daftar Sekarang
                </button>
            </form>
            <div class="login-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
        </div>
    </div>
</body>
</html>