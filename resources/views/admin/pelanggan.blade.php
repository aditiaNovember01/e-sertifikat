@extends('layouts.app')
@section('title', 'Kelola Pelanggan')
@section('page-title', 'Kelola Pelanggan')

@push('styles')
<style>
.search-bar { display:flex;gap:12px;align-items:center;margin-bottom:20px; }
.search-input { flex:1;max-width:360px;padding:10px 14px;border:1.5px solid var(--border);border-radius:10px;font-size:13px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.search-input:focus { border-color:var(--gold); }

.table-wrap { overflow-x:auto; }
.data-table { width:100%;border-collapse:collapse;min-width:700px; }
.data-table th { text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:12px 18px;border-bottom:1px solid var(--border);white-space:nowrap; }
.data-table td { padding:13px 18px;font-size:13px;border-bottom:1px solid #f3f4f6;vertical-align:middle; }
.data-table tr:last-child td { border-bottom:none; }
.data-table tr:hover td { background:#fafbff; }

.avatar-sm { width:34px;height:34px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--navy);overflow:hidden;flex-shrink:0; }
.avatar-sm img { width:100%;height:100%;object-fit:cover; }

.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.aktif    { background:#dcfce7;color:#15803d; }
.badge.nonaktif { background:#fee2e2;color:#991b1b; }
.badge.sub-on   { background:rgba(200,168,75,.15);color:#92700e; }
.badge.sub-off  { background:#f3f4f6;color:#6b7280; }

.btn-sm { display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.navy { background:var(--navy);color:white; }
.btn-sm.navy:hover { background:var(--navy-light); }
.btn-sm.red  { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.btn-sm.red:hover { background:#fee2e2; }
.btn-sm.green { background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0; }
.btn-sm.green:hover { background:#dcfce7; }
.btn-sm.outline { background:white;color:var(--text);border:1.5px solid var(--border); }
.btn-sm.outline:hover { border-color:var(--navy);color:var(--navy); }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Kelola Pelanggan</h1>
    <p>Aktifkan, nonaktifkan, dan pantau akun pelanggan.</p>
</div>

@if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px;color:#15803d;">{{ session('success') }}</div>
@endif

<form method="GET" action="{{ route('admin.pelanggan') }}" class="search-bar">
    <input type="text" name="q" class="search-input" placeholder="Cari nama, email, atau WhatsApp..." value="{{ $search }}">
    <button type="submit" class="btn-sm navy">Cari</button>
    @if($search)
        <a href="{{ route('admin.pelanggan') }}" class="btn-sm outline">Reset</a>
    @endif
</form>

<div class="d-card">
    <div class="table-wrap">
        @if($users->isEmpty())
            <div style="text-align:center;padding:48px;color:var(--muted);">
                <p style="font-size:14px;">Tidak ada pelanggan ditemukan.</p>
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Daftar</th>
                        <th>Langganan</th>
                        <th>Kuota Bulan Ini</th>
                        <th>Status Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="avatar-sm">
                                    @if($u->avatar)<img src="{{ $u->avatar }}" alt="">@else{{ strtoupper(substr($u->name,0,1)) }}@endif
                                </div>
                                <div>
                                    <div style="font-weight:600;">{{ $u->name }}</div>
                                    <div style="font-size:12px;color:var(--muted);">
                                        {{ $u->email }}
                                        @if($u->whatsapp) · +{{ $u->whatsapp }} @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td style="color:var(--muted);font-size:12px;white-space:nowrap;">{{ $u->created_at->format('d M Y') }}</td>
                        <td>
                            @if($u->activeSubscription)
                                <span class="badge sub-on">{{ $u->activeSubscription->plan->name }}</span>
                                <div style="font-size:11px;color:var(--muted);margin-top:3px;">s/d {{ $u->activeSubscription->ends_at->format('d M Y') }}</div>
                            @else
                                <span class="badge sub-off">Tidak aktif</span>
                            @endif
                        </td>
                        <td style="font-size:13px;">
                            @if($u->activeSubscription)
                                {{ number_format($u->activeSubscription->quota_used_this_month) }}
                                / {{ number_format($u->activeSubscription->plan->quota_per_month) }}
                            @else
                                <span style="color:var(--muted);">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $u->is_active ? 'aktif' : 'nonaktif' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;align-items:center;">
                                <a href="{{ route('admin.pelanggan.show', $u) }}" class="btn-sm outline">Detail</a>
                                <form method="POST" action="{{ route('admin.pelanggan.toggle', $u) }}"
                                      onsubmit="return confirm('{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $u->name }}?');">
                                    @csrf
                                    <button type="submit" class="btn-sm {{ $u->is_active ? 'red' : 'green' }}">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    @if($users->hasPages())
        <div style="padding:14px 18px;border-top:1px solid var(--border);">{{ $users->links() }}</div>
    @endif
</div>
@endsection
