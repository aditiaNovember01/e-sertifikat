@extends('layouts.app')
@section('title', 'Langganan')
@section('page-title', 'Langganan & Paket')

@push('styles')
<style>
.sub-layout { display:grid;grid-template-columns:1fr 410px;gap:24px;align-items:start; }
@media(max-width:1100px){ .sub-layout { grid-template-columns:1fr; } }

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

/* Payment Method Selector */
.pay-methods { display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:14px; }
.pay-tab {
    padding:10px 8px;border:1.5px solid var(--border);border-radius:10px;background:#fafbff;
    text-align:center;font-size:12px;font-weight:700;color:var(--muted);cursor:pointer;transition:.15s;
}
.pay-tab:hover { border-color:var(--navy);color:var(--navy); }
.pay-tab.active { border-color:var(--navy);background:var(--navy);color:#ffffff; }
.pay-tab small { display:block;font-size:10px;font-weight:500;opacity:.8;margin-top:2px; }

.pay-panel { display:none;background:#f8faff;border:1px solid #dbe2ef;border-radius:12px;padding:16px;margin-bottom:16px; }
.pay-panel.active { display:block; }

.qr-wrap {
    background:#ffffff;border:1px solid var(--border);border-radius:12px;padding:12px;
    text-align:center;margin-bottom:12px;
}
.qr-wrap img { width:100%;max-width:220px;height:auto;border-radius:8px;margin:0 auto;display:block; }
.qr-actions { display:flex;gap:8px;justify-content:center;margin-top:10px; }

.acct-card {
    display:flex;align-items:center;justify-content:space-between;gap:10px;
    padding:12px 14px;background:#ffffff;border:1px solid var(--border);border-radius:10px;margin-bottom:10px;
}
.acct-num { font-size:16px;font-weight:800;color:var(--navy);font-family:monospace;letter-spacing:.3px; }
.pay-steps { font-size:12px;color:#4b5563;line-height:1.65;padding-left:16px;margin:8px 0 0; }
.pay-steps li { margin-bottom:4px; }

.order-summary {
    display:flex;align-items:center;justify-content:space-between;padding:11px 14px;
    background:#fffbeb;border:1px solid #fde68a;border-radius:10px;margin-bottom:14px;font-size:13px;
}

.btn-sm { display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:9px 16px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.navy { background:var(--navy);color:white; }
.btn-sm.navy:hover { background:var(--navy-light); }
.btn-sm.outline { background:white;color:var(--navy);border:1.5px solid var(--border); }
.btn-sm.outline:hover { border-color:var(--navy); }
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

.modal-bg { display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:200;align-items:center;justify-content:center;padding:20px; }
.modal-bg.show { display:flex; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Langganan &amp; Paket</h1>
    <p>Pilih paket dan metode pembayaran (QRIS, SeaBank, atau DANA) untuk mengaktifkan akses platform.</p>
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
                                <th>Metode</th>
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
                                <td style="font-size:12px;font-weight:600;color:var(--navy);">
                                    {{ match($order->payment_method) { 'qris' => 'QRIS', 'seabank' => 'SeaBank', 'dana' => 'DANA', default => 'Transfer Bank' } }}
                                </td>
                                <td>Rp{{ number_format($order->amount, 0, ',', '.') }}</td>
                                <td><span class="badge {{ $order->status }}">{{ $order->status_label }}</span></td>
                                <td style="font-size:12px;color:var(--muted);max-width:180px;">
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

    {{-- Panel Pembayaran Lengkap --}}
    <div class="d-card" style="padding:22px;">
        <div style="font-size:15px;font-weight:700;margin-bottom:4px;">
            {{ $sub && $sub->isActive() ? 'Perpanjang Langganan' : 'Pembayaran Langganan' }}
        </div>
        <p style="font-size:12px;color:var(--muted);margin-bottom:14px;">
            Pilih metode pembayaran, selesaikan transfer/scan QRIS sesuai nominal, lalu unggah konfirmasi agar Admin memverifikasi.
        </p>

        @php
            $initialMethod = in_array(old('payment_method'), ['qris', 'seabank', 'dana'], true) ? old('payment_method') : 'qris';
            $initialPlan = $plans->firstWhere('id', (int) $selectedPlanId) ?? $plans->first();
        @endphp

        @if($plans->isNotEmpty())
            <div class="order-summary">
                <div>
                    <div style="font-size:11px;color:#92400e;font-weight:700;text-transform:uppercase;">Total Pembayaran</div>
                    <div id="summary-plan" style="font-size:12px;color:#78350f;">{{ $initialPlan->name }} ({{ $initialPlan->duration_days }} hari)</div>
                </div>
                <div id="summary-price" style="font-size:18px;font-weight:800;color:#92400e;">
                    Rp{{ number_format($initialPlan->price, 0, ',', '.') }}
                </div>
            </div>

            <label class="form-label">Pilih Metode Pembayaran</label>
            <div class="pay-methods" role="tablist">
                <button type="button" class="pay-tab {{ $initialMethod === 'qris' ? 'active' : '' }}" data-method="qris">
                    QRIS
                    <small>Semua E-Wallet &amp; Bank</small>
                </button>
                <button type="button" class="pay-tab {{ $initialMethod === 'seabank' ? 'active' : '' }}" data-method="seabank">
                    SeaBank
                    <small>Transfer Bank</small>
                </button>
                <button type="button" class="pay-tab {{ $initialMethod === 'dana' ? 'active' : '' }}" data-method="dana">
                    DANA
                    <small>E-Wallet</small>
                </button>
            </div>

            {{-- Detail QRIS --}}
            <div class="pay-panel {{ $initialMethod === 'qris' ? 'active' : '' }}" data-panel="qris">
                <div class="qr-wrap">
                    <img src="{{ asset('assets/image.png') }}" alt="QRIS TOKO ADIT, Konter">
                    <div style="margin-top:8px;font-size:13px;font-weight:700;color:var(--navy);">TOKO ADIT, Konter</div>
                    <div style="font-size:11.5px;color:var(--muted);">NMID: ID1026656061003 · Terminal A01</div>
                    <div class="qr-actions">
                        <button type="button" class="btn-sm outline" style="padding:6px 12px;font-size:12px;" onclick="document.getElementById('qr-modal').classList.add('show')">Perbesar QR</button>
                        <a href="{{ asset('assets/image.png') }}" download="QRIS-ESert-TOKO-ADIT.png" class="btn-sm outline" style="padding:6px 12px;font-size:12px;">Unduh QRIS</a>
                    </div>
                </div>
                <div style="font-size:12px;font-weight:700;color:var(--navy);">Cara Bayar via QRIS:</div>
                <ol class="pay-steps">
                    <li>Buka aplikasi DANA, GoPay, OVO, ShopeePay, SeaBank, atau m-banking berlogo QRIS.</li>
                    <li>Scan QRIS di atas dan pastikan nama merchant <strong>TOKO ADIT, Konter</strong>.</li>
                    <li>Masukkan nominal tepat sesuai <strong>Total Pembayaran</strong> lalu konfirmasi bayar.</li>
                    <li>Screenshot bukti pembayaran dan unggah pada form di bawah.</li>
                </ol>
            </div>

            {{-- Detail SeaBank --}}
            <div class="pay-panel {{ $initialMethod === 'seabank' ? 'active' : '' }}" data-panel="seabank">
                <div class="acct-card">
                    <div>
                        <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">Bank SeaBank</div>
                        <div class="acct-num">901504350670</div>
                        <div style="font-size:12px;color:var(--text);font-weight:600;">a.n. Aditya Novirman</div>
                    </div>
                    <button type="button" class="btn-sm outline" style="padding:6px 12px;font-size:12px;" onclick="copyAccount('901504350670', this)">Salin</button>
                </div>
                <div style="font-size:12px;font-weight:700;color:var(--navy);">Cara Bayar via SeaBank:</div>
                <ol class="pay-steps">
                    <li>Transfer dari SeaBank atau bank lain (BI-FAST / transfer antarbank) ke nomor rekening <strong>901504350670</strong>.</li>
                    <li>Pastikan nama penerima tampil sebagai <strong>Aditya Novirman</strong>.</li>
                    <li>Transfer sesuai nominal paket, sertakan email akun Anda di catatan, lalu kirim konfirmasi di bawah.</li>
                </ol>
            </div>

            {{-- Detail DANA --}}
            <div class="pay-panel {{ $initialMethod === 'dana' ? 'active' : '' }}" data-panel="dana">
                <div class="acct-card">
                    <div>
                        <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;">Dompet Digital DANA</div>
                        <div class="acct-num">083829566128</div>
                        <div style="font-size:12px;color:var(--text);font-weight:600;">a.n. Aditya Novirman</div>
                    </div>
                    <button type="button" class="btn-sm outline" style="padding:6px 12px;font-size:12px;" onclick="copyAccount('083829566128', this)">Salin</button>
                </div>
                <div style="font-size:12px;font-weight:700;color:var(--navy);">Cara Bayar via DANA:</div>
                <ol class="pay-steps">
                    <li>Buka aplikasi DANA dan pilih menu <strong>Kirim</strong> ke nomor <strong>083829566128</strong>.</li>
                    <li>Pastikan nama penerima <strong>Aditya Novirman</strong> dan masukkan nominal paket.</li>
                    <li>Simpan bukti transaksi lalu kirim konfirmasi pada form di bawah ini.</li>
                </ol>
            </div>

            <form method="POST" action="{{ route('customer.langganan.order') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="payment_method" id="payment_method_input" value="{{ $initialMethod }}">

                <div style="margin-bottom:14px;">
                    <label class="form-label" for="plan-select">Paket Dipilih</label>
                    <select id="plan-select" name="subscription_plan_id" class="form-select" required>
                        @foreach($plans as $plan)
                            <option
                                value="{{ $plan->id }}"
                                data-name="{{ $plan->name }}"
                                data-days="{{ $plan->duration_days }}"
                                data-price="{{ number_format($plan->price, 0, ',', '.') }}"
                                {{ (int)$selectedPlanId === $plan->id ? 'selected' : '' }}
                            >
                                {{ $plan->name }} — Rp{{ number_format($plan->price, 0, ',', '.') }} ({{ $plan->duration_days }} hari)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label" for="payment_note">Nama Pengirim / Catatan <span style="font-weight:400;color:var(--muted);">(opsional)</span></label>
                    <input id="payment_note" type="text" name="payment_note" class="form-input" maxlength="255" placeholder="Contoh: Sudah bayar QRIS / SeaBank a.n. Budi" value="{{ old('payment_note') }}">
                </div>

                <div style="margin-bottom:18px;">
                    <label class="form-label" for="payment_proof">Bukti Pembayaran (PNG/JPG, maks 5MB) <span style="font-weight:400;color:var(--muted);">(opsional)</span></label>
                    <input id="payment_proof" type="file" name="payment_proof" class="form-input" accept=".png,.jpg,.jpeg">
                </div>

                <button type="submit" class="btn-sm navy" style="width:100%;padding:12px;">
                    Kirim Konfirmasi Pembayaran
                </button>
            </form>
        @endif
    </div>
</div>

{{-- Modal Perbesar QRIS --}}
<div id="qr-modal" class="modal-bg" onclick="if (event.target === this) this.classList.remove('show')">
    <div style="background:#ffffff;border-radius:18px;padding:24px;max-width:400px;width:100%;text-align:center;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <strong style="color:var(--navy);font-size:15px;">QRIS — TOKO ADIT, Konter</strong>
            <button type="button" onclick="document.getElementById('qr-modal').classList.remove('show')" style="font-size:22px;color:var(--muted);">&times;</button>
        </div>
        <img src="{{ asset('assets/image.png') }}" alt="QRIS TOKO ADIT, Konter" style="width:100%;border-radius:10px;border:1px solid var(--border);">
        <div style="font-size:12px;color:var(--muted);margin-top:10px;">NMID: ID1026656061003 · Terminal A01</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateOrderSummary() {
    const select = document.getElementById('plan-select');
    if (!select) return;
    const opt = select.options[select.selectedIndex];
    if (!opt) return;
    const summaryPlan = document.getElementById('summary-plan');
    const summaryPrice = document.getElementById('summary-price');
    if (summaryPlan) summaryPlan.textContent = `${opt.dataset.name} (${opt.dataset.days} hari)`;
    if (summaryPrice) summaryPrice.textContent = `Rp${opt.dataset.price}`;
}

function choosePlan(planId) {
    const select = document.getElementById('plan-select');
    if (select) {
        select.value = String(planId);
        updateOrderSummary();
    }
    document.querySelectorAll('.plan-box').forEach(el => {
        el.classList.toggle('selected', Number(el.dataset.selectPlan) === Number(planId));
    });
}

document.getElementById('plan-select')?.addEventListener('change', (e) => {
    choosePlan(e.target.value);
});

document.querySelectorAll('.pay-tab').forEach(tab => {
    tab.addEventListener('click', () => {
        const method = tab.dataset.method;
        document.getElementById('payment_method_input').value = method;
        document.querySelectorAll('.pay-tab').forEach(t => t.classList.toggle('active', t.dataset.method === method));
        document.querySelectorAll('.pay-panel').forEach(p => p.classList.toggle('active', p.dataset.panel === method));
    });
});

function copyAccount(number, btn) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(number).then(() => {
            const orig = btn.textContent;
            btn.textContent = 'Tersalin';
            setTimeout(() => { btn.textContent = orig; }, 1500);
        });
    }
}
</script>
@endpush
