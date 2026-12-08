<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Sert — Platform Generator Sertifikat Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Italianno&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0f1f4b;
            --navy-light: #1a3268;
            --gold: #c8a84b;
            --gold-light: #e8c96d;
            --bg: #f5f6fa;
            --surface: #ffffff;
            --border: #e4e7f0;
            --text: #1a1f36;
            --muted: #6b7280;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button { font-family: inherit; cursor: pointer; }

        .container {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ── Navbar ── */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            background: var(--gold);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-mark svg { width: 20px; height: 20px; }

        .brand-text {
            font-size: 20px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.4px;
        }

        .brand-text span { color: var(--gold); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
        }

        .nav-links a:hover { color: var(--navy); }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            border: 1.5px solid transparent;
            transition: all .18s ease;
        }

        .btn-navy {
            background: var(--navy);
            color: #ffffff;
        }
        .btn-navy:hover {
            background: var(--navy-light);
            transform: translateY(-1px);
        }

        .btn-outline {
            background: #ffffff;
            color: var(--navy);
            border-color: var(--border);
        }
        .btn-outline:hover {
            border-color: var(--navy);
            background: #f8faff;
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy);
            font-weight: 700;
        }
        .btn-gold:hover {
            background: var(--gold-light);
            transform: translateY(-1px);
        }

        .nav-toggle {
            display: none;
            background: none;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 7px 9px;
            color: var(--navy);
        }

        .mobile-drawer {
            display: none;
            border-top: 1px solid var(--border);
            background: #ffffff;
            padding: 16px 24px 20px;
        }
        .mobile-drawer.open { display: block; }
        .mobile-drawer a {
            display: block;
            padding: 10px 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            border-bottom: 1px solid #f3f4f6;
        }
        .mobile-drawer .mobile-drawer-actions {
            display: flex;
            gap: 10px;
            margin-top: 14px;
        }
        .mobile-drawer .mobile-drawer-actions a {
            flex: 1;
            border-bottom: none;
            text-align: center;
            padding: 10px 14px;
        }

        /* ── Hero ── */
        .hero {
            padding: 72px 0 80px;
            background: linear-gradient(180deg, #f8faff 0%, #ffffff 100%);
            border-bottom: 1px solid var(--border);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 48px;
            align-items: center;
        }

        .eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: var(--navy);
            background: rgba(200, 168, 75, 0.16);
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-size: clamp(32px, 4vw, 44px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.8px;
            color: var(--navy);
            margin-bottom: 18px;
        }

        .hero-lead {
            font-size: 16px;
            color: var(--muted);
            max-width: 500px;
            margin-bottom: 28px;
        }

        .hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 32px;
        }

        .hero-cta .btn { padding: 13px 22px; font-size: 14px; }

        .hero-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
        }

        .hero-meta-item strong {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--navy);
        }

        .hero-meta-item span {
            font-size: 12.5px;
            color: var(--muted);
        }

        /* ── Interactive Sandbox Card ── */
        .sandbox-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 20px 50px rgba(15, 31, 75, 0.08);
        }

        .sandbox-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--navy);
        }

        .sandbox-head span.hint {
            font-weight: 500;
            color: var(--muted);
        }

        .cert-canvas {
            position: relative;
            aspect-ratio: 16 / 11;
            border-radius: 14px;
            background: linear-gradient(135deg, #fffdf8 0%, #f8f5ec 100%);
            border: 2px solid var(--navy);
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            margin-bottom: 16px;
        }

        .cert-canvas::before {
            content: '';
            position: absolute;
            inset: 8px;
            border: 1px solid rgba(200, 168, 75, 0.65);
            border-radius: 9px;
            pointer-events: none;
        }

        .cert-kicker {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 6px;
        }

        .cert-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .cert-recipient {
            font-family: 'Italianno', cursive;
            font-size: 46px;
            line-height: 1.05;
            color: var(--navy);
            max-width: 90%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            transition: color .2s ease;
        }

        .cert-line {
            width: 55%;
            height: 1px;
            background: rgba(15, 31, 75, 0.22);
            margin: 8px 0 10px;
        }

        .cert-desc {
            font-size: 11px;
            color: var(--muted);
            max-width: 82%;
        }

        .sandbox-controls {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 10px;
            align-items: center;
        }

        .sandbox-input, .sandbox-select {
            padding: 9px 12px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: 13px;
            font-family: inherit;
            color: var(--text);
            background: #fafbfe;
            outline: none;
        }

        .sandbox-input:focus, .sandbox-select:focus {
            border-color: var(--navy);
            background: #ffffff;
        }

        .color-swatches {
            display: flex;
            gap: 6px;
        }

        .swatch {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 2px solid transparent;
            transition: transform .15s;
        }
        .swatch.active {
            border-color: var(--gold);
            transform: scale(1.1);
        }

        /* ── Sections ── */
        .section {
            padding: 80px 0;
        }

        .section-alt {
            background: var(--bg);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .section-head {
            max-width: 600px;
            margin-bottom: 44px;
        }

        .section-head.center {
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }

        .section-head h2 {
            font-size: clamp(24px, 3vw, 32px);
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }

        .section-head p {
            font-size: 15px;
            color: var(--muted);
        }

        /* ── Features Grid ── */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px;
            transition: border-color .2s, box-shadow .2s, transform .2s;
        }

        .feature-card:hover {
            border-color: rgba(200, 168, 75, 0.7);
            box-shadow: 0 12px 30px rgba(15, 31, 75, 0.06);
            transform: translateY(-2px);
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: rgba(15, 31, 75, 0.06);
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .feature-icon svg { width: 20px; height: 20px; }

        .feature-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }

        .feature-card p {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ── Interactive How It Works ── */
        .workflow-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 28px;
            align-items: stretch;
        }

        .step-tabs {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .step-tab {
            text-align: left;
            padding: 18px 20px;
            border-radius: 14px;
            border: 1.5px solid var(--border);
            background: #ffffff;
            transition: all .2s;
        }

        .step-tab:hover { border-color: #cbd5e1; }
        .step-tab.active {
            border-color: var(--navy);
            background: #f8faff;
            box-shadow: 0 8px 24px rgba(15, 31, 75, 0.06);
        }

        .step-num {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--gold);
            margin-bottom: 4px;
        }

        .step-tab h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .step-tab p {
            font-size: 13px;
            color: var(--muted);
        }

        .step-stage {
            background: var(--navy);
            color: #ffffff;
            border-radius: 18px;
            padding: 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 300px;
        }

        .step-panel { display: none; }
        .step-panel.active { display: block; animation: fadeIn .25s ease; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step-panel-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: var(--gold-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .step-panel h3 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .step-panel p {
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.78);
            max-width: 520px;
            margin-bottom: 22px;
        }

        .step-bullets {
            list-style: none;
            display: grid;
            gap: 10px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.9);
        }

        .step-bullets li {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .step-bullets li span.dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gold);
            flex-shrink: 0;
        }

        /* ── Pricing ── */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .price-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: box-shadow .2s, transform .2s;
        }

        .price-card:hover {
            box-shadow: 0 14px 32px rgba(15, 31, 75, 0.08);
            transform: translateY(-2px);
        }

        .price-card.featured {
            border-color: var(--navy);
            box-shadow: 0 16px 36px rgba(15, 31, 75, 0.1);
        }

        .price-name {
            font-size: 18px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .price-desc {
            font-size: 13px;
            color: var(--muted);
            min-height: 38px;
            margin-bottom: 18px;
        }

        .price-amount {
            font-size: 30px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 18px;
        }

        .price-amount span {
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
        }

        .price-list {
            list-style: none;
            display: grid;
            gap: 10px;
            margin-bottom: 24px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            font-size: 13px;
            color: var(--text);
        }

        .price-list li {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .price-list svg {
            width: 16px;
            height: 16px;
            color: #059669;
            flex-shrink: 0;
        }

        /* ── FAQ ── */
        .faq-list {
            max-width: 760px;
            margin: 0 auto;
            display: grid;
            gap: 12px;
        }

        .faq-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .faq-btn {
            width: 100%;
            text-align: left;
            padding: 18px 22px;
            background: none;
            border: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            font-size: 14.5px;
            font-weight: 700;
            color: var(--navy);
        }

        .faq-btn svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            transition: transform .2s;
        }

        .faq-item.open .faq-btn svg {
            transform: rotate(180deg);
        }

        .faq-body {
            display: none;
            padding: 0 22px 18px;
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.7;
        }

        .faq-item.open .faq-body { display: block; }

        /* ── CTA Band & Footer ── */
        .cta-band {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            border-radius: 22px;
            padding: 48px 44px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            flex-wrap: wrap;
        }

        .cta-band h2 {
            font-size: clamp(22px, 3vw, 28px);
            font-weight: 800;
            margin-bottom: 8px;
        }

        .cta-band p {
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.72);
            max-width: 520px;
        }

        .footer {
            border-top: 1px solid var(--border);
            padding: 28px 0;
            font-size: 13px;
            color: var(--muted);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        @media (max-width: 960px) {
            .hero-grid, .workflow-grid { grid-template-columns: 1fr; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 720px) {
            .nav-links, .nav-actions { display: none; }
            .nav-toggle { display: inline-flex; }
            .features-grid { grid-template-columns: 1fr; }
            .sandbox-controls { grid-template-columns: 1fr; }
            .cta-band { padding: 32px 24px; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ route('landing') }}" class="brand">
                <div class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#0f1f4b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <span class="brand-text">E-<span>Sert</span></span>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#paket">Paket Harga</a>
                <a href="#faq">FAQ</a>
            </nav>

            <div class="nav-actions">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-navy">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-navy">Daftar Sekarang</a>
                @endauth
            </div>

            <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="mobile-drawer" id="mobileDrawer">
            <a href="#fitur">Fitur</a>
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#paket">Paket Harga</a>
            <a href="#faq">FAQ</a>
            <div class="mobile-drawer-actions">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-navy">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-navy">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">Generator Sertifikat Digital</span>
                <h1>Terbitkan Sertifikat Acara Lebih Cepat, Rapi, dan Terukur</h1>
                <p class="hero-lead">
                    Atur tata letak teks langsung di atas desain Anda, cetak satu per satu atau massal hingga 500 peserta dari CSV, lalu unduh hasilnya dalam PNG atau ZIP.
                </p>

                <div class="hero-cta">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-navy">
                            Ke Dashboard Saya
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-navy">Mulai Daftar Gratis</a>
                        <a href="{{ route('login') }}" class="btn btn-outline">Masuk dengan Google / Email</a>
                    @endauth
                </div>

                <div class="hero-meta">
                    <div class="hero-meta-item">
                        <strong>500 baris</strong>
                        <span>Maks generate massal per CSV</span>
                    </div>
                    <div class="hero-meta-item">
                        <strong>PNG &amp; ZIP</strong>
                        <span>Siap cetak &amp; dibagikan</span>
                    </div>
                    <div class="hero-meta-item">
                        <strong>{{ $publicTemplatesCount }} template</strong>
                        <span>Template publik siap pakai</span>
                    </div>
                </div>
            </div>

            <!-- Interactive Live Certificate Sandbox -->
            <div class="sandbox-card" aria-label="Simulasi pratinjau sertifikat">
                <div class="sandbox-head">
                    <span>Coba Pratinjau Langsung</span>
                    <span class="hint">Ketik nama untuk melihat hasil</span>
                </div>

                <div class="cert-canvas">
                    <div class="cert-kicker">E-Sertifikat Penghargaan</div>
                    <div class="cert-title">Diberikan Kepada</div>
                    <div class="cert-recipient" id="demoName">Aditia Pratama</div>
                    <div class="cert-line"></div>
                    <div class="cert-desc">Atas partisipasi aktif sebagai peserta pada Workshop &amp; Pelatihan Digital.</div>
                </div>

                <div class="sandbox-controls">
                    <input
                        id="demoInput"
                        type="text"
                        class="sandbox-input"
                        maxlength="60"
                        value="Aditia Pratama"
                        placeholder="Ketik nama peserta..."
                        aria-label="Nama peserta simulasi"
                    >

                    <select id="demoFont" class="sandbox-select" aria-label="Pilih gaya huruf">
                        <option value="'Italianno', cursive" selected>Italianno</option>
                        <option value="'Playfair Display', serif">Playfair</option>
                        <option value="'Inter', sans-serif">Modern Sans</option>
                    </select>

                    <div class="color-swatches" role="group" aria-label="Pilih warna teks">
                        <button type="button" class="swatch active" data-color="#0f1f4b" style="background:#0f1f4b;" title="Navy"></button>
                        <button type="button" class="swatch" data-color="#92700e" style="background:#c8a84b;" title="Emas"></button>
                        <button type="button" class="swatch" data-color="#065f46" style="background:#059669;" title="Hijau"></button>
                        <button type="button" class="swatch" data-color="#1f2937" style="background:#1f2937;" title="Arang"></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur -->
    <section class="section" id="fitur">
        <div class="container">
            <div class="section-head">
                <h2>Semua yang Dibutuhkan Panitia &amp; Penyelenggara</h2>
                <p>Dirancang agar proses penerbitan sertifikat tidak lagi memakan waktu berjam-jam.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                        </svg>
                    </div>
                    <h3>Visual Editor Interaktif</h3>
                    <p>Geser posisi teks langsung di atas gambar latar PNG/JPG, atur font, ukuran, warna, dan perataan dengan pratinjau instan.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                        </svg>
                    </div>
                    <h3>Generate Single Instan</h3>
                    <p>Butuh cetak satu sertifikat susulan? Ketik nama peserta, lihat pratinjau langsung, lalu unduh PNG berkualitas tinggi.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </div>
                    <h3>Bulk Generate dari CSV</h3>
                    <p>Unggah daftar peserta berformat CSV hingga 500 nama sekaligus dan dapatkan seluruh sertifikat terkemas rapi dalam satu arsip ZIP.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                        </svg>
                    </div>
                    <h3>Salin Template Publik</h3>
                    <p>Mulai lebih cepat dengan menyalin template publik yang disediakan platform, lalu ubah sesuai identitas acara Anda sendiri.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <h3>Riwayat &amp; Unduh Ulang</h3>
                    <p>Setiap hasil generate single maupun bulk tersimpan di riwayat akun Anda sehingga dapat diunduh ulang kapan saja dibutuhkan.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3>Penyimpanan Terisolasi</h3>
                    <p>Setiap template, file CSV, dan sertifikat tersimpan terpisah per akun dengan validasi berkas dan kontrol akses ketat.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja -->
    <section class="section section-alt" id="cara-kerja">
        <div class="container">
            <div class="section-head">
                <h2>Tiga Langkah Mudah Menuju Sertifikat Siap Bagikan</h2>
                <p>Klik setiap tahap di bawah ini untuk melihat alur kerjanya di E-Sert.</p>
            </div>

            <div class="workflow-grid">
                <div class="step-tabs" role="tablist">
                    <button type="button" class="step-tab active" data-step="1">
                        <div class="step-num">Langkah 01</div>
                        <h3>Daftar &amp; Aktifkan Paket</h3>
                        <p>Masuk dengan Google atau daftar menggunakan verifikasi OTP WhatsApp.</p>
                    </button>
                    <button type="button" class="step-tab" data-step="2">
                        <div class="step-num">Langkah 02</div>
                        <h3>Siapkan Template Sertifikat</h3>
                        <p>Unggah background sendiri atau salin template publik lalu atur posisi teks.</p>
                    </button>
                    <button type="button" class="step-tab" data-step="3">
                        <div class="step-num">Langkah 03</div>
                        <h3>Generate Single atau Bulk CSV</h3>
                        <p>Pratinjau dan unduh PNG tunggal atau file ZIP untuk seluruh peserta.</p>
                    </button>
                </div>

                <div class="step-stage">
                    <div class="step-panel active" data-step-panel="1">
                        <span class="step-panel-tag">Langkah 01 · Akses Akun</span>
                        <h3>Mulai Dalam Hitungan Detik</h3>
                        <p>Pilih metode pendaftaran yang paling nyaman bagi Anda: satu klik dengan akun Google atau registrasi email &amp; password dengan verifikasi OTP WhatsApp.</p>
                        <ul class="step-bullets">
                            <li><span class="dot"></span>Pilih paket langganan sesuai kuota acara Anda</li>
                            <li><span class="dot"></span>Konfirmasi transfer bank langsung dari dashboard pelanggan</li>
                            <li><span class="dot"></span>Pantau sisa kuota bulanan dan masa aktif secara real-time</li>
                        </ul>
                    </div>

                    <div class="step-panel" data-step-panel="2">
                        <span class="step-panel-tag">Langkah 02 · Desain &amp; Tata Letak</span>
                        <h3>Atur Posisi Nama Secara Visual</h3>
                        <p>Unggah desain sertifikat berformat PNG/JPG hingga 5 MB atau gandakan template publik yang sudah tersedia tanpa khawatir merusak desain asli.</p>
                        <ul class="step-bullets">
                            <li><span class="dot"></span>Drag &amp; drop posisi elemen teks dengan koordinat X/Y presisi</li>
                            <li><span class="dot"></span>Pilih jenis font kaligrafi/formal, ukuran (8–200), dan warna hex</li>
                            <li><span class="dot"></span>Penyesuaian ukuran otomatis bila nama peserta sangat panjang</li>
                        </ul>
                    </div>

                    <div class="step-panel" data-step-panel="3">
                        <span class="step-panel-tag">Langkah 03 · Produksi &amp; Arsip</span>
                        <h3>Ekspor PNG &amp; ZIP Tanpa Ribet</h3>
                        <p>Hasilkan sertifikat satuan langsung dari browser atau unggah file CSV berisi daftar nama peserta untuk diproses massal sekaligus.</p>
                        <ul class="step-bullets">
                            <li><span class="dot"></span>Baris kosong di CSV otomatis dilewati tanpa memotong kuota</li>
                            <li><span class="dot"></span>Laporan jelas jumlah sertifikat berhasil dan gagal</li>
                            <li><span class="dot"></span>Unduh kembali file hasil kapan saja dari menu Riwayat</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Paket Harga -->
    <section class="section" id="paket">
        <div class="container">
            <div class="section-head center">
                <h2>Paket Langganan Fleksibel</h2>
                <p>Pilih paket sesuai skala acara Anda. Harga dan kuota selalu tersinkronisasi dengan sistem kami.</p>
            </div>

            @if($plans->isEmpty())
                <div style="text-align:center;padding:40px;border:1px solid var(--border);border-radius:16px;color:var(--muted);">
                    Paket langganan sedang disiapkan oleh Admin. Silakan daftar akun terlebih dahulu untuk melihat pembaruan terbaru.
                </div>
            @else
                <div class="pricing-grid">
                    @foreach($plans as $idx => $plan)
                        <div class="price-card {{ $idx === 1 ? 'featured' : '' }}">
                            <div>
                                <div class="price-name">{{ $plan->name }}</div>
                                <div class="price-desc">{{ $plan->description ?: 'Akses penuh template custom, single generate, dan bulk CSV.' }}</div>
                                <div class="price-amount">
                                    Rp{{ number_format($plan->price, 0, ',', '.') }}
                                    <span>/ {{ $plan->duration_days }} hari</span>
                                </div>
                                <ul class="price-list">
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        Kuota {{ number_format($plan->quota_per_month) }} sertifikat / bulan
                                    </li>
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        Visual Template Editor &amp; Template Publik
                                    </li>
                                    <li>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        Generate Single PNG &amp; Bulk CSV (ZIP)
                                    </li>
                                </ul>
                            </div>

                            @auth
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.paket') : route('customer.langganan', ['plan' => $plan->id]) }}"
                                   class="btn {{ $idx === 1 ? 'btn-navy' : 'btn-outline' }}" style="width:100%;">
                                    {{ auth()->user()->isAdmin() ? 'Kelola Paket' : 'Pilih Paket Ini' }}
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn {{ $idx === 1 ? 'btn-navy' : 'btn-outline' }}" style="width:100%;">
                                    Mulai dengan {{ $plan->name }}
                                </a>
                            @endauth
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- FAQ -->
    <section class="section section-alt" id="faq">
        <div class="container">
            <div class="section-head center">
                <h2>Pertanyaan yang Sering Diajukan</h2>
                <p>Informasi singkat seputar penggunaan E-Sert.</p>
            </div>

            <div class="faq-list">
                <div class="faq-item open">
                    <button type="button" class="faq-btn">
                        <span>Format file apa saja yang didukung untuk background template?</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-body">
                        Anda dapat mengunggah gambar latar berformat PNG atau JPG dengan ukuran maksimal 5 MB per template pelanggan.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-btn">
                        <span>Bagaimana struktur file CSV untuk fitur Bulk Generate?</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-body">
                        Gunakan file <code>.csv</code> (maksimal 2 MB dan 500 baris nama) dengan baris pertama sebagai header kolom. Anda dapat menentukan nama kolom peserta atau membiarkannya kosong agar sistem membaca kolom pertama secara otomatis.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-btn">
                        <span>Apakah hasil sertifikat lama tetap bisa diunduh jika langganan berakhir?</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-body">
                        Ya. Meskipun masa langganan sedang tidak aktif, Anda tetap dapat masuk ke akun, melihat halaman Riwayat Generate, dan mengunduh kembali hasil sertifikat PNG maupun arsip ZIP sebelumnya.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-btn">
                        <span>Bagaimana cara aktivasi dan pembayaran paket langganan?</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-body">
                        Pilih paket di menu Langganan pada dashboard pelanggan, bayar melalui QRIS (<strong>TOKO ADIT, Konter</strong>), SeaBank (<code>901504350670</code>), atau DANA (<code>083829566128</code>) a.n. Aditya Novirman, lalu kirim konfirmasi beserta bukti pembayaran agar Admin dapat langsung mengaktifkan atau memperpanjang paket Anda.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="section">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2>Siap Menerbitkan Sertifikat Acara Anda?</h2>
                    <p>Buat akun sekarang dan rasakan kemudahan mengelola template hingga distribusi ratusan sertifikat dalam satu tempat.</p>
                </div>
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-gold" style="padding:13px 24px;">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-gold" style="padding:13px 24px;">Daftar Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-outline" style="background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.25);padding:13px 22px;">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} E-Sert. Platform Generator Sertifikat Digital.</span>
            <div style="display:flex;gap:20px;">
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#paket">Paket</a>
                <a href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            // Mobile navigation toggle
            const navToggle = document.getElementById('navToggle');
            const mobileDrawer = document.getElementById('mobileDrawer');
            if (navToggle && mobileDrawer) {
                navToggle.addEventListener('click', () => mobileDrawer.classList.toggle('open'));
                mobileDrawer.querySelectorAll('a').forEach(a => {
                    a.addEventListener('click', () => mobileDrawer.classList.remove('open'));
                });
            }

            // Interactive certificate sandbox
            const demoInput = document.getElementById('demoInput');
            const demoName = document.getElementById('demoName');
            const demoFont = document.getElementById('demoFont');
            const swatches = document.querySelectorAll('.swatch');

            if (demoInput && demoName) {
                demoInput.addEventListener('input', () => {
                    const val = demoInput.value.trim();
                    demoName.textContent = val || 'Nama Peserta';
                });
            }

            if (demoFont && demoName) {
                demoFont.addEventListener('change', () => {
                    demoName.style.fontFamily = demoFont.value;
                    demoName.style.fontSize = demoFont.value.includes('Italianno') ? '46px' : '28px';
                });
            }

            swatches.forEach(btn => {
                btn.addEventListener('click', () => {
                    swatches.forEach(s => s.classList.remove('active'));
                    btn.classList.add('active');
                    if (demoName) demoName.style.color = btn.dataset.color;
                });
            });

            // Interactive workflow steps
            const stepTabs = document.querySelectorAll('.step-tab');
            const stepPanels = document.querySelectorAll('.step-panel');
            stepTabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const step = tab.dataset.step;
                    stepTabs.forEach(t => t.classList.toggle('active', t.dataset.step === step));
                    stepPanels.forEach(p => p.classList.toggle('active', p.dataset.stepPanel === step));
                });
            });

            // Interactive FAQ accordion
            document.querySelectorAll('.faq-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const item = btn.closest('.faq-item');
                    const wasOpen = item.classList.contains('open');
                    document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
                    if (!wasOpen) item.classList.add('open');
                });
            });
        })();
    </script>
</body>
</html>
