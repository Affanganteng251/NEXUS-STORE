<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sidebar-bg: #0d0d1a;
            --sidebar-width: 240px;
            --sidebar-border: #1e1e3a;
            --sidebar-text: #8888aa;
            --sidebar-active-bg: rgba(255,106,0,0.12);
            --sidebar-active-text: #ff6a00;
            --topbar-bg: #0f0f1f;
            --topbar-border: #1e1e3a;
            --main-bg: #0b0b18;
            --card-bg: #13132a;
            --card-border: #1e1e3a;
            --text-main: #e8e8f0;
            --text-muted: #6666aa;
            --accent: #ff6a00;
            --accent2: #ffd200;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--main-bg);
            color: var(--text-main);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        #admin-sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform .3s;
        }

        .sidebar-logo {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .sidebar-logo .logo-main {
            font-size: 1.1rem;
            font-weight: 900;
            color: var(--accent);
            letter-spacing: 1px;
        }
        .sidebar-logo .logo-sub {
            font-size: 0.6rem;
            color: var(--text-muted);
            letter-spacing: 3px;
        }

        .sidebar-section {
            padding: 18px 12px 6px;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            margin: 2px 8px;
            border-radius: 10px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            transition: all .2s;
        }
        .sidebar-link:hover {
            background: rgba(255,106,0,0.07);
            color: var(--text-main);
        }
        .sidebar-link.active {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-active-text);
            font-weight: 600;
        }
        .sidebar-link .icon {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(255,255,255,0.04);
            font-size: 1rem;
            flex-shrink: 0;
        }
        .sidebar-link.active .icon {
            background: rgba(255,106,0,0.15);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 12px;
            border-top: 1px solid var(--sidebar-border);
        }

        /* ── MAIN AREA ── */
        #admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        #admin-topbar {
            background: var(--topbar-bg);
            border-bottom: 1px solid var(--topbar-border);
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .topbar-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-main);
        }
        .topbar-breadcrumb {
            font-size: .78rem;
            color: var(--text-muted);
            margin-top: 2px;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            padding: 6px 12px;
            font-size: .83rem;
            color: var(--text-main);
        }
        .topbar-btn {
            background: transparent;
            border: 1px solid var(--card-border);
            border-radius: 8px;
            color: var(--text-muted);
            padding: 6px 14px;
            font-size: .82rem;
            text-decoration: none;
            transition: all .2s;
        }
        .topbar-btn:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* ── CONTENT ── */
        #admin-content {
            padding: 28px;
            flex: 1;
        }

        /* ── CARDS ── */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 22px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--card-accent, var(--accent));
            border-radius: 16px 16px 0 0;
        }
        .stat-card .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 14px;
            background: var(--card-icon-bg, rgba(255,106,0,0.12));
        }
        .stat-card .stat-value {
            font-size: 1.9rem;
            font-weight: 800;
            line-height: 1;
            color: var(--text-main);
        }
        .stat-card .stat-label {
            font-size: .8rem;
            color: var(--text-muted);
            margin-top: 4px;
        }
        .stat-card .stat-badge {
            position: absolute;
            top: 18px;
            right: 18px;
            font-size: .72rem;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        .chart-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 22px;
        }
        .chart-card .chart-title {
            font-size: .92rem;
            font-weight: 700;
            margin-bottom: 18px;
            color: var(--text-main);
        }

        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: .84rem;
        }
        .admin-table thead th {
            background: rgba(255,255,255,0.03);
            color: var(--text-muted);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 10px 14px;
            border-bottom: 1px solid var(--card-border);
        }
        .admin-table tbody tr {
            transition: background .15s;
        }
        .admin-table tbody tr:hover {
            background: rgba(255,255,255,0.02);
        }
        .admin-table tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            color: var(--text-main);
            vertical-align: middle;
        }

        .status-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .status-completed { background: rgba(34,197,94,0.15); color: #22c55e; }
        .status-pending   { background: rgba(234,179,8,0.15);  color: #eab308; }
        .status-cancelled { background: rgba(239,68,68,0.15);  color: #ef4444; }
        .status-paid      { background: rgba(59,130,246,0.15); color: #3b82f6; }

        .page-header {
            margin-bottom: 24px;
        }
        .page-header h1 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-main);
        }
        .page-header p {
            font-size: .83rem;
            color: var(--text-muted);
            margin-top: 3px;
        }

        @media (max-width: 768px) {
            #admin-sidebar { transform: translateX(-100%); }
            #admin-sidebar.open { transform: translateX(0); }
            #admin-main { margin-left: 0; }
        }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside id="admin-sidebar">
    <a href="{{ route('home') }}" class="sidebar-logo">
        <img src="/images/logo.png" style="height:36px;width:36px;object-fit:contain;border-radius:8px;" onerror="this.style.display='none'">
        <div>
            <div class="logo-main">{{ config('app.name', 'NEXUS') }}</div>
            <div class="logo-sub">ADMIN PANEL</div>
        </div>
    </a>

    <div class="sidebar-section">Menu Utama</div>

    <a href="{{ route('admin.dashboard') }}"
       class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <span class="icon">📊</span> Dashboard
    </a>

    <a href="{{ route('admin.transactions.index') }}"
       class="sidebar-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
        <span class="icon">💳</span> Transaksi
    </a>

    <a href="{{ route('admin.games.index') }}"
       class="sidebar-link {{ request()->routeIs('admin.games.*') ? 'active' : '' }}">
        <span class="icon">🎮</span> Kelola Game
    </a>

    <div class="sidebar-section">Lainnya</div>

    <a href="{{ route('home') }}" class="sidebar-link">
        <span class="icon">🏠</span> Lihat Toko
    </a>

    <div class="sidebar-bottom">
        <div class="sidebar-link" style="cursor:default;">
            <span class="icon">👤</span>
            <div>
                <div style="font-size:.82rem;color:var(--text-main);font-weight:600;">{{ auth()->user()->name }}</div>
                <div style="font-size:.7rem;color:var(--text-muted);">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button type="submit" class="sidebar-link w-100" style="border:none;background:none;text-align:left;color:#ef4444;">
                <span class="icon" style="background:rgba(239,68,68,0.1);">🚪</span> Keluar
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div id="admin-main">

    {{-- TOPBAR --}}
    <header id="admin-topbar">
        <div>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">Admin Panel › @yield('page-title', 'Dashboard')</div>
        </div>
        <div class="topbar-right">
            <a href="{{ route('home') }}" class="topbar-btn">🏠 Lihat Toko</a>
        </div>
    </header>

    {{-- CONTENT --}}
    <div id="admin-content">
        @if(session('success'))
            <div class="alert alert-success mb-4 rounded-3" style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);color:#22c55e;">
                ✅ {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>