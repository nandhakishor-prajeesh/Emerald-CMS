{{-- resources/views/backend/terms/index.blade.php --}}
@extends('backend.layouts.app')

@section('title', 'Terms & Conditions Page Editor')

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

    .section-header { display: flex; align-items: center; gap: 14px; padding: 16px 20px; cursor: pointer; border-bottom: 1px solid transparent; transition: background .12s; }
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
    .inner-tab { padding: 11px 16px; font-size: 13px; font-weight: 500; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; background: none; border: none; }
    .inner-tab:hover { color: var(--text-secondary); }
    .inner-tab.active { color: var(--accent); border-bottom-color: var(--accent); }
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

    .badge-item { display: inline-flex; padding: 4px 12px; background: var(--surface-3); border-radius: 20px; font-size: 12px; }

    .empty-state { text-align: center; padding: 32px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 36px; display: block; margin-bottom: 8px; opacity: .4; }

    .icon-blue   { background: #eff6ff; color: #2563eb; }
    .icon-amber  { background: #fffbeb; color: #d97706; }
    .icon-green  { background: #f0fdf4; color: #16a34a; }
    .icon-violet { background: #f5f3ff; color: #7c3aed; }
    .icon-teal   { background: #f0fdfa; color: #0d9488; }

    .swal2-popup { font-family: 'Inter', system-ui, sans-serif !important; border-radius: 14px !important; }

    .badges-container { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
    .badge-tag { background: #e2e8f0; padding: 4px 12px; border-radius: 20px; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; }
</style>
@endpush

@section('content')

@php
    function getTermsAdminImageUrl($path) {
        if (empty($path)) return null;
        if (filter_var($path, FILTER_VALIDATE_URL)) return $path;
        return asset(ltrim($path, '/'));
    }
@endphp

<div class="page-wrap">
    <div class="page-header">
        <div>
            <h1>Terms & Conditions Page Editor</h1>
            <p>Manage terms and conditions content</p>
        </div>
        <a href="{{ route('terms-and-conditions') }}" target="_blank" class="btn-preview">
            <i class="bx bx-link-external"></i> Preview
        </a>
    </div>

    <div class="info-notice">
        <i class="bx bx-info-circle"></i>
        <span>Manage all terms and conditions content including hero section, intro text, individual terms, questions card, and commitment card.</span>
    </div>

    {{-- HERO SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('hero')">
            <div class="section-icon icon-blue"><i class="bx bx-star"></i></div>
            <div class="section-meta">
                <h2>Hero Section</h2>
                <span>Page heading, highlight text, description & background image</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-hero"></i>
        </div>
        <div class="section-body" id="body-hero">
            <form id="heroForm" action="{{ route('admin.terms-page.hero.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid" style="padding: 20px;">
                    <div class="field span-2">
                        <label>Main Heading *</label>
                        <input type="text" name="heading" class="form-control" value="{{ $hero['heading'] ?? 'Terms & Conditions' }}" required>
                    </div>
                    <div class="field span-2">
                        <label>Highlight Text *</label>
                        <input type="text" name="highlight_text" class="form-control" value="{{ $hero['highlight_text'] ?? 'Conditions' }}" required>
                        <small>Shown in brand blue color</small>
                    </div>
                    <div class="field span-2">
                        <label>Intro Paragraph *</label>
                        <textarea name="paragraph" class="form-control" rows="3" required>{{ $hero['paragraph'] ?? '' }}</textarea>
                    </div>
                    <div class="field span-2">
                        <label>Hero Image</label>
                        @if(!empty($hero['image']))
                        <div class="thumb-wrap">
                            <img src="{{ getTermsAdminImageUrl($hero['image']) }}" class="thumb-img" alt="">
                            <span>Current image (upload to replace)</span>
                        </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                        <small>WebP, JPG, PNG · Max 4 MB</small>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Hero</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- INTRO SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('intro')">
            <div class="section-icon icon-amber"><i class="bx bx-info-circle"></i></div>
            <div class="section-meta">
                <h2>Intro Section</h2>
                <span>Introductory text displayed below hero</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-intro"></i>
        </div>
        <div class="section-body" id="body-intro">
            <form id="introForm" action="{{ route('admin.terms-page.intro.update') }}" method="POST">
                @csrf
                <div class="form-grid" style="padding: 20px;">
                    <div class="field span-2">
                        <label>Intro Content *</label>
                        <textarea name="content" class="form-control" rows="4" required>{{ $intro['content'] ?? '' }}</textarea>
                        <small>This text appears in the callout box after the hero section</small>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Intro</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TERMS ITEMS SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('terms-items')">
            <div class="section-icon icon-green"><i class="bx bx-file"></i></div>
            <div class="section-meta">
                <h2>Terms Items</h2>
                <span>{{ $termsItems->count() }} term(s) · Manage individual terms and conditions</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-terms-items"></i>
        </div>
        <div class="section-body" id="body-terms-items">
            <div class="inner-tabs">
                <button class="inner-tab active" onclick="switchTab(event,'terms-items','list')">List Items</button>
                <button class="inner-tab" onclick="switchTab(event,'terms-items','add')">+ Add New</button>
            </div>

            {{-- List Tab --}}
            <div class="tab-panel active" id="tab-terms-items-list">
                <div class="item-list" style="padding: 20px;">
                    @forelse($termsItems as $item)
                    <div class="item-card" data-id="{{ $item->id }}">
                        <div class="item-card-header">
                            <span class="item-badge">{{ $loop->iteration }}</span>
                            <strong>{{ $item->title }}</strong>
                            <span class="badge-item" style="background: {{ $item->status ? '#16a34a20' : '#dc262620' }}; color: {{ $item->status ? '#16a34a' : '#dc2626' }};">
                                {{ $item->status ? 'Active' : 'Inactive' }}
                            </span>
                            <button type="button" class="btn btn-sm btn-primary" onclick="editTermsItem({{ $item->id }})">
                                <i class="bx bx-edit"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger-ghost" onclick="deleteTermsItem({{ $item->id }})">
                                <i class="bx bx-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="bx bx-file-text"></i>
                        <p>No terms items yet. Use the "Add New" tab to create your first term.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Add/Edit Tab --}}
            <div class="tab-panel" id="tab-terms-items-add">
                <form id="termsItemForm" action="{{ route('admin.terms-page.items.create') }}" method="POST">
                    @csrf
                    <input type="hidden" name="item_id" id="item_id" value="">
                    <div class="form-grid" style="padding: 20px;">
                        <div class="field span-2">
                            <label>Title *</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="e.g., Acceptance of Terms" required>
                        </div>
                        <div class="field span-2">
                            <label>Order</label>
                            <input type="number" name="order" id="order" class="form-control" value="0">
                            <small>Lower numbers appear first</small>
                        </div>
                        <div class="field span-2">
                            <label>Content *</label>
                            <textarea name="content" id="content" class="form-control" rows="8" placeholder="Write the full terms content here. You can use HTML tags like &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, etc." required></textarea>
                            <small>HTML supported (p, ul, li, strong, em, etc.)</small>
                        </div>
                        <div class="field">
                            <label>Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions" style="padding: 0 20px 20px 20px;">
                        <button type="submit" class="btn btn-success" id="submitBtn"><i class="bx bx-plus"></i> Add Terms Item</button>
                        <button type="button" class="btn btn-danger-ghost" id="cancelEditBtn" style="display: none;" onclick="cancelEdit()">Cancel Edit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- QUESTIONS CARD SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('questions-card')">
            <div class="section-icon icon-teal"><i class="bx bx-question-mark"></i></div>
            <div class="section-meta">
                <h2>Questions Card</h2>
                <span>Contact information card for questions</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-questions-card"></i>
        </div>
        <div class="section-body" id="body-questions-card">
            <form id="questionsCardForm" action="{{ route('admin.terms-page.questions-card.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid" style="padding: 20px;">
                    <div class="field span-2">
                        <label>Heading *</label>
                        <input type="text" name="heading" class="form-control" value="{{ $questionsCard['heading'] ?? 'Have Questions?' }}" required>
                    </div>
                    <div class="field span-2">
                        <label>Paragraph *</label>
                        <textarea name="paragraph" class="form-control" rows="3" required>{{ $questionsCard['paragraph'] ?? 'If you have any questions about these Terms & Conditions or require clarification on any clause, our team is ready to help.' }}</textarea>
                    </div>
                    <div class="field">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ $questionsCard['email'] ?? 'emeraldfrp2013@gmail.com' }}" required>
                    </div>
                    <div class="field">
                        <label>Phone *</label>
                        <input type="text" name="phone" class="form-control" value="{{ $questionsCard['phone'] ?? '8714704086' }}" required>
                    </div>
                    <div class="field span-2">
                        <label>Address *</label>
                        <textarea name="address" class="form-control" rows="2" required>{{ $questionsCard['address'] ?? 'Door no:16/1435, VAT Rd, Edakochi, Kochi, Kerala 682010' }}</textarea>
                    </div>
                    <div class="field">
                        <label>Button Text *</label>
                        <input type="text" name="button_text" class="form-control" value="{{ $questionsCard['button_text'] ?? 'Contact Us' }}" required>
                    </div>
                    <div class="field">
                        <label>Button Link *</label>
                        <input type="text" name="button_link" class="form-control" value="{{ $questionsCard['button_link'] ?? '/contact' }}" required>
                    </div>
                    <div class="field span-2">
                        <label>Background Image</label>
                        @if(!empty($questionsCard['image']))
                        <div class="thumb-wrap">
                            <img src="{{ getTermsAdminImageUrl($questionsCard['image']) }}" class="thumb-img" alt="">
                            <span>Current image (upload to replace)</span>
                        </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                        <small>WebP, JPG, PNG · Max 4 MB</small>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Questions Card</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- COMMITMENT CARD SECTION --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('commitment-card')">
            <div class="section-icon icon-violet"><i class="bx bx-check-shield"></i></div>
            <div class="section-meta">
                <h2>Commitment Card</h2>
                <span>Company commitment and badges section</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-commitment-card"></i>
        </div>
        <div class="section-body" id="body-commitment-card">
            <form id="commitmentCardForm" action="{{ route('admin.terms-page.commitment-card.update') }}" method="POST">
                @csrf
                <div class="form-grid" style="padding: 20px;">
                    <div class="field">
                        <label>Icon Class *</label>
                        <input type="text" name="icon" class="form-control" value="{{ $commitmentCard['icon'] ?? 'bx-check-shield' }}" required>
                        <small>Boxicons class e.g., bx-check-shield, bx-trophy, bx-award</small>
                    </div>
                    <div class="field">
                        <label>Heading *</label>
                        <input type="text" name="heading" class="form-control" value="{{ $commitmentCard['heading'] ?? 'Our Commitment' }}" required>
                    </div>
                    <div class="field span-2">
                        <label>Paragraph *</label>
                        <textarea name="paragraph" class="form-control" rows="4" required>{{ $commitmentCard['paragraph'] ?? 'As an ISO Certified company and a registered service provider of Suchitwa Mission Kerala and ANERT, we are committed to transparency, quality, and customer satisfaction in everything we do.' }}</textarea>
                    </div>
                    <div class="field span-2">
                        <label>Badges</label>
                        <div id="badges-container">
                            @php
                                $badges = $commitmentCard['badges'] ?? ['ISO Certified', 'ANERT Partner', 'Patent Holder'];
                            @endphp
                            @foreach($badges as $badge)
                            <div class="badge-input-group" style="display: flex; gap: 8px; margin-bottom: 8px;">
                                <input type="text" name="badges[]" class="form-control" value="{{ $badge }}" placeholder="Badge text" style="flex: 1;">
                                <button type="button" class="btn btn-sm btn-danger-ghost" onclick="$(this).closest('.badge-input-group').remove()">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-success" onclick="addBadgeField()" style="margin-top: 8px;">
                            <i class="bx bx-plus"></i> Add Badge
                        </button>
                        <small>Badges displayed below the paragraph</small>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Commitment Card</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.all.min.js"></script>
<script>
$(function () {

    /* =====================================================================
     * UTILITIES
     * ===================================================================== */

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        didOpen: t => {
            t.addEventListener('mouseenter', Swal.stopTimer);
            t.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    function toastSuccess(msg) { Toast.fire({ icon: 'success', title: msg }); }
    function toastError(msg)   { Toast.fire({ icon: 'error',   title: msg }); }

    /** Set button into loading state; returns a restore function. */
    function setLoading($btn) {
        const original = $btn.html();
        $btn.prop('disabled', true).html('<span class="spin"></span> Saving…');
        return () => $btn.prop('disabled', false).html(original);
    }

    /** Extract first validation error or fallback message from XHR. */
    function parseError(xhr) {
        const json = xhr.responseJSON;
        if (!json) return 'Something went wrong. Please try again.';
        if (json.errors) return Object.values(json.errors)[0][0];
        return json.message || 'Something went wrong.';
    }

    function showErrorAlert(xhr) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: parseError(xhr),
            confirmButtonColor: '#2563eb'
        });
    }

    /**
     * Generic AJAX submit helper.
     * @param {object} opts - { url, method, data, $btn, onSuccess }
     */
    function ajaxSubmit({ url, method = 'POST', data, $btn, onSuccess }) {
        const restore = setLoading($btn);
        $.ajax({
            url,
            method,
            data,
            processData: false,
            contentType: false,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success(res) {
                restore();
                toastSuccess(res.message);
                if (onSuccess) onSuccess(res);
            },
            error(xhr) {
                restore();
                showErrorAlert(xhr);
            }
        });
    }

    /* =====================================================================
     * ACCORDION
     * ===================================================================== */

    window.toggleSection = function (id) {
        const $body    = $('#body-' + id);
        const $chevron = $('#chevron-' + id);
        const $header  = $body.prev();
        $body.toggleClass('open');
        $chevron.toggleClass('open');
        $header.toggleClass('active', $body.hasClass('open'));
    };

    /* =====================================================================
     * INNER TABS
     * ===================================================================== */

    window.switchTab = function (e, section, tab) {
        const $tabList = $(e.target).closest('.inner-tabs');
        $tabList.find('.inner-tab').removeClass('active');
        $(e.target).addClass('active');

        $('[id^="tab-' + section + '-"]').removeClass('active');
        $('#tab-' + section + '-' + tab).addClass('active');

        // Reset form only when user manually clicks "+ Add New"
        if (tab === 'add') resetTermsItemForm();
    };

    /** Switch tab without triggering a form reset (used internally by editTermsItem). */
    function switchTabDirect(section, tab) {
        const $tabList = $(`[onclick*="switchTab(event,'${section}'"]`).closest('.inner-tabs');
        $tabList.find('.inner-tab').removeClass('active');
        $tabList.find(`[onclick*="switchTab(event,'${section}','${tab}')"]`).addClass('active');

        $('[id^="tab-' + section + '-"]').removeClass('active');
        $('#tab-' + section + '-' + tab).addClass('active');
    }

    /* =====================================================================
     * HERO FORM
     * ===================================================================== */

    $('#heroForm').on('submit', function (e) {
        e.preventDefault();
        ajaxSubmit({
            url  : $(this).attr('action'),
            data : new FormData(this),
            $btn : $(this).find('[type="submit"]'),
        });
    });

    /* =====================================================================
     * INTRO FORM
     * ===================================================================== */

    $('#introForm').on('submit', function (e) {
        e.preventDefault();
        ajaxSubmit({
            url  : $(this).attr('action'),
            data : new FormData(this),
            $btn : $(this).find('[type="submit"]'),
        });
    });

    /* =====================================================================
     * QUESTIONS CARD FORM
     * ===================================================================== */

    $('#questionsCardForm').on('submit', function (e) {
        e.preventDefault();
        ajaxSubmit({
            url  : $(this).attr('action'),
            data : new FormData(this),
            $btn : $(this).find('[type="submit"]'),
        });
    });

    /* =====================================================================
     * COMMITMENT CARD FORM
     * ===================================================================== */

    $('#commitmentCardForm').on('submit', function (e) {
        e.preventDefault();
        ajaxSubmit({
            url  : $(this).attr('action'),
            data : new FormData(this),
            $btn : $(this).find('[type="submit"]'),
        });
    });

    /* =====================================================================
     * TERMS ITEMS FORM  (create + update in one handler)
     * ===================================================================== */

    $('#termsItemForm').on('submit', function (e) {
        e.preventDefault();

        const itemId   = $('#item_id').val();
        const isEdit   = !!itemId;
        const formData = new FormData(this);

        // Override URL and spoof PUT for updates; always POST over the wire
        const url = isEdit
            ? `/admin/terms-page/items/update/${itemId}`
            : $(this).attr('action');

        if (isEdit) formData.append('_method', 'PUT');

        ajaxSubmit({
            url,
            data : formData,
            $btn : $('#submitBtn'),
            onSuccess() {
                setTimeout(() => location.reload(), 1500);
            }
        });
    });

    /* =====================================================================
     * TERMS ITEMS — CRUD ACTIONS
     * ===================================================================== */

    /** Load item data into the form and switch to the edit tab. */
    window.editTermsItem = function (id) {
        $.ajax({
            url    : `/admin/terms-page/items/${id}`,
            method : 'GET',
            success(item) {
                // Switch tab before populating so cancelEdit() isn't triggered
                switchTabDirect('terms-items', 'add');

                $('#item_id').val(item.id);
                $('#title').val(item.title);
                $('#order').val(item.order);
                $('#content').val(item.content);
                $('#status').val(item.status ? '1' : '0');

                $('#submitBtn').html('<i class="bx bx-save"></i> Update Terms Item');
                $('#cancelEditBtn').show();
            },
            error() {
                toastError('Failed to load item data. Please try again.');
            }
        });
    };

    /** Confirm and permanently delete a terms item. */
    window.deleteTermsItem = function (id) {
        Swal.fire({
            title             : 'Delete this term?',
            text              : 'This action cannot be undone.',
            icon              : 'warning',
            showCancelButton  : true,
            confirmButtonColor: '#dc2626',
            confirmButtonText : 'Yes, delete it',
            cancelButtonText  : 'Cancel'
        }).then(result => {
            if (!result.isConfirmed) return;
            $.ajax({
                url    : `/admin/terms-page/items/delete/${id}`,
                method : 'DELETE',
                data   : { _token: '{{ csrf_token() }}' },
                success(res) {
                    toastSuccess(res.message);
                    setTimeout(() => location.reload(), 1500);
                },
                error(xhr) {
                    toastError(parseError(xhr));
                }
            });
        });
    };

    /** Reset the terms item form back to "Add" mode. */
    function resetTermsItemForm() {
        $('#item_id').val('');
        $('#termsItemForm')[0].reset();
        $('#order').val('0');
        $('#status').val('1');
        $('#submitBtn').html('<i class="bx bx-plus"></i> Add Terms Item');
        $('#cancelEditBtn').hide();
    }

    // Expose for the Cancel button's inline onclick=""
    window.cancelEdit = resetTermsItemForm;

    /* =====================================================================
     * COMMITMENT CARD — DYNAMIC BADGE FIELDS
     * ===================================================================== */

    window.addBadgeField = function () {
        const $badge = $('<div>', {
            class : 'badge-input-group',
            css   : { display: 'flex', gap: '8px', marginBottom: '8px' }
        }).html(`
            <input type="text" name="badges[]" class="form-control" placeholder="Badge text" style="flex:1;">
            <button type="button" class="btn btn-sm btn-danger-ghost" onclick="$(this).closest('.badge-input-group').remove()">
                <i class="bx bx-trash"></i>
            </button>
        `);
        $('#badges-container').append($badge);
    };

}); // end DOM ready
</script>
@endpush