@extends('layouts.app')
@section('title', 'Riwayat Generate')
@section('page-title', 'Riwayat Generate')

@push('styles')
<style>
.filter-bar { display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:20px; }
.filter-input { padding:9px 14px;border:1.5px solid var(--border);border-radius:9px;font-size:13px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.filter-input:focus { border-color:var(--gold); }

.jobs-table { width:100%;border-collapse:collapse; }
.jobs-table th { text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:12px 20px;border-bottom:1px solid var(--border);white-space:nowrap; }
.jobs-table td { padding:14px 20px;font-size:13px;border-bottom:1px solid #f3f4f6;vertical-align:middle; }
.jobs-table tr:last-child td { border-bottom:none; }
.jobs-table tr:hover td { background:#fafbff; }

.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.done    { background:#dcfce7;color:#15803d; }
.badge.partial { background:#fef9c3;color:#854d0e; }
.badge.failed  { background:#fee2e2;color:#991b1b; }
.badge.processing,.badge.pending { background:#e0f2fe;color:#0369a1; }
.badge.single { background:rgba(15,31,75,.07);color:var(--navy); }
.badge.bulk   { background:rgba(200,168,75,.12);color:#92700e; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Riwayat Generate</h1>
    <p>Semua riwayat proses generate sertifikat Anda.</p>
</div>

@if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:14px;color:#15803d;">
        {{ session('success') }}
    </div>
@endif

<div class="d-card">
    @if($jobs->isEmpty())
        <div style="text-align:center;padding:60px 20px;color:var(--muted);">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 14px;display:block;color:#d1d5db;" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            <p style="font-size:15px;font-weight:600;margin-bottom:6px;">Belum ada riwayat generate</p>
            <p style="font-size:13px;">
                <a href="{{ route('customer.sertifikat') }}" style="color:var(--navy);font-weight:600;">Mulai generate sertifikat &rarr;</a>
            </p>
        </div>
    @else
        <table class="jobs-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Template</th>
                    <th>Tipe</th>
                    <th>Berhasil</th>
                    <th>Gagal</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $i => $job)
                <tr>
                    <td style="color:var(--muted);font-size:12px;">{{ $jobs->firstItem() + $i }}</td>
                    <td style="font-weight:600;max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $job->template_name }}
                    </td>
                    <td><span class="badge {{ $job->type }}">{{ $job->type_label }}</span></td>
                    <td style="color:#059669;font-weight:600;">{{ number_format($job->success_count) }}</td>
                    <td style="color:{{ $job->failed_count > 0 ? '#dc2626' : 'var(--muted)' }};">
                        {{ $job->failed_count > 0 ? number_format($job->failed_count) : '—' }}
                    </td>
                    <td><span class="badge {{ $job->status }}">{{ $job->status_label }}</span></td>
                    <td style="color:var(--muted);white-space:nowrap;font-size:12px;">
                        {{ $job->created_at->format('d M Y') }}<br>
                        <span style="font-size:11px;">{{ $job->created_at->format('H:i') }}</span>
                    </td>
                    <td>
                        @if($job->output_zip && file_exists($job->output_zip))
                            <a href="{{ route('customer.riwayat.download', $job) }}"
                               style="font-size:12px;font-weight:600;color:var(--navy);white-space:nowrap;">
                                {{ $job->type === 'single' ? 'Download PNG' : 'Download ZIP' }}
                            </a>
                        @elseif($job->failed_names)
                            <button onclick="showFailed({{ json_encode($job->failed_names) }})"
                                    style="font-size:12px;font-weight:600;color:#dc2626;background:none;border:none;cursor:pointer;padding:0;">
                                Lihat gagal
                            </button>
                        @else
                            <span style="font-size:12px;color:var(--muted);">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="padding:16px 20px;border-top:1px solid var(--border);">
            {{ $jobs->links() }}
        </div>
    @endif
</div>

{{-- Modal nama gagal --}}
<div id="modal-failed" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:16px;padding:28px;max-width:400px;width:90%;max-height:80vh;overflow-y:auto;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
            <span style="font-size:15px;font-weight:700;">Nama yang Gagal</span>
            <button onclick="document.getElementById('modal-failed').style.display='none'"
                    style="background:none;border:none;cursor:pointer;font-size:20px;color:var(--muted);">&times;</button>
        </div>
        <ul id="failed-list" style="list-style:none;padding:0;display:flex;flex-direction:column;gap:8px;"></ul>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showFailed(names) {
    const list = document.getElementById('failed-list');
    list.innerHTML = names.map(n =>
        `<li style="padding:8px 12px;background:#fef2f2;border-radius:8px;font-size:13px;color:#991b1b;">${n}</li>`
    ).join('');
    document.getElementById('modal-failed').style.display = 'flex';
}
</script>
@endpush
