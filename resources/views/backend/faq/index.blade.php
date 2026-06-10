{{-- resources/views/backend/faq/index.blade.php --}}
@extends('backend.layouts.app')

@section('title', 'FAQ Page Editor')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.min.css">
<style>
    :root {
        --accent: #2563eb;
        --success: #16a34a;
        --danger: #dc2626;
        --surface: #ffffff;
        --surface-2: #f8fafc;
        --surface-3: #f1f5f9;
        --border: #e2e8f0;
        --border-strong: #cbd5e1;
        --text-primary: #0f172a;
        --text-secondary: #475569;
        --text-muted: #94a3b8;
        --radius: 10px;
        --radius-sm: 6px;
        --radius-lg: 14px;
    }

    * { box-sizing: border-box; }
    body { background: #f1f5f9; font-family: 'Inter', system-ui, sans-serif; }

    .page-wrap { margin: 0 auto; padding: 28px 20px 60px; }
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
    .page-header h1 { font-size: 20px; font-weight: 700; color: var(--text-primary); margin: 0; }
    .page-header p { font-size: 13px; color: var(--text-muted); margin: 2px 0 0; }

    .btn-preview { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: var(--surface); border: 1px solid var(--border-strong); border-radius: var(--radius-sm); font-size: 13px; font-weight: 500; color: var(--text-secondary); text-decoration: none; transition: all .15s; }
    .btn-preview:hover { background: var(--surface-3); color: var(--text-primary); }

    .info-notice { display: flex; align-items: flex-start; gap: 10px; padding: 12px 16px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 13px; color: #1d4ed8; }

    .section-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); margin-bottom: 12px; overflow: hidden; }
    .section-card:has(.section-body.open) { box-shadow: 0 4px 6px rgba(0,0,0,.07); }

    .section-header { display: flex; align-items: center; gap: 14px; padding: 16px 20px; cursor: pointer; border-bottom: 1px solid transparent; transition: background .12s; user-select: none; }
    .section-header:hover { background: var(--surface-2); }
    .section-header.active { border-bottom-color: var(--border); }

    .section-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
    .section-meta { flex: 1; }
    .section-meta h2 { font-size: 14.5px; font-weight: 600; color: var(--text-primary); margin: 0; }
    .section-meta span { font-size: 12px; color: var(--text-muted); }
    .section-chevron { color: var(--text-muted); font-size: 18px; transition: transform .2s; flex-shrink: 0; }
    .section-chevron.open { transform: rotate(180deg); }
    .section-body { display: none; }
    .section-body.open { display: block; }

    .inner-tabs { display: flex; border-bottom: 1px solid var(--border); padding: 0 20px; background: var(--surface-2); }
    .inner-tab { padding: 11px 16px; font-size: 13px; font-weight: 500; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; background: none; border-top: none; border-left: none; border-right: none; }
    .inner-tab:hover { color: var(--text-secondary); }
    .inner-tab.active { color: var(--accent); border-bottom: 2px solid var(--accent); }
    .tab-panel { display: none; padding: 20px; }
    .tab-panel.active { display: block; }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .span-2 { grid-column: 1 / -1; }
    @media (max-width: 620px) { .form-grid { grid-template-columns: 1fr; } }

    .field { display: flex; flex-direction: column; gap: 5px; }
    .field label { font-size: 12.5px; font-weight: 600; color: var(--text-secondary); }
    .field small { font-size: 11.5px; color: var(--text-muted); }

    .form-control { width: 100%; padding: 8px 11px; font-size: 13.5px; background: var(--surface); border: 1px solid var(--border-strong); border-radius: var(--radius-sm); outline: none; transition: all .15s; }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    textarea.form-control { resize: vertical; min-height: 80px; }

    .thumb-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .thumb-img { width: 64px; height: 64px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border); }

    .form-actions { display: flex; gap: 10px; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); }

    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: all .15s; }
    .btn-primary { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: #1d4ed8; }
    .btn-success { background: var(--success); color: #fff; }
    .btn-success:hover { background: #15803d; }
    .btn-danger-ghost { background: transparent; color: var(--danger); border: 1px solid #fecaca; }
    .btn-danger-ghost:hover { background: #fef2f2; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }

    .btn .spin { display: inline-block; width: 13px; height: 13px; border: 2px solid rgba(255,255,255,.3); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }

    .item-list { display: flex; flex-direction: column; gap: 10px; }
    .item-card { border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
    .item-card-header { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: var(--surface-2); flex-wrap: wrap; }
    .item-badge { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; background: var(--accent); color: #fff; border-radius: 50%; font-size: 11px; font-weight: 700; flex-shrink: 0; }
    .item-card-header strong { font-size: 13px; font-weight: 600; color: var(--text-primary); flex: 1; }

    .category-badge { display: inline-flex; align-items: center; gap: 4px; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    .status-badge { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; }

    .stats-edit-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 12px; }
    .stat-edit-card { border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 14px; background: var(--surface); }
    .stat-edit-card .stat-icon-preview { font-size: 32px; text-align: center; margin-bottom: 8px; }
    .stat-edit-card .stat-text-preview { font-size: 12px; color: var(--text-muted); text-align: center; margin-bottom: 12px; }

    .empty-state { text-align: center; padding: 32px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 36px; display: block; margin-bottom: 8px; opacity: .4; }

    .icon-blue   { background: #eff6ff; color: #2563eb; }
    .icon-green  { background: #f0fdf4; color: #16a34a; }
    .icon-violet { background: #f5f3ff; color: #7c3aed; }
    .icon-teal   { background: #f0fdfa; color: #0d9488; }

    .swal2-popup { font-family: 'Inter', system-ui, sans-serif !important; border-radius: 14px !important; }
</style>
@endpush

@section('content')

@php
    function getFaqAdminImageUrl($path) {
        if (empty($path)) return null;
        if (filter_var($path, FILTER_VALIDATE_URL)) return $path;
        return asset(ltrim($path, '/'));
    }

    $categoryMeta = [
        'biogas'  => ['color' => '#16a34a', 'icon' => 'bx-leaf'],
        'boats'   => ['color' => '#2563eb', 'icon' => 'bx-water'],
        'solar'   => ['color' => '#eab308', 'icon' => 'bx-sun'],
        'frp'     => ['color' => '#8b5cf6', 'icon' => 'bx-cube'],
        'general' => ['color' => '#6b7280', 'icon' => 'bx-info-circle'],
    ];
@endphp

<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1>FAQ Page Editor</h1>
            <p>Manage frequently asked questions and page content</p>
        </div>
        <a href="{{ route('faq') }}" target="_blank" class="btn-preview">
            <i class="bx bx-link-external"></i> Preview
        </a>
    </div>

    <div class="info-notice">
        <i class="bx bx-info-circle"></i>
        <span>Manage all FAQ content including hero section, statistics, and questions &amp; answers.</span>
    </div>

    {{-- ── HERO SECTION ──────────────────────────────────────────────────────── --}}
    <div class="section-card">
        <div class="section-header" data-section="hero">
            <div class="section-icon icon-blue"><i class="bx bx-star"></i></div>
            <div class="section-meta">
                <h2>Hero Section</h2>
                <span>Page heading, highlight text, description &amp; background image</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-hero"></i>
        </div>
        <div class="section-body" id="body-hero">
            <form class="ajax-form" action="{{ route('admin.faq-page.hero.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid" style="padding:20px;">
                    <div class="field span-2">
                        <label>Main Heading *</label>
                        <input type="text" name="heading" class="form-control"
                               value="{{ $hero['heading'] ?? 'Frequently Asked Questions' }}" required>
                        <small>e.g. <em>Frequently Asked Questions</em></small>
                    </div>
                    <div class="field span-2">
                        <label>Highlight Text *</label>
                        <input type="text" name="highlight_text" class="form-control"
                               value="{{ $hero['highlight_text'] ?? 'Questions' }}" required>
                        <small>Rendered in brand blue on the frontend (e.g. <em>Questions</em>)</small>
                    </div>
                    <div class="field span-2">
                        <label>Intro Paragraph *</label>
                        <textarea name="paragraph" class="form-control" rows="3" required>{{ $hero['paragraph'] ?? '' }}</textarea>
                    </div>
                    <div class="form-actions span-2">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Hero</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ── STATS SECTION ─────────────────────────────────────────────────────── --}}
    <div class="section-card">
        <div class="section-header" data-section="stats">
            <div class="section-icon icon-teal"><i class="bx bx-bar-chart-alt-2"></i></div>
            <div class="section-meta">
                <h2>Statistics Section</h2>
                <span>{{ count($stats['stats'] ?? []) }} stat item(s) · Displayed below hero</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-stats"></i>
        </div>
        <div class="section-body" id="body-stats">
            <form class="ajax-form" action="{{ route('admin.faq-page.stats.update') }}" method="POST">
                @csrf
                @php
                    $defaultStats = [
                        ['icon' => 'bx-help-circle',  'text' => '20+ Questions answered'],
                        ['icon' => 'bx-categories',   'text' => '5 Categories'],
                        ['icon' => 'bx-headphone-alt','text' => 'Live support available'],
                    ];
                    $statItems = $stats['stats'] ?? $defaultStats;
                    $statItems = array_slice(array_pad($statItems, 3, end($defaultStats)), 0, 3);
                @endphp

                <div class="stats-edit-grid" style="padding:20px;">
                    @foreach($statItems as $i => $stat)
                    <div class="stat-edit-card">
                        <div class="stat-icon-preview" id="stat-preview-icon-{{ $i }}">
                            <i class="bx {{ $stat['icon'] ?? 'bx-help-circle' }}"></i>
                        </div>
                        <div class="stat-text-preview" id="stat-preview-text-{{ $i }}">
                            {{ $stat['text'] ?? '' }}
                        </div>
                        <div class="field" style="margin-bottom:10px;">
                            <label>Icon Class *</label>
                            <input type="text" name="stats[{{ $i }}][icon]"
                                   class="form-control stat-icon-input"
                                   data-preview="stat-preview-icon-{{ $i }}"
                                   value="{{ $stat['icon'] ?? 'bx-help-circle' }}"
                                   placeholder="bx-help-circle" required>
                            <small>Boxicons class e.g. <em>bx-help-circle</em>, <em>bx-categories</em></small>
                        </div>
                        <div class="field">
                            <label>Stat Text *</label>
                            <input type="text" name="stats[{{ $i }}][text]"
                                   class="form-control stat-text-input"
                                   data-preview="stat-preview-text-{{ $i }}"
                                   value="{{ $stat['text'] ?? '' }}"
                                   placeholder="20+ Questions answered" required>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="form-actions" style="padding:0 20px 20px;">
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Stats</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── FAQ ITEMS SECTION ──────────────────────────────────────────────────── --}}
    <div class="section-card">
        <div class="section-header" data-section="faq-items">
            <div class="section-icon icon-green"><i class="bx bx-question-mark"></i></div>
            <div class="section-meta">
                <h2>FAQ Items</h2>
                <span>{{ $faqItems->count() }} question(s) · Manage questions and answers</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-faq-items"></i>
        </div>
        <div class="section-body" id="body-faq-items">

            <div class="inner-tabs">
                <button class="inner-tab active" data-tab="list">List Items</button>
                <button class="inner-tab" data-tab="add">+ Add New</button>
            </div>

            {{-- List Tab --}}
            <div class="tab-panel active" id="tab-list">
                <div class="item-list" style="padding:0 20px 20px;">
                    @forelse($faqItems as $item)
                    @php
                        $meta  = $categoryMeta[$item->category] ?? ['color' => '#6b7280', 'icon' => 'bx-info-circle'];
                        $bg    = $meta['color'] . '20';
                    @endphp
                    <div class="item-card" id="faq-card-{{ $item->id }}">
                        <div class="item-card-header">
                            <span class="item-badge">{{ $loop->iteration }}</span>
                            <span class="category-badge" style="background:{{ $bg }};color:{{ $meta['color'] }};">
                                <i class="bx {{ $meta['icon'] }}"></i>
                                {{ ucfirst($item->category) }}
                            </span>
                            <strong>{{ Str::limit($item->question, 80) }}</strong>
                            <span class="status-badge"
                                  style="background:{{ $item->status ? '#16a34a20' : '#dc262620' }};color:{{ $item->status ? '#16a34a' : '#dc2626' }};">
                                {{ $item->status ? 'Active' : 'Inactive' }}
                            </span>
                            <button type="button" class="btn btn-sm btn-primary"
                                    onclick="editFaqItem({{ $item->id }})">
                                <i class="bx bx-edit"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger-ghost"
                                    onclick="deleteFaqItem({{ $item->id }})">
                                <i class="bx bx-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="bx bx-question-mark"></i>
                        <p>No FAQ items yet. Use the "+ Add New" tab to create your first question.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Add / Edit Tab --}}
            <div class="tab-panel" id="tab-add">
                <form id="faqItemForm" action="{{ route('admin.faq-page.items.create') }}" method="POST">
                    @csrf
                    <input type="hidden" name="item_id" id="item_id" value="">

                    <div class="form-grid" style="padding:0 0 20px 0;">
                        <div class="field">
                            <label>Category *</label>
                            <select name="category" id="faq_category" class="form-control" required>
                                <option value="">Select Category</option>
                                <option value="biogas">Biogas</option>
                                <option value="boats">Boats</option>
                                <option value="solar">Solar</option>
                                <option value="frp">FRP Products</option>
                                <option value="general">General</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Order</label>
                            <input type="number" name="order" id="faq_order" class="form-control" value="0">
                            <small>Lower numbers appear first</small>
                        </div>
                        <div class="field span-2">
                            <label>Question *</label>
                            <input type="text" name="question" id="faq_question" class="form-control" required>
                        </div>
                        <div class="field span-2">
                            <label>Answer *</label>
                            <textarea name="answer" id="faq_answer" class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="field">
                            <label>Status</label>
                            <select name="status" id="faq_status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-success" id="faqSubmitBtn">
                            <i class="bx bx-plus"></i> Add FAQ Item
                        </button>
                        <button type="button" class="btn btn-danger-ghost" id="cancelEditBtn"
                                style="display:none;" onclick="cancelFaqEdit()">
                            Cancel Edit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div><!-- /page-wrap -->
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.all.min.js"></script>
<script>
$(function () {

    // ── Accordion ────────────────────────────────────────────────────────────
    $('.section-header').on('click', function () {
        var section = $(this).data('section');
        var $body   = $('#body-' + section);
        var $chev   = $('#chevron-' + section);
        var isOpen  = $body.hasClass('open');

        $body.toggleClass('open', !isOpen);
        $chev.toggleClass('open', !isOpen);
        $(this).toggleClass('active', !isOpen);
    });

    // ── Inner Tabs ───────────────────────────────────────────────────────────
    $('.inner-tab').on('click', function () {
        var tab = $(this).data('tab');
        
        // Update active tab button
        $(this).closest('.inner-tabs').find('.inner-tab').removeClass('active');
        $(this).addClass('active');
        
        // Show correct panel
        $('.tab-panel').removeClass('active');
        $('#tab-' + tab).addClass('active');
        
        // Reset form when switching to Add tab
        if (tab === 'add') {
            cancelFaqEdit();
        }
    });

    // ── Live preview for stats ────────────────────────────────────────────────
    $(document).on('input', '.stat-icon-input', function () {
        $('#' + $(this).data('preview')).html('<i class="bx ' + $(this).val() + '"></i>');
    });
    $(document).on('input', '.stat-text-input', function () {
        $('#' + $(this).data('preview')).text($(this).val());
    });

    // ── Toast helper ─────────────────────────────────────────────────────────
    var Toast = Swal.mixin({
        toast: true, position: 'top-end',
        showConfirmButton: false,
        timer: 3500, timerProgressBar: true,
        didOpen: function (t) {
            t.addEventListener('mouseenter', Swal.stopTimer);
            t.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });
    function toastSuccess(msg) { Toast.fire({ icon: 'success', title: msg }); }
    function toastError(msg)   { Toast.fire({ icon: 'error',   title: msg }); }
    window.toastSuccess = toastSuccess;
    window.toastError   = toastError;

    // ── Generic AJAX form (hero / stats) ─────────────────────────────────────
    $(document).on('submit', '.ajax-form', function (e) {
        e.preventDefault();
        var $form  = $(this);
        var $btn   = $form.find('[type="submit"]');
        var orig   = $btn.html();

        $btn.prop('disabled', true).html('<span class="spin"></span> Saving…');

        $.ajax({
            url:         $form.attr('action'),
            method:      'POST',
            data:        new FormData(this),
            processData: false,
            contentType: false,
            headers:     { 'X-Requested-With': 'XMLHttpRequest' },
            success: function (res) {
                $btn.prop('disabled', false).html(orig);
                toastSuccess(res.message);
                setTimeout(function () { location.reload(); }, 1500);
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html(orig);
                var msg = (xhr.responseJSON && xhr.responseJSON.message)
                          ? xhr.responseJSON.message
                          : 'Something went wrong.';
                Swal.fire({ icon: 'error', title: 'Error', text: msg, confirmButtonColor: '#2563eb' });
            }
        });
    });

    // ── FAQ Item Form submit (create or update) ───────────────────────────────
    $('#faqItemForm').on('submit', function (e) {
        e.preventDefault();
        var itemId = $('#item_id').val();
        var $btn   = $('#faqSubmitBtn');
        var orig   = $btn.html();

        // Determine URL and method
        var url, method;
        if (itemId) {
            url    = '{{ url("admin/faq-page/items/update") }}/' + itemId;
            method = 'POST';
        } else {
            url    = '{{ route("admin.faq-page.items.create") }}';
            method = 'POST';
        }

        $btn.prop('disabled', true).html('<span class="spin"></span> Saving…');

        $.ajax({
            url:         url,
            method:      method,
            data:        new FormData(this),
            processData: false,
            contentType: false,
            headers:     { 'X-Requested-With': 'XMLHttpRequest' },
            success: function (res) {
                $btn.prop('disabled', false).html(orig);
                toastSuccess(res.message);
                setTimeout(function () { location.reload(); }, 1500);
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html(orig);
                var msg = (xhr.responseJSON && xhr.responseJSON.message)
                          ? xhr.responseJSON.message
                          : 'Something went wrong.';
                Swal.fire({ icon: 'error', title: 'Error', text: msg, confirmButtonColor: '#2563eb' });
            }
        });
    });

});

// ── Edit FAQ Item ─────────────────────────────────────────────────────────────
function editFaqItem(id) {
    $.ajax({
        url:    '{{ url("admin/faq-page/items") }}/' + id,
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (item) {
            $('#item_id').val(item.id);
            $('#faq_category').val(item.category);
            $('#faq_order').val(item.order);
            $('#faq_question').val(item.question);
            $('#faq_answer').val(item.answer);
            $('#faq_status').val(item.status ? '1' : '0');

            $('#faqSubmitBtn').html('<i class="bx bx-save"></i> Update FAQ Item');
            $('#cancelEditBtn').show();

            // Open the FAQ section if collapsed
            var $sectionBody = $('#body-faq-items');
            if (!$sectionBody.hasClass('open')) {
                $('[data-section="faq-items"].section-header').trigger('click');
            }
            
            // Switch to Add/Edit tab
            $('.inner-tab').removeClass('active');
            $('.inner-tab[data-tab="add"]').addClass('active');
            $('.tab-panel').removeClass('active');
            $('#tab-add').addClass('active');
        },
        error: function () {
            toastError('Failed to load FAQ item data.');
        }
    });
}

// ── Delete FAQ Item ───────────────────────────────────────────────────────────
function deleteFaqItem(id) {
    Swal.fire({
        title:              'Delete FAQ Item?',
        text:               'This action cannot be undone.',
        icon:               'warning',
        showCancelButton:   true,
        confirmButtonColor: '#dc2626',
        confirmButtonText:  'Yes, delete it',
        cancelButtonText:   'Cancel'
    }).then(function (result) {
        if (result.isConfirmed) {
            $.ajax({
                url:    '{{ url("admin/faq-page/items/delete") }}/' + id,
                method: 'POST',
                data:   { _token: '{{ csrf_token() }}', _method: 'DELETE' },
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function (res) {
                    toastSuccess(res.message);
                    setTimeout(function () { location.reload(); }, 1500);
                },
                error: function (xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message)
                              ? xhr.responseJSON.message : 'Delete failed.';
                    toastError(msg);
                }
            });
        }
    });
}

// ── Cancel Edit ───────────────────────────────────────────────────────────────
function cancelFaqEdit() {
    $('#item_id').val('');
    $('#faqItemForm')[0].reset();
    $('#faq_order').val('0');
    $('#faq_status').val('1');
    $('#faqSubmitBtn').html('<i class="bx bx-plus"></i> Add FAQ Item');
    $('#cancelEditBtn').hide();
}
</script>
@endpush