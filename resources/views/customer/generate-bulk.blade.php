@extends('layouts.app')
@section('title', 'Bulk Generate')
@section('page-title', 'Bulk dari CSV')

@push('styles')
<style>
.upload-zone {
    border: 2px dashed var(--border); border-radius: 14px;
    padding: 36px 20px; text-align: center; cursor: pointer;
    background: #fafbff; transition: .2s; position: relative;
}
.upload-zone:hover, .upload-zone.drag { border-color: var(--gold); background: #fffbf0; }
.upload-zone input[type=file] { position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%; }
.upload-zone svg { width:36px;height:36px;color:#9ca3af;margin:0 auto 10px;display:block; }
.upload-zone .label { font-size:14px;font-weight:600;color:var(--text);margin-bottom:4px; }
.upload-zone .hint  { font-size:12px;color:var(--muted); }
.upload-zone .chosen { font-size:13px;color:var(--gold);font-weight:600;margin-top:8px; }

.form-label { font-size:12px;font-weight:700;color:var(--text);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;display:block; }
.form-input, .form-select { width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.form-input:focus, .form-select:focus { border-color:var(--gold); background:white; }

.hint-box { background:#f0f4ff;border:1px solid #c5d2e8;border-radius:10px;padding:14px 18px;font-size:13px;color:#445;line-height:1.7; }
.hint-box code { background:#e0e8ff;padding:1px 6px;border-radius:4px;font-size:12px;font-family:monospace; }

.jobs-table { width:100%;border-collapse:collapse; }
.jobs-table th { text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:12px 20px;border-bottom:1px solid var(--border);white-space:nowrap; }
.jobs-table td { padding:14px 20px;font-size:13px;border-bottom:1px solid #f3f4f6;vertical-align:middle; }
.jobs-table tr:last-child td { border-bottom:none; }
.jobs-table tr:hover td { background:#fafbff; }

.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.done    { background:#dcfce7;color:#15803d; }
.badge.partial { background:#fef9c3;color:#854d0e; }
.badge.failed  { background:#fee2e2;color:#991b1b; }
.badge.processing,.badge.pending { background:#e0f2fe;color:#0369a1; }
.badge.bulk   { background:rgba(200,168,75,.12);color:#92700e; }

.btn-primary { display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:var(--navy);color:white;border:none;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;transition:.15s; }
.btn-primary:hover { background:var(--navy-light); }

.progress-wrap { display:none;background:#f0f4ff;border:1px solid #c5d2e8;border-radius:12px;padding:14px 18px;margin-top:16px;font-size:13px;color:var(--navy);font-weight:600;text-align:center; }
.progress-bar { height:6px;background:#dde5f5;border-radius:10px;margin-top:10px;overflow:hidden; }
.progress-fill { height:100%;background:linear-gradient(90deg,var(--gold),var(--gold-light));border-radius:10px;width:0%;transition:width .3s; animation: pulse-bar 1.5s ease-in-out infinite; }
@keyframes pulse-bar { 0%,100%{opacity:1}50%{opacity:.6} }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Bulk Generate dari CSV</h1>
    <p>Upload file CSV berisi nama peserta, generate semua sekaligus, download ZIP.</p>
</div>

@if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:14px;color:#15803d;">
        {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:14px;color:#b91c1c;">
        {{ $errors->first() }}
    </div>
@endif

@if(!$sub || !$sub->isActive())
    <div style="background:#fffbeb;border:1px solid #fcd34d;border-radius:12px;padding:16px 20px;margin-bottom:20px;font-size:14px;color:#92400e;">
        Langganan tidak aktif. <a href="{{ route('customer.langganan') }}" style="font-weight:700;color:var(--navy);">Aktifkan sekarang &rarr;</a>
    </div>
@endif

<div style="display:grid;grid-template-columns:420px 1fr;gap:24px;align-items:start;">

    {{-- Form --}}
    <div class="d-card" style="padding:24px;">
        <div style="font-size:15px;font-weight:700;color:var(--text);margin-bottom:20px;">Upload CSV</div>

        <form method="POST" action="{{ route('customer.bulk.generate') }}" enctype="multipart/form-data" id="bulk-form">
            @csrf

            <div style="margin-bottom:16px;">
                <label class="form-label">File CSV</label>
                <div class="upload-zone" id="drop-zone">
                    <input type="file" name="csv_file" id="csv-file" accept=".csv,.txt" required>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                    </svg>
                    <div class="label">Klik atau drag & drop file CSV</div>
                    <div class="hint">Format .csv atau .txt · Maks 500 nama · 2MB</div>
                    <div class="chosen" id="chosen-name" style="display:none;"></div>
                </div>
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Template Sertifikat</label>
                <select name="template_id" class="form-select" required>
                    @foreach($templates as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}{{ $t->is_public ? ' (Publik)' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:20px;">
                <label class="form-label">
                    Nama Kolom <span style="font-weight:400;color:var(--muted);">(opsional)</span>
                </label>
                <input type="text" name="kolom_nama" class="form-input" placeholder="Contoh: nama_peserta — kosong = kolom pertama">
            </div>

            @if($sub && $sub->isActive())
                <div style="font-size:12px;color:var(--muted);margin-bottom:14px;text-align:center;">
                    Sisa kuota: <strong style="color:var(--text);">{{ number_format($sub->quotaRemaining()) }}</strong> sertifikat bulan ini
                </div>
            @endif

            <button type="submit" class="btn-primary" id="btn-submit" style="width:100%;justify-content:center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
                </svg>
                Generate Sertifikat
            </button>

            <div class="progress-wrap" id="progress-wrap">
                Memproses sertifikat…
                <div class="progress-bar"><div class="progress-fill" id="progress-fill"></div></div>
            </div>
        </form>

        <div class="hint-box" style="margin-top:20px;">
            <strong>Format CSV:</strong><br>
            Baris 1 = header: <code>no,nama_peserta,email</code><br>
            Baris 2+: <code>1,Budi Santoso,budi@mail.com</code>
        </div>
    </div>

    {{-- Riwayat bulk --}}
    <div class="d-card">
        <div class="d-card-header" style="padding:18px 20px;border-bottom:1px solid var(--border);">
            <span style="font-size:14px;font-weight:700;">Riwayat Bulk Generate</span>
            <a href="{{ route('customer.riwayat') }}" style="font-size:12px;font-weight:600;color:var(--navy);">Lihat semua &rarr;</a>
        </div>

        @if($jobs->isEmpty())
            <div style="text-align:center;padding:40px;color:var(--muted);">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 12px;display:block;color:#d1d5db;" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><path d="M8 12h8M12 8v8"/>
                </svg>
                <p style="font-size:14px;">Belum ada riwayat bulk generate.</p>
            </div>
        @else
            <table class="jobs-table">
                <thead>
                    <tr>
                        <th>Template</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs as $job)
                    <tr>
                        <td style="font-weight:500;">{{ $job->template_name }}</td>
                        <td style="color:var(--muted);">{{ number_format($job->success_count) }} / {{ number_format($job->total_count) }}</td>
                        <td><span class="badge {{ $job->status }}">{{ $job->status_label }}</span></td>
                        <td style="color:var(--muted);white-space:nowrap;">{{ $job->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if($job->output_zip && file_exists($job->output_zip))
                                <a href="{{ route('customer.bulk.download', $job) }}" style="font-size:12px;font-weight:600;color:var(--navy);">Download ZIP</a>
                            @else
                                <span style="font-size:12px;color:var(--muted);">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="padding:16px 20px;border-top:1px solid var(--border);">
                {{ $jobs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
// File picker
const fileInput = document.getElementById('csv-file');
const chosenEl  = document.getElementById('chosen-name');
const dropZone  = document.getElementById('drop-zone');

fileInput.addEventListener('change', function() {
    if (this.files.length) {
        chosenEl.textContent = '✓ ' + this.files[0].name;
        chosenEl.style.display = '';
    }
});
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag'));
dropZone.addEventListener('drop', e => {
    e.preventDefault(); dropZone.classList.remove('drag');
    if (e.dataTransfer.files.length) {
        fileInput.files = e.dataTransfer.files;
        fileInput.dispatchEvent(new Event('change'));
    }
});

// Progress on submit
document.getElementById('bulk-form').addEventListener('submit', function() {
    document.getElementById('progress-wrap').style.display = 'block';
    document.getElementById('btn-submit').disabled = true;
    let pct = 0;
    const fill = document.getElementById('progress-fill');
    const t = setInterval(() => { pct = Math.min(pct + Math.random() * 7, 90); fill.style.width = pct + '%'; if(pct>=90)clearInterval(t); }, 300);
});
</script>
@endpush
