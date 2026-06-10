@extends('backend.layouts.app')

@section('title', 'Products')

@section('content')

<div class="row pt-3">
    <div class="col-xl-12">
        <div class="card border-0 shadow-sm" style="border-radius:14px;">

            {{-- ── HEADER ──────────────────────────────────────────────── --}}
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3 px-4 flex-wrap gap-2"
                style="border-radius:14px 14px 0 0;">
                <div>
                    <div class="d-flex align-items-center gap-1 mb-1" style="font-size:.78rem;color:#9ca3af;">
                        <i class="bx bx-home" style="font-size:.7rem;"></i>
                        <span>Admin</span><span>/</span>
                        <span class="fw-semibold" style="color:#374151;">Products</span>
                    </div>
                    <h4 class="card-title mb-0 fw-semibold">
                        <i class="bx bx-package text-primary me-2"></i>Products
                    </h4>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-sm px-3"
                        data-bs-toggle="modal" data-bs-target="#createProductModal">
                        <i class="bx bx-plus me-1"></i> Add New Product
                    </button>
                </div>
            </div>

            {{-- ── STAT CARDS ──────────────────────────────────────────── --}}
            <div class="row g-3 px-4 pt-3 pb-2">
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card stat-primary mb-0">
                        <div class="card-body d-flex align-items-center py-3">
                            <div class="stat-icon"><i class="bx bx-package"></i></div>
                            <div class="ms-3">
                                <h4 class="mb-0 fw-semibold" id="statTotal">0</h4>
                                <span class="stat-label">Total Products</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card stat-success mb-0">
                        <div class="card-body d-flex align-items-center py-3">
                            <div class="stat-icon"><i class="bx bx-check-circle"></i></div>
                            <div class="ms-3">
                                <h4 class="mb-0 fw-semibold" id="statActive">0</h4>
                                <span class="stat-label">Active</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card stat-warning mb-0">
                        <div class="card-body d-flex align-items-center py-3">
                            <div class="stat-icon"><i class="bx bx-git-branch"></i></div>
                            <div class="ms-3">
                                <h4 class="mb-0 fw-semibold" id="statVariant">0</h4>
                                <span class="stat-label">Variant Products</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card stat-danger mb-0">
                        <div class="card-body d-flex align-items-center py-3">
                            <div class="stat-icon"><i class="bx bx-x-circle"></i></div>
                            <div class="ms-3">
                                <h4 class="mb-0 fw-semibold" id="statInactive">0</h4>
                                <span class="stat-label">Inactive</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── FILTERS ──────────────────────────────────────────────── --}}
            <div class="px-4 pt-3 pb-2">
                <div class="card bg-light border-0" style="border-radius:12px;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bx bx-filter-alt" style="color:#6366f1;"></i>
                            <span class="fw-semibold" style="font-size:.9rem;">Filter Products</span>
                        </div>
                        <form id="filterForm" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Search</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="bx bx-search" style="color:#9ca3af;"></i>
                                    </span>
                                    <input type="text" class="form-control form-control-sm border-start-0"
                                        id="searchInput" placeholder="Product name…">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Category</label>
                                <select class="form-select form-select-sm" id="categoryFilter">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold">Status</label>
                                <select class="form-select form-select-sm" id="statusFilter">
                                    <option value="">All Statuses</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm px-3">
                                        <i class="bx bx-filter me-1"></i>Apply
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="resetFiltersBtn">
                                        <i class="bx bx-reset"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ── TABLE CONTAINER ─────────────────────────────────────── --}}
            <div class="card-body p-4">
                <div id="productsTableContainer">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted small">Loading products…</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     CREATE PRODUCT MODAL
═══════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header px-4 py-3" style="background:#6366f1;">
                <h5 class="modal-title fw-semibold text-white mb-0" id="createProductModalLabel">
                    <i class="bx bx-plus-circle me-2"></i>Add New Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="createProductForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body p-0">
                    @include('backend.admin.products.partials._product_form', ['mode' => 'create', 'product' => null, 'categories' => $categories])
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3">
                    <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">
                        <i class="bx bx-x me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm px-3" id="createSubmitBtn">
                        <i class="bx bx-save me-1"></i>Create Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit modal loads dynamically --}}
<div id="editModalContainer"></div>

