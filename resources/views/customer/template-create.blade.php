@extends('layouts.app')
@section('title', 'Buat Template')
@section('page-title', 'Buat Template Baru')

@push('styles')
<style>
.form-label { font-size:12px;font-weight:700;color:var(--text);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;display:block; }
.form-input { width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:14px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.form-input:focus { border-color:var(--gold);background:white; }
.upload-zone { border:2px dashed var(--border);border-radius:14px;padding:48px 20px;text-align:center;cursor:pointer;background:#fafbff;transition:.2s;position:relative; }
.upload-zone:hover,.upload-zone.drag { border-color:var(--gold);background:#fffbf0; }
.upload-zone input { position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%; }
.upload-zone svg { width:40px;height:40px;color:#9ca3af;margin:0 auto 12px;display:block; }
.btn-primary { display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:13px;background:var(--navy);color:white;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;transition:.15s; }
.btn-primary:hover { background:var(--navy-light); }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Buat Template Baru</h1>
    <p>Upload background sertifikat PNG/JPG, kemudian atur posisi teks di editor.</p>
</div>

<div style="max-width:500px;">
<div class="d-card" style="padding:28px;">
    @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#b91c1c;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('customer.template.store') }}" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom:20px;">
            <label class="form-label" for="name">Nama Template</label>
            <input type="text" name="name" id="name" class="form-input" placeholder="Contoh: Workshop Content Creator Nov 2026" maxlength="100" required value="{{ old('name') }}">
        </div>

        <div style="margin-bottom:24px;">
            <label class="form-label">Background Sertifikat</label>
            <div class="upload-zone" id="drop-zone">
                <input type="file" name="background" id="bg-input" accept=".png,.jpg,.jpeg" required>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:4px;" id="upload-label">Klik atau drag & drop gambar</div>
                <div style="font-size:12px;color:var(--muted);">PNG atau JPG · Maks 5MB</div>
            </div>
            <div id="preview-wrap" style="display:none;margin-top:12px;border-radius:10px;overflow:hidden;border:1px solid var(--border);">
                <img id="bg-preview" style="width:100%;display:block;" alt="Preview">
            </div>
        </div>

        <button type="submit" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Buat & Lanjut ke Editor
        </button>
    </form>
</div>
</div>
@endsection

@push('scripts')
<script>
const input = document.getElementById('bg-input');
const drop  = document.getElementById('drop-zone');

input.addEventListener('change', function() {
    if (!this.files.length) return;
    const file = this.files[0];
    document.getElementById('upload-label').textContent = file.name;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('bg-preview').src = e.target.result;
        document.getElementById('preview-wrap').style.display = '';
    };
    reader.readAsDataURL(file);
});
drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('drag'); });
drop.addEventListener('dragleave', () => drop.classList.remove('drag'));
drop.addEventListener('drop', e => { e.preventDefault(); drop.classList.remove('drag'); if(e.dataTransfer.files.length){input.files=e.dataTransfer.files;input.dispatchEvent(new Event('change'));} });
</script>
@endpush
