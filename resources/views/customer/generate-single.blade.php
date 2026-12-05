@extends('layouts.app')
@section('title', 'Generate Sertifikat')
@section('page-title', 'Generate Single')

@push('styles')
<style>
.gen-layout { display: grid; grid-template-columns: 380px 1fr; gap: 24px; align-items: start; }
@media(max-width:900px){ .gen-layout { grid-template-columns: 1fr; } }

.gen-form { display: flex; flex-direction: column; gap: 16px; }

.form-label { font-size: 12px; font-weight: 700; color: var(--text); text-transform: uppercase; letter-spacing:.4px; margin-bottom:6px; display:block; }
.form-input, .form-select {
    width:100%; padding:11px 14px;
    border: 1.5px solid var(--border); border-radius:10px;
    font-size:14px; font-family:inherit; color:var(--text);
    background:#fafbff; outline:none; transition:.2s;
}
.form-input:focus, .form-select:focus { border-color:var(--gold); background:white; }
.form-input.error { border-color:#ef4444; }

.preview-box {
    background: #f0f1f5;
    border-radius: 16px;
    overflow: hidden;
    aspect-ratio: 4/3;
    display: flex; align-items: center; justify-content: center;
    position: relative;
    border: 1px solid var(--border);
}
.preview-box img { width:100%; height:100%; object-fit:contain; display:block; }
.preview-placeholder { text-align:center; color:var(--muted); }
.preview-placeholder svg { width:48px; height:48px; color:#d1d5db; margin:0 auto 12px; display:block; }
.preview-loading {
    position:absolute; inset:0; background:rgba(255,255,255,.8);
    display:flex; align-items:center; justify-content:center;
    border-radius:16px; opacity:0; pointer-events:none; transition:opacity .2s;
}
.preview-loading.show { opacity:1; pointer-events:all; }
.spinner { width:32px; height:32px; border:3px solid var(--border); border-top-color:var(--gold); border-radius:50%; animation:spin .7s linear infinite; }
@keyframes spin { to{transform:rotate(360deg)} }

.btn-download {
    display:flex; align-items:center; justify-content:center; gap:8px;
    width:100%; padding:13px; background:var(--navy); color:white;
    border-radius:12px; font-size:14px; font-weight:700;
    text-decoration:none; transition:.15s;
    border:none; cursor:pointer; font-family:inherit;
}
.btn-download:hover { background:var(--navy-light); }
.btn-download:disabled { opacity:.4; cursor:not-allowed; }

.quota-info { font-size:12px; color:var(--muted); text-align:center; }
.quota-info strong { color:var(--text); }

.alert-err { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:12px 16px; border-radius:10px; font-size:13px; margin-bottom:16px; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Generate Sertifikat</h1>
    <p>Ketik nama peserta, preview langsung, lalu download.</p>
</div>

@if($errors->any())
    <div class="alert-err">{{ $errors->first() }}</div>
@endif

@if(!$sub || !$sub->isActive())
    <div style="background:#fffbeb;border:1px solid #fcd34d;border-radius:12px;padding:16px 20px;margin-bottom:20px;font-size:14px;color:#92400e;">
        Langganan Anda tidak aktif. <a href="{{ route('customer.langganan') }}" style="font-weight:700;color:var(--navy);">Aktifkan sekarang &rarr;</a>
    </div>
@endif

<div class="gen-layout">
    {{-- Form --}}
    <div>
        <div class="d-card" style="padding:24px;">
            <div class="gen-form">

                <div>
                    <label class="form-label">Template Sertifikat</label>
                    <select class="form-select" id="template-select">
                        @foreach($templates as $t)
                            <option value="{{ $t->id }}" {{ $selected?->id == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}{{ $t->is_public ? ' (Publik)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @if($templates->isEmpty())
                        <p style="font-size:12px;color:var(--muted);margin-top:6px;">
                            Belum ada template. <a href="{{ route('customer.templates') }}" style="color:var(--navy);font-weight:600;">Buat template &rarr;</a>
                        </p>
                    @endif
                </div>

                <div>
                    <label class="form-label" for="nama-input">Nama Peserta</label>
                    <input type="text" id="nama-input" class="form-input" placeholder="Ketik nama peserta..." maxlength="100" autocomplete="off" autofocus>
                    <div style="font-size:11px;color:var(--muted);margin-top:5px;">Preview akan muncul otomatis.</div>
                </div>

                <div style="border-top:1px solid var(--border);padding-top:16px;">
                    @if($sub && $sub->isActive())
                        <div class="quota-info" style="margin-bottom:12px;">
                            Sisa kuota: <strong>{{ number_format($sub->quotaRemaining()) }}</strong> sertifikat
                        </div>
                    @endif

                    {{-- Download via hidden form --}}
                    <form id="download-form" method="GET" action="{{ route('customer.sertifikat.download') }}">
                        <input type="hidden" name="nama" id="form-nama">
                        <input type="hidden" name="template_id" id="form-template">
                        <button type="submit" class="btn-download" id="btn-download" disabled>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            Download PNG
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Preview --}}
    <div>
        <div class="d-card" style="overflow:hidden;">
            <div class="d-card-header">
                <span class="d-card-title">Preview Sertifikat</span>
                <span style="font-size:12px;color:var(--muted);" id="preview-name-label">—</span>
            </div>
            <div style="padding:20px;">
                <div class="preview-box" id="preview-box">
                    <div class="preview-placeholder" id="preview-placeholder">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                        </svg>
                        <p style="font-size:14px;">Ketik nama untuk melihat preview</p>
                    </div>
                    <img id="preview-img" src="" alt="Preview" style="display:none;">
                    <div class="preview-loading" id="preview-loading">
                        <div class="spinner"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const namaInput      = document.getElementById('nama-input');
const templateSelect = document.getElementById('template-select');
const previewImg     = document.getElementById('preview-img');
const previewHolder  = document.getElementById('preview-placeholder');
const previewLoading = document.getElementById('preview-loading');
const previewLabel   = document.getElementById('preview-name-label');
const btnDownload    = document.getElementById('btn-download');
const formNama       = document.getElementById('form-nama');
const formTemplate   = document.getElementById('form-template');

const previewBase = "{{ route('customer.sertifikat.preview') }}";
let debounce = null;

function updatePreview(nama, templateId) {
    if (!nama.trim()) {
        previewImg.style.display = 'none';
        previewHolder.style.display = '';
        previewLabel.textContent = '—';
        btnDownload.disabled = true;
        return;
    }

    previewLoading.classList.add('show');
    previewHolder.style.display = 'none';

    const img = new Image();
    img.onload = () => {
        previewImg.src = img.src;
        previewImg.style.display = 'block';
        previewLoading.classList.remove('show');
        previewLabel.textContent = nama;
        btnDownload.disabled = false;
        formNama.value = nama;
        formTemplate.value = templateId;
    };
    img.onerror = () => { previewLoading.classList.remove('show'); };
    img.src = previewBase + '?nama=' + encodeURIComponent(nama) + '&template_id=' + templateId;
}

namaInput.addEventListener('input', function() {
    clearTimeout(debounce);
    debounce = setTimeout(() => updatePreview(this.value, templateSelect.value), 400);
});

templateSelect.addEventListener('change', function() {
    if (namaInput.value) updatePreview(namaInput.value, this.value);
});
</script>
@endpush
