<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Sert') — Platform Sertifikat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:       #0f1f4b;
            --navy-light: #1a3268;
            --gold:       #c8a84b;
            --gold-light: #e8c96d;
            --bg:         #f5f6fa;
            --surface:    #ffffff;
            --border:     #e4e7f0;
            --text:       #1a1f36;
            --muted:      #6b7280;
            --sidebar-w:  240px;
            --topbar-h:   60px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
        }

        a { text-decoration: none; color: inherit; }
        button { font-family: inherit; cursor: pointer; border: none; background: none; }

        /* ══════════════════════════════════════
           TOPBAR
        ══════════════════════════════════════ */
        .topbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--topbar-h);
            background: var(--navy);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px 0 calc(var(--sidebar-w) + 28px);
            z-index: 100;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }

        .topbar-left { display: flex; align-items: center; gap: 12px; }

        .topbar-title {
            font-size: 15px;
            font-weight: 600;
            color: rgba(255,255,255,.9);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--gold);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            overflow: hidden;
            flex-shrink: 0;
        }

        .topbar-avatar img {
            width: 100%; height: 100%;
            object-fit: cover;
        }

        .topbar-username {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255,255,255,.8);
            max-width: 160px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-logout {
            display: flex; align-items: center; gap: 7px;
            padding: 7px 14px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 8px;
            color: rgba(255,255,255,.8);
            font-size: 13px;
            font-weight: 500;
            transition: background .15s;
        }
        .btn-logout:hover { background: rgba(255,255,255,.14); }

        /* ══════════════════════════════════════
           SIDEBAR
        ══════════════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--navy);
            display: flex;
            flex-direction: column;
            z-index: 101;
            border-right: 1px solid rgba(255,255,255,.06);
        }

        .sidebar-brand {
            height: var(--topbar-h);
            display: flex;
            align-items: center;
            padding: 0 24px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            flex-shrink: 0;
        }

        .brand-logo {
            display: flex; align-items: center; gap: 10px;
        }

        .brand-mark {
            width: 32px; height: 32px;
            background: var(--gold);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }

        .brand-mark svg { width: 18px; height: 18px; }

        .brand-text {
            font-size: 18px;
            font-weight: 800;
            color: white;
            letter-spacing: -.3px;
        }

        .brand-text span { color: var(--gold); }

        .role-badge {
            display: inline-block;
            padding: 2px 8px;
            background: rgba(200, 168, 75, .18);
            border: 1px solid rgba(200,168,75,.3);
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            color: var(--gold-light);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-left: auto;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 0;
            scrollbar-width: none;
        }
        .sidebar-nav::-webkit-scrollbar { display: none; }

        .nav-section {
            padding: 0 16px;
            margin-bottom: 4px;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 700;
            color: rgba(255,255,255,.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 8px;
            margin-bottom: 6px;
            margin-top: 20px;
        }
        .nav-section:first-child .nav-section-label { margin-top: 0; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: rgba(255,255,255,.55);
            font-size: 13.5px;
            font-weight: 500;
            transition: all .15s;
            position: relative;
        }

        .nav-item:hover {
            background: rgba(255,255,255,.07);
            color: rgba(255,255,255,.9);
        }

        .nav-item.active {
            background: rgba(200,168,75,.15);
            color: var(--gold-light);
            font-weight: 600;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: var(--gold);
            border-radius: 0 3px 3px 0;
        }

        .nav-item svg { width: 16px; height: 16px; flex-shrink: 0; }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,.06);
        }

        /* ══════════════════════════════════════
           MAIN CONTENT
        ══════════════════════════════════════ */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            margin-top: var(--topbar-h);
            min-height: calc(100vh - var(--topbar-h));
            padding: 32px;
        }

        .page-header { margin-bottom: 28px; }
        .page-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 4px;
        }
        .page-header p {
            color: var(--muted);
            font-size: 14px;
        }

        /* ══════════════════════════════════════
           COMPONENTS
        ══════════════════════════════════════ */

        /* Card */
        .card, .d-card {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border);
        }
        .d-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }
        .d-card-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }

        /* Stat cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 22px 24px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: box-shadow .2s, transform .2s;
        }
        .stat-card:hover {
            box-shadow: 0 8px 24px rgba(15,31,75,.08);
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .stat-icon svg { width: 20px; height: 20px; }

        .stat-icon.navy   { background: rgba(15,31,75,.08); color: var(--navy); }
        .stat-icon.gold   { background: rgba(200,168,75,.12); color: #a07d20; }
        .stat-icon.green  { background: rgba(16,185,129,.1); color: #059669; }
        .stat-icon.purple { background: rgba(139,92,246,.1); color: #7c3aed; }

        .stat-body { flex: 1; }
        .stat-value { font-size: 26px; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-label { font-size: 12px; color: var(--muted); margin-top: 5px; font-weight: 500; }

        /* Banner */
        .banner {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            border-radius: 16px;
            padding: 24px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            gap: 20px;
            overflow: hidden;
            position: relative;
        }
        .banner::after {
            content: '';
            position: absolute;
            right: -40px; top: -40px;
            width: 180px; height: 180px;
            border-radius: 50%;
            background: rgba(200,168,75,.08);
        }
        .banner-title { font-size: 16px; font-weight: 700; color: white; margin-bottom: 4px; }
        .banner-sub   { font-size: 13px; color: rgba(255,255,255,.6); }

        .btn-gold {
            padding: 10px 22px;
            background: var(--gold);
            color: var(--navy);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            transition: background .15s, transform .1s;
            position: relative; z-index: 1;
        }
        .btn-gold:hover { background: var(--gold-light); transform: translateY(-1px); }

        /* Quick actions */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
        }

        .action-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: all .2s;
            cursor: pointer;
        }
        .action-card:hover {
            border-color: var(--gold);
            box-shadow: 0 6px 20px rgba(200,168,75,.12);
            transform: translateY(-2px);
        }

        .action-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            background: rgba(15,31,75,.06);
            display: flex; align-items: center; justify-content: center;
            color: var(--navy);
        }
        .action-icon svg { width: 18px; height: 18px; }

        .action-title { font-size: 13px; font-weight: 600; color: var(--text); }
        .action-sub   { font-size: 12px; color: var(--muted); margin-top: 2px; }

        /* Section header */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .section-title { font-size: 15px; font-weight: 700; color: var(--text); }
        .section-link  { font-size: 13px; color: var(--navy); font-weight: 600; }
        .section-link:hover { color: var(--gold); }

        /* Alert */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 500;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px; }

        /* Btn variants */
        .btn-navy {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: var(--navy);
            color: white;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: background .15s;
        }
        .btn-navy:hover { background: var(--navy-light); }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 18px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            transition: all .15s;
        }
        .btn-outline:hover { border-color: var(--navy); color: var(--navy); }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .topbar  { padding-left: 20px; }
            .main-wrapper { margin-left: 0; padding: 20px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- ── Sidebar ── -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <div class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#0f1f4b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <span class="brand-text">E-<span>Sert</span></span>
                @if(auth()->user()->isAdmin())
                    <span class="role-badge">Admin</span>
                @endif
            </div>
        </div>

        <nav class="sidebar-nav">
            @if(auth()->user()->isAdmin())
                <div class="nav-section">
                    <div class="nav-section-label">Admin</div>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.pelanggan') }}" class="nav-item {{ request()->routeIs('admin.pelanggan*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        Kelola Pelanggan
                    </a>
                    <a href="{{ route('admin.template-publik') }}" class="nav-item {{ request()->routeIs('admin.template-publik*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                        </svg>
                        Template Publik
                    </a>
                    <a href="{{ route('admin.paket') }}" class="nav-item {{ request()->routeIs('admin.paket*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>
                        </svg>
                        Paket Langganan
                    </a>
                    <a href="{{ route('admin.pembayaran') }}" class="nav-item {{ request()->routeIs('admin.pembayaran*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                        Verifikasi Pembayaran
                    </a>
                    <a href="{{ route('admin.statistik') }}" class="nav-item {{ request()->routeIs('admin.statistik*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/>
                            <line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                        Statistik
                    </a>
                </div>
            @else
                <div class="nav-section">
                    <div class="nav-section-label">Menu</div>
                    <a href="{{ route('customer.dashboard') }}" class="nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('customer.sertifikat') }}" class="nav-item {{ request()->routeIs('customer.sertifikat*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                        </svg>
                        Generate Single
                    </a>
                    <a href="{{ route('customer.bulk') }}" class="nav-item {{ request()->routeIs('customer.bulk*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                        </svg>
                        Bulk dari CSV
                    </a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-label">Manajemen</div>
                    <a href="{{ route('customer.templates') }}" class="nav-item {{ request()->routeIs('customer.template*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                        </svg>
                        Template Saya
                    </a>
                    <a href="{{ route('customer.riwayat') }}" class="nav-item {{ request()->routeIs('customer.riwayat*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                        Riwayat Generate
                    </a>
                </div>
                <div class="nav-section">
                    <div class="nav-section-label">Akun</div>
                    <a href="{{ route('customer.langganan') }}" class="nav-item {{ request()->routeIs('customer.langganan*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/>
                        </svg>
                        Langganan
                    </a>
                </div>
            @endif
        </nav>
    </aside>

    <!-- ── Topbar ── -->
    <header class="topbar">
        <div class="topbar-left">
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="avatar">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <span class="topbar-username">{{ auth()->user()->name }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <!-- ── Content ── -->
    <main class="main-wrapper">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
