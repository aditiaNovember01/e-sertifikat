@extends('layouts.app')
@section('title', 'Langganan')
@section('page-title', 'Langganan & Paket')

@push('styles')
<style>
.sub-layout { display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start; }
@media(max-width:1050px){ .sub-layout { grid-template-columns:1fr; } }

.plan-cards { display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:16px;margin-bottom:24px; }
.plan-box {
    background:var(--surface);border:2px solid var(--border);border-radius:16px;padding:22px;
    transition:all .2s;cursor:pointer;position:relative;display:flex;flex-direction:column;justify-content:space-between;
}
.plan-box:hover { border-color:var(--gold);transform:translateY(-2px);box-shadow:0 8px 24px rgba(15,31,75,.07); }
.plan-box.selected { border-color:var(--navy);background:#f8faff;box-shadow:0 8px 24px rgba(15,31,75,.10); }
.plan-title { font-size:17px;font-weight:800;color:var(--navy);margin-bottom:4px; }
.plan-desc  { font-size:12px;color:var(--muted);margin-bottom:14px;min-height:32px; }
.plan-price { font-size:24px;font-weight:800;color:var(--text); }
.plan-price span { font-size:12px;font-weight:500;color:var(--muted); }
.plan-quota { font-size:13px;font-weight:600;color:#059669;margin-top:8px; }

.form-label { font-size:12px;font-weight:700;color:var(--text);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;display:block; }
.form-input, .form-select { width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:9px;font-size:13px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.form-input:focus, .form-select:focus { border-color:var(--gold);background:white; }

.bank-box { background:#f8faff;border:1px solid #dbe2ef;border-radius:12px;padding:14px 16px;font-size:13px;color:var(--text);margin-bottom:16px;line-height:1.65; }

.btn-sm { display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:9px 16px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.navy { background:var(--navy);color:white; }
.btn-sm.navy:hover { background:var(--navy-light); }
.btn-sm.red { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }

.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.pending   { background:#fef9c3;color:#854d0e; }
.badge.approved  { background:#dcfce7;color:#15803d; }
.badge.rejected  { background:#fee2e2;color:#991b1b; }
.badge.cancelled { background:#f3f4f6;color:#6b7280; }

.data-table { width:100%;border-collapse:collapse; }
.data-table th { text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:12px 18px;border-bottom:1px solid var(--border);white-space:nowrap; }
.data-table td { padding:12px 18px;font-size:13px;border-bottom:1px solid #f3f4f6;vertical-align:middle; }
.data-table tr:last-child td { border-bottom:none; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Langganan &amp; Paket</h1>
    <p>Pilih paket langganan untuk mengakses template custom dan generate sertifikat.</p>
</div>

@if(session('status') || session('success'))
    <div class="alert alert-success">{{ session('status') ?? session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

{{-- Status langganan saat ini --}}
@if($sub && $sub->isActive())
    <div class="banner">
        <div>
            <div class="banner-title">Langganan Aktif: {{ $sub->plan->name }}</div>
            <div class="banner-sub">
                Berlaku hingga <strong>{{ $sub->ends_at->format('d M Y') }}</strong> ·
                Sisa kuota bulan ini: <strong>{{ number_format($sub->quotaRemaining()) }}</strong> / {{ number_format($sub->plan->quota_per_month) }} sertifikat
            </div>
        </div>
        <span style="padding:7px 14px;border-radius:20px;background:rgba(16,185,129,.2);color:#34d399;font-size:12px;font-weight:700;">Aktif</span>
    </div>
@elseif($expiredSub)
    <div style="background:#fffbeb;border:1px solid #fcd34d;border-radius:14px;padding:18px 22px;margin-bottom:24px;color:#92400e;">
        <div style="font-weight:700;font-size:15px;margin-bottom:4px;">Langganan Anda Telah Berakhir</div>
        <div style="font-size:13px;">
            Paket <strong>{{ $expiredSub->plan->name }}</strong> berakhir pada {{ $expiredSub->ends_at->format('d M Y') }}.
            Perpanjang langganan di bawah ini untuk kembali membuat template dan generate sertifikat.
        </div>
    </div>
@endif

<div class="sub-layout">
    <div>
        {{-- Daftar Paket --}}
        <div style="font-size:14px;font-weight:700;margin-bottom:14px;">Pilih Paket Langganan</div>
        @if($plans->isEmpty())
            <div class="d-card" style="padding:36px;text-align:center;color:var(--muted);">
                Belum ada paket langganan tersedia saat ini.
            </div>
        @else
            <div class="plan-cards">
                @foreach($plans as $plan)
                    <div class="plan-box {{ (int)$selectedPlanId === $plan->id ? 'selected' : '' }}" data-select-plan="{{ $plan->id }}">
                        <div>
                            <div class="plan-title">{{ $plan->name }}</div>
                            <div class="plan-desc">{{ $plan->description ?: 'Akses penuh generator sertifikat & visual editor.' }}</div>
                        </div>
                        <div>
                            <div class="plan-price">Rp{{ number_format($plan->price, 0, ',', '.') }} <span>/ {{ $plan->duration_days }} hari</span></div>
                            <div class="plan-quota">{{ number_format($plan->quota_per_month) }} sertifikat / bulan</div>
                            <button type="button" class="btn-sm navy" style="width:100%;margin-top:14px;" onclick="choosePlan({{ $plan->id }})">
                                {{ $sub && $sub->isActive() ? 'Perpanjang / Pilih' : 'Pilih Paket Ini' }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Riwayat Pesanan --}}
        <div class="d-card">
            <div class="d-card-header">
                <span class="d-card-title">Riwayat Pembayaran &amp; Pesanan</span>
            </div>
            @if($orders->isEmpty())
                <div style="padding:32px;text-align:center;color:var(--muted);font-size:13px;">Belum ada riwayat pesanan langganan.</div>
            @else
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Paket</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td style="font-weight:600;">{{ $order->plan->name }}</td>
                                <td>Rp{{ number_format($order->amount, 0, ',', '.') }}</td>
                                <td><span class="badge {{ $order->status }}">{{ $order->status_label }}</span></td>
                                <td style="font-size:12px;color:var(--muted);max-width:200px;">
                                    {{ $order->admin_note ?: ($order->payment_note ?: '—') }}
                                </td>
                                <td style="font-size:12px;color:var(--muted);white-space:nowrap;">{{ $order->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    @if($order->status === 'pending')
                                        <form method="POST" action="{{ route('customer.langganan.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?');">
                                            @csrf
                                            <button type="submit" class="btn-sm red" style="padding:5px 10px;font-size:12px;">Batalkan</button>
                                        </form>
                                    @elseif($order->payment_proof_path)
                                        <a href="{{ route('customer.langganan.proof', $order) }}" target="_blank" style="font-size:12px;font-weight:600;color:var(--navy);">Bukti</a>
                                    @else
                                        <span style="color:var(--muted);">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Form Konfirmasi Transfer Bank --}}
    <div class="d-card" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:6px;">
            {{ $sub && $sub->isActive() ? 'Perpanjang Langganan' : 'Aktivasi Langganan' }}
        </div>
        <p style="font-size:12px;color:var(--muted);margin-bottom:16px;">
            Pembayaran fase pertama menggunakan verifikasi transfer bank manual oleh Admin.
        </p>

        <div class="bank-box">
            <strong>Rekening Transfer Bank:</strong><br>
            BCA <strong>1234-567-890</strong> a.n. <strong>E-Sert Indonesia</strong><br>
            <span style="font-size:12px;color:var(--muted);">Sertakan nama/email akun pada berita transfer.</span>
        </div>

        @if($plans->isNotEmpty())
            <form method="POST" action="{{ route('customer.langganan.order') }}" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom:14px;">
                    <label class="form-label" for="plan-select">Paket Dipilih</label>
                    <select id="plan-select" name="subscription_plan_id" class="form-select" required>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ (int)$selectedPlanId === $plan->id ? 'selected' : '' }}>
                                {{ $plan->name }} — Rp{{ number_format($plan->price, 0, ',', '.') }} ({{ $plan->duration_days }} hari)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label" for="payment_note">Nama Pengirim / Catatan <span style="font-weight:400;color:var(--muted);">(opsional)</span></label>
                    <input id="payment_note" type="text" name="payment_note" class="form-input" maxlength="255" placeholder="Contoh: Transfer a.n. Aditia via BCA" value="{{ old('payment_note') }}">
                </div>

                <div style="margin-bottom:18px;">
                    <label class="form-label" for="payment_proof">Bukti Transfer (PNG/JPG, maks 5MB) <span style="font-weight:400;color:var(--muted);">(opsional)</span></label>
                    <input id="payment_proof" type="file" name="payment_proof" class="form-input" accept=".png,.jpg,.jpeg">
                </div>

                <button type="submit" class="btn-sm navy" style="width:100%;padding:12px;">
                    Kirim Konfirmasi Pembayaran
                </button>
            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function choosePlan(planId) {
    const select = document.getElementById('plan-select');
    if (select) {
        select.value = String(planId);
    }
    document.querySelectorAll('.plan-box').forEach(el => {
        el.classList.toggle('selected', Number(el.dataset.selectPlan) === Number(planId));
    });
}
</script>
@endpush
