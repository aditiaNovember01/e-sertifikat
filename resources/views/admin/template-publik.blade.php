@extends('layouts.app')
@section('title', 'Template Publik')
@section('page-title', 'Template Publik')

@push('styles')
<style>
.template-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px; }
.tpl-card { background:var(--surface);border:1px solid var(--border);border-radius:14px;overflow:hidden;transition:box-shadow .2s,transform .2s; }
.tpl-card:hover { box-shadow:0 8px 24px rgba(15,31,75,.1);transform:translateY(-2px); }
.tpl-thumb { aspect-ratio:4/3;overflow:hidden;background:#f0f1f5;display:flex;align-items:center;justify-content:center; }
.tpl-thumb img { width:100%;height:100%;object-fit:cover; }
.tpl-info { padding:14px 16px; }
.tpl-name { font-size:14px;font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:3px; }
.tpl-meta { font-size:12px;color:var(--muted); }
.tpl-actions { display:flex;gap:8px;padding:0 16px 14px; }

.btn-sm { display:inline-flex;align-items:center;gap:5px;padding:7px 13px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.navy  { background:var(--navy);color:white; }
.btn-sm.navy:hover { background:var(--navy-light); }
.btn-sm.red   { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.btn-sm.red:hover   { background:#fee2e2; }
.btn-sm.outline { background:white;color:var(--text);border:1.5px solid var(--border); }
.btn-sm.outline:hover { border-color:var(--navy);color:var(--navy); }

.upload-zone { border:2px dashed var(--border);border-radius:14px;padding:36px 20px;text-align:center;cursor:pointer;background:#fafbff;transition:.2s;position:relative; }
.upload-zone:hover,.upload-zone.drag { border-color:var(--gold);background:#fffbf0; }
.upload-zone input { position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%; }
.form-label { font-size:12px;font-weight:700;color:var(--text);text-transform:uppercase;letter-spacing:.4px;margin-bottom:5px;display:block; }
.form-input  { width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:9px;font-size:13px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.form-input:focus { border-color:var(--gold);background:white; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Template Publik</h1>
    <p>Template yang dapat digunakan oleh semua pelanggan.</p>
</div>

@if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px;color:#15803d;">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px;color:#b91c1c;">{{ $errors->first() }}</div>
@endif

{{-- Upload form --}}
<div class="d-card" style="padding:22px;margin-bottom:24px;">
    <div style="font-size:14px;font-weight:700;margin-bottom:16px;">Upload Template Baru</div>
    <form method="POST" action="{{ route('admin.template-publik.store') }}" enctype="multipart/form-data">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:end;">
            <div>
                <label class="form-label">Nama Template</label>
                <input type="text" name="name" class="form-input" required maxlength="100" placeholder="Contoh: Sertifikat Seminar 2026">
            </div>
            <div>
                <label class="form-label">File Background (PNG/JPG, maks 10MB)</label>
                <div class="upload-zone" id="drop-zone" style="padding:14px 20px;">
                    <input type="file" name="background" id="bg-input" accept=".png,.jpg,.jpeg" required>
                    <div style="font-size:13px;font-weight:600;color:var(--text);" id="upload-label">Pilih file…</div>
                </div>
            </div>
        </div>
        <div style="margin-top:14px;">
            <button type="submit" class="btn-sm navy" style="padding:10px 24px;">Upload Template</button>
        </div>
    </form>
</div>

{{-- Template list --}}
@if($templates->isEmpty())
    <div class="d-card" style="padding:48px;text-align:center;color:var(--muted);">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 12px;display:block;color:#d1d5db;">
            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
        </svg>
        <p style="font-size:14px;">Belum ada template publik.</p>
    </div>
@else
    <div class="template-grid">
        @foreach($templates as $t)
        <div class="tpl-card">
            <div class="tpl-thumb">
                @if($t->background_path && \Storage::disk('local')->exists($t->background_path))
                    <img src="{{ route('admin.template-publik.preview', $t) }}" alt="{{ $t->name }}">
                @else
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                    </svg>
                @endif
            </div>
            <div class="tpl-info">
                <div class="tpl-name">{{ $t->name }}</div>
                <div class="tpl-meta">
                    {{ \App\Models\Template::where('cloned_from', $t->id)->count() }} pelanggan menggunakan ·
                    {{ $t->updated_at->diffForHumans() }}
                </div>
            </div>
            <div class="tpl-actions">
                <a href="{{ route('admin.template-publik.edit', $t) }}" class="btn-sm outline">Edit Posisi</a>
                <form method="POST" action="{{ route('admin.template-publik.destroy', $t) }}"
                      onsubmit="return confirm('Hapus template {{ $t->name }}?');" style="margin-left:auto;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-sm red">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection

@push('scripts')
<script>
document.getElementById('bg-input').addEventListener('change', function() {
    if (this.files.length) document.getElementById('upload-label').textContent = this.files[0].name;
});
const drop = document.getElementById('drop-zone');
drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('drag'); });
drop.addEventListener('dragleave', () => drop.classList.remove('drag'));
drop.addEventListener('drop', e => { e.preventDefault(); drop.classList.remove('drag'); if(e.dataTransfer.files.length){document.getElementById('bg-input').files=e.dataTransfer.files;document.getElementById('upload-label').textContent=e.dataTransfer.files[0].name;} });
</script>
@endpush
