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
            --bg: #0a0f0d;
            --bg-card: #111a16;
            --fg: #e8f0ec;
            --muted: #6b8a7a;
            --accent: #22c55e;
            --accent-dark: #16a34a;
            --border: #1e3a2c;
            --card: #152019;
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
            overflow: hidden;
            position: relative;
        }
        /* Latar belakang animasi */
        .bg-pattern {
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 600px 400px at 20% 30%, rgba(34,197,94,0.08), transparent),
                radial-gradient(ellipse 500px 500px at 80% 70%, rgba(16,185,129,0.06), transparent),
                radial-gradient(ellipse 300px 300px at 50% 50%, rgba(34,197,94,0.03), transparent);
        }
        .bg-grid {
            position: fixed; inset: 0; z-index: 0;
            background-image:
                linear-gradient(rgba(34,197,94,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,197,94,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridMove 20s linear infinite;
        }
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }
        .float-orb {
            position: fixed; border-radius: 50%; filter: blur(80px);
            animation: orbFloat 8s ease-in-out infinite;
        }
        .orb-1 { width: 300px; height: 300px; background: rgba(34,197,94,0.1); top: -100px; left: -100px; }
        .orb-2 { width: 250px; height: 250px; background: rgba(16,185,129,0.08); bottom: -80px; right: -80px; animation-delay: -4s; }
        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -20px) scale(1.1); }
        }

        .login-container {
            position: relative; z-index: 10;
            width: 100%; max-width: 440px; padding: 0 20px;
        }
        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 48px 36px;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.4), 0 0 0 1px rgba(34,197,94,0.05);
        }
        .logo-section { text-align: center; margin-bottom: 36px; }
        .logo-icon {
            width: 64px; height: 64px; margin: 0 auto 16px;
            background: linear-gradient(135deg, var(--accent), #059669);
            border-radius: 16px; display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: white;
            box-shadow: 0 8px 24px rgba(34,197,94,0.3);
            animation: logoPulse 3s ease-in-out infinite;
        }
        @keyframes logoPulse {
            0%, 100% { box-shadow: 0 8px 24px rgba(34,197,94,0.3); }
            50% { box-shadow: 0 8px 40px rgba(34,197,94,0.5); }
        }
        .logo-title { font-size: 20px; font-weight: 800; letter-spacing: -0.5px; }
        .logo-sub { font-size: 13px; color: var(--muted); margin-top: 4px; }

        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--muted); margin-bottom: 8px; text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-input {
            width: 100%; padding: 14px 16px; font-size: 15px;
            background: var(--card); border: 1px solid var(--border);
            border-radius: 12px; color: var(--fg);
            font-family: inherit; transition: all 0.3s ease;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(34,197,94,0.15);
        }
        .form-input::placeholder { color: #3d5a4a; }

        .btn-login {
            width: 100%; padding: 15px; font-size: 15px; font-weight: 700;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: white; border: none; border-radius: 12px;
            cursor: pointer; font-family: inherit;
            transition: all 0.3s ease; margin-top: 8px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(34,197,94,0.4);
        }
        .btn-login:active { transform: translateY(0); }

        .register-link {
            text-align: center; margin-top: 24px;
            font-size: 14px; color: var(--muted);
        }
        .register-link a {
            color: var(--accent); text-decoration: none; font-weight: 600;
            transition: color 0.2s;
        }
        .register-link a:hover { color: #4ade80; }

        .alert-error {
            background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5; padding: 12px 16px; border-radius: 10px;
            font-size: 14px; margin-bottom: 20px;
        }
        .alert-sukses {
            background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3);
            color: #86efac; padding: 12px 16px; border-radius: 10px;
            font-size: 14px; margin-bottom: 20px;
        }
        .demo-info {
            margin-top: 20px; padding: 16px; background: var(--card);
            border: 1px solid var(--border); border-radius: 12px; font-size: 12px;
        }
        .demo-info h4 { color: var(--accent); font-size: 13px; margin-bottom: 8px; }
        .demo-info p { color: var(--muted); line-height: 1.6; }
        .demo-info code { color: #4ade80; background: rgba(34,197,94,0.1); padding: 1px 6px; border-radius: 4px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>
    <div class="bg-grid"></div>
    <div class="float-orb orb-1"></div>
    <div class="float-orb orb-2"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="logo-title">Perpustakaan SMKN 4 Bogor</div>
                <div class="logo-sub">Sistem Informasi Perpustakaan Digital</div>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('sukses'))
                <div class="alert-sukses">
                    <i class="fas fa-check-circle"></i>
                    {{ session('sukses') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input"
                        placeholder="Masukkan email anda" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input"
                        placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt" style="margin-right:8px"></i> Masuk
                </button>
            </form>

            <div class="register-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </div>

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