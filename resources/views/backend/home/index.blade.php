{{-- resources/views/backend/home/index.blade.php --}}
@extends('backend.layouts.app')

@section('title', 'Home Page Editor')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.min.css">
<style>
    :root {
        --accent: #2563eb;
        --accent-light: #eff6ff;
        --accent-hover: #1d4ed8;
        --success: #16a34a;
        --danger: #dc2626;
        --warning: #d97706;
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

    .color-row { display: flex; gap: 8px; align-items: center; }
    .color-row input[type="color"] { width: 38px; height: 38px; padding: 2px; border: 1px solid var(--border-strong); border-radius: var(--radius-sm); cursor: pointer; background: var(--surface); }
    .color-row .form-control { flex: 1; }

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
    .btn-ghost { background: transparent; color: var(--text-secondary); border: 1px solid var(--border-strong); }
    .btn-ghost:hover { background: var(--surface-3); }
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

    /* ─── Empty State ─── */
    .empty-state { text-align: center; padding: 32px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 36px; display: block; margin-bottom: 8px; opacity: .4; }
    .empty-state p { font-size: 13px; }

    /* ─── Section icon colors ─── */
    .icon-blue   { background: #eff6ff; color: #2563eb; }
    .icon-amber  { background: #fffbeb; color: #d97706; }
    .icon-green  { background: #f0fdf4; color: #16a34a; }
    .icon-violet { background: #f5f3ff; color: #7c3aed; }
    .icon-rose   { background: #fff1f2; color: #e11d48; }

    .save-note { font-size: 12px; color: var(--text-muted); }

    /* ═══════════════════════════════════════════════
       GRADIENT CREATOR
    ═══════════════════════════════════════════════ */
    .grad-creator {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        background: var(--surface);
        margin-top: 4px;
    }

    /* Big live preview bar */
    .grad-preview-bar {
        height: 72px;
        width: 100%;
        transition: background .2s;
        position: relative;
    }
    .grad-preview-label {
        position: absolute;
        bottom: 6px; right: 10px;
        font-size: 10px; font-weight: 700;
        color: rgba(255,255,255,.7);
        letter-spacing: .06em;
        text-shadow: 0 1px 3px rgba(0,0,0,.5);
        user-select: none;
        pointer-events: none;
    }

    /* Controls area */
    .grad-controls {
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        background: var(--surface-2);
        border-top: 1px solid var(--border);
    }

    /* Direction row */
    .grad-dir-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .grad-dir-row > label { font-size: 11.5px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .05em; min-width: 72px; }

    .grad-dir-btns { display: flex; gap: 3px; flex-wrap: wrap; }
    .grad-dir-btn {
        padding: 3px 9px; font-size: 11.5px; font-weight: 600;
        border: 1px solid var(--border-strong); border-radius: 4px;
        background: var(--surface); color: var(--text-secondary);
        cursor: pointer; transition: all .12s; line-height: 1.6;
    }
    .grad-dir-btn:hover { background: var(--surface-3); }
    .grad-dir-btn.active { background: var(--accent); color: #fff; border-color: var(--accent); }

    .grad-angle-wrap { display: flex; align-items: center; gap: 6px; margin-left: 4px; }
    .grad-angle-wrap input[type="number"] {
        width: 56px; padding: 4px 6px; font-size: 12px; border-radius: 4px;
        border: 1px solid var(--border-strong); background: var(--surface);
        color: var(--text-primary); outline: none; font-family: inherit;
    }
    .grad-angle-wrap span { font-size: 12px; color: var(--text-muted); }

    /* Stops section */
    .grad-stops-label { font-size: 11.5px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: 4px; }
    .grad-stops { display: flex; flex-direction: column; gap: 6px; }
    .grad-stop-row { display: flex; align-items: center; gap: 8px; }
    .grad-stop-row input[type="color"] {
        width: 30px; height: 30px; padding: 2px;
        border: 1px solid var(--border-strong); border-radius: 4px;
        cursor: pointer; flex-shrink: 0;
    }
    .grad-stop-row input[type="range"] {
        flex: 1; accent-color: var(--accent); cursor: pointer; height: 4px;
    }
    .stop-pct {
        font-size: 11.5px; font-family: monospace;
        color: var(--text-muted); min-width: 34px; text-align: right;
    }
    .btn-remove-stop {
        background: none; border: none; cursor: pointer;
        color: var(--danger); font-size: 17px; line-height: 1;
        padding: 0 2px; opacity: .5; transition: opacity .15s;
    }
    .btn-remove-stop:hover { opacity: 1; }

    /* Bottom row: add stop + output */
    .grad-bottom-row { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
    .btn-add-stop {
        font-size: 12px; font-weight: 600; color: var(--accent);
        background: none; border: 1px dashed var(--border-strong);
        border-radius: var(--radius-sm); padding: 5px 10px; cursor: pointer;
        transition: all .15s; white-space: nowrap;
    }
    .btn-add-stop:hover { background: var(--accent-light); border-color: var(--accent); }

    .grad-output-wrap { display: flex; gap: 6px; align-items: center; flex: 1; min-width: 180px; }
    .grad-output-wrap input[type="text"] {
        flex: 1; padding: 5px 8px; font-size: 11px; font-family: monospace;
        border: 1px solid var(--border-strong); border-radius: 4px;
        background: var(--surface); color: var(--text-secondary);
        outline: none; min-width: 0;
    }
    .btn-copy-grad {
        padding: 5px 10px; font-size: 11.5px; font-weight: 600; white-space: nowrap;
        background: var(--surface-3); border: 1px solid var(--border-strong);
        border-radius: 4px; cursor: pointer; color: var(--text-secondary);
        transition: all .12s;
    }
    .btn-copy-grad:hover { background: var(--border); color: var(--text-primary); }

    /* SweetAlert overrides */
    .swal2-popup { font-family: 'Inter', system-ui, sans-serif !important; border-radius: 14px !important; }
    .swal2-title { font-size: 17px !important; font-weight: 700 !important; }
</style>
@endpush

@section('content')

@php
    function getAdminImageUrl($path) {
        if (empty($path)) return null;
        if (filter_var($path, FILTER_VALIDATE_URL)) return $path;
        return asset(ltrim($path, '/'));
    }

    /**
     * Renders the gradient creator widget inline.
     * $uid   : unique string scoping this creator (e.g. 'slide-0', 'slide-new')
     * $value : current CSS gradient string
     */
    function gradientCreator(string $uid, string $value = 'linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%)'): void {
        // We just output the shell; JS initialises it on DOMContentLoaded
        echo '<div class="grad-creator" data-uid="' . e($uid) . '" data-init="' . e($value) . '">';
            echo '<div class="grad-preview-bar"><span class="grad-preview-label">PREVIEW</span></div>';
            echo '<div class="grad-controls">';
                // Direction
                echo '<div class="grad-dir-row">';
                    echo '<label>Direction</label>';
                    echo '<div class="grad-dir-btns">';
                        $dirs = [
                            ['label'=>'↑','angle'=>0],
                            ['label'=>'↗','angle'=>45],
                            ['label'=>'→','angle'=>90],
                            ['label'=>'↘','angle'=>135],
                            ['label'=>'↓','angle'=>180],
                            ['label'=>'↙','angle'=>225],
                            ['label'=>'←','angle'=>270],
                            ['label'=>'↖','angle'=>315],
                        ];
                        foreach ($dirs as $d) {
                            echo '<button type="button" class="grad-dir-btn" data-angle="'.$d['angle'].'">'.$d['label'].'</button>';
                        }
                    echo '</div>';
                    echo '<div class="grad-angle-wrap">';
                        echo '<input type="number" class="grad-angle-input" min="0" max="360" value="180">';
                        echo '<span>deg</span>';
                    echo '</div>';
                echo '</div>';
                // Stops
                echo '<div>';
                    echo '<div class="grad-stops-label">Colour Stops</div>';
                    echo '<div class="grad-stops"></div>';
                echo '</div>';
                // Bottom
                echo '<div class="grad-bottom-row">';
                    echo '<button type="button" class="btn-add-stop">+ Add Stop</button>';
                    echo '<div class="grad-output-wrap">';
                        echo '<input type="text" class="grad-css-output" readonly placeholder="CSS output">';
                        echo '<button type="button" class="btn-copy-grad">Copy</button>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
        echo '</div>';
    }
@endphp

<div class="page-wrap">

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h1>Home Page Editor</h1>
            <p>Manage content sections on the public homepage</p>
        </div>
        <a href="/" target="_blank" class="btn-preview">
            <i class="bx bx-link-external"></i> Preview
        </a>
    </div>

    {{-- ══════════════════════════════════════════
         HERO SLIDER
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-hero">
        <div class="section-header" onclick="toggleSection('hero')">
            <div class="section-icon icon-blue"><i class="bx bx-slideshow"></i></div>
            <div class="section-meta">
                <h2>Hero Slider</h2>
                <span>{{ count($hero['slides'] ?? []) }} slide{{ count($hero['slides'] ?? []) !== 1 ? 's' : '' }} · Full-width banner carousel</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-hero"></i>
        </div>

        <div class="section-body" id="body-hero">
            <div class="inner-tabs" role="tablist">
                <button class="inner-tab active" onclick="switchTab(event,'hero','manage')">Manage Slides</button>
                <button class="inner-tab" onclick="switchTab(event,'hero','add')">+ Add Slide</button>
            </div>

            {{-- Manage Slides --}}
            <div class="tab-panel active" id="tab-hero-manage">
                <form class="ajax-form" action="{{ route('admin.home.hero.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="item-list">
                        @forelse($hero['slides'] ?? [] as $i => $slide)
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge">{{ $i+1 }}</span>
                                <strong>{{ Str::limit($slide['headline'] ?? 'Slide '.($i+1), 45) }}</strong>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-btn"
                                        data-url="{{ route('admin.home.hero.slide.delete', $i) }}"
                                        data-confirm="Delete Slide {{ $i+1 }}?"
                                        data-subtitle="This action cannot be undone.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="form-grid">
                                    <div class="field">
                                        <label>Headline *</label>
                                        <input type="text" name="slides[{{ $i }}][headline]" class="form-control" value="{{ $slide['headline'] ?? '' }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Button Link *</label>
                                        <input type="text" name="slides[{{ $i }}][button_link]" class="form-control" value="{{ $slide['button_link'] ?? '' }}" placeholder="products.html?cat=boats" required>
                                    </div>
                                    <div class="field">
                                        <label>Button Color *</label>
                                        <div class="color-row">
                                            <input type="color" value="{{ substr($slide['button_color'] ?? '#6cd4ff', 0, 7) }}"
                                                   onchange="this.nextElementSibling.value = this.value + 'cc'">
                                            <input type="text" name="slides[{{ $i }}][button_color]" class="form-control" value="{{ $slide['button_color'] ?? '#6cd4ffcc' }}" required>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label>Circle Gradient *</label>
                                        <input type="text" name="slides[{{ $i }}][circle_back]" class="form-control" value="{{ $slide['circle_back'] ?? '' }}" required>
                                    </div>
                                    {{-- Gradient Creator --}}
                                    <div class="field span-2">
                                        <label>Background Gradient *</label>
                                        <input type="hidden" name="slides[{{ $i }}][gradient]"
                                               class="grad-value-input"
                                               value="{{ $slide['gradient'] ?? 'linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%)' }}">
                                        @php gradientCreator('slide-'.$i, $slide['gradient'] ?? 'linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%)') @endphp
                                    </div>
                                    <div class="field span-2">
                                        <label>Slide Image</label>
                                        @if(!empty($slide['image']))
                                        <div class="thumb-wrap">
                                            <img src="{{ getAdminImageUrl($slide['image']) }}" class="thumb-img" alt="">
                                            <span style="font-size:12px;color:var(--text-muted)">Current image</span>
                                        </div>
                                        @endif
                                        <input type="file" name="slides[{{ $i }}][image]" class="form-control" accept="image/webp,image/jpeg,image/png">
                                        <small>WebP, JPG, PNG · Max 4 MB</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-image-alt"></i>
                            <p>No slides yet. Use the <strong>Add Slide</strong> tab to create one.</p>
                        </div>
                        @endforelse
                    </div>
                    @if(count($hero['slides'] ?? []))
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save All Slides</button>
                        <span class="save-note">Changes apply to all slides</span>
                    </div>
                    @endif
                </form>
            </div>

            {{-- Add Slide --}}
            <div class="tab-panel" id="tab-hero-add">
                <form class="ajax-form" action="{{ route('admin.home.hero.slide.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label>Headline *</label>
                            <input type="text" name="headline" class="form-control" required>
                        </div>
                        <div class="field">
                            <label>Button Link *</label>
                            <input type="text" name="button_link" class="form-control" placeholder="products.html?cat=boats" required>
                        </div>
                        <div class="field">
                            <label>Button Color *</label>
                            <div class="color-row">
                                <input type="color" value="#6cd4ff" onchange="this.nextElementSibling.value = this.value + 'cc'">
                                <input type="text" name="button_color" class="form-control" value="#6cd4ffcc" required>
                            </div>
                        </div>
                        <div class="field">
                            <label>Circle Gradient *</label>
                            <input type="text" name="circle_back" class="form-control"
                                   value="radial-gradient(50% 50% at 50% 50%, #FFFFFF 0%, rgba(255,255,255,0) 100%)" required>
                        </div>
                        {{-- Gradient Creator --}}
                        <div class="field span-2">
                            <label>Background Gradient *</label>
                            <input type="hidden" name="gradient"
                                   class="grad-value-input"
                                   value="linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%)">
                            @php gradientCreator('slide-new', 'linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%)') @endphp
                        </div>
                        <div class="field span-2">
                            <label>Slide Image</label>
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>WebP, JPG, PNG · Max 4 MB</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success"><i class="bx bx-plus"></i> Add Slide</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         ABOUT SECTION
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-about">
        <div class="section-header" onclick="toggleSection('about')">
            <div class="section-icon icon-amber"><i class="bx bx-building-house"></i></div>
            <div class="section-meta">
                <h2>About Us</h2>
                <span>Company introduction · 2 paragraphs · Section image</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-about"></i>
        </div>
        <div class="section-body" id="body-about">
            <form class="ajax-form" action="{{ route('admin.home.about.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field">
                            <label>Heading Prefix *</label>
                            <input type="text" name="heading" class="form-control" value="{{ $about['heading'] ?? 'Made with Care.' }}" required>
                        </div>
                        <div class="field">
                            <label>Heading Highlight *</label>
                            <input type="text" name="heading_highlight" class="form-control" value="{{ $about['heading_highlight'] ?? 'Built for You.' }}" required>
                            <small>Displayed in brand blue</small>
                        </div>
                        <div class="field span-2">
                            <label>First Paragraph *</label>
                            <textarea name="paragraph_1" class="form-control" rows="3" required>{{ $about['paragraph_1'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Second Paragraph *</label>
                            <textarea name="paragraph_2" class="form-control" rows="4" required>{{ $about['paragraph_2'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Section Image</label>
                            @if(!empty($about['image']))
                            <div class="thumb-wrap">
                                <img src="{{ getAdminImageUrl($about['image']) }}" class="thumb-img" style="width:90px;height:60px" alt="">
                                <span style="font-size:12px;color:var(--text-muted)">Current image (upload to replace)</span>
                            </div>
                            @endif
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>WebP, JPG, PNG · Max 4 MB</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save About</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         PRODUCTS HEADINGS
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-products">
        <div class="section-header" onclick="toggleSection('products')">
            <div class="section-icon icon-green"><i class="bx bx-heading"></i></div>
            <div class="section-meta">
                <h2>Products Section Headings</h2>
                <span>Section label and main heading only</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-products"></i>
        </div>
        <div class="section-body" id="body-products">
            <form class="ajax-form" action="{{ route('admin.home.products.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field">
                            <label>Section Label *</label>
                            <input type="text" name="section_label" class="form-control" value="{{ $products['section_label'] ?? 'Products' }}" required>
                            <small>Small tag above the main heading</small>
                        </div>
                        <div class="field">
                            <label>Main Heading *</label>
                            <input type="text" name="heading" class="form-control" value="{{ $products['heading'] ?? 'Expertise That Drives Both Energy and Adventure' }}" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Headings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         PRODUCT CARDS
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-product-cards">
        <div class="section-header" onclick="toggleSection('product-cards')">
            <div class="section-icon icon-blue"><i class="bx bx-grid-alt"></i></div>
            <div class="section-meta">
                <h2>Product Cards</h2>
                <span>{{ count($productCards['cards'] ?? []) }} card{{ count($productCards['cards'] ?? []) !== 1 ? 's' : '' }} · Promotional product listings</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-product-cards"></i>
        </div>
        <div class="section-body" id="body-product-cards">
            <div class="inner-tabs">
                <button class="inner-tab active" onclick="switchTab(event,'product-cards','manage')">Manage Cards</button>
                <button class="inner-tab" onclick="switchTab(event,'product-cards','add')">+ Add Card</button>
            </div>

            <div class="tab-panel active" id="tab-product-cards-manage">
                <form class="ajax-form" action="{{ route('admin.home.product-cards.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="item-list">
                        @forelse($productCards['cards'] ?? [] as $i => $card)
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge">{{ $i+1 }}</span>
                                <strong>{{ $card['name'] ?? 'Card '.($i+1) }}</strong>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-btn"
                                        data-url="{{ route('admin.home.product-cards.delete', $i) }}"
                                        data-confirm="Delete this product card?"
                                        data-subtitle="This action cannot be undone.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="form-grid">
                                    <div class="field">
                                        <label>Product Name *</label>
                                        <input type="text" name="cards[{{ $i }}][name]" class="form-control" value="{{ $card['name'] ?? '' }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Subtitle / Tagline *</label>
                                        <input type="text" name="cards[{{ $i }}][subtitle]" class="form-control" value="{{ $card['subtitle'] ?? '' }}" required>
                                    </div>
                                    <div class="field span-2">
                                        <label>Description *</label>
                                        <textarea name="cards[{{ $i }}][description]" class="form-control" rows="2" required>{{ $card['description'] ?? '' }}</textarea>
                                    </div>
                                    <div class="field">
                                        <label>Button Link *</label>
                                        <input type="text" name="cards[{{ $i }}][button_link]" class="form-control" value="{{ $card['button_link'] ?? '' }}" placeholder="products.html?cat=biogas" required>
                                    </div>
                                    <div class="field">
                                        <label>Product Image</label>
                                        @if(!empty($card['image']))
                                        <div class="thumb-wrap">
                                            <img src="{{ getAdminImageUrl($card['image']) }}" class="thumb-img" alt="">
                                        </div>
                                        @endif
                                        <input type="file" name="cards[{{ $i }}][image]" class="form-control" accept="image/webp,image/jpeg,image/png">
                                        <small>WebP, JPG, PNG · Max 4 MB</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-package"></i>
                            <p>No product cards yet. Use the <strong>Add Card</strong> tab.</p>
                        </div>
                        @endforelse
                    </div>
                    @if(count($productCards['cards'] ?? []))
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save All Cards</button>
                    </div>
                    @endif
                </form>
            </div>

            <div class="tab-panel" id="tab-product-cards-add">
                <form class="ajax-form" action="{{ route('admin.home.product-cards.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label>Product Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="field">
                            <label>Subtitle / Tagline *</label>
                            <input type="text" name="subtitle" class="form-control" required>
                        </div>
                        <div class="field span-2">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="field">
                            <label>Button Link *</label>
                            <input type="text" name="button_link" class="form-control" placeholder="products.html?cat=biogas" required>
                        </div>
                        <div class="field">
                            <label>Product Image</label>
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>WebP, JPG, PNG · Max 4 MB</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success"><i class="bx bx-plus"></i> Add Product Card</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         WHY CHOOSE US
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-whychooseus">
        <div class="section-header" onclick="toggleSection('whychooseus')">
            <div class="section-icon icon-violet"><i class="bx bx-medal"></i></div>
            <div class="section-meta">
                <h2>Why Choose Us</h2>
                <span>{{ count($whyChooseUs['cards'] ?? []) }} feature card{{ count($whyChooseUs['cards'] ?? []) !== 1 ? 's' : '' }} · Dark section</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-whychooseus"></i>
        </div>
        <div class="section-body" id="body-whychooseus">
            <div class="inner-tabs">
                <button class="inner-tab active" onclick="switchTab(event,'whychooseus','manage')">Section & Cards</button>
                <button class="inner-tab" onclick="switchTab(event,'whychooseus','add')">+ Add Card</button>
            </div>

            <div class="tab-panel active" id="tab-whychooseus-manage">
                <form class="ajax-form" action="{{ route('admin.home.whychooseus.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div style="background:var(--surface-2);border-radius:var(--radius-sm);padding:14px;margin-bottom:16px;border:1px solid var(--border);">
                        <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 12px;">Section Copy</p>
                        <div class="form-grid">
                            <div class="field">
                                <label>Section Label *</label>
                                <input type="text" name="section_label" class="form-control" value="{{ $whyChooseUs['section_label'] ?? 'Why Choose Us' }}" required>
                            </div>
                            <div class="field">
                                <label>Main Heading *</label>
                                <input type="text" name="heading" class="form-control" value="{{ $whyChooseUs['heading'] ?? 'Innovative Solutions for a Sustainable Future' }}" required>
                            </div>
                            <div class="field span-2">
                                <label>Description *</label>
                                <textarea name="description" class="form-control" rows="3" required>{{ $whyChooseUs['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                    <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 10px;">Feature Cards</p>
                    <div class="item-list">
                        @forelse($whyChooseUs['cards'] ?? [] as $i => $card)
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge" style="background:#7c3aed">{{ $i+1 }}</span>
                                <strong>{{ $card['title'] ?? 'Card '.($i+1) }}</strong>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-btn"
                                        data-url="{{ route('admin.home.whychooseus.card.delete', $i) }}"
                                        data-confirm="Delete this card?"
                                        data-subtitle="This action cannot be undone.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="form-grid">
                                    <div class="field">
                                        <label>Title *</label>
                                        <input type="text" name="cards[{{ $i }}][title]" class="form-control" value="{{ $card['title'] ?? '' }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Icon Image</label>
                                        @if(!empty($card['icon']))
                                        <div class="thumb-wrap">
                                            <img src="{{ getAdminImageUrl($card['icon']) }}" class="thumb-img" style="width:48px;height:48px;object-fit:contain" alt="">
                                        </div>
                                        @endif
                                        <input type="file" name="cards[{{ $i }}][icon]" class="form-control" accept="image/webp,image/jpeg,image/png">
                                        <small>Max 2 MB</small>
                                    </div>
                                    <div class="field span-2">
                                        <label>Description *</label>
                                        <textarea name="cards[{{ $i }}][text]" class="form-control" rows="2" required>{{ $card['text'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-medal"></i>
                            <p>No feature cards yet.</p>
                        </div>
                        @endforelse
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Section & Cards</button>
                    </div>
                </form>
            </div>

            <div class="tab-panel" id="tab-whychooseus-add">
                <form class="ajax-form" action="{{ route('admin.home.whychooseus.card.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label>Title *</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="field">
                            <label>Icon Image</label>
                            <input type="file" name="icon" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>Max 2 MB</small>
                        </div>
                        <div class="field span-2">
                            <label>Description *</label>
                            <textarea name="text" class="form-control" rows="3" required></textarea>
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
         TESTIMONIALS
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-testimonials">
        <div class="section-header" onclick="toggleSection('testimonials')">
            <div class="section-icon icon-rose"><i class="bx bx-comment-dots"></i></div>
            <div class="section-meta">
                <h2>Testimonials</h2>
                <span>{{ count($testimonials['items'] ?? []) }} customer review{{ count($testimonials['items'] ?? []) !== 1 ? 's' : '' }}</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-testimonials"></i>
        </div>
        <div class="section-body" id="body-testimonials">
            <div class="inner-tabs">
                <button class="inner-tab active" onclick="switchTab(event,'testimonials','manage')">Section & Reviews</button>
                <button class="inner-tab" onclick="switchTab(event,'testimonials','add')">+ Add Review</button>
            </div>

            <div class="tab-panel active" id="tab-testimonials-manage">
                <form class="ajax-form" action="{{ route('admin.home.testimonials.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div style="background:var(--surface-2);border-radius:var(--radius-sm);padding:14px;margin-bottom:16px;border:1px solid var(--border);">
                        <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 12px;">Section Copy</p>
                        <div class="form-grid">
                            <div class="field">
                                <label>Section Label *</label>
                                <input type="text" name="section_label" class="form-control" value="{{ $testimonials['section_label'] ?? 'Testimonials' }}" required>
                            </div>
                            <div class="field">
                                <label>Main Heading *</label>
                                <input type="text" name="heading" class="form-control" value="{{ $testimonials['heading'] ?? 'What Our Customers Say' }}" required>
                            </div>
                            <div class="field span-2">
                                <label>Description *</label>
                                <textarea name="description" class="form-control" rows="2" required>{{ $testimonials['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                    <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 10px;">Reviews</p>
                    <div class="item-list">
                        @forelse($testimonials['items'] ?? [] as $i => $item)
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge" style="background:#e11d48">{{ $i+1 }}</span>
                                <strong>{{ $item['author'] ?? 'Review '.($i+1) }}{{ isset($item['role']) ? ' · '.$item['role'] : '' }}</strong>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-btn"
                                        data-url="{{ route('admin.home.testimonials.delete', $i) }}"
                                        data-confirm="Delete this testimonial?"
                                        data-subtitle="This action cannot be undone.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="form-grid">
                                    <div class="field span-2">
                                        <label>Quote *</label>
                                        <textarea name="items[{{ $i }}][quote]" class="form-control" rows="3" required>{{ $item['quote'] ?? '' }}</textarea>
                                    </div>
                                    <div class="field">
                                        <label>Author Name *</label>
                                        <input type="text" name="items[{{ $i }}][author]" class="form-control" value="{{ $item['author'] ?? '' }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Role / Location *</label>
                                        <input type="text" name="items[{{ $i }}][role]" class="form-control" value="{{ $item['role'] ?? '' }}" placeholder="Farm Owner – Thrissur, Kerala" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-message"></i>
                            <p>No reviews yet.</p>
                        </div>
                        @endforelse
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Section & Reviews</button>
                    </div>
                </form>
            </div>

            <div class="tab-panel" id="tab-testimonials-add">
                <form class="ajax-form" action="{{ route('admin.home.testimonials.add') }}" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="field span-2">
                            <label>Quote *</label>
                            <textarea name="quote" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="field">
                            <label>Author Name *</label>
                            <input type="text" name="author" class="form-control" required>
                        </div>
                        <div class="field">
                            <label>Role / Location *</label>
                            <input type="text" name="role" class="form-control" placeholder="Farm Owner – Thrissur, Kerala" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success"><i class="bx bx-plus"></i> Add Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         FAQ
    ══════════════════════════════════════════ --}}
    <div class="section-card" id="sec-faq">
        <div class="section-header" onclick="toggleSection('faq')">
            <div class="section-icon icon-amber"><i class="bx bx-help-circle"></i></div>
            <div class="section-meta">
                <h2>FAQ</h2>
                <span>{{ count($faq['items'] ?? []) }} question{{ count($faq['items'] ?? []) !== 1 ? 's' : '' }} & answers</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-faq"></i>
        </div>
        <div class="section-body" id="body-faq">
            <div class="inner-tabs">
                <button class="inner-tab active" onclick="switchTab(event,'faq','manage')">Section & Questions</button>
                <button class="inner-tab" onclick="switchTab(event,'faq','add')">+ Add Question</button>
            </div>

            <div class="tab-panel active" id="tab-faq-manage">
                <form class="ajax-form" action="{{ route('admin.home.faq.update') }}" method="POST">
                    @csrf @method('PUT')
                    <div style="background:var(--surface-2);border-radius:var(--radius-sm);padding:14px;margin-bottom:16px;border:1px solid var(--border);">
                        <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 12px;">Section Copy</p>
                        <div class="form-grid">
                            <div class="field">
                                <label>Section Label *</label>
                                <input type="text" name="section_label" class="form-control" value="{{ $faq['section_label'] ?? 'Frequently Asked Questions' }}" required>
                            </div>
                            <div class="field">
                                <label>Main Heading *</label>
                                <input type="text" name="heading" class="form-control" value="{{ $faq['heading'] ?? 'Do You Have Any Questions?' }}" required>
                            </div>
                            <div class="field span-2">
                                <label>Description *</label>
                                <textarea name="description" class="form-control" rows="2" required>{{ $faq['description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                    <p style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin:0 0 10px;">Questions & Answers</p>
                    <div class="item-list">
                        @forelse($faq['items'] ?? [] as $i => $item)
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge" style="background:#d97706">{{ $i+1 }}</span>
                                <strong>{{ Str::limit($item['question'] ?? 'Q'.($i+1), 60) }}</strong>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-btn"
                                        data-url="{{ route('admin.home.faq.delete', $i) }}"
                                        data-confirm="Delete this FAQ item?"
                                        data-subtitle="This action cannot be undone.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="form-grid cols-1">
                                    <div class="field">
                                        <label>Question *</label>
                                        <input type="text" name="items[{{ $i }}][question]" class="form-control" value="{{ $item['question'] ?? '' }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Answer *</label>
                                        <textarea name="items[{{ $i }}][answer]" class="form-control" rows="3" required>{{ $item['answer'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-question-mark"></i>
                            <p>No FAQ items yet.</p>
                        </div>
                        @endforelse
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Section & FAQ</button>
                    </div>
                </form>
            </div>

            <div class="tab-panel" id="tab-faq-add">
                <form class="ajax-form" action="{{ route('admin.home.faq.add') }}" method="POST">
                    @csrf
                    <div class="form-grid cols-1">
                        <div class="field">
                            <label>Question *</label>
                            <input type="text" name="question" class="form-control" required>
                        </div>
                        <div class="field">
                            <label>Answer *</label>
                            <textarea name="answer" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success"><i class="bx bx-plus"></i> Add Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div><!-- /page-wrap -->
@endsection

@push('scripts')
{{-- jQuery – skip if already loaded by your layout --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
{{-- SweetAlert2 --}}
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
   Handles multipart (file uploads) and plain JSON forms identically.
   Controller responses expected:  { message: "..." }
   Laravel validation errors:      { errors: { field: ["msg"] } }
═══════════════════════════════════════════════════════════════════ */
$(document).on('submit', '.ajax-form', function (e) {
    e.preventDefault();

    const $form    = $(this);
    const $btn     = $form.find('[type="submit"]');
    const origHTML = $btn.html();
    const isAdd    = $btn.hasClass('btn-success'); // "Add" forms use green button

    // Disable & spinner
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
            const msg = res && res.message ? res.message : 'Saved successfully.';

            if (isAdd) {
                // Reset add forms after success
                $form[0].reset();
            }

            toastSuccess(msg);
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
                icon             : 'error',
                title            : 'Error',
                text             : errMsg,
                confirmButtonColor: '#2563eb'
            });
        }
    });
});

/* ═══════════════════════════════════════════════════════════════════
   DELETE BUTTONS  (.delete-btn)
   Sends DELETE via AJAX after SweetAlert confirm.
   Animates the item-card out of the DOM on success.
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

        $btn.prop('disabled', true)
            .html('<span class="spin"></span>');

        $.ajax({
            url    : url,
            method : 'POST',
            data   : { _token: '{{ csrf_token() }}', _method: 'DELETE' },
            headers: { 'X-Requested-With': 'XMLHttpRequest' },

            success: function (res) {
                const $card = $btn.closest('.item-card');
                $card.css({ transition: 'opacity .25s, transform .25s',
                             opacity: 0, transform: 'translateX(12px)' });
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

/* ═══════════════════════════════════════════════════════════════════
   GRADIENT CREATOR
   ─────────────────────────────────────────────────────────────────
   Each .grad-creator[data-uid] is initialised once on page load.
   It reads the initial CSS from data-init, parses it, renders
   interactive controls, and writes changes back to the sibling
   .grad-value-input hidden field (which is the actual form field).
═══════════════════════════════════════════════════════════════════ */

/* ── Utility: parse a hex/rgb/rgba colour to 6-char hex ── */
function toHex(color) {
    if (!color) return '#cccccc';
    if (color.startsWith('#')) {
        if (color.length === 4)
            return '#' + color[1]+color[1]+color[2]+color[2]+color[3]+color[3];
        return color.slice(0, 7);
    }
    const m = color.match(/[\d.]+/g);
    if (m && m.length >= 3) {
        const toH = n => Math.round(+n).toString(16).padStart(2,'0');
        return '#' + toH(m[0]) + toH(m[1]) + toH(m[2]);
    }
    return '#cccccc';
}

/* ── Utility: parse linear-gradient CSS → { angle, stops[] } ── */
function parseGradient(css) {
    const fallback = { angle: 180, stops: [{ color:'#6CD4FF', pct:0 },{ color:'#0459C1', pct:100 }] };
    if (!css || !css.includes('linear-gradient')) return fallback;
    try {
        const inner = css.match(/linear-gradient\((.+)\)/s);
        if (!inner) return fallback;

        // Split respecting rgba() commas: split on ", " that are NOT inside parens
        const raw = inner[1];
        const parts = [];
        let depth = 0, cur = '';
        for (let c of raw) {
            if (c === '(') depth++;
            else if (c === ')') depth--;
            if (c === ',' && depth === 0) { parts.push(cur.trim()); cur = ''; }
            else cur += c;
        }
        if (cur.trim()) parts.push(cur.trim());

        let angle = 180, start = 0;

        if (/^\d+deg$/.test(parts[0])) {
            angle = parseInt(parts[0]); start = 1;
        } else if (/^to\s/i.test(parts[0])) {
            const m = { 'to bottom':180,'to top':0,'to right':90,'to left':270,
                        'to bottom right':135,'to bottom left':225,
                        'to top right':45,'to top left':315 };
            angle = m[parts[0].toLowerCase()] ?? 180; start = 1;
        }

        const stops = [];
        for (let i = start; i < parts.length; i++) {
            const tok      = parts[i];
            const pctMatch = tok.match(/([\d.]+)%/);
            const colMatch = tok.match(/(#[0-9a-fA-F]{3,8}|rgba?\([^)]+\)|hsla?\([^)]+\))/);
            const pct   = pctMatch ? parseFloat(pctMatch[1]) : (stops.length === 0 ? 0 : 100);
            const color = colMatch ? toHex(colMatch[1]) : '#cccccc';
            stops.push({ color, pct });
        }

        return { angle, stops: stops.length >= 2 ? stops : fallback.stops };
    } catch (e) { return fallback; }
}

/* ── Build gradient CSS string from state ── */
function buildGradient(angle, stops) {
    const str = stops.slice()
        .sort((a,b) => a.pct - b.pct)
        .map(s => s.color + ' ' + s.pct + '%')
        .join(', ');
    return 'linear-gradient(' + angle + 'deg, ' + str + ')';
}

/* ── Init one creator ── */
function initGradientCreator(uid) {
    const $creator = $('.grad-creator[data-uid="' + uid + '"]');
    if (!$creator.length) return;

    const $hidden  = $creator.prev('.grad-value-input');
    const initCSS  = $creator.data('init') || $hidden.val() || 'linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%)';

    let state = parseGradient(initCSS);

    const $bar    = $creator.find('.grad-preview-bar');
    const $stops  = $creator.find('.grad-stops');
    const $output = $creator.find('.grad-css-output');
    const $angleI = $creator.find('.grad-angle-input');

    /* ── Apply gradient to preview + output + hidden field ── */
    function applyCSS() {
        const css = buildGradient(state.angle, state.stops);
        $bar.css('background', css);
        $output.val(css);
        $hidden.val(css);
    }

    /* ── Render colour-stop rows ── */
    function renderStops() {
        $stops.empty();
        state.stops.forEach((stop, idx) => {
            const $row = $([
                '<div class="grad-stop-row" data-idx="' + idx + '">',
                  '<input type="color" class="stop-color" value="' + stop.color + '" title="Colour">',
                  '<input type="range" class="stop-range" min="0" max="100" value="' + stop.pct + '">',
                  '<span class="stop-pct">' + stop.pct + '%</span>',
                  '<button type="button" class="btn-remove-stop" title="Remove">×</button>',
                '</div>'
            ].join(''));
            $stops.append($row);
        });
        applyCSS();
    }

    /* ── Direction preset buttons ── */
    $creator.find('.grad-dir-btn').each(function () {
        if (parseInt($(this).data('angle')) === state.angle) $(this).addClass('active');
    });
    $creator.on('click', '.grad-dir-btn', function () {
        $creator.find('.grad-dir-btn').removeClass('active');
        $(this).addClass('active');
        state.angle = parseInt($(this).data('angle'));
        $angleI.val(state.angle);
        applyCSS();
    });

    /* ── Custom angle number input ── */
    $angleI.val(state.angle).on('input', function () {
        state.angle = parseInt($(this).val()) || 0;
        $creator.find('.grad-dir-btn').removeClass('active');
        // Highlight matching preset if exact match
        $creator.find('.grad-dir-btn').each(function () {
            if (parseInt($(this).data('angle')) === state.angle) $(this).addClass('active');
        });
        applyCSS();
    });

    /* ── Stop: colour change ── */
    $stops.on('input', '.stop-color', function () {
        const idx = +$(this).closest('.grad-stop-row').data('idx');
        state.stops[idx].color = $(this).val();
        applyCSS();
    });

    /* ── Stop: position slider ── */
    $stops.on('input', '.stop-range', function () {
        const idx = +$(this).closest('.grad-stop-row').data('idx');
        state.stops[idx].pct = parseInt($(this).val());
        $(this).siblings('.stop-pct').text(state.stops[idx].pct + '%');
        applyCSS();
    });

    /* ── Remove stop ── */
    $stops.on('click', '.btn-remove-stop', function () {
        if (state.stops.length <= 2) {
            toastError('A gradient needs at least 2 colour stops.');
            return;
        }
        const idx = +$(this).closest('.grad-stop-row').data('idx');
        state.stops.splice(idx, 1);
        renderStops();
    });

    /* ── Add stop ── */
    $creator.find('.btn-add-stop').on('click', function () {
        if (state.stops.length >= 8) {
            toastError('Maximum 8 colour stops allowed.');
            return;
        }
        const sorted  = state.stops.slice().sort((a,b) => a.pct - b.pct);
        const last    = sorted[sorted.length - 1].pct;
        const newPct  = Math.min(last + Math.round((100 - last) / 2), 99);
        state.stops.push({ color: '#ffffff', pct: newPct });
        renderStops();
    });

    /* ── Copy CSS ── */
    $creator.find('.btn-copy-grad').on('click', function () {
        const css = $output.val();
        if (navigator.clipboard) {
            navigator.clipboard.writeText(css)
                .then(() => toastSuccess('Gradient CSS copied!'))
                .catch(() => legacyCopy(css));
        } else {
            legacyCopy(css);
        }
    });

    function legacyCopy(text) {
        $output.select();
        document.execCommand('copy');
        toastSuccess('Gradient CSS copied!');
    }

    // Boot
    renderStops();
}

/* ═══════════════════════════════════════════════════════════════════
   BOOT ALL GRADIENT CREATORS ON DOM READY
═══════════════════════════════════════════════════════════════════ */
$(function () {
    document.querySelectorAll('.grad-creator[data-uid]').forEach(el => {
        initGradientCreator(el.dataset.uid);
    });
});
</script>
@endpush