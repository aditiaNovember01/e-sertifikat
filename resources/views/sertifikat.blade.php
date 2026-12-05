<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Sertifikat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0d1b3e 0%, #1a3a6e 50%, #0d1b3e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            color: #0d1b3e;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .header p {
            color: #666;
            font-size: 15px;
        }

        .input-section {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
            align-items: stretch;
        }

        .input-wrapper {
            flex: 1;
            position: relative;
        }

        .input-wrapper label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #0d1b3e;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e6f0;
            border-radius: 12px;
            font-size: 18px;
            color: #0d1b3e;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #f8faff;
        }

        .input-wrapper input:focus {
            border-color: #c9a227;
            box-shadow: 0 0 0 3px rgba(201,162,39,0.15);
            background: white;
        }

        .input-wrapper input::placeholder {
            color: #aab;
        }

        .btn-download {
            align-self: flex-end;
            padding: 14px 28px;
            background: linear-gradient(135deg, #c9a227, #f0c94d);
            color: #0d1b3e;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(201,162,39,0.4);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(201,162,39,0.5);
        }

        .btn-download:active {
            transform: translateY(0);
        }

        .btn-download.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        .btn-download svg {
            width: 18px;
            height: 18px;
        }

        .preview-section {
            position: relative;
        }

        .preview-label {
            font-size: 13px;
            font-weight: 600;
            color: #0d1b3e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .preview-container {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            background: #f0f0f0;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .preview-container img#preview-img {
            width: 100%;
            height: auto;
            display: block;
            transition: opacity 0.2s;
        }

        .loading-overlay {
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }

        .loading-overlay.show {
            opacity: 1;
        }

        .spinner {
            width: 36px;
            height: 36px;
            border: 3px solid #e0e6f0;
            border-top-color: #c9a227;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .placeholder-text {
            text-align: center;
            color: #aaa;
            padding: 60px 20px;
            font-size: 16px;
        }

        .placeholder-text svg {
            width: 48px;
            height: 48px;
            color: #ddd;
            margin-bottom: 12px;
        }

        .hint {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #999;
        }

        @media (max-width: 600px) {
            .container {
                padding: 24px 20px;
            }
            .input-section {
                flex-direction: column;
            }
            .btn-download {
                width: 100%;
                justify-content: center;
            }
            .header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div style="display:flex;gap:10px;margin-bottom:22px;">
            <a href="{{ url('/') }}"
               style="padding:8px 18px;border-radius:9px;font-size:13px;font-weight:700;background:#0d1b3e;color:#fff;text-decoration:none;">
                🎓 Single
            </a>
            <a href="{{ route('sertifikat.bulk.index') }}"
               style="padding:8px 18px;border-radius:9px;font-size:13px;font-weight:700;background:#f0f4ff;color:#0d1b3e;text-decoration:none;">
                📋 Bulk CSV
            </a>
        </div>

        <div class="header">
            <h1>🎓 Generator Sertifikat</h1>
            <p>Ketik nama peserta, sertifikat langsung terisi otomatis</p>
        </div>

        <div class="input-section">
            <div class="input-wrapper">
                <label for="nama-input">Nama Peserta</label>
                <input
                    type="text"
                    id="nama-input"
                    placeholder="Ketik nama di sini..."
                    autocomplete="off"
                    autofocus
                >
            </div>
            <a id="btn-download" href="#" class="btn-download disabled" download>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Download PNG
            </a>
        </div>

        <div class="preview-section">
            <div class="preview-label">Preview Sertifikat</div>
            <div class="preview-container" id="preview-container">
                <div id="placeholder" class="placeholder-text">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                        <path d="M3 9h18M9 21V9"/>
                    </svg>
                    <div>Ketik nama peserta untuk melihat preview sertifikat</div>
                </div>
                <img id="preview-img" src="" alt="Preview Sertifikat" style="display:none;">
                <div class="loading-overlay" id="loading">
                    <div class="spinner"></div>
                </div>
            </div>
        </div>

        <div class="hint">Preview otomatis saat Anda mengetik &nbsp;·&nbsp; Klik <strong>Download PNG</strong> untuk menyimpan</div>
    </div>

    <script>
        const input      = document.getElementById('nama-input');
        const previewImg = document.getElementById('preview-img');
        const placeholder = document.getElementById('placeholder');
        const loading    = document.getElementById('loading');
        const btnDownload = document.getElementById('btn-download');

        const previewBase  = "{{ route('customer.sertifikat.preview') }}";
        const downloadBase = "{{ route('customer.sertifikat.download') }}";

        let debounceTimer = null;
        let currentNama   = '';

        function updatePreview(nama) {
            if (!nama.trim()) {
                previewImg.style.display = 'none';
                placeholder.style.display = '';
                btnDownload.classList.add('disabled');
                btnDownload.href = '#';
                return;
            }

            loading.classList.add('show');
            placeholder.style.display = 'none';

            const url = previewBase + '?nama=' + encodeURIComponent(nama);

            const img = new Image();
            img.onload = function () {
                previewImg.src = img.src;
                previewImg.style.display = 'block';
                loading.classList.remove('show');

                // Update download button
                btnDownload.href = downloadBase + '?nama=' + encodeURIComponent(nama);
                btnDownload.setAttribute('download', 'Sertifikat-' + nama.replace(/\s+/g, '-') + '.png');
                btnDownload.classList.remove('disabled');
            };
            img.onerror = function () {
                loading.classList.remove('show');
            };
            img.src = url;
        }

        input.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const nama = this.value;
            debounceTimer = setTimeout(() => {
                updatePreview(nama);
            }, 400); // debounce 400ms
        });

        // Trigger jika ada nilai awal
        if (input.value) updatePreview(input.value);
    </script>
</body>
</html>
