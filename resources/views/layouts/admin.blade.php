<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Perpustakaan SMKN 4 Bogor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg: #060b09; --bg-sidebar: #0a110e; --bg-main: #0a0f0d;
            --bg-card: #111a16; --fg: #e8f0ec; --muted: #6b8a7a;
            --accent: #22c55e; --accent-dark: #16a34a; --accent-glow: rgba(34,197,94,0.15);
            --border: #1a2e24; --card: #152019; --danger: #ef4444; --warning: #f59e0b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg-main); color: var(--fg); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 260px; min-height: 100vh; background: var(--bg-sidebar);
            border-right: 1px solid var(--border); position: fixed; top: 0; left: 0;
            z-index: 50; display: flex; flex-direction: column;
            transition: transform 0.3s ease;
        }
        .sidebar-header { padding: 24px 20px; border-bottom: 1px solid var(--border); }
        .sidebar-logo { display: flex; align-items: center; gap: 12px; }
        .sidebar-logo-icon {
            width: 42px; height: 42px; background: linear-gradient(135deg, var(--accent), #059669);
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: white; flex-shrink: 0;
        }
        .sidebar-logo-text { font-size: 14px; font-weight: 800; line-height: 1.3; }
        .sidebar-logo-sub { font-size: 11px; color: var(--muted); font-weight: 400; }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-label { font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; padding: 12px 12px 8px; }
        .nav-item {
            display: flex; align-items: center; gap: 12px; padding: 11px 14px;
            border-radius: 10px; color: var(--muted); text-decoration: none;
            font-size: 14px; font-weight: 500; transition: all 0.2s; margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--accent-glow); color: var(--fg); }
        .nav-item.active { background: var(--accent-glow); color: var(--accent); font-weight: 600; }
        .nav-item i { width: 20px; text-align: center; font-size: 15px; }

        .sidebar-footer { padding: 16px 12px; border-top: 1px solid var(--border); }
        .nav-item-logout { color: var(--danger); }
        .nav-item-logout:hover { background: rgba(239,68,68,0.1); }

        /* Main Content */
        .main { flex: 1; margin-left: 260px; min-height: 100vh; }
        .topbar {
            height: 64px; background: var(--bg-sidebar); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px; position: sticky; top: 0; z-index: 40;
            backdrop-filter: blur(20px);
        }
        .topbar-title { font-size: 16px; font-weight: 700; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-user { display: flex; align-items: center; gap: 10px; }
        .topbar-avatar {
            width: 34px; height: 34px; border-radius: 10px; background: var(--accent-glow);
            display: flex; align-items: center; justify-content: center;
            color: var(--accent); font-weight: 700; font-size: 13px;
        }
        .topbar-name { font-size: 13px; font-weight: 600; }
        .topbar-role { font-size: 11px; color: var(--accent); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }

        .content { padding: 28px; }

        /* Cards & Components */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 28px; }
        .stat-card {
            background: var(--bg-card); border: 1px solid var(--border); border-radius: 16px;
            padding: 24px; position: relative; overflow: hidden; transition: all 0.3s;
        }
        .stat-card:hover { border-color: rgba(34,197,94,0.3); transform: translateY(-2px); }
        .stat-card::after {
            content: ''; position: absolute; top: 0; right: 0; width: 100px; height: 100px;
            border-radius: 50%; filter: blur(40px); opacity: 0.15;
        }
        .stat-card:nth-child(1)::after { background: var(--accent); }
        .stat-card:nth-child(2)::after { background: #3b82f6; }
        .stat-card:nth-child(3)::after { background: var(--warning); }
        .stat-card:nth-child(4)::after { background: #a855f7; }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px; display: flex;
            align-items: center; justify-content: center; font-size: 18px; margin-bottom: 14px;
        }
        .stat-value { font-size: 28px; font-weight: 900; line-height: 1; margin-bottom: 4px; }
        .stat-label { font-size: 13px; color: var(--muted); font-weight: 500; }

        .card {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: 16px; overflow: hidden;
        }
        .card-header {
            padding: 20px 24px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: 16px; font-weight: 700; }
        .card-body { padding: 24px; }

        /* Table */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            text-align: left; padding: 12px 16px; font-size: 11px; font-weight: 700;
            color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border); background: var(--card);
        }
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
        .btn-info { background: rgba(59,130,246,0.15); color: #93c5fd; }
        .btn-info:hover { background: rgba(59,130,246,0.25); }

        /* Badge */
        .badge {
            display: inline-flex; align-items: center; padding: 4px 10px;
            border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px;
        }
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
        .form-select { appearance: none; cursor: pointer; }
        .form-textarea { min-height: 100px; resize: vertical; }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--accent); box-shadow: 0 0 0 3px rgba(34,197,94,0.15);
        }
        .form-input::placeholder { color: #3d5a4a; }
        .form-error { color: #fca5a5; font-size: 12px; margin-top: 4px; }

        /* Alert */
        .alert {
            padding: 14px 18px; border-radius: 12px; font-size: 14px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: #86efac; }
        .alert-error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; }

        /* Pagination */
        .pagination { display: flex; gap: 6px; margin-top: 20px; justify-content: center; }
        .pagination a, .pagination span {
            padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600;
            text-decoration: none; transition: all 0.2s;
        }
        .pagination a { background: var(--card); color: var(--muted); border: 1px solid var(--border); }
        .pagination a:hover { border-color: var(--accent); color: var(--accent); }
        .pagination .active { background: var(--accent); color: white; }
        .pagination .disabled { opacity: 0.3; pointer-events: none; }

        /* Hamburger mobile */
        .hamburger { display: none; background: none; border: none; color: var(--fg); font-size: 20px; cursor: pointer; }
        .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 45; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .hamburger { display: block; }
            .overlay.show { display: block; }
            .stat-grid { grid-template-columns: 1fr 1fr; }
            .content { padding: 16px; }
        }
        @media (max-width: 480px) { .stat-grid { grid-template-columns: 1fr; } }

        /* Animasi */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .animate-in { animation: fadeInUp 0.5s ease forwards; }
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }

        /* Buku cover */
        .buku-cover {
            width: 50px; height: 70px; border-radius: 6px; object-fit: cover;
            background: var(--card); border: 1px solid var(--border);
        }
    </style>
</head>
<body>
    <!-- Overlay mobile -->
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon"><i class="fas fa-book-open"></i></div>
                <div>
                    <div class="sidebar-logo-text">SMKN 4 Bogor</div>
                    <div class="sidebar-logo-sub">Panel Admin Perpustakaan</div>
                </div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="{{ route('admin.buku.index') }}" class="nav-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Kelola Buku
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="nav-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <div class="nav-label">Transaksi</div>
            <a href="{{ route('admin.peminjaman.index') }}" class="nav-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding"></i> Peminjaman
            </a>
            <a href="{{ route('admin.kunjungan.index') }}" class="nav-item {{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Kunjungan
            </a>
            <div class="nav-label">Lainnya</div>
            <a href="{{ route('admin.informasi.index') }}" class="nav-item {{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
                <i class="fas fa-bullhorn"></i> Informasi
            </a>
            <a href="{{ route('admin.siswa.index') }}" class="nav-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Data Siswa
            </a>
        </nav>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item nav-item-logout" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;font-family:inherit;font-size:inherit;">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div class="main">
        <header class="topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            </div>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="topbar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                    <div>
                        <div class="topbar-name">{{ auth()->user()->name }}</div>
                        <div class="topbar-role">Admin</div>
                    </div>
                </div>
            </div>
        </header>
        <main class="content">
            @if (session('sukses'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('sukses') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('show');
        }
    </script>
</body>
</html>