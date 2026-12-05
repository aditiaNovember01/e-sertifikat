@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
/* ── Greeting ───────────────────────────────── */
.greeting-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
    flex-wrap: wrap;
}
.greeting-name {
    font-size: 24px;
    font-weight: 800;
    color: var(--text);
    letter-spacing: -.3px;
}
.greeting-sub {
    font-size: 14px;
    color: var(--muted);
    margin-top: 4px;
}
.greeting-date {
    text-align: right;
    font-size: 13px;
    color: var(--muted);
    flex-shrink: 0;
}
.greeting-date strong {
    display: block;
    font-size: 15px;
    font-weight: 600;
    color: var(--text);
}

/* ── Subscription Banner ────────────────────── */
.sub-banner {
    background: linear-gradient(135deg, var(--navy) 0%, #1e3a8a 100%);
    border-radius: 16px;
    padding: 24px 28px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    overflow: hidden;
    position: relative;
}
.sub-banner::before {
    content: '';
    position: absolute;
    right: -60px; top: -60px;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: rgba(200,168,75,.07);
    pointer-events: none;
}
.sub-banner::after {
    content: '';
    position: absolute;
    right: 60px; bottom: -80px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: rgba(200,168,75,.05);
    pointer-events: none;
}
.sub-banner-info { position: relative; z-index: 1; }
.sub-banner-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--gold-light);
    margin-bottom: 6px;
}
.sub-banner-title {
    font-size: 18px;
    font-weight: 700;
    color: white;
    margin-bottom: 4px;
}
.sub-banner-sub {
    font-size: 13px;
    color: rgba(255,255,255,.6);
}
.sub-banner-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    position: relative; z-index: 1;
    flex-shrink: 0;
    flex-wrap: wrap;
}

/* Sub active state */
.sub-active-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    background: rgba(16,185,129,.15);
    border: 1px solid rgba(16,185,129,.3);
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    color: #34d399;
}
.sub-active-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #34d399;
    animation: pulse-dot 2s ease-in-out infinite;
}
@keyframes pulse-dot {
    0%,100% { opacity: 1; transform: scale(1); }
    50%      { opacity: .5; transform: scale(.8); }
}

