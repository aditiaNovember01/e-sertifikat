@extends('layouts.app')
@section('title', 'Statistik Platform')
@section('page-title', 'Statistik Penggunaan')

@push('styles')
<style>
.stat-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px; }
@media(max-width:1100px){ .stat-grid { grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px){ .stat-grid { grid-template-columns:1fr; } }

.stat-card { background:var(--surface);border-radius:16px;border:1px solid var(--border);padding:20px 22px;display:flex;align-items:center;gap:16px; }
.stat-icon { width:46px;height:46px;border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
.stat-icon svg { width:20px;height:20px; }
.stat-icon.c1 { background:rgba(15,31,75,.07);color:var(--navy); }
.stat-icon.c2 { background:rgba(16,185,129,.10);color:#059669; }
.stat-icon.c3 { background:rgba(200,168,75,.12);color:#92700e; }
.stat-icon.c4 { background:rgba(139,92,246,.10);color:#7c3aed; }
.stat-body { flex:1; }
.stat-value { font-size:26px;font-weight:800;color:var(--text);line-height:1; }
.stat-label { font-size:12px;color:var(--muted);margin-top:5px;font-weight:500; }

.filter-form { display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap; }
.form-label { font-size:11px;font-weight:700;color:var(--text);text-transform:uppercase;letter-spacing:.4px;margin-bottom:5px;display:block; }
.form-input { padding:9px 13px;border:1.5px solid var(--border);border-radius:9px;font-size:13px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.form-input:focus { border-color:var(--gold);background:white; }

.btn-sm { display:inline-flex;align-items:center;gap:5px;padding:10px 18px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.navy { background:var(--navy);color:white; }
.btn-sm.navy:hover { background:var(--navy-light); }
.btn-sm.outline { background:white;color:var(--text);border:1.5px solid var(--border); }

.range-summary { display:grid;grid-template-columns:repeat(2,minmax(180px,1fr));gap:16px;margin-top:18px; }
@media(max-width:600px){ .range-summary { grid-template-columns:1fr; } }
.range-box { background:#f8faff;border:1px solid var(--border);border-radius:12px;padding:16px 20px; }
.range-val { font-size:24px;font-weight:800;color:var(--navy); }
.range-lbl { font-size:12px;color:var(--muted);margin-top:4px; }

.data-table { width:100%;border-collapse:collapse; }
.data-table th { text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:12px 18px;border-bottom:1px solid var(--border);white-space:nowrap; }
.data-table td { padding:12px 18px;font-size:13px;border-bottom:1px solid #f3f4f6;vertical-align:middle; }
.data-table tr:last-child td { border-bottom:none; }
.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.done { background:#dcfce7;color:#15803d; }
.badge.partial { background:#fef9c3;color:#854d0e; }
.badge.failed { background:#fee2e2;color:#991b1b; }
.badge.single { background:rgba(15,31,75,.07);color:var(--navy); }
.badge.bulk { background:rgba(200,168,75,.12);color:#92700e; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Statistik Penggunaan</h1>
    <p>Pantau pertumbuhan pelanggan aktif, langganan, dan total sertifikat yang digenerate.</p>
</div>

{{-- Ringkasan Platform (Kriteria 9.1) --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon c1">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($pelangganAktif) }}</div>
            <div class="stat-label">Pelanggan Akun Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon c2">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($subscriptionAktif) }}</div>
            <div class="stat-label">Pelanggan Langganan Aktif</div>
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
            <div class="stat-label">Sertifikat Bulan Berjalan</div>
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
            <div class="stat-label">Total Sertifikat Sepanjang Waktu</div>
        </div>
    </div>
</div>

{{-- Filter Rentang Tanggal (Kriteria 9.2 & 9.3) --}}
<div class="d-card" style="padding:22px;margin-bottom:24px;">
    <div style="font-size:14px;font-weight:700;margin-bottom:14px;">Filter Berdasarkan Rentang Tanggal</div>

    @if($errors->any())
        <div class="alert alert-error" style="margin-bottom:16px;">
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.statistik') }}" class="filter-form">
        <div>
            <label class="form-label" for="start_date">Tanggal Mulai</label>
            <input type="date" id="start_date" name="start_date" class="form-input" value="{{ $startDateInput }}">
        </div>
        <div>
            <label class="form-label" for="end_date">Tanggal Akhir</label>
            <input type="date" id="end_date" name="end_date" class="form-input" value="{{ $endDateInput }}">
        </div>
        <button type="submit" class="btn-sm navy">Terapkan Filter</button>
        @if($startDateInput || $endDateInput)
            <a href="{{ route('admin.statistik') }}" class="btn-sm outline">Reset</a>
        @endif
    </form>

    @if($filteredStats !== null)
        <div class="range-summary">
            <div class="range-box">
                <div class="range-val">{{ number_format($filteredStats['sertifikat']) }}</div>
                <div class="range-lbl">Sertifikat Berhasil ({{ $filteredStats['start_date'] }} s/d {{ $filteredStats['end_date'] }})</div>
            </div>
            <div class="range-box">
                <div class="range-val">{{ number_format($filteredStats['jobs']) }}</div>
                <div class="range-lbl">Jumlah Generation Job pada Rentang Ini</div>
            </div>
        </div>
    @endif
</div>

@if($filteredStats !== null)
    <div class="d-card">
        <div class="d-card-header">
            <span class="d-card-title">Riwayat Generate pada Rentang Tanggal</span>
            <span style="font-size:12px;color:var(--muted);">Maks 20 entri terbaru</span>
        </div>
        @if($filteredJobs->isEmpty())
            <div style="padding:36px;text-align:center;color:var(--muted);font-size:13px;">Tidak ada proses generate pada rentang tanggal ini.</div>
        @else
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Template</th>
                            <th>Tipe</th>
                            <th>Berhasil</th>
                            <th>Gagal</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filteredJobs as $job)
                        <tr>
                            <td style="font-weight:600;">{{ $job->user?->name ?? '—' }}</td>
                            <td>{{ $job->template_name }}</td>
                            <td><span class="badge {{ $job->type }}">{{ $job->type_label }}</span></td>
                            <td style="color:#059669;font-weight:600;">{{ number_format($job->success_count) }}</td>
                            <td style="color:#dc2626;">{{ number_format($job->failed_count) }}</td>
                            <td><span class="badge {{ $job->status }}">{{ $job->status_label }}</span></td>
                            <td style="color:var(--muted);font-size:12px;white-space:nowrap;">{{ $job->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endif
@endsection
