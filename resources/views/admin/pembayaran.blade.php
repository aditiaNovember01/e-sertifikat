@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')
@section('page-title', 'Verifikasi Pembayaran')

@push('styles')
<style>
.filter-tabs { display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap; }
.tab-link { padding:8px 14px;border-radius:9px;font-size:12px;font-weight:600;background:white;border:1.5px solid var(--border);color:var(--muted);transition:.15s; }
.tab-link.active, .tab-link:hover { border-color:var(--navy);color:var(--navy);background:#f8faff; }

.data-table { width:100%;border-collapse:collapse;min-width:760px; }
.data-table th { text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:12px 18px;border-bottom:1px solid var(--border);white-space:nowrap; }
.data-table td { padding:13px 18px;font-size:13px;border-bottom:1px solid #f3f4f6;vertical-align:middle; }
.data-table tr:last-child td { border-bottom:none; }

.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.pending   { background:#fef9c3;color:#854d0e; }
.badge.approved  { background:#dcfce7;color:#15803d; }
.badge.rejected  { background:#fee2e2;color:#991b1b; }
.badge.cancelled { background:#f3f4f6;color:#6b7280; }

.btn-sm { display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.green { background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0; }
.btn-sm.green:hover { background:#dcfce7; }
.btn-sm.red { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.btn-sm.red:hover { background:#fee2e2; }
.btn-sm.outline { background:white;color:var(--text);border:1.5px solid var(--border); }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Verifikasi Pembayaran</h1>
    <p>Setujui atau tolak konfirmasi transfer bank pelanggan ({{ $pendingCount }} menunggu verifikasi).</p>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<div class="filter-tabs">
    <a href="{{ route('admin.pembayaran') }}" class="tab-link {{ !$status ? 'active' : '' }}">Semua</a>
    <a href="{{ route('admin.pembayaran', ['status' => 'pending']) }}" class="tab-link {{ $status === 'pending' ? 'active' : '' }}">Menunggu ({{ $pendingCount }})</a>
    <a href="{{ route('admin.pembayaran', ['status' => 'approved']) }}" class="tab-link {{ $status === 'approved' ? 'active' : '' }}">Disetujui</a>
    <a href="{{ route('admin.pembayaran', ['status' => 'rejected']) }}" class="tab-link {{ $status === 'rejected' ? 'active' : '' }}">Ditolak</a>
</div>

<div class="d-card">
    <div style="overflow-x:auto;">
        @if($orders->isEmpty())
            <div style="padding:48px;text-align:center;color:var(--muted);font-size:14px;">Belum ada pesanan pembayaran.</div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Paket</th>
                        <th>Nominal</th>
                        <th>Catatan / Bukti</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $order->user->name }}</div>
                            <div style="font-size:12px;color:var(--muted);">{{ $order->user->email }}</div>
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ $order->plan->name }}</div>
                            <div style="font-size:11px;color:var(--muted);">{{ $order->plan->duration_days }} hari · {{ number_format($order->plan->quota_per_month) }} kuota</div>
                        </td>
                        <td style="font-weight:700;">Rp{{ number_format($order->amount, 0, ',', '.') }}</td>
                        <td style="font-size:12px;color:var(--muted);max-width:220px;">
                            <div style="font-weight:600;color:var(--navy);text-transform:uppercase;font-size:11px;margin-bottom:2px;">
                                {{ match($order->payment_method) {
                                    'qris' => 'QRIS (TOKO ADIT, Konter)',
                                    'dana' => 'DANA (083829566128)',
                                    'seabank' => 'SeaBank (901504350670)',
                                    default => 'Transfer Bank'
                                } }}
                            </div>
                            @if($order->payment_note)
                                <div>{{ $order->payment_note }}</div>
                            @endif
                            @if($order->payment_proof_path)
                                <a href="{{ route('admin.pembayaran.proof', $order) }}" target="_blank" style="color:var(--navy);font-weight:600;">Lihat Bukti Transfer</a>
                            @elseif(!$order->payment_note)
                                —
                            @endif
                        </td>
                        <td><span class="badge {{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td style="font-size:12px;color:var(--muted);white-space:nowrap;">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if($order->status === 'pending')
                                <div style="display:flex;gap:6px;">
                                    <form method="POST" action="{{ route('admin.pembayaran.approve', $order) }}" onsubmit="return confirm('Setujui pembayaran dan aktifkan langganan?');">
                                        @csrf
                                        <button type="submit" class="btn-sm green">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pembayaran.reject', $order) }}" onsubmit="return confirm('Tolak pembayaran ini?');">
                                        @csrf
                                        <button type="submit" class="btn-sm red">Tolak</button>
                                    </form>
                                </div>
                            @else
                                <span style="font-size:12px;color:var(--muted);">
                                    {{ $order->reviewer?->name ?? '—' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @if($orders->hasPages())
        <div style="padding:14px 18px;border-top:1px solid var(--border);">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
