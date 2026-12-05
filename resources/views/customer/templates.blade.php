@extends('layouts.app')
@section('title', 'Template Saya')
@section('page-title', 'Template Saya')

@push('styles')
<style>
.template-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px; }

.template-card {
    background:var(--surface);border:1px solid var(--border);border-radius:14px;overflow:hidden;
    transition:box-shadow .2s,transform .2s;
}
.template-card:hover { box-shadow:0 8px 24px rgba(15,31,75,.1);transform:translateY(-2px); }

.template-thumb {
    aspect-ratio:4/3;overflow:hidden;background:#f0f1f5;
    display:flex;align-items:center;justify-content:center;position:relative;
}
.template-thumb img { width:100%;height:100%;object-fit:cover; }
.template-thumb-placeholder { color:#9ca3af; }
.template-thumb-placeholder svg { width:36px;height:36px; }

.public-badge {
    position:absolute;top:8px;right:8px;
    background:rgba(15,31,75,.75);color:white;
    font-size:10px;font-weight:700;padding:3px 8px;border-radius:20px;
    text-transform:uppercase;letter-spacing:.5px;
}

.template-info { padding:14px 16px; }
.template-name { font-size:14px;font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:4px; }
.template-meta { font-size:12px;color:var(--muted); }

.template-actions { display:flex;gap:8px;padding:0 16px 14px; }
.btn-sm {
    display:inline-flex;align-items:center;gap:5px;
    padding:7px 12px;border-radius:8px;font-size:12px;font-weight:600;
    cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none;
}
.btn-sm.navy { background:var(--navy);color:white; }
.btn-sm.navy:hover { background:var(--navy-light); }
.btn-sm.outline { background:white;color:var(--text);border:1.5px solid var(--border); }
.btn-sm.outline:hover { border-color:var(--navy);color:var(--navy); }
.btn-sm.red { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.btn-sm.red:hover { background:#fee2e2; }
.btn-sm.gold { background:var(--gold);color:var(--navy); }

.section-divider { font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);margin:28px 0 16px; }
</style>
@endpush

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
        <h1>Template Saya</h1>
        <p>Kelola template sertifikat Anda atau gunakan template publik.</p>
    </div>
    @if($user->activeSubscription?->isActive())
        <a href="{{ route('customer.template.create') }}"
           style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;background:var(--navy);color:white;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Buat Template
        </a>
    @endif
</div>

@if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:14px;color:#15803d;">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:14px;color:#b91c1c;">{{ $errors->first() }}</div>
@endif

{{-- Template Milik Saya --}}
<div class="section-divider">Template Saya ({{ $myTemplates->count() }})</div>

@if($myTemplates->isEmpty())
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:40px;text-align:center;color:var(--muted);">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 12px;display:block;color:#d1d5db;">
            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
        </svg>
        <p style="font-size:14px;margin-bottom:8px;">Belum ada template.</p>
        @if($user->activeSubscription?->isActive())
            <a href="{{ route('customer.template.create') }}" style="font-size:13px;font-weight:600;color:var(--navy);">Buat template pertama &rarr;</a>
        @else
            <p style="font-size:13px;">Aktifkan langganan untuk membuat template.</p>
        @endif
    </div>
@else
    <div class="template-grid">
        @foreach($myTemplates as $t)
        <div class="template-card">
            <div class="template-thumb">
                @if($t->background_path && \Storage::disk('local')->exists($t->background_path))
                    <img src="{{ route('customer.template.preview-bg', $t) }}" alt="{{ $t->name }}">
                @else
                    <div class="template-thumb-placeholder">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                        </svg>
                    </div>
                @endif
            </div>
            <div class="template-info">
                <div class="template-name">{{ $t->name }}</div>
                <div class="template-meta">Diubah {{ $t->updated_at->diffForHumans() }}</div>
            </div>
            <div class="template-actions">
                <a href="{{ route('customer.template.edit', $t) }}" class="btn-sm navy">Edit</a>
                <a href="{{ route('customer.sertifikat') }}?template_id={{ $t->id }}" class="btn-sm outline">Generate</a>
                <form method="POST" action="{{ route('customer.template.destroy', $t) }}" onsubmit="return confirm('Hapus template {{ $t->name }}?');" style="margin-left:auto;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-sm red">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@endif

{{-- Template Publik --}}
<div class="section-divider">Template Publik ({{ $publicTemplates->count() }})</div>

@if($publicTemplates->isEmpty())
    <p style="color:var(--muted);font-size:14px;">Belum ada template publik dari admin.</p>
@else
    <div class="template-grid">
        @foreach($publicTemplates as $t)
        <div class="template-card">
            <div class="template-thumb">
                @if($t->background_path && \Storage::disk('local')->exists($t->background_path))
                    <img src="{{ route('customer.template.preview-bg', $t) }}" alt="{{ $t->name }}">
                @else
                    <div class="template-thumb-placeholder">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                        </svg>
                    </div>
                @endif
                <div class="public-badge">Publik</div>
            </div>
            <div class="template-info">
                <div class="template-name">{{ $t->name }}</div>
                <div class="template-meta">Disediakan oleh Admin</div>
            </div>
            <div class="template-actions">
                <a href="{{ route('customer.sertifikat') }}?template_id={{ $t->id }}" class="btn-sm outline">Generate</a>
                @if($user->activeSubscription?->isActive())
                    <form method="POST" action="{{ route('customer.template.clone', $t) }}">
                        @csrf
                        <button type="submit" class="btn-sm gold">Salin & Edit</button>
                    </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
