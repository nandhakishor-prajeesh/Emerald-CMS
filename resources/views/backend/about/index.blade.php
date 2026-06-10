{{-- resources/views/backend/about/index.blade.php --}}
@extends('backend.layouts.app')

@section('title', 'About Page Editor')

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
        --shadow: 0 1px 3px rgba(0,0,0,.1), 0 1px 2px rgba(0,0,0,.06);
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

    .section-body { display: none; padding: 0; }
    .section-body.open { display: block; }

    /* ─── Inner Tabs ─── */
    .inner-tabs { display: flex; gap: 0; border-bottom: 1px solid var(--border); padding: 0 20px; background: var(--surface-2); }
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

    .form-control {
        width: 100%; padding: 8px 11px; font-size: 13.5px; color: var(--text-primary);
        background: var(--surface); border: 1px solid var(--border-strong); border-radius: var(--radius-sm);
        outline: none; transition: border-color .15s, box-shadow .15s; font-family: inherit;
    }
    .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    textarea.form-control { resize: vertical; min-height: 80px; line-height: 1.5; }
    input[type="file"].form-control { padding: 6px 10px; font-size: 12.5px; cursor: pointer; }
    input[type="file"].form-control::-webkit-file-upload-button { display: none; }
    input[type="file"].form-control::before { content: 'Choose file'; display: inline-block; padding: 3px 9px; background: var(--surface-3); border: 1px solid var(--border); border-radius: 4px; font-size: 12px; margin-right: 8px; cursor: pointer; }

    /* ─── Thumb image ─── */
    .thumb-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .thumb-img { width: 64px; height: 64px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border); }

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
    .btn .spin {
        display: inline-block; width: 13px; height: 13px;
        border: 2px solid rgba(255,255,255,.3); border-top-color: #fff;
        border-radius: 50%; animation: spin .6s linear infinite;
    }
    .btn-danger-ghost .spin { border-color: rgba(220,38,38,.25); border-top-color: var(--danger); }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ─── Item Cards ─── */
    .item-list { display: flex; flex-direction: column; gap: 10px; }
    .item-card { border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; transition: opacity .25s, transform .25s; }
    .item-card-header { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: var(--surface-2); border-bottom: 1px solid var(--border); }
    .item-badge { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; background: var(--accent); color: #fff; border-radius: 50%; font-size: 11px; font-weight: 700; flex-shrink: 0; }
    .item-card-header strong { font-size: 13px; font-weight: 600; color: var(--text-primary); flex: 1; }
    .item-card-body { padding: 16px 14px; }

    /* ─── Logo thumbnail in expertise cards ─── */
    .logo-thumb { width: 56px; height: 40px; object-fit: contain; border-radius: 4px; border: 1px solid var(--border); background: #fff; padding: 2px; flex-shrink: 0; }
    .logo-thumb-placeholder { width: 56px; height: 40px; background: var(--surface-3); border-radius: 4px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .logo-thumb-placeholder i { font-size: 18px; color: var(--text-muted); }

    /* ─── Empty State ─── */
    .empty-state { text-align: center; padding: 32px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 36px; display: block; margin-bottom: 8px; opacity: .4; }
    .empty-state p { font-size: 13px; }

    /* ─── Section icon colours ─── */
    .icon-blue   { background: #eff6ff; color: #2563eb; }
    .icon-amber  { background: #fffbeb; color: #d97706; }
    .icon-green  { background: #f0fdf4; color: #16a34a; }
    .icon-violet { background: #f5f3ff; color: #7c3aed; }
    .icon-teal   { background: #f0fdfa; color: #0d9488; }

    .save-note { font-size: 12px; color: var(--text-muted); }

    /* SweetAlert overrides */
    .swal2-popup { font-family: 'Inter', system-ui, sans-serif !important; border-radius: 14px !important; }
    .swal2-title { font-size: 17px !important; font-weight: 700 !important; }
</style>
@endpush

@section('content')

@php
    function getAboutAdminImageUrl($path) {
        if (empty($path)) return null;
        if (filter_var($path, FILTER_VALIDATE_URL)) return $path;
        return asset(ltrim($path, '/'));
    }
@endphp

<div class="page-wrap">

    {{-- ── Page Header ── --}}
    <div class="page-header">
        <div>
            <h1>About Page Editor</h1>
            <p>Manage all content sections on the About page</p>
        </div>
        <a href="/about" target="_blank" class="btn-preview">
            <i class="bx bx-link-external"></i> Preview
        </a>
    </div>

    {{-- ══════════════════════════════════════════
         1. HERO SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-about-hero">
        <div class="section-header" onclick="toggleSection('about-hero')">
            <div class="section-icon icon-blue"><i class="bx bx-star"></i></div>
            <div class="section-meta">
                <h2>Hero Section</h2>
                <span>Page banner · Heading, highlight text, paragraph &amp; image</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-about-hero"></i>
        </div>

        <div class="section-body" id="body-about-hero">
            <form class="ajax-form" action="{{ route('admin.about.hero.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field">
                            <label>Main Heading *</label>
                            <input type="text" name="heading" class="form-control"
                                   value="{{ $hero['heading'] ?? 'About' }}" required>
                        </div>
                        <div class="field">
                            <label>Highlighted Text *</label>
                            <input type="text" name="highlight_text" class="form-control"
                                   value="{{ $hero['highlight_text'] ?? 'EMERALD ENTERPRISES' }}" required>
                            <small>Rendered in brand blue below the main heading</small>
                        </div>
                        <div class="field span-2">
                            <label>Paragraph *</label>
                            <textarea name="paragraph" class="form-control" rows="3" required>{{ $hero['paragraph'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Hero Image</label>
                            @if(!empty($hero['image']))
                            <div class="thumb-wrap">
                                <img src="{{ getAboutAdminImageUrl($hero['image']) }}"
                                     class="thumb-img" style="width:90px;height:60px" alt="">
                                <span style="font-size:12px;color:var(--text-muted)">Current image (upload to replace)</span>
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
         2. ABOUT BODY SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-about-body">
        <div class="section-header" onclick="toggleSection('about-body')">
            <div class="section-icon icon-amber"><i class="bx bx-building-house"></i></div>
            <div class="section-meta">
                <h2>About Section</h2>
                <span>Company introduction · Heading, 2 paragraphs &amp; image</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-about-body"></i>
        </div>

        <div class="section-body" id="body-about-body">
            <form class="ajax-form" action="{{ route('admin.about.about.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field span-2">
                            <label>Heading *</label>
                            <input type="text" name="heading" class="form-control"
                                   value="{{ $about['heading'] ?? 'Sustainable Solutions. Advanced Technology.' }}" required>
                        </div>
                        <div class="field span-2">
                            <label>Paragraph 1 *</label>
                            <textarea name="paragraph_1" class="form-control" rows="4" required>{{ $about['paragraph_1'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Paragraph 2 *</label>
                            <textarea name="paragraph_2" class="form-control" rows="4" required>{{ $about['paragraph_2'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Section Image</label>
                            @if(!empty($about['image']))
                            <div class="thumb-wrap">
                                <img src="{{ getAboutAdminImageUrl($about['image']) }}"
                                     class="thumb-img" style="width:90px;height:60px" alt="">
                                <span style="font-size:12px;color:var(--text-muted)">Current image (upload to replace)</span>
                            </div>
                            @endif
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>WebP, JPG, PNG · Max 4 MB</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save About Section</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         3. CORE VALUES SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-core-values">
        <div class="section-header" onclick="toggleSection('core-values')">
            <div class="section-icon icon-violet"><i class="bx bx-diamond"></i></div>
            <div class="section-meta">
                <h2>Core Values</h2>
                <span>{{ count($coreValues['cards'] ?? []) }} value card{{ count($coreValues['cards'] ?? []) !== 1 ? 's' : '' }} · Swiper carousel</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-core-values"></i>
        </div>

        <div class="section-body" id="body-core-values">
            <div class="inner-tabs" role="tablist">
                <button class="inner-tab active" onclick="switchTab(event,'core-values','manage')">Section &amp; Cards</button>
                <button class="inner-tab" onclick="switchTab(event,'core-values','add')">+ Add Card</button>
            </div>

            {{-- Manage --}}
            <div class="tab-panel active" id="tab-core-values-manage">
                <form class="ajax-form" action="{{ route('admin.about.core_values.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div style="background:var(--surface-2);border-radius:var(--radius-sm);padding:14px;margin-bottom:16px;border:1px solid var(--border);">
                        <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 12px;">Section Copy</p>
                        <div class="field">
                            <label>Section Heading *</label>
                            <input type="text" name="section_heading" class="form-control"
                                   value="{{ $coreValues['section_heading'] ?? 'Core Values' }}" required>
                        </div>
                    </div>

                    <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 10px;">Value Cards</p>

                    <div class="item-list">
                        @forelse($coreValues['cards'] ?? [] as $i => $card)
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge" style="background:#7c3aed">{{ $i + 1 }}</span>
                                <strong>{{ $card['title'] ?? 'Card ' . ($i + 1) }}</strong>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-btn"
                                        data-url="{{ route('admin.about.core_values.delete', $i) }}"
                                        data-confirm="Delete this core value card?"
                                        data-subtitle="This action cannot be undone.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="form-grid">
                                    <div class="field">
                                        <label>Title *</label>
                                        <input type="text" name="cards[{{ $i }}][title]" class="form-control"
                                               value="{{ $card['title'] ?? '' }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Icon Image</label>
                                        @if(!empty($card['icon']))
                                        <div class="thumb-wrap">
                                            <img src="{{ getAboutAdminImageUrl($card['icon']) }}"
                                                 class="thumb-img" style="width:48px;height:48px;object-fit:contain" alt="">
                                        </div>
                                        @endif
                                        <input type="file" name="cards[{{ $i }}][icon]" class="form-control" accept="image/webp,image/jpeg,image/png">
                                        <small>Max 2 MB</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-diamond"></i>
                            <p>No value cards yet. Use the <strong>Add Card</strong> tab to create one.</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Section &amp; Cards</button>
                    </div>
                </form>
            </div>

            {{-- Add --}}
            <div class="tab-panel" id="tab-core-values-add">
                <form class="ajax-form" action="{{ route('admin.about.core_values.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label>Title *</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="field">
                            <label>Icon Image</label>
                            <input type="file" name="icon" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>Max 2 MB · optional</small>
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
         4. MISSION SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-mission">
        <div class="section-header" onclick="toggleSection('mission')">
            <div class="section-icon icon-teal"><i class="bx bx-target-lock"></i></div>
            <div class="section-meta">
                <h2>Mission Section</h2>
                <span>Heading, paragraph &amp; image</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-mission"></i>
        </div>

        <div class="section-body" id="body-mission">
            <form class="ajax-form" action="{{ route('admin.about.mission.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field span-2">
                            <label>Heading *</label>
                            <input type="text" name="heading" class="form-control"
                                   value="{{ $mission['heading'] ?? 'Driving Our Mission' }}" required>
                        </div>
                        <div class="field span-2">
                            <label>Paragraph *</label>
                            <textarea name="paragraph" class="form-control" rows="4" required>{{ $mission['paragraph'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Mission Image</label>
                            @if(!empty($mission['image']))
                            <div class="thumb-wrap">
                                <img src="{{ getAboutAdminImageUrl($mission['image']) }}"
                                     class="thumb-img" style="width:90px;height:60px" alt="">
                                <span style="font-size:12px;color:var(--text-muted)">Current image (upload to replace)</span>
                            </div>
                            @endif
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>WebP, JPG, PNG · Max 4 MB</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Mission</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         5. CREDENTIALS & EXPERTISE SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-expertise">
        <div class="section-header" onclick="toggleSection('expertise')">
            <div class="section-icon icon-green"><i class="bx bx-award"></i></div>
            <div class="section-meta">
                <h2>Credentials &amp; Expertise</h2>
                <span>{{ count($expertise['logos'] ?? []) }} credential logo{{ count($expertise['logos'] ?? []) !== 1 ? 's' : '' }} · Section heading &amp; description</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-expertise"></i>
        </div>

        <div class="section-body" id="body-expertise">
            <div class="inner-tabs" role="tablist">
                <button class="inner-tab active" onclick="switchTab(event,'expertise','manage')">Section &amp; Logos</button>
                <button class="inner-tab" onclick="switchTab(event,'expertise','add')">+ Add Logo</button>
            </div>

            {{-- Manage --}}
            <div class="tab-panel active" id="tab-expertise-manage">
                <form class="ajax-form" action="{{ route('admin.about.expertise.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div style="background:var(--surface-2);border-radius:var(--radius-sm);padding:14px;margin-bottom:16px;border:1px solid var(--border);">
                        <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 12px;">Section Copy</p>
                        <div class="form-grid">
                            <div class="field span-2">
                                <label>Section Heading *</label>
                                <input type="text" name="section_heading" class="form-control"
                                       value="{{ $expertise['section_heading'] ?? 'Our Credentials & Expertise' }}" required>
                            </div>
                            <div class="field span-2">
                                <label>Description *</label>
                                <textarea name="description" class="form-control" rows="3" required>{{ $expertise['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 10px;">Credential Logos</p>

                    <div class="item-list">
                        @forelse($expertise['logos'] ?? [] as $i => $logo)
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge" style="background:#16a34a">{{ $i + 1 }}</span>
                                @if(!empty($logo['image']))
                                    <img src="{{ getAboutAdminImageUrl($logo['image']) }}" class="logo-thumb" alt="Logo {{ $i + 1 }}">
                                @else
                                    <div class="logo-thumb-placeholder"><i class="bx bx-image"></i></div>
                                @endif
                                <strong>Credential Logo #{{ $i + 1 }}</strong>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-btn"
                                        data-url="{{ route('admin.about.expertise.delete', $i) }}"
                                        data-confirm="Delete Logo #{{ $i + 1 }}?"
                                        data-subtitle="This action cannot be undone.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="field">
                                    <label>Replace Image</label>
                                    <input type="file" name="logos[{{ $i }}][image]" class="form-control" accept="image/webp,image/jpeg,image/png">
                                    <small>WebP, JPG, PNG · Max 2 MB</small>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-award"></i>
                            <p>No credential logos yet. Use the <strong>Add Logo</strong> tab to upload one.</p>
                        </div>
                        @endforelse
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Section &amp; Logos</button>
                    </div>
                </form>
            </div>

            {{-- Add --}}
            <div class="tab-panel" id="tab-expertise-add">
                <form class="ajax-form" action="{{ route('admin.about.expertise.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid cols-1">
                        <div class="field">
                            <label>Logo Image</label>
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>WebP, JPG, PNG · Max 2 MB</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success"><i class="bx bx-plus"></i> Add Logo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>{{-- /page-wrap --}}
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.all.min.js"></script>

<script>
/* ═══════════════════════════════════════════════════════════════════
   SECTION ACCORDION
═══════════════════════════════════════════════════════════════════ */
function toggleSection(id) {
    const body    = document.getElementById('body-' + id);
    const chevron = document.getElementById('chevron-' + id);
    const header  = body.previousElementSibling;
    const isOpen  = body.classList.contains('open');

    body.classList.toggle('open');
    chevron.classList.toggle('open');
    header.classList.toggle('active', !isOpen);
}

/* ═══════════════════════════════════════════════════════════════════
   INNER TABS
═══════════════════════════════════════════════════════════════════ */
function switchTab(e, section, tab) {
    const tabList = e.target.closest('.inner-tabs');
    tabList.querySelectorAll('.inner-tab').forEach(t => t.classList.remove('active'));
    e.target.classList.add('active');

    document.querySelectorAll('[id^="tab-' + section + '-"]')
            .forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + section + '-' + tab).classList.add('active');
}

/* ═══════════════════════════════════════════════════════════════════
   SWEETALERT2 TOAST HELPER
═══════════════════════════════════════════════════════════════════ */
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
    didOpen: toast => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
});

function toastSuccess(msg) { Toast.fire({ icon: 'success', title: msg }); }
function toastError(msg)   { Toast.fire({ icon: 'error',   title: msg }); }

/* ═══════════════════════════════════════════════════════════════════
   AJAX FORM SUBMISSION  (.ajax-form)
   Handles multipart (file uploads) and plain forms identically.
   Controller: { message: "..." }
   Validation errors: { errors: { field: ["msg"] } }
═══════════════════════════════════════════════════════════════════ */
$(document).on('submit', '.ajax-form', function (e) {
    e.preventDefault();

    const $form    = $(this);
    const $btn     = $form.find('[type="submit"]');
    const origHTML = $btn.html();
    const isAdd    = $btn.hasClass('btn-success');

    $btn.prop('disabled', true).html('<span class="spin"></span> Saving…');

    $.ajax({
        url        : $form.attr('action'),
        method     : 'POST',
        data       : new FormData(this),
        processData: false,
        contentType: false,
        headers    : { 'X-Requested-With': 'XMLHttpRequest' },

        success: function (res) {
            $btn.prop('disabled', false).html(origHTML);
            if (isAdd) $form[0].reset();
            toastSuccess(res && res.message ? res.message : 'Saved successfully.');
        },

        error: function (xhr) {
            $btn.prop('disabled', false).html(origHTML);

            let errMsg = 'Something went wrong. Please try again.';
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON.errors) {
                    const errs  = xhr.responseJSON.errors;
                    const first = Object.values(errs)[0];
                    errMsg = Array.isArray(first) ? first[0] : first;
                }
            }

            Swal.fire({
                icon              : 'error',
                title             : 'Error',
                text              : errMsg,
                confirmButtonColor: '#2563eb'
            });
        }
    });
});

/* ═══════════════════════════════════════════════════════════════════
   DELETE BUTTONS  (.delete-btn)
   SweetAlert confirm → DELETE via AJAX → animate card out.
═══════════════════════════════════════════════════════════════════ */
$(document).on('click', '.delete-btn', function () {
    const $btn     = $(this);
    const url      = $btn.data('url');
    const title    = $btn.data('confirm')  || 'Are you sure?';
    const subtitle = $btn.data('subtitle') || 'This action cannot be undone.';

    Swal.fire({
        title             : title,
        text              : subtitle,
        icon              : 'warning',
        showCancelButton  : true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor : '#94a3b8',
        confirmButtonText : 'Yes, delete it',
        cancelButtonText  : 'Cancel',
        reverseButtons    : true,
    }).then(result => {
        if (!result.isConfirmed) return;

        $btn.prop('disabled', true).html('<span class="spin"></span>');

        $.ajax({
            url    : url,
            method : 'POST',
            data   : { _token: '{{ csrf_token() }}', _method: 'DELETE' },
            headers: { 'X-Requested-With': 'XMLHttpRequest' },

            success: function (res) {
                const $card = $btn.closest('.item-card');
                $card.css({ transition : 'opacity .25s, transform .25s',
                             opacity   : 0,
                             transform : 'translateX(12px)' });
                setTimeout(() => {
                    $card.remove();
                    toastSuccess(res && res.message ? res.message : 'Deleted successfully.');
                }, 260);
            },

            error: function (xhr) {
                $btn.prop('disabled', false).html('<i class="bx bx-trash"></i> Delete');
                const errMsg = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Delete failed. Please try again.';
                toastError(errMsg);
            }
        });
    });
});
</script>
@endpush