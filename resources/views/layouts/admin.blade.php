<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Dashboard') - Perpustakaan SMKN 4 Bogor</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg: #f0f4f8;
            --bg-sidebar: #0f2b5b;
            --bg-card: #ffffff;
            --fg: #1e293b;
            --muted: #64748b;
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --accent-light: #dbeafe;
            --accent-glow: rgba(37,99,235,0.08);
            --border: #e2e8f0;
            --input-bg: #f8fafc;
            --sidebar-hover: rgba(255,255,255,0.08);
            --sidebar-active: rgba(59,130,246,0.2);
            --danger: #dc2626;
            --warning: #d97706;
            --success: #16a34a;
        }
        * { margin:0;padding:0;box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--fg);display:flex;min-height:100vh; }

        /* Sidebar */
        .sidebar { width:260px;min-height:100vh;background:var(--bg-sidebar);position:fixed;top:0;left:0;z-index:50;display:flex;flex-direction:column;transition:transform 0.3s; }
        .sidebar-header { padding:24px 20px;border-bottom:1px solid rgba(255,255,255,0.08); }
        .sidebar-logo { display:flex;align-items:center;gap:12px; }
        .sidebar-logo-icon { width:42px;height:42px;background:linear-gradient(135deg,#3b82f6,#2563eb);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;color:white;flex-shrink:0; }
        .sidebar-logo-text { font-size:14px;font-weight:800;color:#fff;line-height:1.3; }
        .sidebar-logo-sub { font-size:11px;color:rgba(255,255,255,0.5);font-weight:400; }
        .sidebar-nav { flex:1;padding:16px 12px;overflow-y:auto; }
        .nav-label { font-size:10px;font-weight:700;color:rgba(255,255,255,0.35);text-transform:uppercase;letter-spacing:1px;padding:12px 12px 8px; }
        .nav-item { display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:10px;color:rgba(255,255,255,0.55);text-decoration:none;font-size:14px;font-weight:500;transition:all 0.2s;margin-bottom:2px; }
        .nav-item:hover { background:var(--sidebar-hover);color:rgba(255,255,255,0.9); }
        .nav-item.active { background:var(--sidebar-active);color:#93c5fd;font-weight:600; }
        .nav-item i { width:20px;text-align:center;font-size:15px; }
        .sidebar-footer { padding:16px 12px;border-top:1px solid rgba(255,255,255,0.08); }
        .nav-item-logout { color:#fca5a5; }
        .nav-item-logout:hover { background:rgba(220,38,38,0.15); }

        /* Main */
        .main { flex:1;margin-left:260px;min-height:100vh; }
        .topbar { height:64px;background:var(--bg-card);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 28px;position:sticky;top:0;z-index:40; }
        .topbar-title { font-size:16px;font-weight:700; }
        .topbar-right { display:flex;align-items:center;gap:16px; }
        .topbar-user { display:flex;align-items:center;gap:10px; }
        .topbar-avatar { width:34px;height:34px;border-radius:10px;background:var(--accent-light);display:flex;align-items:center;justify-content:center;color:var(--accent);font-weight:700;font-size:13px; }
        .topbar-name { font-size:13px;font-weight:600; }
        .topbar-role { font-size:11px;color:var(--accent);font-weight:600;text-transform:uppercase;letter-spacing:0.5px; }
        .content { padding:28px; }

        /* Stats */
        .stat-grid { display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-bottom:28px; }
        .stat-card { background:var(--bg-card);border:1px solid var(--border);border-radius:16px;padding:24px;transition:all 0.2s;position:relative;overflow:hidden; }
        .stat-card:hover { transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,0,0,0.06); }
        .stat-icon { width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:14px; }
        .stat-value { font-size:28px;font-weight:900;line-height:1;margin-bottom:4px; }
        .stat-label { font-size:13px;color:var(--muted);font-weight:500; }

        /* Card */
        .card { background:var(--bg-card);border:1px solid var(--border);border-radius:16px;overflow:hidden; }
        .card-header { padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between; }
        .card-title { font-size:16px;font-weight:700; }
        .card-body { padding:24px; }

        /* Table */
        .table-wrapper { overflow-x:auto; }
        table { width:100%;border-collapse:collapse; }
        thead th { text-align:left;padding:12px 16px;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;border-bottom:1px solid var(--border);background:#f8fafc; }
        tbody td { padding:14px 16px;font-size:14px;border-bottom:1px solid var(--border); }
        tbody tr:hover { background:var(--accent-glow); }
        tbody tr:last-child td { border-bottom:none; }

        /* Buttons */
        .btn { display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;font-size:13px;font-weight:600;border:none;cursor:pointer;font-family:inherit;transition:all 0.2s;text-decoration:none; }
        .btn-primary { background:var(--accent);color:white; }
        .btn-primary:hover { background:var(--accent-dark);box-shadow:0 4px 12px rgba(37,99,235,0.3); }
        .btn-sm { padding:7px 12px;font-size:12px;border-radius:8px; }
        .btn-danger { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
        .btn-danger:hover { background:#fee2e2; }
        .btn-warning { background:#fffbeb;color:#d97706;border:1px solid #fde68a; }
        .btn-warning:hover { background:#fef3c7; }
        .btn-info { background:var(--accent-light);color:var(--accent); }
        .btn-info:hover { background:#bfdbfe; }
        .btn-outline { background:white;color:var(--fg);border:1px solid var(--border); }
        .btn-outline:hover { border-color:var(--accent);color:var(--accent); }

        /* Badge */
        .badge { display:inline-flex;align-items:center;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.3px; }
        .badge-green { background:#f0fdf4;color:#16a34a; }
        .badge-yellow { background:#fffbeb;color:#d97706; }
        .badge-red { background:#fef2f2;color:#dc2626; }
        .badge-blue { background:var(--accent-light);color:var(--accent); }

        /* Form */
        .form-group { margin-bottom:18px; }
        .form-label { display:block;font-size:12px;font-weight:600;color:var(--fg);margin-bottom:6px; }
        .form-input,.form-select,.form-textarea { width:100%;padding:12px 14px;font-size:14px;background:var(--input-bg);border:1.5px solid var(--border);border-radius:10px;color:var(--fg);font-family:inherit;transition:all 0.2s;outline:none; }
        .form-select { appearance:none;cursor:pointer; }
        .form-textarea { min-height:100px;resize:vertical; }
        .form-input:focus,.form-select:focus,.form-textarea:focus { border-color:var(--accent);box-shadow:0 0 0 3px rgba(37,99,235,0.1);background:#fff; }
        .form-input::placeholder { color:#94a3b8; }

        /* Alert */
        .alert { padding:14px 18px;border-radius:12px;font-size:14px;margin-bottom:20px;display:flex;align-items:center;gap:10px; }
        .alert-success { background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a; }
        .alert-error { background:#fef2f2;border:1px solid #fecaca;color:#dc2626; }

        /* Pagination */
        .pagination { display:flex;gap:6px;margin-top:20px;justify-content:center; }
        .pagination a,.pagination span { padding:8px 14px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;transition:all 0.2s; }
        .pagination a { background:var(--bg-card);color:var(--muted);border:1px solid var(--border); }
        .pagination a:hover { border-color:var(--accent);color:var(--accent); }
        .pagination .active { background:var(--accent);color:white;border:1px solid var(--accent); }

        .buku-cover { width:50px;height:70px;border-radius:6px;object-fit:cover;background:#f1f5f9;border:1px solid var(--border); }

        .hamburger { display:none;background:none;border:none;color:var(--fg);font-size:20px;cursor:pointer; }
        .overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:45; }

        @keyframes fadeInUp { from{opacity:0;transform:translateY(16px);} to{opacity:1;transform:translateY(0);} }
        .animate-in { animation:fadeInUp 0.5s ease forwards; }
        .delay-1{animation-delay:0.1s;opacity:0;} .delay-2{animation-delay:0.2s;opacity:0;} .delay-3{animation-delay:0.3s;opacity:0;} .delay-4{animation-delay:0.4s;opacity:0;}

        @media(max-width:768px){
            .sidebar{transform:translateX(-100%);} .sidebar.open{transform:translateX(0);} .main{margin-left:0;} .hamburger{display:block;} .overlay.show{display:block;} .stat-grid{grid-template-columns:1fr 1fr;} .content{padding:16px;}
        }
        @media(max-width:480px){ .stat-grid{grid-template-columns:1fr;} }
    </style>
</head>
<body>
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="sidebar-logo-icon"><i class="fas fa-book-open"></i></div>
                <div><div class="sidebar-logo-text">SMKN 4 Bogor</div><div class="sidebar-logo-sub">Panel Admin</div></div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-chart-pie"></i> Dashboard</a>
            <a href="{{ route('admin.buku.index') }}" class="nav-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}"><i class="fas fa-book"></i> Kelola Buku</a>
            <a href="{{ route('admin.kategori.index') }}" class="nav-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"><i class="fas fa-tags"></i> Kategori</a>
            <div class="nav-label">Transaksi</div>
            <a href="{{ route('admin.peminjaman.index') }}" class="nav-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}"><i class="fas fa-hand-holding"></i> Peminjaman</a>
            <a href="{{ route('admin.kunjungan.index') }}" class="nav-item {{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}"><i class="fas fa-clipboard-list"></i> Kunjungan</a>
            <div class="nav-label">Lainnya</div>
            <a href="{{ route('admin.informasi.index') }}" class="nav-item {{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}"><i class="fas fa-bullhorn"></i> Informasi</a>
            <a href="{{ route('admin.siswa.index') }}" class="nav-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Data Siswa</a>
        </nav>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item nav-item-logout" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;font-family:inherit;font-size:inherit;color:#fca5a5;"><i class="fas fa-sign-out-alt"></i> Keluar</button>
            </form>
        </div>
    </aside>
    <div class="main">
        <header class="topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            </div>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="topbar-avatar">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</div>
                    <div><div class="topbar-name">{{ auth()->user()->name }}</div><div class="topbar-role">Admin</div></div>
                </div>
            </div>
        </header>
        <main class="content">
            @if(session('sukses'))<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('sukses') }}</div>@endif
            @if($errors->any())<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>@endif
            @yield('content')
        </main>
    </div>
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('open');document.getElementById('overlay').classList.toggle('show');}</script>
</body>
</html>