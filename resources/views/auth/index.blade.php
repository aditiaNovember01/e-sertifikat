<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($initialMode ?? 'login') === 'register' ? 'Daftar Akun — E-Sert' : 'Masuk — E-Sert' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0f1f4b;
            --navy-mid: #14285f;
            --navy-light: #1a3268;
            --gold: #c8a84b;
            --gold-light: #e8c96d;
            --text: #1a1f36;
            --muted: #6b7280;
            --border: #e4e7f0;
            --ease-slide: cubic-bezier(0.65, 0, 0.35, 1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .auth-stage {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: #ffffff;
            overflow: hidden;
        }

        /* ── Form Halves (Left = Register, Right = Login) ── */
        .form-pane {
            width: 50%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 48px;
            background: #ffffff;
            transition:
                opacity 0.45s ease,
                transform 0.65s var(--ease-slide),
                visibility 0.45s ease;
        }

        .form-pane--register {
            opacity: 0;
            transform: translateX(36px);
            pointer-events: none;
            visibility: hidden;
        }

        .form-pane--login {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
            visibility: visible;
        }

        .auth-stage.is-register .form-pane--register {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
            visibility: visible;
        }

        .auth-stage.is-register .form-pane--login {
            opacity: 0;
            transform: translateX(-36px);
            pointer-events: none;
            visibility: hidden;
        }

        .auth-box {
            width: 100%;
            max-width: 370px;
        }

        /* ── Mobile Top Brand & Switcher (Hidden on Desktop) ── */
        .mobile-topbar {
            display: none;
        }

        .mobile-tabs {
            display: none;
        }

        /* ── Sliding Showcase Overlay ── */
        .showcase-overlay {
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 50%;
            z-index: 20;
            background: linear-gradient(145deg, var(--navy) 0%, var(--navy-mid) 52%, var(--navy-light) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 44px 52px;
            overflow: hidden;
            transform: translateX(0);
            transition: transform 0.7s var(--ease-slide);
            box-shadow: 0 0 60px rgba(15, 31, 75, 0.25);
        }

        .auth-stage.is-register .showcase-overlay {
            transform: translateX(100%);
        }

        /* Subtle decorative circles (matching clean E-Sert style) */
        .showcase-overlay::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: rgba(200, 168, 75, .08);
            pointer-events: none;
        }

        .showcase-overlay::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 240px; height: 240px;
            border-radius: 50%;
            background: rgba(200, 168, 75, .06);
            pointer-events: none;
        }

        .brand-row {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
        }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            background: var(--gold);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-mark svg { width: 22px; height: 22px; }

        .brand-name {
            font-size: 24px;
            font-weight: 800;
            color: white;
            letter-spacing: -0.4px;
        }

        .brand-name span { color: var(--gold); }

        .showcase-center {
            position: relative;
            z-index: 2;
        }

        /* Dynamic Showcase Copy Swap */
        .showcase-copy-wrap {
            position: relative;
            min-height: 290px;
        }

        .showcase-copy {
            position: absolute;
            inset: 0;
            transition: opacity 0.4s ease, transform 0.55s var(--ease-slide);
        }

        .showcase-copy--register {
            opacity: 0;
            transform: translateY(14px);
            pointer-events: none;
        }

        .auth-stage.is-register .showcase-copy--login {
            opacity: 0;
            transform: translateY(-14px);
            pointer-events: none;
        }

        .auth-stage.is-register .showcase-copy--register {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .showcase-copy h2 {
            font-size: 32px;
            font-weight: 800;
            color: white;
            line-height: 1.25;
            margin-bottom: 16px;
        }

        .showcase-copy p {
            font-size: 15px;
            color: rgba(255, 255, 255, .6);
            line-height: 1.7;
            max-width: 340px;
        }

        .feature-list {
            margin-top: 32px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .feature-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gold);
            flex-shrink: 0;
        }

        .feature-item span {
            font-size: 14px;
            color: rgba(255, 255, 255, .75);
        }

        .left-footer {
            position: relative;
            z-index: 2;
            font-size: 12px;
            color: rgba(255, 255, 255, .3);
        }

        /* ── Form Typography & Inputs ── */
        .auth-header { margin-bottom: 22px; }

        .mode-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f0f4ff;
            color: var(--navy);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .auth-header h1 {
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 6px;
            letter-spacing: -0.4px;
        }

        .auth-header p {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.5;
        }

        .alert {
            padding: 11px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
        .alert-info { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
        .alert svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px; }

        .form-group { margin-bottom: 13px; }
        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 5px;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 13px;
            width: 16px;
            height: 16px;
            color: #9ca3af;
            pointer-events: none;
            transition: color 0.2s;
        }

        .input-wrap input {
            width: 100%;
            padding: 11px 14px 11px 39px;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: #fafbfe;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }

        .input-wrap input.has-toggle {
            padding-right: 42px;
        }

        .input-wrap input:focus {
            background: #ffffff;
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(15, 31, 75, 0.08);
        }

        .input-wrap:focus-within .input-icon {
            color: var(--navy);
        }

        .toggle-pw {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: color 0.15s, background 0.15s;
        }

        .toggle-pw:hover {
            color: var(--navy);
            background: #f1f5f9;
        }

        .toggle-pw svg { width: 17px; height: 17px; }

        .field-hint { font-size: 11.5px; color: var(--muted); margin-top: 4px; }
        .field-error { font-size: 11.5px; color: #b91c1c; margin-top: 4px; font-weight: 500; }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            font-size: 13px;
            color: #4b5563;
        }

        .remember-row label {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .btn-primary {
            width: 100%;
            padding: 12.5px 20px;
            background: linear-gradient(135deg, var(--navy), var(--navy-light));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(15, 31, 75, 0.16);
            transition: transform 0.15s, box-shadow 0.2s, filter 0.2s;
        }

        .btn-primary:hover {
            filter: brightness(1.08);
            box-shadow: 0 12px 24px rgba(15, 31, 75, 0.24);
            transform: translateY(-1px);
        }

        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { opacity: 0.7; cursor: wait; }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 18px 0;
        }

        .divider hr { flex: 1; border: none; border-top: 1px solid var(--border); }
        .divider span { font-size: 12px; color: #9ca3af; white-space: nowrap; }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 12px 20px;
            background: white;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            text-decoration: none;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .btn-google:hover {
            border-color: #4285f4;
            background: #f8f9ff;
            box-shadow: 0 4px 16px rgba(66, 133, 244, 0.12);
            transform: translateY(-1px);
        }

        .google-logo { width: 19px; height: 19px; flex-shrink: 0; }

        .auth-switch {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            color: var(--muted);
        }

        .auth-switch a {
            color: var(--navy);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-switch a:hover {
            color: var(--gold);
            text-decoration: underline;
        }

        .terms {
            margin-top: 14px;
            font-size: 11.5px;
            color: #9ca3af;
            text-align: center;
            line-height: 1.6;
        }

        .terms a { color: var(--navy); font-weight: 500; text-decoration: none; }
        .terms a:hover { color: var(--gold); }

        /* ── Responsive Mobile / Tablet ── */
        @media (max-width: 860px) {
            .showcase-overlay { display: none; }

            .auth-stage {
                flex-direction: column;
                background: #f5f6fa;
            }

            .mobile-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 18px 24px;
                background: linear-gradient(135deg, var(--navy), var(--navy-light));
                color: white;
            }

            .mobile-tabs {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 6px;
                background: #e9edf7;
                padding: 5px;
                border-radius: 12px;
                margin: 20px auto 0;
                width: calc(100% - 32px);
                max-width: 400px;
            }

            .mobile-tab-btn {
                padding: 9px 12px;
                border: none;
                border-radius: 9px;
                background: transparent;
                color: var(--muted);
                font-family: 'Inter', sans-serif;
                font-size: 13.5px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s;
            }

            .mobile-tab-btn.is-active {
                background: white;
                color: var(--navy);
                box-shadow: 0 2px 8px rgba(15, 31, 75, 0.08);
            }

            .form-pane {
                width: 100%;
                min-height: auto;
                padding: 24px 20px 36px;
                background: transparent;
                transition: opacity 0.25s ease, transform 0.25s ease;
            }

            .auth-box {
                background: white;
                padding: 28px 24px;
                border-radius: 20px;
                box-shadow: 0 12px 30px rgba(15, 31, 75, 0.08);
                max-width: 400px;
            }

            .auth-stage:not(.is-register) .form-pane--register {
                display: none;
            }

            .auth-stage.is-register .form-pane--login {
                display: none;
            }
        }
    </style>
</head>
<body>
    @php
        $mode = ($initialMode ?? 'login') === 'register' ? 'register' : 'login';
    @endphp

    <div id="authStage" class="auth-stage {{ $mode === 'register' ? 'is-register' : '' }}">
        <!-- Mobile Compact Header -->
        <div class="mobile-topbar">
            <div class="left-brand">
                <div class="brand-mark" style="width:34px;height:34px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#0f1f4b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>
                <span class="brand-name" style="font-size:20px;">E-<span>Sert</span></span>
            </div>
            <span style="font-size:12px;color:rgba(255,255,255,.7);">Platform Sertifikat</span>
        </div>

        <div class="mobile-tabs" role="tablist" aria-label="Pilih mode autentikasi">
            <button type="button" class="mobile-tab-btn {{ $mode === 'login' ? 'is-active' : '' }}" data-switch-mode="login">Masuk</button>
            <button type="button" class="mobile-tab-btn {{ $mode === 'register' ? 'is-active' : '' }}" data-switch-mode="register">Daftar</button>
        </div>

        <!-- ── LEFT PANE: REGISTER FORM (terlihat saat mode === 'register') ── -->
        <section class="form-pane form-pane--register" id="registerPane" aria-hidden="{{ $mode === 'register' ? 'false' : 'true' }}">
            <div class="auth-box">
                <div class="auth-header">
                    <h1>Daftar Akun</h1>
                    <p>Isi data Anda, lalu verifikasi kode OTP melalui WhatsApp</p>
                </div>

                @if($mode === 'register' && $errors->any())
                    <div class="alert alert-error">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <div>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.attempt') }}" data-loading-text="Mengirim OTP...">
                    @csrf
                    <div class="form-group">
                        <label for="reg_name">Nama Lengkap</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input
                                id="reg_name"
                                type="text"
                                name="name"
                                value="{{ $mode === 'register' ? old('name') : '' }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                minlength="2"
                                maxlength="100"
                            >
                        </div>
                        <div class="field-hint">2–100 karakter</div>
                        @if($mode === 'register')
                            @error('name')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="reg_email">Email</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <input
                                id="reg_email"
                                type="email"
                                name="email"
                                value="{{ $mode === 'register' ? old('email') : '' }}"
                                placeholder="nama@email.com"
                                required
                            >
                        </div>
                        @if($mode === 'register')
                            @error('email')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="reg_whatsapp">Nomor WhatsApp (untuk OTP)</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <input
                                id="reg_whatsapp"
                                type="tel"
                                name="whatsapp"
                                value="{{ $mode === 'register' ? old('whatsapp') : '' }}"
                                placeholder="081234567890"
                                required
                            >
                        </div>
                        <div class="field-hint">Kode OTP 6 digit akan dikirim ke WhatsApp ini</div>
                        @if($mode === 'register')
                            @error('whatsapp')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="reg_password">Password</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input
                                id="reg_password"
                                class="has-toggle"
                                type="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                required
                                minlength="8"
                            >
                            <button type="button" class="toggle-pw" data-toggle-password="reg_password" aria-label="Tampilkan password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <div class="field-hint">Minimal 8 karakter</div>
                        @if($mode === 'register')
                            @error('password')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    <button type="submit" class="btn-primary" style="margin-top: 6px;">Kirim Kode OTP ke WhatsApp</button>
                </form>

                <div class="auth-switch">
                    Sudah punya akun? <a href="{{ route('login') }}" data-switch-mode="login">Masuk di sini</a>
                </div>
            </div>
        </section>

        <!-- ── RIGHT PANE: LOGIN FORM (terlihat saat mode === 'login') ── -->
        <section class="form-pane form-pane--login" id="loginPane" aria-hidden="{{ $mode === 'login' ? 'false' : 'true' }}">
            <div class="auth-box">
                <div class="auth-header">
                    <h1>Selamat datang</h1>
                    <p>Masuk untuk mengakses platform E-Sert</p>
                </div>

                @if(session('status'))
                    <div class="alert alert-success">
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                @if($mode === 'login' && $errors->any())
                    <div class="alert alert-error">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <div>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" data-loading-text="Sedang masuk...">
                    @csrf
                    <div class="form-group">
                        <label for="login_email">Email</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <input
                                id="login_email"
                                type="email"
                                name="email"
                                value="{{ $mode === 'login' ? old('email') : '' }}"
                                placeholder="nama@email.com"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="login_password">Password</label>
                        <div class="input-wrap">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input
                                id="login_password"
                                class="has-toggle"
                                type="password"
                                name="password"
                                placeholder="Masukkan password"
                                required
                            >
                            <button type="button" class="toggle-pw" data-toggle-password="login_password" aria-label="Tampilkan password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="remember-row">
                        <label>
                            <input type="checkbox" name="remember" value="1">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="btn-primary">Masuk</button>
                </form>

                <div class="divider">
                    <hr><span>Lanjutkan dengan</span><hr>
                </div>

                <a href="{{ route('auth.google') }}" class="btn-google">
                    <svg class="google-logo" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    Masuk dengan Google
                </a>

                @if(! ($googleConfigured ?? false))
                    <div class="alert alert-info" style="margin-top: 12px; margin-bottom: 0;">
                        <div>
                            <strong>Info Developer:</strong> Login Google memerlukan konfigurasi
                            <code>GOOGLE_CLIENT_ID</code> dan <code>GOOGLE_CLIENT_SECRET</code> pada file <code>.env</code>.
                        </div>
                    </div>
                @endif

                <div class="auth-switch">
                    Belum punya akun? <a href="{{ route('register') }}" data-switch-mode="register">Daftar sekarang</a>
                </div>

                <div class="terms">
                    Dengan masuk, Anda menyetujui
                    <a href="#">Syarat &amp; Ketentuan</a> serta
                    <a href="#">Kebijakan Privasi</a> E-Sert.
                </div>
            </div>
        </section>

        <!-- ── SLIDING SHOWCASE OVERLAY (Menutupi panel yang tidak aktif) ── -->
        <aside class="showcase-overlay" aria-hidden="true">
            <div class="brand-row">
                <div class="left-brand">
                    <div class="brand-mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#0f1f4b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <span class="brand-name">E-<span>Sert</span></span>
                </div>
            </div>

            <div class="showcase-center">
                <div class="showcase-copy-wrap">
                    <div class="showcase-copy showcase-copy--login">
                        <h2>Platform Sertifikat<br>Digital Modern</h2>
                        <p>Generate, kelola, dan distribusikan sertifikat secara efisien — dari satu nama hingga ribuan peserta.</p>
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-dot"></div>
                                <span>Template sertifikat yang dapat dikustomisasi</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-dot"></div>
                                <span>Generate massal dari file CSV</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-dot"></div>
                                <span>Download langsung dalam format PNG</span>
                            </div>
                        </div>
                    </div>

                    <div class="showcase-copy showcase-copy--register">
                        <h2>Buat Akun<br>Dalam Hitungan Detik</h2>
                        <p>Daftar dengan verifikasi kode OTP langsung ke nomor WhatsApp Anda, lalu mulai buat sertifikat.</p>
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-dot"></div>
                                <span>Verifikasi cepat dengan kode OTP WhatsApp</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-dot"></div>
                                <span>Kelola template sertifikat Anda sendiri</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-dot"></div>
                                <span>Riwayat generate tersimpan aman</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="left-footer">
                &copy; {{ date('Y') }} E-Sert. All rights reserved.
            </div>
        </aside>
    </div>

    <script>
        (function () {
            const stage = document.getElementById('authStage');
            const loginPane = document.getElementById('loginPane');
            const registerPane = document.getElementById('registerPane');
            const mobileButtons = document.querySelectorAll('.mobile-tab-btn');
            const loginUrl = @json(route('login'));
            const registerUrl = @json(route('register'));

            function setMode(targetMode, pushHistory = true) {
                const isRegister = targetMode === 'register';
                stage.classList.toggle('is-register', isRegister);

                loginPane.setAttribute('aria-hidden', isRegister ? 'true' : 'false');
                registerPane.setAttribute('aria-hidden', isRegister ? 'false' : 'true');

                if ('inert' in HTMLElement.prototype) {
                    loginPane.inert = isRegister;
                    registerPane.inert = !isRegister;
                }

                mobileButtons.forEach((btn) => {
                    btn.classList.toggle('is-active', btn.dataset.switchMode === targetMode);
                });

                document.title = isRegister ? 'Daftar Akun — E-Sert' : 'Masuk — E-Sert';

                if (pushHistory) {
                    const nextUrl = isRegister ? registerUrl : loginUrl;
                    if (window.location.pathname !== new URL(nextUrl).pathname) {
                        window.history.pushState({ mode: targetMode }, '', nextUrl);
                    }
                }

                const focusTarget = isRegister
                    ? document.getElementById('reg_name')
                    : document.getElementById('login_email');
                if (focusTarget) {
                    setTimeout(() => focusTarget.focus({ preventScroll: true }), 320);
                }
            }

            // Initialize inert state cleanly
            setMode(@json($mode), false);

            document.querySelectorAll('[data-switch-mode]').forEach((el) => {
                el.addEventListener('click', (event) => {
                    event.preventDefault();
                    setMode(el.dataset.switchMode, true);
                });
            });

            window.addEventListener('popstate', () => {
                const isRegPath = window.location.pathname.endsWith('/register');
                setMode(isRegPath ? 'register' : 'login', false);
            });

            // Show / Hide Password toggle
            document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.togglePassword);
                    if (!input) return;
                    const showing = input.type === 'text';
                    input.type = showing ? 'password' : 'text';
                    btn.setAttribute('aria-label', showing ? 'Tampilkan password' : 'Sembunyikan password');
                    btn.style.color = showing ? '#9ca3af' : '#0f1f4b';
                });
            });

            // Submit loading feedback
            document.querySelectorAll('form[data-loading-text]').forEach((form) => {
                form.addEventListener('submit', () => {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.textContent = form.dataset.loadingText;
                    }
                });
            });
        })();
    </script>
</body>
</html>
