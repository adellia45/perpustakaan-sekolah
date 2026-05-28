<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan SMKN 4 Bogor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg: #f0f4f8;
            --bg-card: #ffffff;
            --fg: #1e293b;
            --muted: #64748b;
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --accent-light: #dbeafe;
            --border: #e2e8f0;
            --input-bg: #f8fafc;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--fg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        .bg-shape {
            position: fixed; border-radius: 50%; opacity: 0.5; z-index: 0;
        }
        .shape-1 {
            width: 600px; height: 600px; top: -200px; right: -200px;
            background: radial-gradient(circle, rgba(37,99,235,0.08), transparent 70%);
        }
        .shape-2 {
            width: 500px; height: 500px; bottom: -150px; left: -150px;
            background: radial-gradient(circle, rgba(59,130,246,0.06), transparent 70%);
        }
        .shape-3 {
            width: 300px; height: 300px; top: 50%; left: 50%; transform: translate(-50%, -50%);
            background: radial-gradient(circle, rgba(37,99,235,0.04), transparent 70%);
        }
        .bg-dots {
            position: fixed; inset: 0; z-index: 0;
            background-image: radial-gradient(rgba(37,99,235,0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .login-container { position: relative; z-index: 10; width: 100%; max-width: 440px; }
        .login-card {
            background: var(--bg-card); border-radius: 20px;
            padding: 48px 36px; border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 20px 50px -12px rgba(37,99,235,0.1);
        }
        .logo-section { text-align: center; margin-bottom: 36px; }
        .logo-icon {
            width: 64px; height: 64px; margin: 0 auto 16px;
            background: linear-gradient(135deg, var(--accent), #3b82f6);
            border-radius: 16px; display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: white;
            box-shadow: 0 8px 24px rgba(37,99,235,0.25);
        }
        .logo-title { font-size: 20px; font-weight: 800; color: var(--fg); letter-spacing: -0.5px; }
        .logo-sub { font-size: 13px; color: var(--muted); margin-top: 4px; }

        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--fg); margin-bottom: 8px;
        }
        .form-input {
            width: 100%; padding: 14px 16px; font-size: 15px;
            background: var(--input-bg); border: 1.5px solid var(--border);
            border-radius: 12px; color: var(--fg);
            font-family: inherit; transition: all 0.2s; outline: none;
        }
        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
            background: #fff;
        }
        .form-input::placeholder { color: #94a3b8; }

        .btn-login {
            width: 100%; padding: 15px; font-size: 15px; font-weight: 700;
            background: linear-gradient(135deg, var(--accent), #3b82f6);
            color: white; border: none; border-radius: 12px;
            cursor: pointer; font-family: inherit;
            transition: all 0.2s; margin-top: 8px;
            letter-spacing: 0.3px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(37,99,235,0.3);
        }
        .btn-login:active { transform: translateY(0); }

        .register-link { text-align: center; margin-top: 24px; font-size: 14px; color: var(--muted); }
        .register-link a { color: var(--accent); text-decoration: none; font-weight: 600; }
        .register-link a:hover { text-decoration: underline; }

        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;
            padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 20px;
        }
        .alert-sukses {
            background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a;
            padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 20px;
        }
        .demo-info {
            margin-top: 20px; padding: 16px; background: var(--input-bg);
            border: 1px solid var(--border); border-radius: 12px; font-size: 12px;
        }
        .demo-info h4 { color: var(--accent); font-size: 13px; margin-bottom: 8px; font-weight: 700; }
        .demo-info p { color: var(--muted); line-height: 1.8; }
        .demo-info code { color: var(--accent); background: var(--accent-light); padding: 2px 6px; border-radius: 4px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="bg-dots"></div>
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    <div class="bg-shape shape-3"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <div class="logo-icon"><i class="fas fa-book-open"></i></div>
                <div class="logo-title">Perpustakaan SMKN 4 Bogor</div>
                <div class="logo-sub">Sistem Informasi Perpustakaan Digital</div>
            </div>

            @if ($errors->any())
                <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif
            @if (session('sukses'))
                <div class="alert-sukses"><i class="fas fa-check-circle"></i> {{ session('sukses') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" placeholder="Masukkan email anda" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt" style="margin-right:8px"></i> Masuk</button>
            </form>

            <div class="register-link">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></div>

            <div class="demo-info">
                <h4><i class="fas fa-info-circle"></i> Akun Demo</h4>
                <p>
                    Admin: <code>admin@smkn4bogor.sch.id</code> / <code>admin123</code><br>
                    Siswa: <code>ahmad@siswa.smkn4bogor.sch.id</code> / <code>siswa123</code>
                </p>
            </div>
        </div>
    </div>
</body>
</html>