{{-- Icon Picker Modal (shared) --}}
<div class="modal fade" id="iconPickerModal" tabindex="-1" aria-hidden="true" style="z-index:1060;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title fw-semibold mb-0"><i class="bx bx-grid-alt me-2 text-primary"></i>Choose an Icon</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <input type="text" id="iconSearch" class="form-control form-control-sm mb-3" placeholder="Search icons…">
                <div id="iconGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(64px,1fr));gap:.5rem;max-height:380px;overflow-y:auto;"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* ── Stat cards ──────────────────────────────────────────────── */
    .stat-card { border:0; border-radius:14px; transition:all .25s ease; cursor:default; }
    .stat-card:hover { transform:translateY(-3px); box-shadow:0 10px 28px rgba(0,0,0,.08); }
    .stat-icon  { width:48px; height:48px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:20px; color:#fff; flex-shrink:0; }
    .stat-primary  { background:rgba(13,110,253,.08); }   .stat-primary  .stat-icon { background:#0d6efd; }
    .stat-success  { background:rgba(25,135,84,.08); }    .stat-success  .stat-icon { background:#198754; }
    .stat-warning  { background:rgba(255,193,7,.15); }    .stat-warning  .stat-icon { background:#ffc107; color:#212529; }
    .stat-danger   { background:rgba(220,53,69,.12); }    .stat-danger   .stat-icon { background:#dc3545; }
    .stat-label    { font-size:.82rem; color:#6c757d; }

    /* ── Table badges ────────────────────────────────────────────── */
    .product-thumb { width:44px; height:44px; border-radius:8px; object-fit:cover; border:1px solid #e2e8f0; }
    .product-thumb-placeholder { width:44px; height:44px; border-radius:8px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; color:#94a3b8; font-size:1.1rem; }
    .badge-cat     { background:rgba(99,102,241,.1); color:#4f46e5; border:1px solid rgba(99,102,241,.2); font-size:.72rem; font-weight:500; }
    .badge-simple  { background:rgba(59,130,246,.1); color:#1e40af; border:1px solid rgba(59,130,246,.2); font-size:.72rem; font-weight:500; }
    .badge-variant { background:rgba(245,158,11,.12); color:#92400e; border:1px solid rgba(245,158,11,.25); font-size:.72rem; font-weight:500; }
    .badge-active  { background:rgba(25,135,84,.1); color:#166534; border:1px solid rgba(25,135,84,.2); font-size:.72rem; font-weight:500; }
    .badge-inactive{ background:rgba(107,114,128,.1); color:#374151; border:1px solid rgba(107,114,128,.2); font-size:.72rem; font-weight:500; }
    .table > :not(caption) > * > * { padding:.85rem .75rem; vertical-align:middle; }

    /* ── Form shared ─────────────────────────────────────────────── */
    .form-section {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .form-section:last-child { border-bottom: none; }
    .section-title {
        font-size: .78rem;
        font-weight: 700;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: .4rem;
    }
    .section-title i { font-size: 1rem; color: #6366f1; }

    /* ── Mode toggle ─────────────────────────────────────────────── */
    .mode-toggle-wrap { display:flex; gap:.5rem; margin-bottom:1rem; }
    .mode-btn {
        flex:1; border:2px solid #e2e8f0; border-radius:10px; background:#fff;
        font-size:.8rem; font-weight:600; cursor:pointer; transition:all .15s;
        color:#6c757d; padding:.55rem .75rem; text-align:left;
    }
    .mode-btn .mode-btn-title { display:block; font-size:.82rem; font-weight:700; }
    .mode-btn .mode-btn-sub   { display:block; font-size:.68rem; font-weight:400; opacity:.7; margin-top:.1rem; }
    .mode-btn.active { border-color:#6366f1; background:#ede9fe; color:#4f46e5; }
    .mode-btn:hover:not(.active) { background:#f8fafc; border-color:#c7d2fe; }

    /* ── Repeater rows ───────────────────────────────────────────── */
    .rep-row {
        display:flex; align-items:center; gap:.5rem;
        background:#f8faff; border:1px solid #e8eaf6;
        border-radius:8px; padding:.45rem .6rem;
        margin-bottom:.4rem; transition:box-shadow .15s;
    }
    .rep-row:hover { box-shadow:0 2px 8px rgba(99,102,241,.09); }
    .rep-row-handle { color:#c7d2fe; cursor:grab; flex-shrink:0; }

    /* ── Spec chip icon btn ──────────────────────────────────────── */
    .icon-pick-btn {
        width:36px; height:31px; border:1px solid #d1d5db; border-radius:6px;
        background:#fff; display:flex; align-items:center; justify-content:center;
        cursor:pointer; flex-shrink:0; color:#6366f1; font-size:1.1rem;
        transition:all .15s;
    }
    .icon-pick-btn:hover { background:#ede9fe; border-color:#6366f1; }
    .icon-pick-btn.has-icon { background:#ede9fe; border-color:#6366f1; }

    /* ── Variant block ───────────────────────────────────────────── */
    .variant-block { border-radius:10px; border:1px solid #e2e8f0 !important; margin-bottom:.6rem; }
    .variant-block .var-header {
        display:flex; align-items:center; justify-content:space-between;
        background:#f8f9fa; border-radius:9px 9px 0 0; padding:.55rem .85rem;
        cursor:pointer; user-select:none;
    }
    .variant-block .var-body { padding:.85rem; }
    .var-chevron { transition:transform .2s; }
    .var-chevron.open { transform:rotate(180deg); }

    /* ── Image thumbs ────────────────────────────────────────────── */
    .img-thumb-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(68px,1fr)); gap:.5rem; margin-top:.6rem; }
    .img-thumb-item { position:relative; }
    .img-thumb-item img { width:100%; aspect-ratio:1/1; object-fit:cover; border-radius:7px; border:1px solid #e2e8f0; }
    .img-thumb-del {
        position:absolute; top:-4px; right:-4px; width:18px; height:18px;
        border-radius:50%; background:#dc3545; color:#fff; border:none;
        cursor:pointer; font-size:.6rem; display:flex; align-items:center; justify-content:center;
    }
    .img-primary-pip {
        position:absolute; bottom:3px; left:3px; font-size:.55rem;
        background:#6366f1; color:#fff; padding:.1rem .28rem; border-radius:3px;
    }

    /* ── Add row buttons ─────────────────────────────────────────── */
    .btn-add-row {
        font-size:.75rem; padding:.3rem .7rem; border-radius:6px;
        border:1px dashed #c7d2fe; color:#6366f1; background:transparent;
        cursor:pointer; transition:all .15s; display:inline-flex; align-items:center; gap:.25rem;
    }
    .btn-add-row:hover { background:#ede9fe; border-color:#6366f1; }

    /* ── Icon picker grid ────────────────────────────────────────── */
    .icon-grid-item {
        display:flex; flex-direction:column; align-items:center; justify-content:center;
        gap:.25rem; padding:.5rem .25rem; border-radius:8px; cursor:pointer;
        border:1px solid transparent; transition:all .12s; font-size:.62rem; color:#6c757d;
    }
    .icon-grid-item i { font-size:1.4rem; color:#374151; }
    .icon-grid-item:hover { background:#ede9fe; border-color:#c7d2fe; color:#4f46e5; }
    .icon-grid-item:hover i { color:#4f46e5; }

    /* ── Section headers ─────────────────────────────────────────── */
    .rep-section-label {
        font-size:.68rem; font-weight:700; color:#94a3b8;
        text-transform:uppercase; letter-spacing:.05em;
        margin-bottom:.4rem;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ═══════════════════════════════════════════════════
// CONSTANTS
// ═══════════════════════════════════════════════════
const TABLE_URL = '{{ route("admin.products.table") }}';
const STORE_URL = '{{ route("admin.products.store") }}';
const CSRF      = '{{ csrf_token() }}';

function getEditUrl(id)    { return `/admin/products/${id}/edit`; }
function getUpdateUrl(id)  { return `/admin/products/${id}/update`; }
function getDestroyUrl(id) { return `/admin/products/${id}/destroy`; }
function getStatusUrl(id)  { return `/admin/products/${id}/status`; }

// ═══════════════════════════════════════════════════
// ICON PICKER
// ═══════════════════════════════════════════════════
const ICONS = [
    ['bx-leaf','Leaf'],['bx-chip','Chip'],['bx-bulb','Bulb'],['bx-bolt-circle','Bolt'],
    ['bx-water','Water'],['bx-sun','Sun'],['bx-recycle','Recycle'],['bx-wind','Wind'],
    ['bx-cog','Settings'],['bx-wrench','Wrench'],['bx-shield','Shield'],['bx-check-circle','Check'],
    ['bx-star','Star'],['bx-trophy','Trophy'],['bx-badge-check','Badge'],['bx-package','Package'],
    ['bx-box','Box'],['bx-cube','Cube'],['bx-car','Car'],['bx-bus','Bus'],
    ['bx-rocket','Rocket'],['bx-broadcast','Broadcast'],['bx-radio-circle','Radio'],
    ['bx-battery','Battery'],['bx-plug','Plug'],['bx-wifi','Wifi'],['bx-signal-5','Signal'],
    ['bx-timer','Timer'],['bx-time','Time'],['bx-calendar','Calendar'],
    ['bx-map-pin','Location'],['bx-globe','Globe'],['bx-buildings','Buildings'],
    ['bx-factory','Factory'],['bx-home','Home'],['bx-user','User'],['bx-group','Group'],
    ['bx-certification','Certificate'],['bx-award','Award'],['bx-medal','Medal'],
    ['bx-palette','Palette'],['bx-brush','Brush'],['bx-ruler','Ruler'],
    ['bx-math','Math'],['bx-beaker','Beaker'],['bx-atom','Atom'],['bx-health','Health'],
    ['bx-dollar-circle','Price'],['bx-rupee','Rupee'],['bx-tag','Tag'],['bx-barcode','Barcode'],
    ['bx-qr-scan','QR'],['bx-fingerprint','Fingerprint'],['bx-lock','Lock'],
    ['bx-key','Key'],['bx-bell','Bell'],['bx-chart','Chart'],['bx-bar-chart','Bar'],
    ['bx-trending-up','Trending'],['bx-pulse','Pulse'],['bx-git-branch','Branch'],
    ['bx-transfer','Transfer'],['bx-refresh','Refresh'],['bx-analyse','Analyse'],
];

let _iconPickerTarget = null;

function openIconPicker(triggerBtn) {
    _iconPickerTarget = triggerBtn;
    renderIconGrid('');
    $('#iconSearch').val('');
    const pickerModal = new bootstrap.Modal(document.getElementById('iconPickerModal'));
    pickerModal.show();
}

function renderIconGrid(filter) {
    const $grid = $('#iconGrid').empty();
    const q = filter.toLowerCase();
    ICONS.filter(([cls, label]) => !q || label.toLowerCase().includes(q) || cls.includes(q))
        .forEach(([cls, label]) => {
            $grid.append(
                `<div class="icon-grid-item" data-class="bx ${cls}" data-label="${label}">
                    <i class="bx ${cls}"></i>
                    <span>${label}</span>
                </div>`
            );
        });
}

$(document).on('input', '#iconSearch', function () {
    renderIconGrid($(this).val());
});

$(document).on('click', '.icon-grid-item', function () {
    const iconClass = $(this).data('class');
    if (_iconPickerTarget) {
        const $btn = $(_iconPickerTarget);
        $btn.html(`<i class="${iconClass}"></i>`).addClass('has-icon');
        $btn.siblings('.icon-hidden-input').val(iconClass);
    }
    bootstrap.Modal.getInstance(document.getElementById('iconPickerModal')).hide();
});

// ═══════════════════════════════════════════════════
// GROUP OPTIONS HELPER
// ═══════════════════════════════════════════════════
const GROUP_OPTIONS_DATA = [
    ['','Select Group'],
    ['General','General'],
    ['Product Description','Product Description'],
    ['Measurement & Size','Measurement & Size'],
    ['Engine Details','Engine Details'],
    ['Performance','Performance'],
    ['Electrical','Electrical'],
    ['Other','Other'],
];

function buildGroupOptions(selected) {
    return GROUP_OPTIONS_DATA.map(([v, t]) =>
        `<option value="${v}" ${selected === v && v ? 'selected' : ''}>${t}</option>`
    ).join('');
}

// ═══════════════════════════════════════════════════
// ROW / BLOCK BUILDERS
// ═══════════════════════════════════════════════════
function buildHighlightRow(idx, icon, label) {
    icon  = icon  || '';
    label = label || '';
    const iconClass   = icon ? icon : '';
    const hasIcon     = !!icon;
    const btnContent  = hasIcon ? `<i class="${iconClass}"></i>` : `<i class="bx bx-image-alt" style="opacity:.4"></i>`;
    return `
    <div class="rep-row">
        <button type="button" class="icon-pick-btn js-icon-pick ${hasIcon ? 'has-icon' : ''}"
            title="Pick icon" onclick="openIconPicker(this)">${btnContent}</button>
        <input type="hidden" class="icon-hidden-input" name="highlights[${idx}][icon]" value="${iconClass}">
        <input type="text" class="form-control form-control-sm" name="highlights[${idx}][label]"
            value="${label}" placeholder="e.g. FRP Material, Eco-Friendly…">
        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
    </div>`;
}

function buildSpecRow(idx, group, key, value) {
    group = group || ''; key = key || ''; value = value || '';
    return `
    <div class="rep-row">
        <select class="form-select form-select-sm" name="specifications[${idx}][group_name]"
            style="max-width:150px;flex-shrink:0;">${buildGroupOptions(group)}</select>
        <input type="text" class="form-control form-control-sm" name="specifications[${idx}][key]"
            value="${key}" placeholder="Key / Label">
        <input type="text" class="form-control form-control-sm" name="specifications[${idx}][value]"
            value="${value}" placeholder="Value">
        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
    </div>`;
}

function buildTierRow(idx, name, price, note) {
    name = name || ''; price = price || ''; note = note || '';
    return `
    <div class="rep-row">
        <input type="text" class="form-control form-control-sm" name="pricing_tiers[${idx}][name]"
            value="${name}" placeholder="Tier label (e.g. 6 Seat)">
        <input type="number" class="form-control form-control-sm" name="pricing_tiers[${idx}][price]"
            value="${price}" placeholder="₹ Price" step="0.01" style="max-width:130px;">
        <input type="text" class="form-control form-control-sm" name="pricing_tiers[${idx}][price_note]"
            value="${note}" placeholder="Note (e.g. Incl. GST)">
        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
    </div>`;
}

function buildVariantSpecRow(vi, si, group, key, value) {
    group = group || ''; key = key || ''; value = value || '';
    return `
    <div class="rep-row">
        <select class="form-select form-select-sm" name="variants[${vi}][specifications][${si}][group_name]"
            style="max-width:140px;flex-shrink:0;">${buildGroupOptions(group)}</select>
        <input type="text" class="form-control form-control-sm" name="variants[${vi}][specifications][${si}][key]"
            value="${key}" placeholder="Key / Label">
        <input type="text" class="form-control form-control-sm" name="variants[${vi}][specifications][${si}][value]"
            value="${value}" placeholder="Value">
        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
    </div>`;
}

function buildVariantBlock(vi, variantId, name, price, priceNote) {
    name      = name      || '';
    price     = price     || '';
    priceNote = priceNote || '';
    const displayName = name || `Variant ${parseInt(vi) + 1}`;
    const hiddenId    = variantId ? `<input type="hidden" name="variants[${vi}][id]" value="${variantId}">` : '';
    return `
    <div class="variant-block" data-vi="${vi}">
        ${hiddenId}
        <div class="var-header js-variant-toggle">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-git-branch text-primary" style="font-size:.9rem;"></i>
                <span class="fw-semibold small variant-name-label">${displayName}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-danger py-0 js-var-del"
                    style="font-size:.73rem;"><i class="bx bx-trash me-1"></i>Remove</button>
                <i class="bx bx-chevron-down var-chevron open"></i>
            </div>
        </div>
        <div class="var-body">
            <div class="row g-3 mb-3">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Variant / Model Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-sm variant-name-input"
                        name="variants[${vi}][name]" value="${name}" placeholder="e.g. 0.5m³ Water Jacket Model">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Price (₹)</label>
                    <input type="number" class="form-control form-control-sm"
                        name="variants[${vi}][price]" value="${price}" placeholder="Optional" step="0.01">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Price Note</label>
                    <input type="text" class="form-control form-control-sm"
                        name="variants[${vi}][price_note]" value="${priceNote}" placeholder="e.g. Incl. GST">
                </div>
            </div>
            <div class="rep-section-label">Specifications</div>
            <div class="variant-specs-wrap">
                ${buildVariantSpecRow(vi, 0)}
            </div>
            <button type="button" class="btn-add-row mt-1 js-add-vspec">
                <i class="bx bx-plus"></i> Add Spec Row
            </button>
        </div>
    </div>`;
}

// ═══════════════════════════════════════════════════
// MODE SWITCHER
// ═══════════════════════════════════════════════════
function setMode(mode, $scope) {
    const isVariant = mode === 'variant';
    $scope.find('.btn-mode-simple').toggleClass('active', !isVariant);
    $scope.find('.btn-mode-variant').toggleClass('active', isVariant);
    $scope.find('.simple-mode-wrap').toggle(!isVariant);
    $scope.find('.variant-mode-wrap').toggle(isVariant);
}

// ═══════════════════════════════════════════════════
// FORM EVENTS (delegated on document for both modals)
// ═══════════════════════════════════════════════════
$(document).on('click', '.js-rep-del', function () {
    $(this).closest('.rep-row').fadeOut(150, function () { $(this).remove(); });
});

$(document).on('click', '.btn-mode-simple', function () {
    setMode('simple', $(this).closest('.product-form-wrap'));
});
$(document).on('click', '.btn-mode-variant', function () {
    setMode('variant', $(this).closest('.product-form-wrap'));
});

$(document).on('click', '.js-add-highlight', function () {
    const $wrap = $(this).closest('.product-form-wrap').find('.highlights-wrap');
    const idx   = $wrap.find('.rep-row').length;
    $wrap.append(buildHighlightRow(idx));
});

$(document).on('click', '.js-add-spec', function () {
    const $wrap = $(this).closest('.product-form-wrap').find('.simple-specs-wrap');
    const idx   = $wrap.find('.rep-row').length;
    $wrap.append(buildSpecRow(idx));
});

$(document).on('click', '.js-add-tier', function () {
    const $wrap = $(this).closest('.product-form-wrap').find('.pricing-tiers-wrap');
    const idx   = $wrap.find('.rep-row').length;
    $wrap.append(buildTierRow(idx));
});

$(document).on('click', '.js-add-variant', function () {
    const $wrap = $(this).closest('.product-form-wrap').find('.variants-wrap');
    const vi    = $wrap.find('.variant-block').length;
    $wrap.append(buildVariantBlock(vi));
});

$(document).on('click', '.js-var-del', function (e) {
    e.stopPropagation();
    $(this).closest('.variant-block').fadeOut(150, function () { $(this).remove(); });
});

$(document).on('click', '.js-variant-toggle', function (e) {
    if ($(e.target).closest('.js-var-del').length) return;
    const $block  = $(this).closest('.variant-block');
    const $body   = $block.find('.var-body');
    const $chev   = $block.find('.var-chevron');
    $body.slideToggle(150);
    $chev.toggleClass('open');
});

$(document).on('input', '.variant-name-input', function () {
    const val = $(this).val().trim();
    const vi  = $(this).closest('.variant-block').data('vi');
    $(this).closest('.variant-block').find('.variant-name-label')
        .text(val || `Variant ${parseInt(vi) + 1}`);
});

$(document).on('click', '.js-add-vspec', function () {
    const $block = $(this).closest('.variant-block');
    const vi     = $block.data('vi');
    const $wrap  = $block.find('.variant-specs-wrap');
    const si     = $wrap.find('.rep-row').length;
    $wrap.append(buildVariantSpecRow(vi, si));
});

// Gallery image preview
$(document).on('change', '.images-input', function () {
    const $preview = $(this).siblings('.new-images-preview').empty();
    Array.from(this.files).forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = function (e) {
            $preview.append(`
                <div class="img-thumb-item">
                    <img src="${e.target.result}" alt="preview">
                    ${i === 0 ? '<div class="img-primary-pip">Main</div>' : ''}
                </div>`);
        };
        reader.readAsDataURL(file);
    });
});

// Delete existing image (edit)
$(document).on('click', '.js-del-existing-img', function () {
    const imgId = $(this).data('image-id');
    if (!confirm('Delete this image?')) return;
    const $el = $(this);
    $.ajax({
        url:  `/admin/products/image/${imgId}/delete`,
        type: 'POST',
        data: { _token: CSRF },
        success: function (res) {
            if (res.status) $el.closest('.img-thumb-item').fadeOut(200, function () { $(this).remove(); });
        },
        error: function () { alert('Failed to delete image.'); }
    });
});

// ═══════════════════════════════════════════════════
// CREATE FORM SUBMIT
// ═══════════════════════════════════════════════════
$('#createProductForm').on('submit', function (e) {
    e.preventDefault();
    const $btn     = $('#createSubmitBtn');
    const origHtml = $btn.html();
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Creating…');
    clearFormErrors('#createProductForm', 'create_');

    $.ajax({
        url:         STORE_URL,
        type:        'POST',
        data:        new FormData(this),
        processData: false,
        contentType: false,
        success: function (res) {
            $('#createProductModal').modal('hide');
            Swal.fire({ icon:'success', title:'Created!', text:res.message, timer:2200, showConfirmButton:false });
            loadProductsTable();
            $btn.prop('disabled', false).html(origHtml);
        },
        error: function (xhr) {
            $btn.prop('disabled', false).html(origHtml);
            handleValidationErrors(xhr, '#createProductForm', 'create_');
        }
    });
});

$('#createProductModal').on('hidden.bs.modal', function () {
    $('#createProductForm')[0].reset();
    clearFormErrors('#createProductForm', 'create_');
    // Reset repeaters
    const $wrap = $('#createProductForm .product-form-wrap');
    $wrap.find('.highlights-wrap').html(buildHighlightRow(0));
    $wrap.find('.simple-specs-wrap').html(buildSpecRow(0));
    $wrap.find('.pricing-tiers-wrap').html(buildTierRow(0));
    $wrap.find('.variants-wrap').html(buildVariantBlock(0));
    setMode('simple', $wrap);
    $wrap.find('.existing-images-grid').empty();
    $wrap.find('.new-images-preview').empty();
    $wrap.find('.featured-img-preview').hide();
});

// ═══════════════════════════════════════════════════
// EDIT FORM SUBMIT (event delegation)
// ═══════════════════════════════════════════════════
$(document).on('submit', '#editProductForm', function (e) {
    e.preventDefault();
    const productId = $('#edit_product_id').val();
    const $btn      = $(this).find('[type=submit]');
    const origHtml  = $btn.html();
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Updating…');
    clearFormErrors('#editProductForm', 'edit_');

    $.ajax({
        url:         getUpdateUrl(productId),
        type:        'POST',
        data:        new FormData(this),
        headers:     { 'X-CSRF-TOKEN': CSRF },
        processData: false,
        contentType: false,
        success: function (res) {
            $('#editProductModal').modal('hide');
            Swal.fire({ icon:'success', title:'Updated!', text:res.message, timer:2200, showConfirmButton:false });
            loadProductsTable();
            $btn.prop('disabled', false).html(origHtml);
        },
        error: function (xhr) {
            $btn.prop('disabled', false).html(origHtml);
            handleValidationErrors(xhr, '#editProductForm', 'edit_');
        }
    });
});

// ═══════════════════════════════════════════════════
// EDIT MODAL OPEN
// ═══════════════════════════════════════════════════
$(document).on('click', '.edit-product-btn', function () {
    openEditModal($(this).data('id'));
});

function openEditModal(productId) {
    $('#editModalContainer').empty();
    Swal.fire({ title:'Loading…', allowOutsideClick:false, allowEscapeKey:false,
        showConfirmButton:false, didOpen: () => Swal.showLoading() });

    $.ajax({
        url:  getEditUrl(productId),
        type: 'GET',
        success: function (html) {
            Swal.close();
            $('#editModalContainer').html(html);
            $('#editProductModal').modal('show');
            $('#editProductModal').off('hidden.bs.modal').on('hidden.bs.modal', function () {
                $('#editModalContainer').empty();
            });
        },
        error: function (xhr) {
            Swal.close();
            Swal.fire('Error', xhr.status === 404 ? 'Product not found.' : 'Failed to load product.', 'error');
        }
    });
}

// ═══════════════════════════════════════════════════
// DELETE
// ═══════════════════════════════════════════════════
$(document).on('click', '.delete-product-btn', function () {
    const productId = $(this).data('id');
    const name      = $(this).data('name');
    Swal.fire({
        title: `Delete "${name}"?`,
        text: 'This cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, delete',
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            url:  getDestroyUrl(productId),
            type: 'POST',
            data: { _token: CSRF },
            success: function (res) {
                Swal.fire({ icon:'success', title:'Deleted!', text:res.message, timer:2000, showConfirmButton:false });
                loadProductsTable();
            },
            error: function (xhr) {
                Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to delete.', 'error');
            }
        });
    });
});

// ═══════════════════════════════════════════════════
// STATUS TOGGLE
// ═══════════════════════════════════════════════════
$(document).on('click', '.toggle-status-btn', function () {
    const productId = $(this).data('id');
    const name      = $(this).data('name');
    const current   = $(this).data('status');
    const newLabel  = current == 1 ? 'Inactive' : 'Active';
    Swal.fire({
        title: 'Change status?',
        html:  `Set <strong>${name}</strong> to <strong>${newLabel}</strong>?`,
        icon:  'question',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        confirmButtonText: 'Yes, update',
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            url:  getStatusUrl(productId),
            type: 'POST',
            data: { _token: CSRF },
            success: function (res) {
                Swal.fire({ icon:'success', title:'Updated!', text:res.message, timer:2000, showConfirmButton:false });
                loadProductsTable();
            },
            error: function (xhr) {
                Swal.fire('Error!', xhr.responseJSON?.message || 'Failed.', 'error');
            }
        });
    });
});

// ═══════════════════════════════════════════════════
// FILTERS + TABLE LOAD
// ═══════════════════════════════════════════════════
$(document).ready(function () {
    loadProductsTable();

    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        loadProductsTable();
    });

    $('#resetFiltersBtn').on('click', function () {
        $('#searchInput, #categoryFilter, #statusFilter').val('');
        loadProductsTable();
    });
});

function loadProductsTable() {
    $('#productsTableContainer').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted small">Loading products…</p>
        </div>`);

    $.ajax({
        url:  TABLE_URL,
        type: 'GET',
        success: function (html) {
            $('#productsTableContainer').html(html);
            initializeDataTable();
            updateStats();
        },
        error: function () {
            $('#productsTableContainer').html(`
                <div class="alert alert-danger d-flex align-items-center gap-2">
                    <i class="bx bx-error-circle fs-5"></i><span>Failed to load products.</span>
                    <button class="btn btn-sm btn-outline-danger ms-auto" onclick="loadProductsTable()">
                        <i class="bx bx-refresh me-1"></i>Retry
                    </button>
                </div>`);
        }
    });
}

function initializeDataTable() {
    if (!$('#productsTable').length) return;
    if ($.fn.DataTable.isDataTable('#productsTable')) $('#productsTable').DataTable().destroy();

    const searchVal   = $('#searchInput').val();
    const categoryVal = $('#categoryFilter').val();
    const statusVal   = $('#statusFilter').val();

    $('#productsTable').DataTable({
        dom: "<'row mb-2'<'col-12'B>><'row mb-2'<'col-md-6'l><'col-md-6'f>><'row'<'col-12'tr>><'row mt-2'<'col-md-5'i><'col-md-7'p>>",
        buttons: [
            { extend:'copy',  text:'<i class="bx bx-copy me-1"></i>Copy',  className:'btn btn-sm btn-outline-secondary', exportOptions:{columns:[1,2,3,4,5]} },
            { extend:'csv',   text:'<i class="bx bx-file me-1"></i>CSV',   className:'btn btn-sm btn-outline-secondary', exportOptions:{columns:[1,2,3,4,5]} },
            { extend:'excel', text:'<i class="bx bx-spreadsheet me-1"></i>Excel', className:'btn btn-sm btn-outline-secondary', exportOptions:{columns:[1,2,3,4,5]} },
            { extend:'pdf',   text:'<i class="bx bxs-file-pdf me-1"></i>PDF', className:'btn btn-sm btn-outline-secondary', exportOptions:{columns:[1,2,3,4,5]} },
            { extend:'print', text:'<i class="bx bx-printer me-1"></i>Print', className:'btn btn-sm btn-outline-secondary', exportOptions:{columns:[1,2,3,4,5]} },
        ],
        destroy:true, responsive:true, autoWidth:false, pageLength:10, order:[[0,'asc']],
        columnDefs:[
            { targets:0, orderable:false, searchable:false, className:'text-center', width:'50px' },
            { targets:-1, orderable:false, searchable:false, className:'text-center', width:'130px' },
        ],
        language:{
            search:'', searchPlaceholder:'Search in table…', lengthMenu:'Show _MENU_ entries',
            info:'Showing _START_ to _END_ of _TOTAL_ products', infoEmpty:'No products found',
            emptyTable:'<div class="py-4 text-muted"><i class="bx bx-package" style="font-size:2rem;opacity:.3;display:block;margin-bottom:.5rem;"></i>No products found.</div>',
        },
        initComplete: function () {
            const api = this.api();
            if (searchVal) api.search(searchVal).draw();
            if (categoryVal || statusVal) {
                api.rows().every(function () {
                    const row     = $(this.node());
                    const rowCat  = row.data('category-id')?.toString() ?? '';
                    const rowStat = row.data('status')?.toString() ?? '';
                    $(this.node()).toggle(
                        (!categoryVal || rowCat === categoryVal) && (!statusVal || rowStat === statusVal)
                    );
                });
            }
            $('.dataTables_filter input').addClass('form-control form-control-sm');
            $('.dataTables_length select').addClass('form-select form-select-sm');
            $('.dt-buttons').addClass('d-flex flex-wrap gap-1');
        }
    });

    $('[data-bs-toggle="tooltip"]').tooltip();
}

function updateStats() {
    let total = 0, active = 0, inactive = 0, variant = 0;
    $('#productsTable tbody tr').each(function () {
        total++;
        if ($(this).data('status') == 1)    active++;
        if ($(this).data('status') == 0)    inactive++;
        if ($(this).data('type') === 'variant') variant++;
    });
    $('#statTotal').text(total);
    $('#statActive').text(active);
    $('#statInactive').text(inactive);
    $('#statVariant').text(variant);
}

// ═══════════════════════════════════════════════════
// VALIDATION HELPERS
// ═══════════════════════════════════════════════════
function handleValidationErrors(xhr, formSel, prefix) {
    if (xhr.status === 422 && xhr.responseJSON?.errors) {
        const errors = xhr.responseJSON.errors;
        Object.keys(errors).forEach(field => {
            $(`${formSel} [name="${field}"]`).addClass('is-invalid');
            $(`#${prefix}${field}_error`).text(errors[field][0]);
        });
    } else {
        Swal.fire('Error!', xhr.responseJSON?.message || 'Something went wrong.', 'error');
    }
}

function clearFormErrors(formSel, prefix) {
    $(`${formSel} .is-invalid`).removeClass('is-invalid');
    $(`${formSel} .invalid-feedback`).text('');
}
</script>
@endpush