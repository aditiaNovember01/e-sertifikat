@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@push('styles')
<style>
.stat-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px; }
@media(max-width:1100px){ .stat-grid { grid-template-columns:repeat(2,1fr); } }

.stat-card { background:var(--surface);border-radius:16px;border:1px solid var(--border);padding:20px 22px;display:flex;align-items:center;gap:16px;transition:box-shadow .2s,transform .2s; }
.stat-card:hover { box-shadow:0 8px 28px rgba(15,31,75,.08);transform:translateY(-2px); }
.stat-icon { width:46px;height:46px;border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
.stat-icon svg { width:20px;height:20px; }
.stat-icon.c1 { background:rgba(15,31,75,.07);color:var(--navy); }
.stat-icon.c2 { background:rgba(16,185,129,.10);color:#059669; }
.stat-icon.c3 { background:rgba(200,168,75,.12);color:#92700e; }
.stat-icon.c4 { background:rgba(139,92,246,.10);color:#7c3aed; }
.stat-icon.c5 { background:rgba(239,68,68,.10);color:#dc2626; }
.stat-body { flex:1; }
.stat-value { font-size:26px;font-weight:800;color:var(--text);line-height:1; }
.stat-label { font-size:12px;color:var(--muted);margin-top:5px;font-weight:500; }

.action-grid { display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px; }
.action-card { background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:20px;display:flex;flex-direction:column;gap:12px;transition:all .2s;text-decoration:none; }
.action-card:hover { border-color:var(--gold);box-shadow:0 6px 20px rgba(200,168,75,.12);transform:translateY(-2px); }
.action-icon { width:40px;height:40px;border-radius:10px;background:rgba(15,31,75,.06);display:flex;align-items:center;justify-content:center;color:var(--navy); }
.action-icon svg { width:18px;height:18px; }
.action-title { font-size:13px;font-weight:600;color:var(--text); }
.action-sub   { font-size:12px;color:var(--muted);margin-top:2px; }

.users-table { width:100%;border-collapse:collapse; }
.users-table th { text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:12px 20px;border-bottom:1px solid var(--border);white-space:nowrap; }
.users-table td { padding:13px 20px;font-size:13px;border-bottom:1px solid #f3f4f6;vertical-align:middle; }
.users-table tr:last-child td { border-bottom:none; }
.users-table tr:hover td { background:#fafbff; }

.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.aktif   { background:#dcfce7;color:#15803d; }
.badge.nonaktif{ background:#fee2e2;color:#991b1b; }
.badge.sub-on  { background:rgba(200,168,75,.15);color:#92700e; }
.badge.sub-off { background:#f3f4f6;color:#6b7280; }

.avatar-sm { width:32px;height:32px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--navy);overflow:hidden;flex-shrink:0; }
.avatar-sm img { width:100%;height:100%;object-fit:cover; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Admin Dashboard</h1>
    <p>Selamat datang. Pantau platform E-Sert dari sini.</p>
</div>

{{-- Stats --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon c1">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($totalPelanggan) }}</div>
            <div class="stat-label">Total Pelanggan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon c2">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 11 12 14 22 4"/>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($subscriptionAktif) }}</div>
            <div class="stat-label">Langganan Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon c3">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($sertifikatBulanIni) }}</div>
            <div class="stat-label">Sertifikat Bulan Ini</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon c4">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($sertifikatTotal) }}</div>
            <div class="stat-label">Total Sertifikat</div>
        </div>
    </div>
</div>

{{-- Quick Links --}}
<div class="d-card" style="padding:22px;margin-bottom:24px;">
    <div style="font-size:14px;font-weight:700;margin-bottom:16px;">Manajemen Cepat</div>
    <div class="action-grid">
        <a href="{{ route('admin.pelanggan') }}" class="action-card">
            <div class="action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            <div><div class="action-title">Kelola Pelanggan</div><div class="action-sub">{{ $pelangganAktif }} akun aktif</div></div>
        </a>
        <a href="{{ route('admin.template-publik') }}" class="action-card">
            <div class="action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg></div>
            <div><div class="action-title">Template Publik</div><div class="action-sub">{{ $templatePublik }} template</div></div>
        </a>
        <a href="{{ route('admin.paket') }}" class="action-card">
            <div class="action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
            <div><div class="action-title">Paket Langganan</div><div class="action-sub">Atur harga & kuota</div></div>
        </a>
        <a href="{{ route('admin.pembayaran') }}" class="action-card">
            <div class="action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
            <div><div class="action-title">Verifikasi Pembayaran</div><div class="action-sub">{{ $pendingOrdersCount }} menunggu</div></div>
        </a>
        <a href="{{ route('admin.statistik') }}" class="action-card">
            <div class="action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
            <div><div class="action-title">Statistik</div><div class="action-sub">Filter & laporan</div></div>
        </a>
    </div>
</div>

{{-- Pelanggan Terbaru --}}
<div class="d-card">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid var(--border);">
        <span style="font-size:14px;font-weight:700;">Pelanggan Terbaru</span>
        <a href="{{ route('admin.pelanggan') }}" style="font-size:12px;font-weight:600;color:var(--navy);">Lihat semua &rarr;</a>
    </div>
    @if($recentUsers->isEmpty())
        <div style="text-align:center;padding:40px;color:var(--muted);font-size:14px;">Belum ada pelanggan.</div>
    @else
        <table class="users-table">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Daftar</th>
                    <th>Langganan</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentUsers as $u)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="avatar-sm">
                                @if($u->avatar)<img src="{{ $u->avatar }}" alt="">@else{{ strtoupper(substr($u->name,0,1)) }}@endif
                            </div>
                            <div>
                                <div style="font-weight:600;">{{ $u->name }}</div>
                                <div style="font-size:12px;color:var(--muted);">{{ $u->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--muted);white-space:nowrap;font-size:12px;">{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        @if($u->activeSubscription)
                            <span class="badge sub-on">{{ $u->activeSubscription->plan->name }}</span>
                        @else
                            <span class="badge sub-off">Tidak aktif</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $u->is_active ? 'aktif' : 'nonaktif' }}">
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.pelanggan.show', $u) }}" style="font-size:12px;font-weight:600;color:var(--navy);">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
