<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {

            --bg-main: #0f0f1a;
            --text-main: #fff;
            --bg-nav-top: #181818;
            --border-nav: #2a2a2a;
            --bg-nav-bot: #161616;
            --bg-input: #222;
            --border-input: #333;
            --text-placeholder: #fff;
            --bg-card: #1a1a2e;
            --border-card: #2d2d4e;
            --bg-footer: #111;
            --text-muted: #ccc;
            --text-muted-darker: #aaa;
            --bg-badge: #222;
        }

        [data-theme="light"] {
            --bg-main: #f4f6f9;
            --text-main: #212529;
            --bg-nav-top: #ffffff;
            --border-nav: #dee2e6;
            --bg-nav-bot: #f8f9fa;
            --bg-input: #e9ecef;
            --border-input: #ced4da;
            --text-placeholder: #6c757d;
            --bg-card: #ffffff;
            --border-card: #dee2e6;
            --bg-footer: #ffffff;
            --text-muted: #495057;
            --text-muted-darker: #6c757d;
            --bg-badge: #e9ecef;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: 'Segoe UI', sans-serif;
            transition: background-color 0.3s, color 0.3s;
        }

        #navbar-top {
            background: var(--bg-nav-top);
            border-bottom: 1px solid var(--border-nav);
            padding: 8px 0;
            transition: background 0.3s, border-color 0.3s;
        }
        #navbar-top .logo-text-main {
            font-size: 1.25rem;
            font-weight: 900;
            color: #ff6a00;
            letter-spacing: 1px;
            line-height: 1;
        }
        #navbar-top .logo-text-sub {
            font-size: 0.65rem;
            color: var(--text-muted);
            letter-spacing: 2px;
            line-height: 1;
        }
        #navbar-top .search-wrap {
            width: 100%;
        }
        #navbar-top .search-wrap input {
            background: var(--bg-input);
            border: 1px solid var(--border-input);
            color: var(--text-main);
            border-radius: 8px;
            padding: 8px 16px 8px 40px;
            width: 100%;
            font-size: 0.9rem;
            outline: none;
            transition: all .2s;
        }
        #navbar-top .search-wrap input:focus {
            border-color: #ff6a00;
        }
        #navbar-top .search-wrap input::placeholder { color: var(--text-placeholder); } 
        #navbar-top .search-wrap .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-placeholder); 
            font-size: 0.85rem;
        }
        #navbar-top .lang-badge, #navbar-top .theme-toggle {
            background: transparent;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            color: var(--text-muted);
            font-size: 0.8rem;
            padding: 6px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            transition: all .2s;
        }
        #navbar-top .theme-toggle:hover {
            border-color: #ff6a00;
            color: #ff6a00;
        }
        #navbar-top .btn-nav, #navbar-top .btn-nav-register {
            background: transparent;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            color: var(--text-main);
            font-size: 0.82rem;
            padding: 6px 16px;
            text-decoration: none;
            transition: all .2s;
            white-space: nowrap;
        }
        #navbar-top .btn-nav:hover, #navbar-top .btn-nav-register:hover {
            border-color: #ff6a00;
            color: #ff6a00;
        }

        #navbar-bottom {
            background: var(--bg-nav-bot);
            border-bottom: 1px solid var(--border-nav);
            padding: 6px 0;
            transition: background 0.3s, border-color 0.3s;
        }
        #navbar-bottom .nav-menu-item {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            font-size: 0.85rem;
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 6px;
            transition: all .2s;
            white-space: nowrap;
        }
        #navbar-bottom .nav-menu-item:hover,
        #navbar-bottom .nav-menu-item.active {
            color: #ff6a00;
        }
        #navbar-bottom .nav-menu-item .icon {
            font-size: 1rem;
            opacity: 0.85;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-card);
            color: var(--text-main);
            transition: background 0.3s, border-color 0.3s, transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255,106,0,0.15);
        }
        .btn-warning {
            background: linear-gradient(135deg, #f7971e, #ffd200);
            border: none;
            color: #000;
            font-weight: bold;
        }

        footer {
            background: var(--bg-footer) !important;
            border-top: 1px solid var(--border-nav);
            color: var(--text-muted);
            transition: background 0.3s, border-color 0.3s;
        }
        footer .footer-logo-main {
            font-size: 1.5rem;
            font-weight: 900;
            color: #ff6a00;
            letter-spacing: 1px;
            line-height: 1;
        }
        footer .footer-logo-sub {
            font-size: 0.7rem;
            color: var(--text-muted-darker);
            letter-spacing: 3px;
        }
        footer .footer-heading {
            color: #ff6a00;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }
        footer .footer-link {
            display: block;
            color: var(--text-muted-darker);
            text-decoration: none;
            font-size: 0.875rem;
            margin-bottom: 10px;
            transition: color .2s;
        }
        footer .footer-link:hover { color: #ff6a00; }
        footer .footer-desc {
            color: var(--text-muted-darker);
            font-size: 0.82rem;
            line-height: 1.6;
            max-width: 220px;
        }
        footer .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--bg-badge);
            border: 1px solid var(--border-input);
            color: var(--text-muted);
            text-decoration: none;
            font-size: 1rem;
            transition: all .2s;
        }
        footer .footer-social a:hover {
            border-color: #ff6a00;
            color: #ff6a00;
        }
        footer .footer-bottom {
            border-top: 1px solid var(--border-nav);
            font-size: 0.78rem;
            color: var(--text-muted-darker);
        }
    </style>

    <script>
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</head>
<body>

<nav id="navbar-top">
    <div class="container-fluid px-4 d-flex align-items-center" style="min-height:56px;gap:0;">

        <div class="d-flex align-items-center" style="flex:0 0 auto;min-width:200px;">
            <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <img src="/images/logo.png" alt="{{ config('app.name') }}"
                     style="height:44px;width:44px;object-fit:contain;border-radius:10px;">
                <div style="line-height:1.3;">
                    <div class="logo-text-main">{{ config('app.name', 'NEXUS') }}</div>
                    <div class="logo-text-sub">DIAMOND</div>
                </div>
            </a>
        </div>

        <div class="flex-grow-1 px-3">
            <form action="{{ route('home') }}" method="GET" class="search-wrap position-relative" style="position:static!important;left:auto;transform:none;max-width:none;padding:0;">
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari Game atau Voucher">
            </form>
        </div>

        <div class="d-flex align-items-center gap-2" style="flex:0 0 auto;">

            <button id="themeToggleBtn" class="theme-toggle" title="Ganti Tema">
                <span id="themeIcon">☀️</span>
            </button>

            <div class="lang-badge">
                <img src="/images/bendera.png" alt="ID"
                     style="width:20px;height:14px;object-fit:cover;border-radius:2px;flex-shrink:0;">
                ID / IDR
            </div>
            
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-nav" style="border-color:#ffa500;color:#ffa500;">⚙️ Admin</a>
                @endif
                <a href="{{ route('profile') }}" class="btn-nav" style="border-color:#4a9eff;color:#4a9eff;">👤 Profil</a>
                <form method="POST" action="{{ route('logout') }}" class="mb-0">
                    @csrf
                    <button type="submit" class="btn-nav" style="border-color:#ff4444;color:#ff4444;">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-nav">↪ Masuk</a>
                <a href="{{ route('register') }}" class="btn-nav-register">👤 Daftar</a>
            @endauth
        </div>

    </div>
</nav>

<nav id="navbar-bottom">
    <div class="container-fluid px-4 d-flex align-items-center" style="gap:0;">

        <div style="flex:0 0 auto;min-width:200px;"></div>

        <div class="d-flex align-items-center gap-1">
            <a href="{{ route('home') }}" class="nav-menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <span class="icon">🛒</span> Topup
            </a>
            @auth
            <a href="{{ route('orders.index') }}" class="nav-menu-item {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                <span class="icon">📋</span> Cek Transaksi
            </a>
            @else
            <a href="{{ route('login') }}" class="nav-menu-item">
                <span class="icon">📋</span> Cek Transaksi
            </a>
            @endauth
            <a href="{{ route('winrate.calculator') }}" class="nav-menu-item {{ request()->routeIs('winrate.calculator') ? 'active' : '' }}">
                <span class="icon">🏆</span> Kalkulator Win Rate
            </a>
        </div>

        <div class="flex-grow-1"></div>

    </div>
</nav>

<main class="py-4">
    @if(session('success'))
        <div class="container">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="mt-5 pt-5 pb-3">
    <div class="container">
        <div class="row g-4 pb-4">

            <div class="col-md-3 col-12">
                <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center gap-2 mb-3">
                    <img src="/images/logo.png" alt="{{ config('app.name') }}"
                         style="height:44px;width:44px;object-fit:contain;border-radius:10px;">
                    <div style="line-height:1.3;">
                        <div class="footer-logo-main">{{ config('app.name', 'NEXUS') }}</div>
                        <div class="footer-logo-sub">DIAMOND</div>
                    </div>
                </a>
                <p class="footer-desc">Website Top Up Game Termurah Dan Tercepat Se-Indonesia</p>
                <div class="footer-social mt-3">
                    <a href="#" title="Instagram">📸</a>
                    <a href="#" title="WhatsApp" class="ms-2">💬</a>
                    <a href="#" title="Telegram" class="ms-2">✈️</a>
                </div>
            </div>

            <div class="col-md-3 col-6 offset-md-1">
                <div class="footer-heading">Peta Situs</div>
                <a href="{{ route('home') }}" class="footer-link">Beranda</a>
                <a href="{{ route('login') }}" class="footer-link">Masuk</a>
                <a href="{{ route('register') }}" class="footer-link">Daftar</a>
                @auth
                <a href="{{ route('orders.index') }}" class="footer-link">Cek Transaksi</a>
                @else
                <a href="{{ route('login') }}" class="footer-link">Cek Transaksi</a>
                @endauth
                <a href="#" class="footer-link">Hubungi Kami</a>
                <a href="#" class="footer-link">Ulasan</a>
            </div>

            <div class="col-md-2 col-6">
                <div class="footer-heading">Dukungan</div>
                <a href="#" class="footer-link">FAQ</a>
                <a href="#" class="footer-link">Bantuan</a>
                <a href="#" class="footer-link">Kontak</a>
            </div>

            <div class="col-md-3 col-12">
                <div class="footer-heading">Legalitas</div>
                <a href="#" class="footer-link">Kebijakan Pribadi</a>
                <a href="#" class="footer-link">Syarat &amp; Ketentuan</a>
            </div>

        </div>

        <div class="footer-bottom pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>💎 {{ config('app.name') }} &copy; {{ date('Y') }} — All rights reserved.</span>
            <span>Made with love for Gamers</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const toggleBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeIcon');
        const htmlElement = document.documentElement;

        const updateIcon = (theme) => {
            themeIcon.textContent = theme === 'dark' ? '☀️' : '🌙';
        };

        updateIcon(htmlElement.getAttribute('data-theme'));

        toggleBtn.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            htmlElement.setAttribute('data-theme', newTheme);
            
            updateIcon(newTheme);
            
            localStorage.setItem('theme', newTheme);
        });
    });
</script>

</body>
</html>