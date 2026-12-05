@extends('layouts.app')
@section('title', 'Paket Langganan')
@section('page-title', 'Paket Langganan')

@push('styles')
<style>
.plan-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;margin-bottom:28px; }
.plan-card { background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:22px;transition:box-shadow .2s; }
.plan-card:hover { box-shadow:0 6px 24px rgba(15,31,75,.08); }
.plan-card.inactive { opacity:.6; }

.plan-name  { font-size:17px;font-weight:700;color:var(--text);margin-bottom:4px; }
.plan-price { font-size:22px;font-weight:800;color:var(--navy); }
.plan-price span { font-size:13px;font-weight:500;color:var(--muted); }
.plan-quota { font-size:13px;color:var(--muted);margin-top:8px; }

.plan-actions { display:flex;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid var(--border); }

.form-label { font-size:12px;font-weight:700;color:var(--text);text-transform:uppercase;letter-spacing:.4px;margin-bottom:5px;display:block; }
.form-input, .form-select { width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:9px;font-size:13px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.form-input:focus, .form-select:focus { border-color:var(--gold);background:white; }
.form-row { display:grid;grid-template-columns:1fr 1fr;gap:12px; }

.btn-sm { display:inline-flex;align-items:center;gap:5px;padding:7px 13px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.navy  { background:var(--navy);color:white; }
.btn-sm.navy:hover { background:var(--navy-light); }
.btn-sm.red   { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.btn-sm.red:hover   { background:#fee2e2; }
.btn-sm.outline { background:white;color:var(--text);border:1.5px solid var(--border); }

.badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.badge.on  { background:#dcfce7;color:#15803d; }
.badge.off { background:#f3f4f6;color:#6b7280; }

/* Modal */
.modal-bg { display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;align-items:center;justify-content:center; }
.modal-bg.show { display:flex; }
.modal-box { background:white;border-radius:18px;padding:28px;width:90%;max-width:480px; }
.modal-title { font-size:16px;font-weight:700;margin-bottom:20px; }
</style>
@endpush

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
        <h1>Paket Langganan</h1>
        <p>Kelola paket yang tersedia untuk pelanggan.</p>
    </div>
    <button onclick="openModal('modal-add')" class="btn-sm navy" style="padding:10px 20px;font-size:13px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Paket
    </button>
</div>

@if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px;color:#15803d;">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:13px 18px;margin-bottom:20px;font-size:13px;color:#b91c1c;">{{ $errors->first() }}</div>
@endif

<div class="plan-grid">
    @forelse($plans as $p)
    <div class="plan-card {{ !$p->is_active ? 'inactive' : '' }}">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;">
            <div>
                <div class="plan-name">{{ $p->name }}</div>
                @if($p->description)
                    <div style="font-size:12px;color:var(--muted);margin-top:2px;">{{ $p->description }}</div>
                @endif
            </div>
            <span class="badge {{ $p->is_active ? 'on' : 'off' }}">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span>
        </div>
        <div class="plan-price">
            Rp{{ number_format($p->price, 0, ',', '.') }}
            <span>/ {{ $p->duration_days }} hari</span>
        </div>
        <div class="plan-quota">{{ number_format($p->quota_per_month) }} sertifikat / bulan</div>
        <div style="font-size:12px;color:var(--muted);margin-top:4px;">Digunakan oleh {{ $p->subscriptions()->where('status','active')->count() }} pelanggan aktif</div>

        <div class="plan-actions">
            <button
                type="button"
                class="btn-sm outline js-edit-plan"
                data-id="{{ $p->id }}"
                data-name="{{ $p->name }}"
                data-desc="{{ $p->description ?? '' }}"
                data-price="{{ (float) $p->price }}"
                data-duration="{{ $p->duration_days }}"
                data-quota="{{ $p->quota_per_month }}"
                data-active="{{ $p->is_active ? '1' : '0' }}"
                data-order="{{ $p->sort_order }}"
            >
                Edit
            </button>
            <form method="POST" action="{{ route('admin.paket.destroy', $p) }}"
                  onsubmit="return confirm('Hapus paket {{ $p->name }}? Pastikan tidak ada pelanggan aktif.');">
                @csrf @method('DELETE')
                <button type="submit" class="btn-sm red">Hapus</button>
            </form>
        </div>
    </div>
    @empty
        <div class="d-card" style="padding:40px;text-align:center;color:var(--muted);grid-column:1/-1;">
            <p style="font-size:14px;">Belum ada paket. Tambahkan paket pertama.</p>
        </div>
    @endforelse
</div>

{{-- Modal Tambah --}}
<div class="modal-bg" id="modal-add">
    <div class="modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
            <span class="modal-title" style="margin:0;">Tambah Paket</span>
            <button onclick="closeModal('modal-add')" style="background:none;border:none;cursor:pointer;font-size:20px;color:var(--muted);">&times;</button>
        </div>
        <form method="POST" action="{{ route('admin.paket.store') }}">
            @csrf
            <div style="margin-bottom:14px;">
                <label class="form-label">Nama Paket</label>
                <input type="text" name="name" class="form-input" required maxlength="100" placeholder="Contoh: Pro">
            </div>
            <div style="margin-bottom:14px;">
                <label class="form-label">Deskripsi <span style="font-weight:400;color:var(--muted);">(opsional)</span></label>
                <input type="text" name="description" class="form-input" maxlength="500">
            </div>
            <div class="form-row" style="margin-bottom:14px;">
                <div>
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" class="form-input" required min="1" step="any" placeholder="149000">
                </div>
                <div>
                    <label class="form-label">Durasi (hari)</label>
                    <input type="number" name="duration_days" class="form-input" required min="1" max="365" placeholder="30">
                </div>
            </div>
            <div class="form-row" style="margin-bottom:20px;">
                <div>
                    <label class="form-label">Kuota / Bulan</label>
                    <input type="number" name="quota_per_month" class="form-input" required min="0" placeholder="500">
                </div>
                <div>
                    <label class="form-label">Urutan</label>
                    <input type="number" name="sort_order" class="form-input" min="0" placeholder="1">
                </div>
            </div>
            <button type="submit" class="btn-sm navy" style="width:100%;justify-content:center;padding:11px;">Simpan Paket</button>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal-bg" id="modal-edit">
    <div class="modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
            <span class="modal-title" style="margin:0;">Edit Paket</span>
            <button onclick="closeModal('modal-edit')" style="background:none;border:none;cursor:pointer;font-size:20px;color:var(--muted);">&times;</button>
        </div>
        <form method="POST" id="edit-form">
            @csrf @method('PUT')
            <div style="margin-bottom:14px;">
                <label class="form-label">Nama Paket</label>
                <input type="text" name="name" id="edit-name" class="form-input" required maxlength="100">
            </div>
            <div style="margin-bottom:14px;">
                <label class="form-label">Deskripsi</label>
                <input type="text" name="description" id="edit-desc" class="form-input" maxlength="500">
            </div>
            <div class="form-row" style="margin-bottom:14px;">
                <div>
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" id="edit-price" class="form-input" required min="1" step="any">
                </div>
                <div>
                    <label class="form-label">Durasi (hari)</label>
                    <input type="number" name="duration_days" id="edit-duration" class="form-input" required min="1" max="365">
                </div>
            </div>
            <div class="form-row" style="margin-bottom:14px;">
                <div>
                    <label class="form-label">Kuota / Bulan</label>
                    <input type="number" name="quota_per_month" id="edit-quota" class="form-input" required min="0">
                </div>
                <div>
                    <label class="form-label">Urutan</label>
                    <input type="number" name="sort_order" id="edit-order" class="form-input" min="0">
                </div>
            </div>
            <div style="margin-bottom:20px;">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_active" id="edit-active" value="1">
                    <span style="font-size:13px;font-weight:600;">Paket aktif (ditampilkan ke pelanggan)</span>
                </label>
            </div>
            <button type="submit" class="btn-sm navy" style="width:100%;justify-content:center;padding:11px;">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }

document.querySelectorAll('.js-edit-plan').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit-form').action    = `/admin/paket/${btn.dataset.id}`;
        document.getElementById('edit-name').value     = btn.dataset.name;
        document.getElementById('edit-desc').value     = btn.dataset.desc;
        document.getElementById('edit-price').value    = btn.dataset.price;
        document.getElementById('edit-duration').value = btn.dataset.duration;
        document.getElementById('edit-quota').value    = btn.dataset.quota;
        document.getElementById('edit-order').value    = btn.dataset.order;
        document.getElementById('edit-active').checked = btn.dataset.active === '1';
        openModal('modal-edit');
    });
});

// Close on backdrop click
document.querySelectorAll('.modal-bg').forEach(el => {
    el.addEventListener('click', function(e) { if (e.target === this) this.classList.remove('show'); });
});
</script>
@endpush