/* Kuota progress */
.quota-bar-wrap {
    margin-top: 10px;
}
.quota-bar-label {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: rgba(255,255,255,.6);
    margin-bottom: 6px;
}
.quota-bar-label strong { color: white; }
.quota-bar-bg {
    height: 6px;
    border-radius: 10px;
    background: rgba(255,255,255,.12);
    overflow: hidden;
    width: 260px;
    max-width: 100%;
}
.quota-bar-fill {
    height: 100%;
    border-radius: 10px;
    background: linear-gradient(90deg, var(--gold), var(--gold-light));
    transition: width .6s ease;
}
.quota-bar-fill.danger { background: linear-gradient(90deg, #ef4444, #f87171); }
.quota-bar-fill.warning { background: linear-gradient(90deg, #f59e0b, #fbbf24); }

/* ── Stats ──────────────────────────────────── */
.stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
@media (max-width: 1100px) { .stat-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px)  { .stat-grid { grid-template-columns: 1fr; } }

.stat-card {
    background: var(--surface);
    border-radius: 16px;
    border: 1px solid var(--border);
    padding: 20px 22px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: box-shadow .2s, transform .2s;
    cursor: default;
}
.stat-card:hover {
    box-shadow: 0 8px 28px rgba(15,31,75,.08);
    transform: translateY(-2px);
}
.stat-icon {
    width: 46px; height: 46px;
    border-radius: 13px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.stat-icon svg { width: 20px; height: 20px; }
.stat-icon.c1 { background: rgba(15,31,75,.07);    color: var(--navy); }
.stat-icon.c2 { background: rgba(200,168,75,.12);  color: #92700e; }
.stat-icon.c3 { background: rgba(16,185,129,.10);  color: #059669; }
.stat-icon.c4 { background: rgba(139,92,246,.10);  color: #7c3aed; }

.stat-body { flex: 1; min-width: 0; }
.stat-value {
    font-size: 26px; font-weight: 800;
    color: var(--text); line-height: 1;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.stat-label { font-size: 12px; color: var(--muted); margin-top: 5px; font-weight: 500; }
.stat-trend {
    font-size: 11px;
    font-weight: 600;
    color: #10b981;
    margin-top: 2px;
}

/* ── Two-col layout ─────────────────────────── */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 20px;
    align-items: start;
}
@media (max-width: 1050px) {
    .dashboard-grid { grid-template-columns: 1fr; }
}

/* ── Card shell ─────────────────────────────── */
.d-card {
    background: var(--surface);
    border-radius: 16px;
    border: 1px solid var(--border);
    overflow: hidden;
}
.d-card-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.d-card-title { font-size: 14px; font-weight: 700; color: var(--text); }
.d-card-link  { font-size: 12px; font-weight: 600; color: var(--navy); transition: color .15s; }
.d-card-link:hover { color: var(--gold); }

/* ── Quick actions ──────────────────────────── */
.action-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--border);
}
.action-item {
    background: var(--surface);
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: background .15s;
    cursor: pointer;
}
.action-item:hover { background: #fafbff; }
.action-item-icon {
    width: 40px; height: 40px;
    border-radius: 11px;
    background: rgba(15,31,75,.06);
    color: var(--navy);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: background .15s;
}
.action-item:hover .action-item-icon { background: rgba(200,168,75,.12); color: #92700e; }
.action-item-icon svg { width: 17px; height: 17px; }
.action-item-title { font-size: 13px; font-weight: 600; color: var(--text); }
.action-item-sub   { font-size: 12px; color: var(--muted); margin-top: 2px; }

/* ── Recent jobs table ──────────────────────── */
.jobs-table { width: 100%; border-collapse: collapse; }
.jobs-table th {
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: var(--muted);
    padding: 12px 22px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.jobs-table td {
    padding: 14px 22px;
    font-size: 13px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}
.jobs-table tr:last-child td { border-bottom: none; }
.jobs-table tr:hover td { background: #fafbff; }

.job-type {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}
.job-type.single { background: rgba(15,31,75,.07); color: var(--navy); }
.job-type.bulk   { background: rgba(200,168,75,.12); color: #92700e; }

.job-status {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}
.job-status.done    { background: #dcfce7; color: #15803d; }
.job-status.partial { background: #fef9c3; color: #854d0e; }
.job-status.failed  { background: #fee2e2; color: #991b1b; }
.job-status.pending, .job-status.processing { background: #e0f2fe; color: #0369a1; }

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: var(--muted);
}
.empty-state svg { width: 40px; height: 40px; color: #d1d5db; margin: 0 auto 12px; display: block; }
.empty-state p { font-size: 14px; }

/* ── Paket cards (no-sub) ───────────────────── */
.plan-grid { display: flex; flex-direction: column; gap: 0; }
.plan-item {
    padding: 16px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-bottom: 1px solid var(--border);
    transition: background .15s;
}
.plan-item:last-child { border-bottom: none; }
.plan-item:hover { background: #fafbff; }
.plan-name  { font-size: 13px; font-weight: 700; color: var(--text); }
.plan-quota { font-size: 12px; color: var(--muted); margin-top: 2px; }
.plan-price { font-size: 14px; font-weight: 700; color: var(--navy); white-space: nowrap; }
.plan-btn {
    padding: 6px 14px;
    background: var(--navy);
    color: white;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    transition: background .15s;
}
.plan-btn:hover { background: var(--navy-light); }

/* Sub info card */
.sub-info-list { padding: 4px 0; }
.sub-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px 22px;
    border-bottom: 1px solid #f3f4f6;
    font-size: 13px;
}
.sub-info-row:last-child { border-bottom: none; }
.sub-info-label { color: var(--muted); font-weight: 500; }
.sub-info-value { font-weight: 600; color: var(--text); }
.sub-info-value.expiry { color: #dc2626; }
.sub-info-value.ok { color: #059669; }
</style>
@endpush

@section('content')

{{-- ── Greeting ── --}}
<div class="greeting-row">
    <div>
        <div class="greeting-name">Halo, {{ explode(' ', $user->name)[0] }}</div>
        <div class="greeting-sub">Selamat datang kembali di E-Sert.</div>
    </div>
    <div class="greeting-date">
        <strong>{{ now()->translatedFormat('l') }}</strong>
        {{ now()->translatedFormat('d F Y') }}
    </div>
</div>

{{-- ── Subscription Banner ── --}}
@if($sub && $sub->isActive())
    <div class="sub-banner" style="margin-bottom:24px;">
        <div class="sub-banner-info">
            <div class="sub-banner-label">Paket Aktif</div>
            <div class="sub-banner-title">{{ $plan->name }}</div>
            <div class="quota-bar-wrap">
                @php
                    $pct = $kuotaTotal > 0 ? min(100, round($kuotaTerpakai / $kuotaTotal * 100)) : 0;
                    $barClass = $pct >= 90 ? 'danger' : ($pct >= 70 ? 'warning' : '');
                @endphp
                <div class="quota-bar-label">
                    <span>Kuota bulan ini</span>
                    <strong>{{ number_format($kuotaTerpakai) }} / {{ number_format($kuotaTotal) }}</strong>
                </div>
                <div class="quota-bar-bg">
                    <div class="quota-bar-fill {{ $barClass }}" style="width:{{ $pct }}%"></div>
                </div>
            </div>
        </div>
        <div class="sub-banner-actions">
            <div class="sub-active-pill">
                <span class="sub-active-dot"></span>
                Aktif hingga {{ $sub->ends_at->format('d M Y') }}
            </div>
            <a href="{{ route('customer.langganan') }}" class="btn-gold" style="font-size:13px;padding:9px 18px;">Perpanjang</a>
        </div>
    </div>
@elseif($pendingOrder)
    <div class="sub-banner" style="margin-bottom:24px;">
        <div class="sub-banner-info">
            <div class="sub-banner-label">Menunggu Verifikasi</div>
            <div class="sub-banner-title">Pesanan Paket {{ $pendingOrder->plan->name }} sedang diperiksa</div>
            <div class="sub-banner-sub">Admin akan segera memverifikasi transfer bank Anda.</div>
        </div>
        <div class="sub-banner-actions">
            <a href="{{ route('customer.langganan') }}" class="btn-gold" style="font-size:13px;padding:9px 18px;">Cek Status</a>
        </div>
    </div>
@elseif($expiredSub)
    <div class="sub-banner" style="margin-bottom:24px;">
        <div class="sub-banner-info">
            <div class="sub-banner-label">Langganan Berakhir</div>
            <div class="sub-banner-title">Paket {{ $expiredSub->plan->name }} berakhir pada {{ $expiredSub->ends_at->format('d M Y') }}</div>
            <div class="sub-banner-sub">Perpanjang langganan untuk kembali generate sertifikat dan membuat template.</div>
        </div>
        <div class="sub-banner-actions">
            <a href="{{ route('customer.langganan') }}" class="btn-gold" style="font-size:13px;padding:9px 18px;">Perpanjang Sekarang</a>
        </div>
    </div>
@else
    <div class="sub-banner" style="margin-bottom:24px;">
        <div class="sub-banner-info">
            <div class="sub-banner-label">Belum Berlangganan</div>
            <div class="sub-banner-title">Mulai generate sertifikat sekarang</div>
            <div class="sub-banner-sub">Pilih paket yang sesuai kebutuhan Anda.</div>
        </div>
        <div class="sub-banner-actions">
            <a href="{{ route('customer.langganan') }}" class="btn-gold" style="font-size:13px;padding:9px 18px;">Lihat Semua Paket</a>
        </div>
    </div>
@endif

{{-- ── Stats ── --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon c1">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ number_format($totalSertifikat) }}</div>
            <div class="stat-label">Total Sertifikat</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon c2">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ $totalTemplate }}</div>
            <div class="stat-label">Template Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon c3">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">{{ $totalRiwayat }}</div>
            <div class="stat-label">Total Generate</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon c4">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
            </svg>
        </div>
        <div class="stat-body">
            <div class="stat-value">
                @if($kuotaTotal > 0)
                    {{ number_format($kuotaTerpakai) }}<span style="font-size:14px;font-weight:500;color:var(--muted);">/{{ number_format($kuotaTotal) }}</span>
                @else
                    —
                @endif
            </div>
            <div class="stat-label">Kuota Bulan Ini</div>
        </div>
    </div>
</div>

{{-- ── Main Grid ── --}}
<div class="dashboard-grid">

    {{-- Left column --}}
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- Quick Actions --}}
        <div class="d-card">
            <div class="d-card-header">
                <span class="d-card-title">Aksi Cepat</span>
            </div>
            <div class="action-grid">
                <a href="{{ route('customer.sertifikat') }}" class="action-item">
                    <div class="action-item-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="action-item-title">Generate Single</div>
                        <div class="action-item-sub">Ketik nama, download langsung</div>
                    </div>
                </a>
                <a href="{{ route('customer.bulk') }}" class="action-item">
                    <div class="action-item-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </div>
                    <div>
                        <div class="action-item-title">Bulk dari CSV</div>
                        <div class="action-item-sub">Generate ratusan sekaligus</div>
                    </div>
                </a>
                <a href="{{ ($sub && $sub->isActive()) ? route('customer.template.create') : route('customer.templates') }}" class="action-item">
                    <div class="action-item-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                            <path d="M12 3v6"/><path d="M9 6h6"/>
                        </svg>
                    </div>
                    <div>
                        <div class="action-item-title">Buat Template</div>
                        <div class="action-item-sub">Upload background baru</div>
                    </div>
                </a>
                <a href="{{ route('customer.riwayat') }}" class="action-item">
                    <div class="action-item-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div>
                        <div class="action-item-title">Riwayat Generate</div>
                        <div class="action-item-sub">Lihat & unduh kembali</div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Recent Jobs --}}
        <div class="d-card">
            <div class="d-card-header">
                <span class="d-card-title">Generate Terbaru</span>
                <a href="{{ route('customer.riwayat') }}" class="d-card-link">Lihat semua &rarr;</a>
            </div>
            @if($recentJobs->isEmpty())
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><path d="M8 12h8M12 8v8"/>
                    </svg>
                    <p>Belum ada riwayat generate.</p>
                    <p style="margin-top:6px;font-size:13px;">
                        <a href="{{ route('customer.sertifikat') }}" style="color:var(--navy);font-weight:600;">Generate pertama Anda &rarr;</a>
                    </p>
                </div>
            @else
                <table class="jobs-table">
                    <thead>
                        <tr>
                            <th>Template</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentJobs as $job)
                        <tr>
                            <td style="font-weight:500;max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $job->template_name }}
                            </td>
                            <td>
                                <span class="job-type {{ $job->type }}">
                                    {{ $job->type_label }}
                                </span>
                            </td>
                            <td style="color:var(--muted);">{{ number_format($job->success_count) }}</td>
                            <td>
                                <span class="job-status {{ $job->status }}">
                                    {{ $job->status_label }}
                                </span>
                            </td>
                            <td style="color:var(--muted);white-space:nowrap;">
                                {{ $job->created_at->format('d M Y') }}
                            </td>
                            <td>
                                @if($job->output_zip && file_exists($job->output_zip) && in_array($job->status, ['done','partial']))
                                    <a href="{{ route('customer.riwayat.download', $job) }}" style="font-size:12px;font-weight:600;color:var(--navy);">Unduh</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Right column --}}
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- Subscription info / Paket --}}
        @if($sub && $sub->isActive())
            <div class="d-card">
                <div class="d-card-header">
                    <span class="d-card-title">Info Langganan</span>
                </div>
                <div class="sub-info-list">
                    <div class="sub-info-row">
                        <span class="sub-info-label">Paket</span>
                        <span class="sub-info-value">{{ $plan->name }}</span>
                    </div>
                    <div class="sub-info-row">
                        <span class="sub-info-label">Status</span>
                        <span class="sub-info-value ok">Aktif</span>
                    </div>
                    <div class="sub-info-row">
                        <span class="sub-info-label">Mulai</span>
                        <span class="sub-info-value">{{ $sub->starts_at->format('d M Y') }}</span>
                    </div>
                    <div class="sub-info-row">
                        <span class="sub-info-label">Berakhir</span>
                        @php $daysLeft = (int) now()->startOfDay()->diffInDays($sub->ends_at, false); @endphp
                        <span class="sub-info-value {{ $daysLeft <= 7 ? 'expiry' : '' }}">
                            {{ $sub->ends_at->format('d M Y') }}
                            @if($daysLeft === 0)
                                <span style="font-size:11px;color:#dc2626;display:block;">(Berakhir hari ini)</span>
                            @elseif($daysLeft > 0 && $daysLeft <= 7)
                                <span style="font-size:11px;color:#dc2626;display:block;">({{ $daysLeft }} hari lagi)</span>
                            @endif
                        </span>
                    </div>
                    <div class="sub-info-row">
                        <span class="sub-info-label">Kuota/bulan</span>
                        <span class="sub-info-value">{{ number_format($plan->quota_per_month) }}</span>
                    </div>
                    <div class="sub-info-row">
                        <span class="sub-info-label">Sisa kuota</span>
                        <span class="sub-info-value">{{ number_format($sub->quotaRemaining()) }}</span>
                    </div>
                </div>
                <div style="padding:16px 22px;border-top:1px solid var(--border);">
                    <a href="{{ route('customer.langganan') }}" class="btn-gold" style="display:block;text-align:center;padding:10px;">Perpanjang Langganan</a>
                </div>
            </div>
        @else
            <div class="d-card">
                <div class="d-card-header">
                    <span class="d-card-title">Pilih Paket</span>
                    <a href="{{ route('customer.langganan') }}" class="d-card-link">Bandingkan &rarr;</a>
                </div>
                <div class="plan-grid">
                    @forelse($plans as $p)
                        <div class="plan-item">
                            <div>
                                <div class="plan-name">{{ $p->name }}</div>
                                <div class="plan-quota">{{ number_format($p->quota_per_month) }} sertifikat/bulan</div>
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <span class="plan-price">Rp{{ number_format($p->price, 0, ',', '.') }}</span>
                                <a href="{{ route('customer.langganan', ['plan' => $p->id]) }}" class="plan-btn">Pilih</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><p>Belum ada paket tersedia.</p></div>
                    @endforelse
                </div>
            </div>
        @endif

        {{-- Template tersimpan --}}
        <div class="d-card">
            <div class="d-card-header">
                <span class="d-card-title">Template Saya</span>
                <a href="{{ route('customer.templates') }}" class="d-card-link">Kelola &rarr;</a>
            </div>
            @if($user->templates->isEmpty())
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>
                    </svg>
                    <p>Belum ada template.</p>
                    <p style="margin-top:6px;font-size:13px;">
                        <a href="{{ ($sub && $sub->isActive()) ? route('customer.template.create') : route('customer.langganan') }}" style="color:var(--navy);font-weight:600;">
                            {{ ($sub && $sub->isActive()) ? 'Buat template pertama →' : 'Aktifkan langganan →' }}
                        </a>
                    </p>
                </div>
            @else
                @foreach($user->templates->take(4) as $t)
                    <div style="display:flex;align-items:center;gap:12px;padding:14px 22px;border-bottom:1px solid #f3f4f6;">
                        <div style="width:40px;height:28px;border-radius:6px;background:#f3f4f6;border:1px solid var(--border);overflow:hidden;flex-shrink:0;">
                            @if($t->background_path && \Storage::disk('local')->exists($t->background_path))
                                <img src="{{ route('customer.template.preview-bg', $t) }}" style="width:100%;height:100%;object-fit:cover;" alt="">
                            @endif
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $t->name }}</div>
                            <div style="font-size:11px;color:var(--muted);">{{ $t->updated_at->diffForHumans() }}</div>
                        </div>
                        <a href="{{ route('customer.template.edit', $t) }}" style="font-size:12px;font-weight:600;color:var(--navy);">Edit</a>
                    </div>
                @endforeach
            @endif
        </div>

    </div>
</div>

@endsection
