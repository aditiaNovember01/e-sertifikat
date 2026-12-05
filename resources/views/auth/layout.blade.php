<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Sert')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0f1f4b;
            --navy-light: #1a3268;
            --gold: #c8a84b;
            --gold-light: #e8c96d;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f6fa;
            min-height: 100vh;
            display: flex;
        }

        /* Left panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, var(--navy) 0%, var(--navy-light) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 320px; height: 320px;
            border-radius: 50%;
            background: rgba(200,168,75,.08);
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 240px; height: 240px;
            border-radius: 50%;
            background: rgba(200,168,75,.06);
        }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative; z-index: 1;
        }

        .brand-mark {
            width: 40px; height: 40px;
            background: var(--gold);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-mark svg { width: 22px; height: 22px; }

        .brand-name {
            font-size: 24px;
            font-weight: 800;
            color: white;
            letter-spacing: -.4px;
        }
        .brand-name span { color: var(--gold); }

        .left-content {
            position: relative; z-index: 1;
        }

        .left-content h2 {
            font-size: 32px;
            font-weight: 800;
            color: white;
            line-height: 1.25;
            margin-bottom: 16px;
        }

        .left-content p {
            font-size: 15px;
            color: rgba(255,255,255,.6);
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
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--gold);
            flex-shrink: 0;
        }

        .feature-item span {
            font-size: 14px;
            color: rgba(255,255,255,.75);
        }

        .left-footer {
            font-size: 12px;
            color: rgba(255,255,255,.3);
            position: relative; z-index: 1;
        }

        /* Right panel */
        .right-panel {
            width: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 52px;
            background: white;
        }

        .auth-box { width: 100%; max-width: 360px; }

        .auth-header { margin-bottom: 24px; }
        .auth-header h1 {
            font-size: 26px;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 8px;
            letter-spacing: -.3px;
        }
        .auth-header p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.5;
        }

        /* Alerts */
        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 500;
            display: flex; align-items: flex-start; gap: 10px;
            line-height: 1.5;
        }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
        .alert-info { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
        .alert svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px; }

        /* Form */
        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1a1f36;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e4e7f0;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #1a1f36;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-group input:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(15,31,75,.08);
        }
        .form-group input.otp-input {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 8px;
            font-family: monospace;
            padding: 13px 14px;
        }
        .field-hint { font-size: 12px; color: #6b7280; margin-top: 4px; }
        .field-error { font-size: 12px; color: #b91c1c; margin-top: 4px; }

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
            padding: 13px 20px;
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: background .2s, transform .1s;
        }
        .btn-primary:hover { background: var(--navy-light); }
        .btn-primary:active { transform: translateY(1px); }

        .btn-secondary {
            width: 100%;
            padding: 11px 18px;
            background: #f8fafc;
            color: var(--navy);
            border: 1.5px solid #e4e7f0;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-secondary:hover { background: #f1f5f9; border-color: #cbd5e1; }

        /* Google Button */
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 13px 20px;
            background: white;
            border: 1.5px solid #e4e7f0;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #1a1f36;
            text-decoration: none;
            transition: all .2s;
            font-family: 'Inter', sans-serif;
        }
        .btn-google:hover {
            border-color: #4285f4;
            background: #f8f9ff;
            box-shadow: 0 4px 16px rgba(66,133,244,.12);
        }
        .google-logo { width: 20px; height: 20px; flex-shrink: 0; }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 20px 0;
        }
        .divider hr { flex: 1; border: none; border-top: 1px solid #e4e7f0; }
        .divider span { font-size: 12px; color: #9ca3af; white-space: nowrap; }

        .auth-switch {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }
        .auth-switch a {
            color: var(--navy);
            font-weight: 700;
            text-decoration: none;
        }
        .auth-switch a:hover { color: var(--gold); text-decoration: underline; }

        .terms {
            margin-top: 18px;
            font-size: 12px;
            color: #9ca3af;
            text-align: center;
            line-height: 1.6;
        }
        .terms a { color: var(--navy); font-weight: 500; text-decoration: none; }
        .terms a:hover { color: var(--gold); }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 36px 24px; }
        }
    </style>
</head>
<body>
    <!-- Left decorative panel -->
    <div class="left-panel">
        <div class="left-brand">
            <div class="brand-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="#0f1f4b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            </div>
            <span class="brand-name">E-<span>Sert</span></span>
        </div>

        <div class="left-content">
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

        <div class="left-footer">
            &copy; {{ date('Y') }} E-Sert. All rights reserved.
        </div>
    </div>

    <!-- Right auth panel -->
    <div class="right-panel">
        <div class="auth-box">
            @yield('content')
        </div>
    </div>
</body>
</html>
