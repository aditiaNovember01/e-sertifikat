<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Generate Sertifikat</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0d1b3e 0%, #1a3a6e 50%, #0d1b3e 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }

        .page-wrapper {
            max-width: 860px;
            margin: 0 auto;
        }

        /* ── NAV ── */
        .nav {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
        }
        .nav a {
            padding: 9px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .15s;
        }
        .nav a.active {
            background: #c9a227;
            color: #0d1b3e;
        }
        .nav a:not(.active) {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }
        .nav a:not(.active):hover {
            background: rgba(255,255,255,0.22);
        }

        /* ── CARD ── */
        .card {
            background: white;
            border-radius: 20px;
            padding: 36px 40px;
            margin-bottom: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
        }

        .card-title {
            font-size: 20px;
            font-weight: 700;
            color: #0d1b3e;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-sub {
            font-size: 14px;
            color: #888;
            margin-bottom: 28px;
        }

        /* ── UPLOAD ZONE ── */
        .upload-zone {
            border: 2px dashed #c5d2e8;
            border-radius: 14px;
            padding: 36px 20px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
            background: #f8faff;
            position: relative;
            margin-bottom: 20px;
        }
        .upload-zone:hover, .upload-zone.drag { border-color: #c9a227; background: #fffbf0; }
        .upload-zone input[type=file] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .upload-zone .icon { font-size: 40px; margin-bottom: 10px; }
        .upload-zone .label { font-size: 15px; color: #0d1b3e; font-weight: 600; margin-bottom: 4px; }
        .upload-zone .hint  { font-size: 13px; color: #aaa; }
        .upload-zone .chosen { font-size: 14px; color: #c9a227; font-weight: 600; margin-top: 8px; }

        /* ── FORM ROW ── */
        .form-row {
            display: flex;
            gap: 14px;
            align-items: flex-end;
        }
        .form-group {
            flex: 1;
        }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #0d1b3e;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 7px;
        }
        .form-group input[type=text] {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #e0e6f0;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: .2s;
            background: #f8faff;
        }
        .form-group input[type=text]:focus {
            border-color: #c9a227;
            background: white;
        }

        /* ── BUTTONS ── */
        .btn-primary {
            padding: 12px 28px;
            background: linear-gradient(135deg, #c9a227, #f0c94d);
            color: #0d1b3e;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .15s;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(201,162,39,.35);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(201,162,39,.45); }

        .btn-dl {
            padding: 8px 16px;
            background: #0d1b3e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: .15s;
        }
        .btn-dl:hover { background: #1a3a6e; }

        .btn-del {
            padding: 8px 14px;
            background: #fff0f0;
            color: #d93025;
            border: 1px solid #f5c6c6;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .15s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-del:hover { background: #ffe0e0; }

        /* ── ALERT ── */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .alert-error   { background: #fff3f3; color: #c62828; border: 1px solid #ffcdd2; }

        /* ── CSV HINT ── */
        .csv-hint {
            background: #f0f4ff;
            border: 1px solid #c5d2e8;
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 13px;
            color: #445;
            margin-top: 20px;
            line-height: 1.7;
        }
        .csv-hint code {
            background: #e0e8ff;
            padding: 1px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 12px;
        }

        /* ── FOLDER LIST ── */
        .folder-list { display: flex; flex-direction: column; gap: 12px; }

        .folder-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            background: #fafbff;
            transition: .15s;
        }
        .folder-item:hover { border-color: #c5d2e8; background: #f4f7ff; }

        .folder-icon { font-size: 32px; flex-shrink: 0; }

        .folder-info { flex: 1; min-width: 0; }
        .folder-name {
            font-size: 14px;
            font-weight: 700;
            color: #0d1b3e;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .folder-meta { font-size: 12px; color: #888; margin-top: 3px; }

        .folder-actions { display: flex; gap: 8px; flex-shrink: 0; }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #aaa;
        }
        .empty-state .big { font-size: 48px; margin-bottom: 12px; }
        .empty-state p { font-size: 15px; }

        /* ── PROGRESS ── */
        #progress-wrap {
            display: none;
            background: #f0f4ff;
            border: 1px solid #c5d2e8;
            border-radius: 12px;
            padding: 16px 20px;
            margin-top: 20px;
            font-size: 14px;
            color: #0d1b3e;
            font-weight: 600;
            text-align: center;
        }
        .progress-bar-bg {
            background: #dde5f5;
            border-radius: 10px;
            height: 8px;
            margin-top: 10px;
            overflow: hidden;
        }
        .progress-bar-fill {
            background: linear-gradient(90deg, #c9a227, #f0c94d);
            height: 100%;
            width: 0%;
            border-radius: 10px;
            transition: width .3s;
            animation: pulse-bar 1.5s ease-in-out infinite;
        }
        @keyframes pulse-bar {
            0%,100% { opacity: 1; }
            50%      { opacity: .7; }
        }

        @media (max-width: 600px) {
            .card { padding: 24px 20px; }
            .form-row { flex-direction: column; }
            .btn-primary { width: 100%; justify-content: center; }
            .folder-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="page-wrapper">

    <!-- NAV -->
    <div class="nav">
        <a href="{{ url('/') }}">🎓 Single</a>
        <a href="{{ route('sertifikat.bulk.index') }}" class="active">📋 Bulk CSV</a>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    @if($errors->any() || session('errors_list'))
        <div class="alert alert-error">
            @foreach($errors->all() as $e) <div>⚠️ {{ $e }}</div> @endforeach
            @foreach(session('errors_list', []) as $e) <div>⚠️ {{ $e }}</div> @endforeach
        </div>
    @endif

    <!-- UPLOAD CARD -->
    <div class="card">
        <div class="card-title">📋 Upload CSV</div>
        <div class="card-sub">Setiap upload akan membuat folder baru berisi semua sertifikat PNG</div>

        <form method="POST" action="{{ route('sertifikat.bulk.generate') }}"
              enctype="multipart/form-data" id="bulk-form">
            @csrf

            <div class="upload-zone" id="drop-zone">
                <input type="file" name="csv_file" id="csv-file" accept=".csv,.txt" required>
                <div class="icon">📄</div>
                <div class="label">Klik atau drag & drop file CSV</div>
                <div class="hint">Format: .csv atau .txt · Maks 2MB</div>
                <div class="chosen" id="chosen-name" style="display:none;"></div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="kolom_nama">
                        Nama kolom berisi nama peserta
                        <span style="font-weight:400;color:#aaa;">(opsional)</span>
                    </label>
                    <input type="text" name="kolom_nama" id="kolom_nama"
                           placeholder="Contoh: nama_peserta  —  kosongkan = kolom pertama"
                           value="{{ old('kolom_nama') }}">
                </div>
                <button type="submit" class="btn-primary" id="btn-generate">
                    ⚡ Generate Sertifikat
                </button>
            </div>

            <div class="csv-hint">
                <strong>Format CSV yang didukung:</strong><br>
                • Baris pertama = header. Contoh: <code>no,nama_peserta,email</code><br>
                • Isi kolom nama di baris berikutnya. Contoh: <code>1,Budi Santoso,budi@mail.com</code><br>
                • Jika tidak mengisi "nama kolom" di atas → otomatis pakai <strong>kolom pertama</strong>
            </div>
        </form>

        <div id="progress-wrap">
            ⚙️ Sedang memproses sertifikat, harap tunggu…
            <div class="progress-bar-bg"><div class="progress-bar-fill" id="progress-fill"></div></div>
        </div>
    </div>

    <!-- FOLDER LIST CARD -->
    <div class="card">
        <div class="card-title">📁 Hasil Generate</div>
        <div class="card-sub">Klik Download ZIP untuk mengunduh semua sertifikat dalam satu folder</div>

        @if(empty($folders))
            <div class="empty-state">
                <div class="big">📂</div>
                <p>Belum ada sertifikat yang di-generate.<br>Upload CSV di atas untuk mulai.</p>
            </div>
        @else
            <div class="folder-list">
                @foreach($folders as $folder)
                <div class="folder-item">
                    <div class="folder-icon">🗂️</div>
                    <div class="folder-info">
                        <div class="folder-name" title="{{ $folder['name'] }}">{{ $folder['name'] }}</div>
                        <div class="folder-meta">{{ $folder['count'] }} sertifikat</div>
                    </div>
                    <div class="folder-actions">
                        <a href="{{ route('sertifikat.bulk.download', $folder['name']) }}"
                           class="btn-dl">
                            ⬇️ Download ZIP
                        </a>
                        <form method="POST"
                              action="{{ route('sertifikat.bulk.delete', $folder['name']) }}"
                              onsubmit="return confirm('Hapus folder {{ $folder['name'] }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-del">🗑️ Hapus</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

<script>
    // ── File picker feedback ──
    const fileInput  = document.getElementById('csv-file');
    const chosenName = document.getElementById('chosen-name');
    const dropZone   = document.getElementById('drop-zone');

    fileInput.addEventListener('change', function () {
        if (this.files.length) {
            chosenName.textContent = '✅ ' + this.files[0].name;
            chosenName.style.display = '';
        }
    });

    // Drag & drop visual
    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag'); });
    dropZone.addEventListener('dragleave', ()  => dropZone.classList.remove('drag'));
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('drag');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });

    // ── Progress bar on submit ──
    document.getElementById('bulk-form').addEventListener('submit', function () {
        document.getElementById('progress-wrap').style.display = 'block';
        document.getElementById('btn-generate').disabled = true;
        document.getElementById('btn-generate').textContent = '⏳ Memproses…';

        // Animasikan progress bar hingga 90% (sisanya setelah server selesai)
        let pct = 0;
        const fill = document.getElementById('progress-fill');
        const timer = setInterval(() => {
            pct = Math.min(pct + Math.random() * 8, 90);
            fill.style.width = pct + '%';
            if (pct >= 90) clearInterval(timer);
        }, 300);
    });
</script>
</body>
</html>
