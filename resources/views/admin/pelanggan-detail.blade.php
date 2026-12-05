@extends('layouts.app')
@section('title', 'Detail Pelanggan')
@section('page-title', 'Detail Pelanggan')

@push('styles')
<style>
.detail-grid { display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start; }
@media(max-width:900px){ .detail-grid { grid-template-columns:1fr; } }

.info-row { display:flex;align-items:center;justify-content:space-between;padding:12px 20px;border-bottom:1px solid #f3f4f6;font-size:13px; }
.info-row:last-child { border-bottom:none; }
.info-label { color:var(--muted);font-weight:500; }
.info-value { font-weight:600;color:var(--text);text-align:right; }
.info-value.ok  { color:#059669; }
.info-value.bad { color:#dc2626; }

.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.aktif    { background:#dcfce7;color:#15803d; }
.badge.nonaktif { background:#fee2e2;color:#991b1b; }
.badge.sub-on   { background:rgba(200,168,75,.15);color:#92700e; }
.badge.sub-off  { background:#f3f4f6;color:#6b7280; }
.badge.done     { background:#dcfce7;color:#15803d; }
.badge.partial  { background:#fef9c3;color:#854d0e; }
.badge.failed   { background:#fee2e2;color:#991b1b; }
.badge.single   { background:rgba(15,31,75,.07);color:var(--navy); }
.badge.bulk     { background:rgba(200,168,75,.12);color:#92700e; }

.data-table { width:100%;border-collapse:collapse; }
.data-table th { text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:11px 18px;border-bottom:1px solid var(--border);white-space:nowrap; }
.data-table td { padding:12px 18px;font-size:13px;border-bottom:1px solid #f3f4f6;vertical-align:middle; }
.data-table tr:last-child td { border-bottom:none; }

.btn-sm { display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.navy  { background:var(--navy);color:white; }
.btn-sm.red   { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.btn-sm.red:hover   { background:#fee2e2; }
.btn-sm.green { background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0; }
.btn-sm.green:hover { background:#dcfce7; }
.btn-sm.outline { background:white;color:var(--text);border:1.5px solid var(--border); }
.btn-sm.outline:hover { border-color:var(--navy);color:var(--navy); }

.avatar-lg { width:60px;height:60px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;color:var(--navy);overflow:hidden;flex-shrink:0; }
.avatar-lg img { width:100%;height:100%;object-fit:cover; }
</style>
@endpush

@section('content')
<div style="margin-bottom:20px;">
    <a href="{{ route('admin.pelanggan') }}" style="font-size:13px;font-weight:600;color:var(--navy);display:inline-flex;align-items:center;gap:6px;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Kembali ke Daftar Pelanggan
    </a>
</div>

@if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px;color:#15803d;">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px;color:#b91c1c;">{{ $errors->first() }}</div>
@endif

<div class="detail-grid">

    {{-- Left --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Profil --}}
        <div class="d-card" style="padding:22px;">
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                <div class="avatar-lg">
                    @if($user->avatar)<img src="{{ $user->avatar }}" alt="">@else{{ strtoupper(substr($user->name,0,1)) }}@endif
                </div>
                <div>
                    <div style="font-size:16px;font-weight:700;">{{ $user->name }}</div>
                    <div style="font-size:13px;color:var(--muted);">{{ $user->email }}</div>
                    @if($user->whatsapp)
                        <div style="font-size:12px;color:var(--muted);">WA: +{{ $user->whatsapp }}</div>
                    @endif
                    <div style="margin-top:6px;">
                        <span class="badge {{ $user->is_active ? 'aktif' : 'nonaktif' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                </div>
            </div>

            <div class="info-row" style="padding-left:0;padding-right:0;">
                <span class="info-label">Daftar</span>
                <span class="info-value">{{ $user->created_at->format('d M Y') }}</span>
            </div>
            <div class="info-row" style="padding-left:0;padding-right:0;">
                <span class="info-label">Total Sertifikat</span>
                <span class="info-value">{{ number_format($totalSertifikat) }}</span>
            </div>
            <div class="info-row" style="padding-left:0;padding-right:0;">
                <span class="info-label">Total Template</span>
                <span class="info-value">{{ $user->templates->count() }}</span>
            </div>

            <div style="margin-top:16px;">
                <form method="POST" action="{{ route('admin.pelanggan.toggle', $user) }}"
                      onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?');">
                    @csrf
                    <button type="submit" class="btn-sm {{ $user->is_active ? 'red' : 'green' }}" style="width:100%;justify-content:center;">
                        {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Aktivasi / Perpanjang Langganan (Verifikasi Manual) --}}
        <div class="d-card" style="padding:20px;">
            <div style="font-size:13px;font-weight:700;margin-bottom:6px;">
                {{ $user->activeSubscription ? 'Perpanjang Langganan' : 'Aktifkan Langganan' }}
            </div>
            <p style="font-size:12px;color:var(--muted);margin-bottom:14px;">
                Konfirmasi pembayaran transfer bank secara manual untuk mengaktifkan atau memperpanjang akses paket.
            </p>
            @if($plans->isEmpty())
                <div style="font-size:12px;color:var(--muted);">Belum ada paket aktif. Buat paket di menu Paket Langganan.</div>
            @else
                <form method="POST" action="{{ route('admin.pelanggan.subscription', $user) }}">
                    @csrf
                    <select name="subscription_plan_id" required style="width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:9px;font-size:13px;margin-bottom:12px;background:#fafbff;">
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}">
                                {{ $plan->name }} — Rp{{ number_format($plan->price, 0, ',', '.') }} ({{ $plan->duration_days }} hari, {{ number_format($plan->quota_per_month) }} kuota)
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-sm navy" style="width:100%;justify-content:center;">
                        {{ $user->activeSubscription ? 'Perpanjang Paket' : 'Aktifkan Paket' }}
                    </button>
                </form>
            @endif
        </div>

        {{-- Riwayat Langganan --}}
        <div class="d-card">
            <div style="padding:16px 20px;border-bottom:1px solid var(--border);font-size:13px;font-weight:700;">Riwayat Langganan</div>
            @if($user->subscriptions->isEmpty())
                <div style="padding:20px;text-align:center;color:var(--muted);font-size:13px;">Belum pernah berlangganan.</div>
            @else
                @foreach($user->subscriptions as $s)
                    <div class="info-row">
                        <div>
                            <div style="font-weight:600;font-size:13px;">{{ $s->plan->name }}</div>
                            <div style="font-size:11px;color:var(--muted);">{{ $s->starts_at->format('d M Y') }} – {{ $s->ends_at->format('d M Y') }}</div>
                        </div>
                        <span class="badge {{ $s->isActive() ? 'aktif' : 'sub-off' }}">{{ $s->isActive() ? 'Aktif' : 'Berakhir' }}</span>
                    </div>
                @endforeach
            @endif
        </div>

    </div>

    {{-- Right --}}
    <div>
        <div class="d-card">
            <div style="padding:16px 20px;border-bottom:1px solid var(--border);font-size:13px;font-weight:700;">Riwayat Generate Terbaru</div>
            @if($user->generationJobs->isEmpty())
                <div style="padding:32px;text-align:center;color:var(--muted);font-size:13px;">Belum ada riwayat generate.</div>
            @else
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Template</th>
                            <th>Tipe</th>
                            <th>Berhasil</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->generationJobs as $job)
                        <tr>
                            <td style="font-weight:500;max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $job->template_name }}</td>
                            <td><span class="badge {{ $job->type }}">{{ $job->type_label }}</span></td>
                            <td style="color:#059669;font-weight:600;">{{ number_format($job->success_count) }}</td>
                            <td><span class="badge {{ $job->status }}">{{ $job->status_label }}</span></td>
                            <td style="color:var(--muted);font-size:12px;white-space:nowrap;">{{ $job->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

</div>
@endsection
