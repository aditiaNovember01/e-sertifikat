@extends('layouts.app')
@section('title', 'Edit Template Publik')
@section('page-title', 'Edit Template Publik')

@push('styles')
<style>
.editor-layout { display:grid;grid-template-columns:320px 1fr;gap:24px;align-items:start; }
@media(max-width:900px){ .editor-layout { grid-template-columns:1fr; } }

.form-label { font-size:12px;font-weight:700;color:var(--text);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;display:block; }
.form-input,.form-select { width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:9px;font-size:13px;font-family:inherit;color:var(--text);background:#fafbff;outline:none;transition:.2s; }
.form-input:focus,.form-select:focus { border-color:var(--gold);background:white; }

.canvas-wrap {
    position:relative;border-radius:14px;overflow:hidden;
    border:1px solid var(--border);background:#e5e7eb;
}
.canvas-wrap img#bg-preview { width:100%;display:block;user-select:none; }

.text-handle {
    position:absolute;cursor:move;
    display:flex;align-items:center;justify-content:center;
    min-width:40px;padding:4px 8px;
    transform:translate(-50%,-50%);
    border:2px dashed rgba(200,168,75,.8);
    border-radius:6px;background:rgba(255,255,255,.15);
    white-space:nowrap;user-select:none;
}
.text-handle.selected { border-color:var(--gold);background:rgba(255,255,255,.3); }

.element-list { display:flex;flex-direction:column;gap:8px; }
.element-item {
    background:#f8faff;border:1.5px solid var(--border);border-radius:10px;
    padding:12px;cursor:pointer;transition:.15s;
}
.element-item:hover,.element-item.active { border-color:var(--gold);background:#fffbf0; }
.element-item-label { font-size:12px;font-weight:700;color:var(--text); }
.element-item-meta  { font-size:11px;color:var(--muted);margin-top:2px; }

.btn-sm { display:inline-flex;align-items:center;gap:5px;padding:7px 13px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;border:none;font-family:inherit;transition:.15s;text-decoration:none; }
.btn-sm.navy { background:var(--navy);color:white; }
.btn-sm.navy:hover { background:var(--navy-light); }
.btn-sm.red { background:#fef2f2;color:#dc2626;border:1px solid #fecaca; }
.btn-sm.red:hover { background:#fee2e2; }
.btn-sm.outline { background:white;color:var(--text);border:1.5px solid var(--border); }
.btn-sm.outline:hover { border-color:var(--navy);color:var(--navy); }
</style>
@endpush

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
    <div>
        <h1 style="font-size:20px;font-weight:700;">Edit Template Publik</h1>
        <p style="color:var(--muted);font-size:13px;margin-top:4px;">Perubahan tidak mempengaruhi salinan template yang sudah dibuat pelanggan.</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;">
        <a href="{{ route('admin.template-publik') }}" class="btn-sm outline">Kembali</a>
        <button id="btn-save" class="btn-sm navy">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Simpan Perubahan
        </button>
    </div>
</div>

@if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#15803d;">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#b91c1c;">{{ $errors->first() }}</div>
@endif

<div class="editor-layout">

    {{-- Left: Controls --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        <div class="d-card" style="padding:18px;">
            <label class="form-label">Nama Template</label>
            <input type="text" id="input-tpl-name" class="form-input" value="{{ $template->name }}" maxlength="100">
        </div>

        <div class="d-card" style="padding:18px;">
            <div style="font-size:13px;font-weight:700;margin-bottom:12px;">Background (PNG/JPG, maks 10MB)</div>
            <form method="POST" action="{{ route('admin.template-publik.update-bg', $template) }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="background" id="bg-file" accept=".png,.jpg,.jpeg" style="display:none;">
                <div style="display:flex;gap:8px;">
                    <button type="button" class="btn-sm outline" style="flex:1;justify-content:center;" onclick="document.getElementById('bg-file').click()">
                        Ganti Background
                    </button>
                    <button type="submit" id="btn-bg-submit" class="btn-sm navy" style="display:none;">Upload</button>
                </div>
                <div id="bg-chosen" style="font-size:11px;color:var(--gold);margin-top:6px;display:none;"></div>
            </form>
        </div>

        <div class="d-card" style="padding:18px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <span style="font-size:13px;font-weight:700;">Elemen Teks</span>
                <button type="button" onclick="addElement()" class="btn-sm navy" style="padding:5px 10px;font-size:11px;">+ Tambah</button>
            </div>
            <div class="element-list" id="element-list"></div>
        </div>

        <div class="d-card" style="padding:18px;display:none;" id="prop-panel">
            <div style="font-size:13px;font-weight:700;margin-bottom:14px;">Properti Teks</div>

            <div style="margin-bottom:12px;">
                <label class="form-label">Teks Pratinjau</label>
                <input type="text" class="form-input" id="prop-text" maxlength="100" placeholder="Nama Peserta">
            </div>

            <div style="margin-bottom:12px;">
                <label class="form-label">Font</label>
                <select class="form-select" id="prop-font">
                    @foreach($fonts as $f)
                        <option value="{{ $f }}">{{ str_replace('-', ' ', $f) }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:12px;">
                <label class="form-label">Ukuran (8–200)</label>
                <input type="number" class="form-input" id="prop-size" min="8" max="200" step="2">
            </div>

            <div style="margin-bottom:12px;">
                <label class="form-label">Warna</label>
                <div style="display:flex;align-items:center;gap:10px;">
                    <input type="color" id="prop-color" style="width:40px;height:36px;border:none;border-radius:8px;cursor:pointer;">
                    <input type="text" class="form-input" id="prop-color-hex" style="font-family:monospace;font-size:13px;" maxlength="7">
                </div>
            </div>

            <div style="margin-bottom:12px;">
                <label class="form-label">Align</label>
                <select class="form-select" id="prop-align">
                    <option value="center">Center</option>
                    <option value="left">Left</option>
                    <option value="right">Right</option>
                </select>
            </div>

            <div>
                <label class="form-label">Posisi X (%)</label>
                <input type="range" id="prop-x" min="0" max="100" step="0.5" style="width:100%;">
                <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--muted);">
                    <span>0%</span><span id="prop-x-val"></span><span>100%</span>
                </div>
            </div>
            <div style="margin-top:12px;">
                <label class="form-label">Posisi Y (%)</label>
                <input type="range" id="prop-y" min="0" max="100" step="0.5" style="width:100%;">
                <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--muted);">
                    <span>0%</span><span id="prop-y-val"></span><span>100%</span>
                </div>
            </div>

            <button type="button" onclick="deleteSelected()" class="btn-sm red" style="margin-top:14px;width:100%;justify-content:center;">Hapus Elemen</button>
        </div>

    </div>

    {{-- Right: Canvas --}}
    <div class="d-card" style="overflow:hidden;">
        <div class="d-card-header">
            <span class="d-card-title">Preview Canvas</span>
            <span style="font-size:12px;color:var(--muted);">Klik atau geser elemen untuk mengatur posisi</span>
        </div>
        <div style="padding:16px;">
            <div class="canvas-wrap" id="canvas-wrap">
                <img id="bg-preview" src="{{ route('admin.template-publik.preview', $template) }}" alt="{{ $template->name }}">
            </div>
        </div>
    </div>

</div>

<form id="save-form" method="POST" action="{{ route('admin.template-publik.update', $template) }}" style="display:none;">
    @csrf @method('PUT')
    <input type="hidden" name="name" id="save-name">
    <input type="hidden" name="text_elements" id="save-elements">
</form>
@endsection

@push('scripts')
<script>
let elements = @json($template->text_elements ?? []);
let selectedIdx = elements.length > 0 ? 0 : null;

function render() {
    renderList();
    renderHandles();
}

function renderList() {
    const list = document.getElementById('element-list');
    list.innerHTML = '';
    if (elements.length === 0) {
        list.innerHTML = '<p style="font-size:13px;color:var(--muted);text-align:center;padding:12px;">Belum ada elemen. Klik "+ Tambah".</p>';
        return;
    }
    elements.forEach((el, i) => {
        const div = document.createElement('div');
        div.className = 'element-item' + (selectedIdx === i ? ' active' : '');
        const title = document.createElement('div');
        title.className = 'element-item-label';
        title.textContent = el.type === 'name' ? 'Nama Peserta' : (el.text || 'Teks');
        const meta = document.createElement('div');
        meta.className = 'element-item-meta';
        meta.textContent = `${(el.font || '').replace('-', ' ')} · ${el.size}px · ${Number(el.x_pct).toFixed(1)}%, ${Number(el.y_pct).toFixed(1)}%`;
        div.appendChild(title);
        div.appendChild(meta);
        div.onclick = () => selectElement(i);
        list.appendChild(div);
    });
}

function renderHandles() {
    const wrap = document.getElementById('canvas-wrap');
    wrap.querySelectorAll('.text-handle').forEach(h => h.remove());
    const img = document.getElementById('bg-preview');
    const W = img.offsetWidth, H = img.offsetHeight;
    if (!W || !H) return;

    elements.forEach((el, i) => {
        const handle = document.createElement('div');
        handle.className = 'text-handle' + (selectedIdx === i ? ' selected' : '');
        handle.style.left = (el.x_pct / 100 * W) + 'px';
        handle.style.top = (el.y_pct / 100 * H) + 'px';
        handle.style.fontSize = Math.max(10, (el.size / 150 * 20)) + 'px';
        handle.style.color = el.color || '#000';
        handle.style.fontFamily = (el.font || '').includes('Italianno') ? 'cursive' : 'serif';
        handle.textContent = el.type === 'name' ? 'Nama Peserta' : (el.text || 'Teks');
        handle.onclick = () => selectElement(i);
        makeDraggable(handle, i);
        wrap.appendChild(handle);
    });
}

function makeDraggable(el, idx) {
    let sx, sy, ox, oy;
    el.addEventListener('mousedown', e => {
        e.preventDefault();
        selectElement(idx);
        const img = document.getElementById('bg-preview');
        sx = e.clientX;
        sy = e.clientY;
        ox = elements[idx].x_pct / 100 * img.offsetWidth;
        oy = elements[idx].y_pct / 100 * img.offsetHeight;

        const onMove = e2 => {
            const nx = ox + (e2.clientX - sx);
            const ny = oy + (e2.clientY - sy);
            elements[idx].x_pct = Math.max(0, Math.min(100, nx / img.offsetWidth * 100));
            elements[idx].y_pct = Math.max(0, Math.min(100, ny / img.offsetHeight * 100));
            render();
            syncProps();
        };
        const onUp = () => {
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
        };
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onUp);
    });
}

function selectElement(i) {
    selectedIdx = i;
    document.getElementById('prop-panel').style.display = 'block';
    syncProps();
    render();
}

function syncProps() {
    if (selectedIdx === null || !elements[selectedIdx]) return;
    const el = elements[selectedIdx];
    const propText = document.getElementById('prop-text');
    propText.value = el.type === 'name' ? 'Nama Peserta' : (el.text || '');
    propText.disabled = el.type === 'name';
    document.getElementById('prop-font').value = el.font || 'Italianno-Regular';
    document.getElementById('prop-size').value = el.size || 100;
    document.getElementById('prop-align').value = el.align || 'center';
    document.getElementById('prop-x').value = el.x_pct ?? 50;
    document.getElementById('prop-y').value = el.y_pct ?? 45;
    document.getElementById('prop-x-val').textContent = Number(el.x_pct ?? 50).toFixed(1) + '%';
    document.getElementById('prop-y-val').textContent = Number(el.y_pct ?? 45).toFixed(1) + '%';
    const c = el.color || '#0d1b3e';
    document.getElementById('prop-color').value = c;
    document.getElementById('prop-color-hex').value = c;
}

document.getElementById('prop-text').addEventListener('input', function() {
    if (selectedIdx === null || elements[selectedIdx].type === 'name') return;
    elements[selectedIdx].text = this.value;
    render();
});

['prop-font', 'prop-size', 'prop-align'].forEach(id => {
    document.getElementById(id).addEventListener('input', function() {
        if (selectedIdx === null) return;
        const key = { 'prop-font': 'font', 'prop-size': 'size', 'prop-align': 'align' }[id];
        elements[selectedIdx][key] = id === 'prop-size' ? (parseInt(this.value, 10) || 16) : this.value;
        render();
    });
});

['prop-x', 'prop-y'].forEach(id => {
    document.getElementById(id).addEventListener('input', function() {
        if (selectedIdx === null) return;
        const key = id === 'prop-x' ? 'x_pct' : 'y_pct';
        elements[selectedIdx][key] = parseFloat(this.value);
        document.getElementById(id + '-val').textContent = parseFloat(this.value).toFixed(1) + '%';
        render();
    });
});

document.getElementById('prop-color').addEventListener('input', function() {
    if (selectedIdx === null) return;
    elements[selectedIdx].color = this.value;
    document.getElementById('prop-color-hex').value = this.value;
    render();
});

document.getElementById('prop-color-hex').addEventListener('input', function() {
    if (selectedIdx === null || !/^#[0-9a-fA-F]{6}$/.test(this.value)) return;
    elements[selectedIdx].color = this.value;
    document.getElementById('prop-color').value = this.value;
    render();
});

function addElement() {
    if (elements.length >= 10) {
        alert('Maksimal 10 elemen teks.');
        return;
    }
    elements.push({
        type: 'text',
        text: 'Teks Baru',
        x_pct: 50,
        y_pct: 60,
        font: 'Italianno-Regular',
        size: 60,
        color: '#0d1b3e',
        align: 'center',
    });
    selectElement(elements.length - 1);
}

function deleteSelected() {
    if (selectedIdx === null) return;
    if (!confirm('Hapus elemen ini?')) return;
    elements.splice(selectedIdx, 1);
    selectedIdx = elements.length > 0 ? 0 : null;
    if (selectedIdx !== null) {
        syncProps();
    } else {
        document.getElementById('prop-panel').style.display = 'none';
    }
    render();
}

document.getElementById('btn-save').addEventListener('click', function() {
    document.getElementById('save-name').value = document.getElementById('input-tpl-name').value;
    document.getElementById('save-elements').value = JSON.stringify(elements);
    document.getElementById('save-form').submit();
});

document.getElementById('bg-file').addEventListener('change', function() {
    if (!this.files.length) return;
    document.getElementById('bg-chosen').textContent = this.files[0].name;
    document.getElementById('bg-chosen').style.display = 'block';
    document.getElementById('btn-bg-submit').style.display = '';
});

if (selectedIdx !== null) {
    document.getElementById('prop-panel').style.display = 'block';
    syncProps();
}
render();
document.getElementById('bg-preview').addEventListener('load', render);
window.addEventListener('resize', render);
</script>
@endpush
