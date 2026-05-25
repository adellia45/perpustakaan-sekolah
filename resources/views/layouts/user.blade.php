<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - Perpustakaan SMKN 4 Bogor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg: #060b09; --bg-nav: #0a110ecc; --bg-main: #0a0f0d;
            --bg-card: #111a16; --fg: #e8f0ec; --muted: #6b8a7a;
            --accent: #22c55e; --accent-dark: #16a34a; --accent-glow: rgba(34,197,94,0.12);
            --border: #1a2e24; --card: #152019; --danger: #ef4444; --warning: #f59e0b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg-main); color: var(--fg); min-height: 100vh; }

        /* Navbar */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: var(--bg-nav); backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border); height: 68px;
            display: flex; align-items: center; justify-content: space-between; padding: 0 32px;
        }
        .nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: var(--fg); }
        .nav-brand-icon {
            width: 40px; height: 40px; background: linear-gradient(135deg, var(--accent), #059669);
            border-radius: 11px; display: flex; align-items: center; justify-content: center;
            font-size: 17px; color: white;
        }
        .nav-brand-text { font-size: 15px; font-weight: 800; }
        .nav-brand-sub { font-size: 10px; color: var(--muted); font-weight: 400; }
        .nav-links { display: flex; align-items: center; gap: 4px; }
        .nav-link {
            padding: 9px 16px; border-radius: 10px; color: var(--muted);
            text-decoration: none; font-size: 13px; font-weight: 600; transition: all 0.2s;
        }
        .nav-link:hover { color: var(--fg); background: var(--accent-glow); }
        .nav-link.active { color: var(--accent); background: var(--accent-glow); }
        .nav-right { display: flex; align-items: center; gap: 16px; }
        .nav-user { display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 6px 10px; border-radius: 10px; transition: background 0.2s; }
        .nav-user:hover { background: var(--accent-glow); }
        .nav-avatar {
            width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, var(--accent), #059669);
            display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 13px;
        }
        .nav-username { font-size: 13px; font-weight: 600; }
        .nav-kelas { font-size: 11px; color: var(--muted); }

        .hamburger { display: none; background: none; border: none; color: var(--fg); font-size: 22px; cursor: pointer; }
        .mobile-menu {
            display: none; position: fixed; top: 68px; left: 0; right: 0; bottom: 0;
            background: var(--bg); z-index: 99; padding: 20px; flex-direction: column; gap: 4px;
        }
        .mobile-menu.open { display: flex; }
        .mobile-menu .nav-link { font-size: 16px; padding: 14px 16px; }

        .content { padding-top: 100px; padding-bottom: 60px; max-width: 1200px; margin: 0 auto; padding-left: 24px; padding-right: 24px; }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, rgba(34,197,94,0.12), rgba(16,185,129,0.06));
            border: 1px solid var(--border); border-radius: 20px;
            padding: 48px 40px; margin-bottom: 32px; position: relative; overflow: hidden;
        }
        .hero::before {
            content: ''; position: absolute; top: -50px; right: -50px; width: 250px; height: 250px;
            background: radial-gradient(circle, rgba(34,197,94,0.15), transparent 70%); border-radius: 50%;
        }
        .hero-title { font-size: 32px; font-weight: 900; line-height: 1.2; margin-bottom: 12px; position: relative; }
        .hero-title span { color: var(--accent); }
        .hero-desc { font-size: 15px; color: var(--muted); max-width: 600px; line-height: 1.7; position: relative; }

        /* Stats mini */
        .stats-mini { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin-bottom: 32px; }
        .stat-mini {
            background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px;
            padding: 20px; text-align: center; transition: all 0.3s;
        }
        .stat-mini:hover { border-color: rgba(34,197,94,0.3); transform: translateY(-2px); }
        .stat-mini-icon { font-size: 22px; color: var(--accent); margin-bottom: 10px; }
        .stat-mini-value { font-size: 24px; font-weight: 900; margin-bottom: 4px; }
        .stat-mini-label { font-size: 12px; color: var(--muted); }

        /* Section */
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
        .section-title { font-size: 20px; font-weight: 800; }
        .section-link { color: var(--accent); text-decoration: none; font-size: 13px; font-weight: 600; transition: color 0.2s; }
        .section-link:hover { color: #4ade80; }

        /* Buku Grid */
        .buku-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .buku-card {
            background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px;
            overflow: hidden; transition: all 0.3s; cursor: pointer; text-decoration: none; color: var(--fg);
        }
        .buku-card:hover { transform: translateY(-4px); border-color: rgba(34,197,94,0.3); box-shadow: 0 12px 40px rgba(0,0,0,0.3); }
        .buku-card-cover {
            height: 200px; background: var(--card); display: flex; align-items: center; justify-content: center;
            font-size: 40px; color: var(--border); position: relative; overflow: hidden;
        }
        .buku-card-cover img { width: 100%; height: 100%; object-fit: cover; }
        .buku-card-badge {
            position: absolute; top: 10px; left: 10px; padding: 4px 10px; border-radius: 6px;
            font-size: 10px; font-weight: 700; text-transform: uppercase;
        }
        .buku-card-body { padding: 16px; }
        .buku-card-title { font-size: 14px; font-weight: 700; line-height: 1.4; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .buku-card-author { font-size: 12px; color: var(--muted); margin-bottom: 8px; }
        .buku-card-stok { font-size: 11px; font-weight: 700; }

        /* Info cards */
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .info-card {
            background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px;
            padding: 24px; transition: all 0.3s;
        }
        .info-card:hover { border-color: rgba(34,197,94,0.3); }
        .info-card-type { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
        .info-card-title { font-size: 16px; font-weight: 700; margin-bottom: 10px; }
        .info-card-text { font-size: 13px; color: var(--muted); line-height: 1.7; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; }

        /* Card */
        .card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; margin-bottom: 24px; }
        .card-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-size: 16px; font-weight: 700; }
        .card-body { padding: 24px; }

        /* Table */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th { text-align: left; padding: 12px 16px; font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border); background: var(--card); }
        tbody td { padding: 14px 16px; font-size: 14px; border-bottom: 1px solid var(--border); }
        tbody tr:hover { background: var(--accent-glow); }
        tbody tr:last-child td { border-bottom: none; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px;
            border-radius: 10px; font-size: 13px; font-weight: 600; border: none;
            cursor: pointer; font-family: inherit; transition: all 0.2s; text-decoration: none;
        }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: var(--accent-dark); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(34,197,94,0.3); }
        .btn-sm { padding: 7px 12px; font-size: 12px; border-radius: 8px; }
        .btn-danger { background: rgba(239,68,68,0.15); color: #fca5a5; }
        .btn-danger:hover { background: rgba(239,68,68,0.25); }
        .btn-warning { background: rgba(245,158,11,0.15); color: #fcd34d; }
        .btn-warning:hover { background: rgba(245,158,11,0.25); }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--fg); }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }

        /* Badge */
        .badge { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-green { background: rgba(34,197,94,0.15); color: #4ade80; }
        .badge-yellow { background: rgba(245,158,11,0.15); color: #fcd34d; }
        .badge-red { background: rgba(239,68,68,0.15); color: #fca5a5; }
        .badge-blue { background: rgba(59,130,246,0.15); color: #93c5fd; }

        /* Form */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 12px 14px; font-size: 14px; background: var(--card);
            border: 1px solid var(--border); border-radius: 10px; color: var(--fg);
            font-family: inherit; transition: all 0.2s; outline: none;
        }
        .form-textarea { min-height: 100px; resize: vertical; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(34,197,94,0.15); }
        .form-input::placeholder { color: #3d5a4a; }

        /* Alert */
        .alert { padding: 14px 18px; border-radius: 12px; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: #86efac; }
        .alert-error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; }

        /* Pagination */
        .pagination { display: flex; gap: 6px; margin-top: 20px; justify-content: center; }
        .pagination a, .pagination span { padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.2s; }
        .pagination a { background: var(--card); color: var(--muted); border: 1px solid var(--border); }
        .pagination a:hover { border-color: var(--accent); color: var(--accent); }
        .pagination .active { background: var(--accent); color: white; }

        /* Absen card */
        .absen-card {
            background: linear-gradient(135deg, rgba(34,197,94,0.1), rgba(16,185,129,0.05));
            border: 1px solid rgba(34,197,94,0.2); border-radius: 16px;
            padding: 28px; margin-bottom: 32px; text-align: center;
        }
        .absen-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 16px; }

        /* Buku detail */
        .buku-detail-grid { display: grid; grid-template-columns: 280px 1fr; gap: 32px; }
        .buku-detail-cover {
            width: 100%; aspect-ratio: 3/4; border-radius: 16px; overflow: hidden;
            background: var(--card); display: flex; align-items: center; justify-content: center;
            font-size: 60px; color: var(--border); border: 1px solid var(--border);
        }
        .buku-detail-cover img { width: 100%; height: 100%; object-fit: cover; }

        /* Profil */
        .profil-header { display: flex; align-items: center; gap: 24px; margin-bottom: 32px; }
        .profil-avatar {
            width: 100px; height: 100px; border-radius: 20px;
            background: linear-gradient(135deg, var(--accent), #059669);
            display: flex; align-items: center; justify-content: center;
            font-size: 36px; color: white; font-weight: 900; flex-shrink: 0;
        }
        .profil-name { font-size: 24px; font-weight: 900; margin-bottom: 4px; }
        .profil-info-item { font-size: 14px; color: var(--muted); margin-bottom: 2px; }
        .profil-info-item span { color: var(--fg); font-weight: 600; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .animate-in { animation: fadeInUp 0.5s ease forwards; }
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hamburger { display: block; }
            .buku-detail-grid { grid-template-columns: 1fr; }
            .buku-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
            .hero { padding: 32px 24px; }
            .hero-title { font-size: 24px; }
            .profil-header { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div style="display:flex;align-items:center;gap:16px;">
            <button class="hamburger" onclick="document.getElementById('mobileMenu').classList.toggle('open')"><i class="fas fa-bars"></i></button>
            <a href="{{ route('siswa.dashboard') }}" class="nav-brand">
                <div class="nav-brand-icon"><i class="fas fa-book-open"></i></div>
                <div>
                    <div class="nav-brand-text">Perpustakaan SMKN 4</div>
                    <div class="nav-brand-sub">Bogor</div>
                </div>
            </a>
        </div>
        <div class="nav-links">
            <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"><i class="fas fa-home" style="margin-right:6px"></i>Beranda</a>
            <a href="{{ route('siswa.buku.index') }}" class="nav-link {{ request()->routeIs('siswa.buku.*') ? 'active' : '' }}"><i class="fas fa-book" style="margin-right:6px"></i>Katalog</a>
            <a href="{{ route('siswa.peminjaman.index') }}" class="nav-link {{ request()->routeIs('siswa.peminjaman.*') ? 'active' : '' }}"><i class="fas fa-hand-holding" style="margin-right:6px"></i>Pinjaman</a>
            <a href="{{ route('siswa.kunjungan.index') }}" class="nav-link {{ request()->routeIs('siswa.kunjungan.*') ? 'active' : '' }}"><i class="fas fa-clipboard-list" style="margin-right:6px"></i>Kunjungan</a>
            <a href="{{ route('siswa.profil') }}" class="nav-link {{ request()->routeIs('siswa.profil') ? 'active' : '' }}"><i class="fas fa-user" style="margin-right:6px"></i>Profil</a>
        </div>
        <div class="nav-right">
            <a href="{{ route('siswa.profil') }}" class="nav-user" style="text-decoration:none;color:var(--fg)">
                <div class="nav-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div>
                    <div class="nav-username">{{ auth()->user()->name }}</div>
                    <div class="nav-kelas">{{ auth()->user()->kelas ?? 'Siswa' }}</div>
                </div>
            </a>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('siswa.dashboard') }}" class="nav-link" onclick="this.parentElement.classList.remove('open')"><i class="fas fa-home" style="margin-right:10px"></i>Beranda</a>
        <a href="{{ route('siswa.buku.index') }}" class="nav-link" onclick="this.parentElement.classList.remove('open')"><i class="fas fa-book" style="margin-right:10px"></i>Katalog Buku</a>
        <a href="{{ route('siswa.peminjaman.index') }}" class="nav-link" onclick="this.parentElement.classList.remove('open')"><i class="fas fa-hand-holding" style="margin-right:10px"></i>Peminjaman</a>
        <a href="{{ route('siswa.kunjungan.index') }}" class="nav-link" onclick="this.parentElement.classList.remove('open')"><i class="fas fa-clipboard-list" style="margin-right:10px"></i>Kunjungan</a>
        <a href="{{ route('siswa.profil') }}" class="nav-link" onclick="this.parentElement.classList.remove('open')"><i class="fas fa-user" style="margin-right:10px"></i>Profil</a>
        <hr style="border-color:var(--border);margin:12px 0">
        <form method="POST" action="{{ route('logout') }}" style="display:block">
            @csrf
            <button type="submit" class="nav-link" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;font-family:inherit;font-size:inherit;color:var(--danger)">
                <i class="fas fa-sign-out-alt" style="margin-right:10px"></i>Keluar
            </button>
        </form>
    </div>

    <!-- Content -->
    <div class="content">
        @if (session('sukses'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('sukses') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>