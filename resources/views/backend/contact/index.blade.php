{{-- resources/views/backend/contact/index.blade.php --}}
@extends('backend.layouts.app')

@section('title', 'Contact Page Editor')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.min.css">
<style>
    :root {
        --accent: #2563eb;
        --accent-light: #eff6ff;
        --accent-hover: #1d4ed8;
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
        --shadow-sm: 0 1px 2px rgba(0,0,0,.05);
        --shadow-md: 0 4px 6px rgba(0,0,0,.07), 0 2px 4px rgba(0,0,0,.06);
        --radius: 10px;
        --radius-sm: 6px;
        --radius-lg: 14px;
    }

    * { box-sizing: border-box; }
    body { background: #f1f5f9; font-family: 'Inter', system-ui, sans-serif; }

    /* ─── Layout ─── */
    .page-wrap { margin: 0 auto; padding: 28px 20px 60px; }

    /* ─── Page Header ─── */
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
    .page-header h1 { font-size: 20px; font-weight: 700; color: var(--text-primary); letter-spacing: -.3px; margin: 0; }
    .page-header p { font-size: 13px; color: var(--text-muted); margin: 2px 0 0; }
    .btn-preview { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: var(--surface); border: 1px solid var(--border-strong); border-radius: var(--radius-sm); font-size: 13px; font-weight: 500; color: var(--text-secondary); text-decoration: none; transition: all .15s; }
    .btn-preview:hover { background: var(--surface-3); color: var(--text-primary); }

    /* ─── Section Accordion ─── */
    .section-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); margin-bottom: 12px; overflow: hidden; transition: box-shadow .15s; }
    .section-card:has(.section-body.open) { box-shadow: var(--shadow-md); }
    .section-header { display: flex; align-items: center; gap: 14px; padding: 16px 20px; cursor: pointer; user-select: none; border-bottom: 1px solid transparent; transition: background .12s, border-color .12s; }
    .section-header:hover { background: var(--surface-2); }
    .section-header.active { border-bottom-color: var(--border); }
    .section-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
    .section-meta { flex: 1; min-width: 0; }
    .section-meta h2 { font-size: 14.5px; font-weight: 600; color: var(--text-primary); margin: 0; }
    .section-meta span { font-size: 12px; color: var(--text-muted); }
    .section-chevron { color: var(--text-muted); font-size: 18px; transition: transform .2s; flex-shrink: 0; }
    .section-chevron.open { transform: rotate(180deg); }
    .section-body { display: none; }
    .section-body.open { display: block; }

    /* ─── Inner Tabs ─── */
    .inner-tabs { display: flex; border-bottom: 1px solid var(--border); padding: 0 20px; background: var(--surface-2); }
    .inner-tab { padding: 11px 16px; font-size: 13px; font-weight: 500; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -1px; transition: all .15s; background: none; border-top: none; border-left: none; border-right: none; }
    .inner-tab:hover { color: var(--text-secondary); }
    .inner-tab.active { color: var(--accent); border-bottom-color: var(--accent); }
    .tab-panel { display: none; padding: 20px; }
    .tab-panel.active { display: block; }
    .form-area { padding: 20px; }

    /* ─── Form Controls ─── */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-grid.cols-1 { grid-template-columns: 1fr; }
    @media (max-width: 620px) { .form-grid { grid-template-columns: 1fr; } }
    .span-2 { grid-column: 1 / -1; }
    .field { display: flex; flex-direction: column; gap: 5px; }
    .field label { font-size: 12.5px; font-weight: 600; color: var(--text-secondary); letter-spacing: .02em; }
    .field small { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }
    .form-control { width: 100%; padding: 8px 11px; font-size: 13.5px; color: var(--text-primary); background: var(--surface); border: 1px solid var(--border-strong); border-radius: var(--radius-sm); outline: none; transition: border-color .15s, box-shadow .15s; font-family: inherit; }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    textarea.form-control { resize: vertical; min-height: 80px; line-height: 1.5; }
    input[type="file"].form-control { padding: 6px 10px; font-size: 12.5px; cursor: pointer; }
    input[type="file"].form-control::-webkit-file-upload-button { display: none; }
    input[type="file"].form-control::before { content: 'Choose file'; display: inline-block; padding: 3px 9px; background: var(--surface-3); border: 1px solid var(--border); border-radius: 4px; font-size: 12px; margin-right: 8px; cursor: pointer; }

    /* ─── Thumb ─── */
    .thumb-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .thumb-img { width: 90px; height: 60px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border); }

    /* ─── Form Actions ─── */
    .form-actions { display: flex; gap: 10px; align-items: center; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); }

    /* ─── Buttons ─── */
    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 600; cursor: pointer; border: none; text-decoration: none; transition: all .15s; line-height: 1; font-family: inherit; }
    .btn-primary { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: var(--accent-hover); }
    .btn-success { background: var(--success); color: #fff; }
    .btn-success:hover { background: #15803d; }
    .btn-danger-ghost { background: transparent; color: var(--danger); border: 1px solid #fecaca; }
    .btn-danger-ghost:hover { background: #fef2f2; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    .btn i { font-size: 15px; }

    /* ─── Spinner ─── */
    .btn .spin { display: inline-block; width: 13px; height: 13px; border: 2px solid rgba(255,255,255,.3); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }
    .btn-danger-ghost .spin { border-color: rgba(220,38,38,.25); border-top-color: var(--danger); }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ─── Item Cards (info card rows) ─── */
    .item-list { display: flex; flex-direction: column; gap: 10px; }
    .item-card { border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; transition: opacity .25s, transform .25s; }
    .item-card-header { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: var(--surface-2); border-bottom: 1px solid var(--border); }
    .item-badge { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; background: var(--accent); color: #fff; border-radius: 50%; font-size: 11px; font-weight: 700; flex-shrink: 0; }
    .item-card-header strong { font-size: 13px; font-weight: 600; color: var(--text-primary); flex: 1; }
    .item-card-body { padding: 16px 14px; }

    /* ─── Rep row (icon-pick-btn + inputs in one line) ─── */
    .rep-row { display: flex; align-items: center; gap: 8px; background: #f8faff; border: 1px solid #e8eaf6; border-radius: 8px; padding: 8px 10px; }

    /* ─── Icon pick button — exactly from products page ─── */
    .icon-pick-btn {
        width: 36px; height: 36px; border: 1px solid var(--border-strong); border-radius: 6px;
        background: var(--surface); display: flex; align-items: center; justify-content: center;
        cursor: pointer; flex-shrink: 0; color: #6366f1; font-size: 1.15rem;
        transition: all .15s;
    }
    .icon-pick-btn:hover { background: #ede9fe; border-color: #6366f1; }
    .icon-pick-btn.has-icon { background: #ede9fe; border-color: #6366f1; }

    /* ─── Icon picker modal grid item — exactly from products page ─── */
    .icon-grid-item {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        gap: 4px; padding: 8px 4px; border-radius: 8px; cursor: pointer;
        border: 1px solid transparent; transition: all .12s; font-size: .62rem; color: #6c757d;
    }
    .icon-grid-item i { font-size: 1.4rem; color: #374151; }
    .icon-grid-item:hover { background: #ede9fe; border-color: #c7d2fe; color: #4f46e5; }
    .icon-grid-item:hover i { color: #4f46e5; }
    .icon-grid-item.selected { background: #ede9fe; border-color: #6366f1; color: #4f46e5; }
    .icon-grid-item.selected i { color: #4f46e5; }

    /* ─── Empty State ─── */
    .empty-state { text-align: center; padding: 32px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 36px; display: block; margin-bottom: 8px; opacity: .4; }
    .empty-state p { font-size: 13px; }

    /* ─── Section icon colours ─── */
    .icon-blue   { background: #eff6ff; color: #2563eb; }
    .icon-amber  { background: #fffbeb; color: #d97706; }
    .icon-green  { background: #f0fdf4; color: #16a34a; }
    .icon-pink   { background: #fdf2f8; color: #db2777; }

    /* SweetAlert overrides */
    .swal2-popup { font-family: 'Inter', system-ui, sans-serif !important; border-radius: 14px !important; }
    .swal2-title { font-size: 17px !important; font-weight: 700 !important; }
</style>
@endpush

@section('content')

@php
    function getContactAdminImageUrl($path) {
        if (empty($path)) return null;
        if (filter_var($path, FILTER_VALIDATE_URL)) return $path;
        return asset(ltrim($path, '/'));
    }
@endphp

<div class="page-wrap">

    {{-- ── Page Header ── --}}
    <div class="page-header">
        <div>
            <h1>Contact Page Editor</h1>
            <p>Manage all content sections on the Contact page</p>
        </div>
        <a href="/contact" target="_blank" class="btn-preview">
            <i class="bx bx-link-external"></i> Preview
        </a>
    </div>

    {{-- ══════════════════════════════════════════
         1. HERO SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-contact-hero">
        <div class="section-header" onclick="toggleSection('contact-hero')">
            <div class="section-icon icon-blue"><i class="bx bx-star"></i></div>
            <div class="section-meta">
                <h2>Hero Section</h2>
                <span>Page banner · Heading, highlight text, description &amp; image</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-contact-hero"></i>
        </div>
        <div class="section-body" id="body-contact-hero">
            <form class="ajax-form" action="{{ route('admin.contact.hero.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field">
                            <label>Main Heading *</label>
                            <input type="text" name="heading" class="form-control"
                                   value="{{ $hero['heading'] ?? 'Get In' }}" required>
                        </div>
                        <div class="field">
                            <label>Highlighted Text *</label>
                            <input type="text" name="highlight_text" class="form-control"
                                   value="{{ $hero['highlight_text'] ?? 'Touch With Us' }}" required>
                            <small>Rendered in brand blue below the main heading</small>
                        </div>
                        <div class="field span-2">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" rows="3" required>{{ $hero['description'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Hero Image <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                            @if(!empty($hero['image']))
                            <div class="thumb-wrap">
                                <img src="{{ getContactAdminImageUrl($hero['image']) }}" class="thumb-img" alt="">
                                <span style="font-size:12px;color:var(--text-muted)">Current image — upload to replace</span>
                            </div>
                            @endif
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>WebP, JPG, PNG · Max 4 MB</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Hero</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         2. INFO CARDS SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-info-cards">
        <div class="section-header" onclick="toggleSection('info-cards')">
            <div class="section-icon icon-amber"><i class="bx bx-info-circle"></i></div>
            <div class="section-meta">
                <h2>Contact Info Cards</h2>
                <span>{{ count($info['cards'] ?? []) }} card{{ count($info['cards'] ?? []) !== 1 ? 's' : '' }} · Location, Phone, Email, Hours etc.</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-info-cards"></i>
        </div>
        <div class="section-body" id="body-info-cards">
            <div class="inner-tabs" role="tablist">
                <button class="inner-tab active" onclick="switchTab(event,'info-cards','manage')">Section &amp; Cards</button>
                <button class="inner-tab" onclick="switchTab(event,'info-cards','add')">+ Add Card</button>
            </div>

            {{-- ── Manage ── --}}
            <div class="tab-panel active" id="tab-info-cards-manage">
                <form class="ajax-form" action="{{ route('admin.contact.info.update') }}" method="POST">
                    @csrf

                    {{-- Section copy box --}}
                    <div style="background:var(--surface-2);border-radius:var(--radius-sm);padding:14px;margin-bottom:16px;border:1px solid var(--border);">
                        <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 12px;">Section Copy</p>
                        <div class="form-grid">
                            <div class="field span-2">
                                <label>Section Heading *</label>
                                <input type="text" name="heading" class="form-control"
                                       value="{{ $info['heading'] ?? 'Contact Information' }}" required>
                            </div>
                            <div class="field span-2">
                                <label>Description <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                                <textarea name="description" class="form-control" rows="2">{{ $info['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 10px;">Contact Cards</p>

                    <div class="item-list">
                        @forelse($info['cards'] ?? [] as $i => $card)
                        @php $currentIcon = $card['icon'] ?? 'bx bx-map'; @endphp
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge" style="background:#d97706">{{ $i + 1 }}</span>
                                {{-- Live icon preview in header --}}
                                <i class="card-header-icon {{ $currentIcon }}" style="font-size:18px;color:var(--text-secondary)"></i>
                                <strong>{{ $card['label'] ?? 'Card ' . ($i + 1) }}</strong>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-btn"
                                        data-url="{{ route('admin.contact.info.delete', $i) }}"
                                        data-confirm="Delete this info card?"
                                        data-subtitle="This action cannot be undone.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="form-grid">

                                    {{-- ── Icon Picker field ── --}}
                                    <div class="field span-2">
                                        <label>Icon *</label>
                                        <div class="rep-row" style="background:var(--surface-2);">
                                            {{-- Trigger button — identical pattern to products page --}}
                                            <button type="button"
                                                    class="icon-pick-btn js-icon-pick {{ !empty($currentIcon) ? 'has-icon' : '' }}"
                                                    onclick="openIconPicker(this)"
                                                    title="Click to choose an icon">
                                                <i class="{{ $currentIcon ?: 'bx bx-grid-alt' }}"></i>
                                            </button>
                                            {{-- Hidden input — sibling to the button, same as products page --}}
                                            <input type="hidden"
                                                   class="icon-hidden-input"
                                                   name="cards[{{ $i }}][icon]"
                                                   value="{{ $currentIcon }}">
                                            <span style="font-size:12px;color:var(--text-muted);font-family:monospace;" class="icon-label-display">{{ $currentIcon }}</span>
                                        </div>
                                        <small>Click the icon button to open the picker</small>
                                    </div>

                                    <div class="field">
                                        <label>Label *</label>
                                        <input type="text" name="cards[{{ $i }}][label]" class="form-control"
                                               value="{{ $card['label'] ?? '' }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Value *</label>
                                        <input type="text" name="cards[{{ $i }}][value]" class="form-control"
                                               value="{{ $card['value'] ?? '' }}" required>
                                    </div>
                                    <div class="field span-2">
                                        <label>Link <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                                        <input type="text" name="cards[{{ $i }}][link]" class="form-control"
                                               value="{{ $card['link'] ?? '' }}"
                                               placeholder="tel:+918714704086  or  mailto:info@example.com  or  https://maps.google.com/...">
                                        <small>Makes the entire card clickable</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-info-circle"></i>
                            <p>No contact cards yet. Use the <strong>Add Card</strong> tab to create one.</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Section &amp; Cards</button>
                    </div>
                </form>
            </div>

            {{-- ── Add ── --}}
            <div class="tab-panel" id="tab-info-cards-add">
                <form class="ajax-form" action="{{ route('admin.contact.info.add') }}" method="POST">
                    @csrf
                    <div class="form-grid">

                        {{-- ── Icon Picker field (add form) ── --}}
                        <div class="field span-2">
                            <label>Icon *</label>
                            <div class="rep-row" style="background:var(--surface-2);">
                                <button type="button"
                                        class="icon-pick-btn js-icon-pick"
                                        onclick="openIconPicker(this)"
                                        title="Click to choose an icon">
                                    {{-- Default placeholder — no icon chosen yet --}}
                                    <i class="bx bx-grid-alt" style="opacity:.45"></i>
                                </button>
                                <input type="hidden" class="icon-hidden-input" name="icon" value="">
                                <span style="font-size:12px;color:var(--text-muted);font-family:monospace;" class="icon-label-display">— pick an icon —</span>
                            </div>
                            <small>Click the button to choose a Boxicons icon</small>
                        </div>

                        <div class="field">
                            <label>Label *</label>
                            <input type="text" name="label" class="form-control"
                                   placeholder="e.g. Phone Number" required>
                        </div>
                        <div class="field">
                            <label>Value *</label>
                            <input type="text" name="value" class="form-control"
                                   placeholder="e.g. +91 87147 04086" required>
                        </div>
                        <div class="field span-2">
                            <label>Link <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                            <input type="text" name="link" class="form-control"
                                   placeholder="tel:+918714704086  or  mailto:...  or  https://...">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success"><i class="bx bx-plus"></i> Add Card</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         3. CONTACT FORM SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-form-section">
        <div class="section-header" onclick="toggleSection('form-section')">
            <div class="section-icon icon-green"><i class="bx bx-envelope"></i></div>
            <div class="section-meta">
                <h2>Contact Form Section</h2>
                <span>Heading, description, success message &amp; button text</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-form-section"></i>
        </div>
        <div class="section-body" id="body-form-section">
            <form class="ajax-form" action="{{ route('admin.contact.form.update') }}" method="POST">
                @csrf
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field span-2">
                            <label>Form Heading *</label>
                            <input type="text" name="heading" class="form-control"
                                   value="{{ $form['heading'] ?? 'Send Us a Message' }}" required>
                        </div>
                        <div class="field span-2">
                            <label>Description <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                            <textarea name="description" class="form-control" rows="2">{{ $form['description'] ?? '' }}</textarea>
                        </div>
                        <div class="field">
                            <label>Submit Button Text</label>
                            <input type="text" name="button_text" class="form-control"
                                   value="{{ $form['button_text'] ?? 'Send Message' }}">
                        </div>
                        <div class="field">
                            <label>Success Message *</label>
                            <input type="text" name="success_message" class="form-control"
                                   value="{{ $form['success_message'] ?? 'Your message has been sent. We will get back to you soon.' }}" required>
                            <small>Shown to the user after a successful form submission</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Form Settings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         4. MAP SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-map-section">
        <div class="section-header" onclick="toggleSection('map-section')">
            <div class="section-icon icon-pink"><i class="bx bx-map"></i></div>
            <div class="section-meta">
                <h2>Map Section</h2>
                <span>Heading, description &amp; Google Maps embed code</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-map-section"></i>
        </div>
        <div class="section-body" id="body-map-section">
            <form class="ajax-form" action="{{ route('admin.contact.map.update') }}" method="POST">
                @csrf
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field span-2">
                            <label>Map Heading *</label>
                            <input type="text" name="heading" class="form-control"
                                   value="{{ $map['heading'] ?? 'Find Us Here' }}" required>
                        </div>
                        <div class="field span-2">
                            <label>Description <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                            <textarea name="description" class="form-control" rows="2">{{ $map['description'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Google Maps Embed Code *</label>
                            <textarea name="embed_code" class="form-control" rows="5"
                                      placeholder='&lt;iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450" ...&gt;&lt;/iframe&gt;' required>{{ $map['embed_code'] ?? '' }}</textarea>
                            <small>Go to Google Maps → Share → Embed a map → copy the full &lt;iframe&gt; tag and paste it here</small>
                        </div>
                        {{-- Live preview of saved embed --}}
                        @if(!empty($map['embed_code']))
                        <div class="field span-2">
                            <label>Current Map Preview</label>
                            <div style="border-radius:var(--radius-sm);overflow:hidden;border:1px solid var(--border);height:220px;">
                                {!! $map['embed_code'] !!}
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Map Settings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>{{-- /page-wrap --}}

{{-- ══════════════════════════════════════════════════════════
     ICON PICKER MODAL
     Identical structure to the products page (#iconPickerModal)
══════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="iconPickerModal" tabindex="-1" aria-hidden="true" style="z-index:1060;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title fw-semibold mb-0">
                    <i class="bx bx-grid-alt me-2 text-primary"></i>Choose an Icon
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <input type="text" id="iconSearch"
                       class="form-control form-control-sm mb-3"
                       placeholder="Search icons… (map, phone, email, clock…)">
                <div id="iconGrid"
                     style="display:grid;grid-template-columns:repeat(auto-fill,minmax(68px,1fr));gap:.5rem;max-height:380px;overflow-y:auto;">
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.all.min.js"></script>

<script>
/* ═══════════════════════════════════════════════════════════════
   ICON DATA
   Contact-page–relevant Boxicons. Matches the products page
   format exactly: ['bx-class-name', 'Label']
═══════════════════════════════════════════════════════════════ */
const ICONS = [
    /* Location */
    ['bx-map',             'Map'],
    ['bx-map-pin',         'Map Pin'],
    ['bx-location-plus',   'Location+'],
    ['bx-navigation',      'Navigate'],
    ['bx-current-location','Current Loc'],
    /* Phone & Mobile */
    ['bx-phone',           'Phone'],
    ['bx-phone-call',      'Phone Call'],
    ['bx-mobile',          'Mobile'],
    ['bx-mobile-alt',      'Mobile Alt'],
    /* Email & Message */
    ['bx-envelope',        'Email'],
    ['bx-mail-send',       'Send Mail'],
    ['bx-message',         'Message'],
    ['bx-message-dots',    'Msg Dots'],
    ['bx-message-rounded', 'Msg Round'],
    ['bx-chat',            'Chat'],
    /* Time & Schedule */
    ['bx-time',            'Time'],
    ['bx-time-five',       'Time 5'],
    ['bx-calendar',        'Calendar'],
    ['bx-alarm',           'Alarm'],
    ['bx-timer',           'Timer'],
    ['bx-stopwatch',       'Stopwatch'],
    /* Social / Brands */
    ['bxl-whatsapp',       'WhatsApp'],
    ['bxl-facebook',       'Facebook'],
    ['bxl-instagram-alt',  'Instagram'],
    ['bxl-twitter-x',      'Twitter X'],
    ['bxl-youtube',        'YouTube'],
    ['bxl-linkedin',       'LinkedIn'],
    /* Web & Link */
    ['bx-globe',           'Globe'],
    ['bx-link',            'Link'],
    ['bx-link-external',   'Ext Link'],
    /* Office & Business */
    ['bx-building',        'Building'],
    ['bx-building-house',  'House'],
    ['bx-briefcase',       'Briefcase'],
    ['bx-store',           'Store'],
    ['bx-store-alt',       'Store Alt'],
    ['bx-factory',         'Factory'],
    /* People */
    ['bx-user',            'User'],
    ['bx-group',           'Group'],
    ['bx-support',         'Support'],
    ['bx-headphone',       'Headphone'],
    /* Info & Misc */
    ['bx-info-circle',     'Info'],
    ['bx-help-circle',     'Help'],
    ['bx-printer',         'Printer'],
    ['bx-fax',             'Fax'],
    ['bx-pin',             'Pin'],
    ['bx-flag',            'Flag'],
    ['bx-star',            'Star'],
    ['bx-check-circle',    'Check'],
];

/* ═══════════════════════════════════════════════════════════════
   ICON PICKER  (identical logic to products page)
═══════════════════════════════════════════════════════════════ */
let _iconPickerTarget = null;

function openIconPicker(triggerBtn) {
    _iconPickerTarget = triggerBtn;

    // Mark the currently selected icon in the grid
    const currentVal = $(triggerBtn).siblings('.icon-hidden-input').val() || '';
    renderIconGrid('', currentVal);
    $('#iconSearch').val('');

    const pickerModal = new bootstrap.Modal(document.getElementById('iconPickerModal'));
    pickerModal.show();
}

function renderIconGrid(filter, selectedClass) {
    const $grid = $('#iconGrid').empty();
    const q = filter.toLowerCase();

    ICONS
        .filter(([cls, label]) => !q || label.toLowerCase().includes(q) || cls.includes(q))
        .forEach(([cls, label]) => {
            const fullClass = cls.startsWith('bxl-') ? 'bxl ' + cls : 'bx ' + cls;
            const isSelected = fullClass === selectedClass;
            $grid.append(
                `<div class="icon-grid-item ${isSelected ? 'selected' : ''}"
                      data-class="${fullClass}" data-label="${label}"
                      title="${label}">
                    <i class="${fullClass}"></i>
                    <span>${label}</span>
                </div>`
            );
        });

    if ($grid.children().length === 0) {
        $grid.append(`<div style="grid-column:1/-1;text-align:center;padding:24px;color:#94a3b8;font-size:13px;">No icons match "${filter}"</div>`);
    }
}

// Live search inside the picker modal
$(document).on('input', '#iconSearch', function () {
    const currentVal = _iconPickerTarget
        ? $(_iconPickerTarget).siblings('.icon-hidden-input').val()
        : '';
    renderIconGrid($(this).val(), currentVal);
});

// Icon selected from grid
$(document).on('click', '.icon-grid-item', function () {
    const iconClass = $(this).data('class');

    if (_iconPickerTarget) {
        const $btn = $(_iconPickerTarget);

        // Update the trigger button — exactly like products page
        $btn.html(`<i class="${iconClass}"></i>`).addClass('has-icon');

        // Update the sibling hidden input — exactly like products page
        $btn.siblings('.icon-hidden-input').val(iconClass);

        // Update the label display next to the button
        $btn.siblings('.icon-label-display').text(iconClass);

        // Also update the card-header icon preview if we're editing an existing card
        const $card = $btn.closest('.item-card');
        if ($card.length) {
            $card.find('.card-header-icon')
                 .attr('class', 'card-header-icon ' + iconClass)
                 .css({ fontSize: '18px', color: 'var(--text-secondary)' });
        }
    }

    bootstrap.Modal.getInstance(document.getElementById('iconPickerModal')).hide();
});

/* ═══════════════════════════════════════════════════════════════
   SECTION ACCORDION
═══════════════════════════════════════════════════════════════ */
function toggleSection(id) {
    const body    = document.getElementById('body-' + id);
    const chevron = document.getElementById('chevron-' + id);
    const header  = body.previousElementSibling;
    const isOpen  = body.classList.contains('open');
    body.classList.toggle('open');
    chevron.classList.toggle('open');
    header.classList.toggle('active', !isOpen);
}

/* ═══════════════════════════════════════════════════════════════
   INNER TABS
═══════════════════════════════════════════════════════════════ */
function switchTab(e, section, tab) {
    const tabList = e.target.closest('.inner-tabs');
    tabList.querySelectorAll('.inner-tab').forEach(t => t.classList.remove('active'));
    e.target.classList.add('active');
    document.querySelectorAll('[id^="tab-' + section + '-"]').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + section + '-' + tab).classList.add('active');
}

/* ═══════════════════════════════════════════════════════════════
   TOAST HELPERS
═══════════════════════════════════════════════════════════════ */
const Toast = Swal.mixin({
    toast: true, position: 'top-end',
    showConfirmButton: false, timer: 3500, timerProgressBar: true,
    didOpen: toast => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
});
function toastSuccess(msg) { Toast.fire({ icon: 'success', title: msg }); }
function toastError(msg)   { Toast.fire({ icon: 'error',   title: msg }); }

/* ═══════════════════════════════════════════════════════════════
   AJAX FORM SUBMISSION
═══════════════════════════════════════════════════════════════ */
$(document).on('submit', '.ajax-form', function (e) {
    e.preventDefault();
    const $form    = $(this);
    const $btn     = $form.find('[type="submit"]');
    const origHTML = $btn.html();
    const isAdd    = $btn.hasClass('btn-success');

    $btn.prop('disabled', true).html('<span class="spin"></span> Saving…');

    $.ajax({
        url: $form.attr('action'), method: 'POST',
        data: new FormData(this), processData: false, contentType: false,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success(res) {
            $btn.prop('disabled', false).html(origHTML);
            if (isAdd) $form[0].reset();
            toastSuccess(res && res.message ? res.message : 'Saved successfully.');
        },
        error(xhr) {
            $btn.prop('disabled', false).html(origHTML);
            let errMsg = 'Something went wrong. Please try again.';
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) errMsg = xhr.responseJSON.message;
                else if (xhr.responseJSON.errors) {
                    const first = Object.values(xhr.responseJSON.errors)[0];
                    errMsg = Array.isArray(first) ? first[0] : first;
                }
            }
            Swal.fire({ icon: 'error', title: 'Error', text: errMsg, confirmButtonColor: '#2563eb' });
        }
    });
});

/* ═══════════════════════════════════════════════════════════════
   DELETE BUTTONS
═══════════════════════════════════════════════════════════════ */
$(document).on('click', '.delete-btn', function () {
    const $btn     = $(this);
    const url      = $btn.data('url');
    const title    = $btn.data('confirm')  || 'Are you sure?';
    const subtitle = $btn.data('subtitle') || 'This action cannot be undone.';

    Swal.fire({
        title, text: subtitle, icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626', cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Yes, delete it', cancelButtonText: 'Cancel',
        reverseButtons: true,
    }).then(result => {
        if (!result.isConfirmed) return;
        $btn.prop('disabled', true).html('<span class="spin"></span>');
        $.ajax({
            url, method: 'POST',
            data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success(res) {
                const $card = $btn.closest('.item-card');
                $card.css({ transition: 'opacity .25s, transform .25s', opacity: 0, transform: 'translateX(12px)' });
                setTimeout(() => {
                    $card.remove();
                    toastSuccess(res && res.message ? res.message : 'Deleted successfully.');
                }, 260);
            },
            error(xhr) {
                $btn.prop('disabled', false).html('<i class="bx bx-trash"></i> Delete');
                toastError(xhr.responseJSON?.message || 'Delete failed. Please try again.');
            }
        });
    });
});
</script>
@endpush