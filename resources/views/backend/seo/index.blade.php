{{-- resources/views/backend/seo/index.blade.php --}}
@extends('backend.layouts.app')

@section('title', 'SEO Settings')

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

    .page-wrap { margin: 0 auto; padding: 28px 20px 60px; }

    /* ─── Page Header ─── */
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; flex-wrap: wrap; gap: 12px; }
    .page-header h1 { font-size: 20px; font-weight: 700; color: var(--text-primary); letter-spacing: -.3px; margin: 0; }
    .page-header p { font-size: 13px; color: var(--text-muted); margin: 2px 0 0; }

    /* ─── Stats row ─── */
    .stats-row { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
    .stat-pill { display: flex; align-items: center; gap: 7px; padding: 8px 14px; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); font-size: 13px; color: var(--text-secondary); }
    .stat-pill strong { color: var(--text-primary); font-weight: 700; }
    .stat-pill i { font-size: 16px; }
    .stat-pill.accent { background: var(--accent-light); border-color: #bfdbfe; color: var(--accent); }
    .stat-pill.accent strong { color: var(--accent); }
    .stat-pill.green { background: #f0fdf4; border-color: #bbf7d0; color: #16a34a; }
    .stat-pill.green strong { color: #15803d; }
    .stat-pill.amber { background: #fffbeb; border-color: #fde68a; color: #d97706; }
    .stat-pill.amber strong { color: #b45309; }

    /* ─── SEO Table Card ─── */
    .table-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-sm); }
    .table-toolbar { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid var(--border); background: var(--surface-2); flex-wrap: wrap; gap: 10px; }
    .table-toolbar-title { font-size: 13.5px; font-weight: 600; color: var(--text-primary); display: flex; align-items: center; gap: 8px; }
    .table-toolbar-title i { font-size: 18px; color: var(--accent); }
    .search-box { position: relative; }
    .search-box input { padding: 7px 11px 7px 34px; font-size: 13px; color: var(--text-primary); background: var(--surface); border: 1px solid var(--border-strong); border-radius: var(--radius-sm); outline: none; transition: border-color .15s, box-shadow .15s; width: 220px; font-family: inherit; }
    .search-box input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .search-box i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 16px; pointer-events: none; }

    /* ─── Table ─── */
    .seo-table { width: 100%; border-collapse: collapse; }
    .seo-table thead th { padding: 11px 16px; font-size: 11.5px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .06em; background: var(--surface-2); border-bottom: 1px solid var(--border); text-align: left; white-space: nowrap; }
    .seo-table tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
    .seo-table tbody tr:last-child { border-bottom: none; }
    .seo-table tbody tr:hover { background: #fafbff; }
    .seo-table td { padding: 14px 16px; font-size: 13.5px; color: var(--text-primary); vertical-align: middle; }
    .page-key-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; background: var(--accent-light); color: var(--accent); border-radius: 20px; font-size: 11.5px; font-weight: 600; font-family: monospace; }
    .title-cell { max-width: 200px; }
    .title-cell .title-text { font-size: 13px; color: var(--text-primary); font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px; display: block; }
    .title-cell .empty-text, .desc-cell .empty-text { font-size: 12px; color: var(--text-muted); font-style: italic; }
    .desc-cell { max-width: 260px; }
    .desc-cell .desc-text { font-size: 12.5px; color: var(--text-secondary); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5; }
    .og-thumb { width: 52px; height: 36px; object-fit: cover; border-radius: 5px; border: 1px solid var(--border); }
    .og-thumb-placeholder { width: 52px; height: 36px; background: var(--surface-3); border-radius: 5px; border: 1px dashed var(--border-strong); display: flex; align-items: center; justify-content: center; }
    .og-thumb-placeholder i { font-size: 16px; color: var(--text-muted); }
    .status-dot { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; }
    .status-dot::before { content: ''; width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
    .status-dot.filled::before { background: var(--success); }
    .status-dot.empty::before { background: #e2e8f0; border: 1px solid #cbd5e1; }
    .status-dot.filled { color: var(--success); font-weight: 600; }
    .status-dot.empty { color: var(--text-muted); }
    .btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border-radius: var(--radius-sm); font-size: 12.5px; font-weight: 600; cursor: pointer; border: none; text-decoration: none; transition: all .15s; line-height: 1; font-family: inherit; }
    .btn-ghost { background: transparent; color: var(--text-secondary); border: 1px solid var(--border-strong); }
    .btn-ghost:hover { background: var(--surface-3); color: var(--text-primary); }
    .btn i { font-size: 14px; }
    .empty-state { text-align: center; padding: 48px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 40px; display: block; margin-bottom: 10px; opacity: .35; }
    .empty-state p { font-size: 13.5px; }
    @media (max-width: 768px) {
        .hide-sm { display: none; }
        .search-box input { width: 160px; }
    }

    /* ════════════════════════════════════════
       MODAL
    ════════════════════════════════════════ */
    .modal-backdrop {
        position: fixed; inset: 0; background: rgba(15,23,42,.45);
        backdrop-filter: blur(3px); z-index: 1000;
        display: flex; align-items: center; justify-content: center; padding: 16px;
        opacity: 0; pointer-events: none; transition: opacity .2s ease;
    }
    .modal-backdrop.open { opacity: 1; pointer-events: all; }

    .modal-box {
        background: var(--surface); border-radius: var(--radius-lg);
        box-shadow: 0 20px 60px rgba(0,0,0,.18), 0 4px 16px rgba(0,0,0,.1);
        width: 100%; max-width: 760px; max-height: 90vh;
        display: flex; flex-direction: column;
        transform: translateY(12px) scale(.98); transition: transform .22s ease;
    }
    .modal-backdrop.open .modal-box { transform: translateY(0) scale(1); }

    /* Modal Header */
    .modal-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 18px 22px; border-bottom: 1px solid var(--border);
        flex-shrink: 0;
    }
    .modal-header-left { display: flex; align-items: center; gap: 11px; }
    .modal-icon { width: 36px; height: 36px; border-radius: 8px; background: var(--accent-light); display: flex; align-items: center; justify-content: center; }
    .modal-icon i { font-size: 18px; color: var(--accent); }
    .modal-title { font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0; }
    .modal-subtitle { font-size: 12px; color: var(--text-muted); margin: 2px 0 0; }
    .modal-close { width: 32px; height: 32px; border-radius: 7px; border: 1px solid var(--border-strong); background: transparent; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 18px; transition: all .15s; }
    .modal-close:hover { background: var(--surface-3); color: var(--text-primary); }

    /* Modal SEO Score */
    .modal-score {
        padding: 12px 22px; border-bottom: 1px solid var(--border);
        background: var(--surface-2); flex-shrink: 0;
        display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
    }
    .modal-score-bar-wrap { flex: 1; min-width: 180px; }
    .modal-score-label { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; }
    .modal-score-label span { color: var(--text-secondary); font-weight: 600; }
    .score-bar-bg { background: var(--border); border-radius: 99px; height: 5px; overflow: hidden; }
    .score-bar-fill { height: 5px; border-radius: 99px; transition: width .4s, background .4s; }
    .score-checks { display: flex; flex-wrap: wrap; gap: 5px; }
    .score-check { display: inline-flex; align-items: center; gap: 3px; font-size: 11px; padding: 2px 7px; border-radius: 20px; }
    .score-check.pass { background: #f0fdf4; color: #15803d; }
    .score-check.fail { background: #fef2f2; color: #b91c1c; }
    .score-check i { font-size: 12px; }

    /* Modal Body (scrollable) */
    .modal-body { overflow-y: auto; flex: 1; }

    /* Modal Footer */
    .modal-footer {
        padding: 14px 22px; border-top: 1px solid var(--border);
        display: flex; align-items: center; justify-content: flex-end; gap: 10px;
        flex-shrink: 0; background: var(--surface-2);
    }
    .mbtn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid transparent; transition: all .15s; font-family: inherit; }
    .mbtn-cancel { background: var(--surface); border-color: var(--border-strong); color: var(--text-secondary); }
    .mbtn-cancel:hover { background: var(--surface-3); color: var(--text-primary); }
    .mbtn-save { background: var(--accent); color: #fff; border-color: var(--accent); }
    .mbtn-save:hover { background: var(--accent-hover); }
    .mbtn i { font-size: 15px; }
    .mbtn .spin { display: inline-block; width: 13px; height: 13px; border: 2px solid rgba(255,255,255,.3); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* Modal Loading State */
    .modal-loading { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; padding: 60px 20px; color: var(--text-muted); }
    .modal-loading .loader { width: 28px; height: 28px; border: 3px solid var(--border); border-top-color: var(--accent); border-radius: 50%; animation: spin .7s linear infinite; }
    .modal-loading p { font-size: 13px; }

    /* ─── Partial Form Styles (injected HTML) ─── */
    .modal-tab-nav { display: flex; border-bottom: 1px solid var(--border); background: var(--surface-2); overflow-x: auto; }
    .modal-tab-btn { display: inline-flex; align-items: center; gap: 6px; padding: 13px 17px; font-size: 13px; font-weight: 500; color: var(--text-muted); cursor: pointer; border: none; background: none; border-bottom: 2px solid transparent; margin-bottom: -1px; white-space: nowrap; transition: color .15s, border-color .15s; font-family: inherit; }
    .modal-tab-btn i { font-size: 15px; }
    .modal-tab-btn:hover { color: var(--text-primary); }
    .modal-tab-btn.active { color: var(--accent); font-weight: 600; border-bottom-color: var(--accent); }
    .modal-tab-panel { display: none; padding: 20px 22px; }
    .modal-tab-panel.active { display: block; }

    .mform-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 560px) { .mform-grid { grid-template-columns: 1fr; } }
    .span-2 { grid-column: 1 / -1; }
    .mfield { display: flex; flex-direction: column; gap: 5px; }
    .mfield label { font-size: 11.5px; font-weight: 700; color: var(--text-secondary); letter-spacing: .04em; text-transform: uppercase; }
    .opt-label { font-weight: 400; color: var(--text-muted); text-transform: none; font-size: 11px; }
    .mfield small { font-size: 11.5px; color: var(--text-muted); line-height: 1.5; }
    .mform-control { width: 100%; padding: 8px 11px; font-size: 13.5px; color: var(--text-primary); background: var(--surface); border: 1px solid var(--border-strong); border-radius: var(--radius-sm); outline: none; transition: border-color .15s, box-shadow .15s; font-family: inherit; }
    .mform-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    textarea.mform-control { resize: vertical; min-height: 80px; line-height: 1.6; }
    select.mform-control { cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; padding-right: 30px; }
    input[type="file"].mform-control { padding: 6px 10px; font-size: 12.5px; cursor: pointer; }
    .char-wrap { position: relative; }
    .char-counter { position: absolute; bottom: 7px; right: 9px; font-size: 11px; color: var(--text-muted); pointer-events: none; background: var(--surface); padding: 0 3px; }
    .char-counter.warn { color: #d97706; font-weight: 600; }
    .char-counter.over { color: var(--danger); font-weight: 700; }
    .char-wrap textarea { padding-bottom: 22px; }
    .minfo-note { display: flex; align-items: flex-start; gap: 8px; background: var(--accent-light); border: 1px solid #bfdbfe; border-radius: var(--radius-sm); padding: 9px 12px; font-size: 12.5px; color: #1e40af; }
    .minfo-note i { font-size: 15px; flex-shrink: 0; margin-top: 1px; }
    .thumb-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .thumb-img { width: 80px; height: 54px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border); }

    /* OG Preview inside modal */
    .og-preview-wrap { background: var(--surface-2); border: 1px solid var(--border); border-radius: var(--radius); padding: 12px 14px; }
    .og-preview-label { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 9px; }
    .og-card { border: 1px solid var(--border); border-radius: 8px; overflow: hidden; background: var(--surface); max-width: 380px; }
    .og-card-img { width: 100%; height: 120px; background: var(--surface-3); display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .og-card-img img { width: 100%; height: 120px; object-fit: cover; display: block; }
    .og-placeholder { display: flex; flex-direction: column; align-items: center; gap: 5px; color: var(--text-muted); font-size: 12px; }
    .og-placeholder i { font-size: 24px; }
    .og-card-body { padding: 9px 12px 12px; }
    .og-card-domain { font-size: 10.5px; color: var(--text-muted); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 2px; }
    .og-card-title { font-size: 13px; font-weight: 700; color: var(--text-primary); line-height: 1.3; margin-bottom: 3px; }
    .og-card-desc { font-size: 11.5px; color: var(--text-secondary); line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    /* Twitter / Schema inside modal */
    .twitter-meta-list { background: var(--surface-2); border: 1px solid var(--border); border-radius: var(--radius); padding: 12px 14px; }
    .twitter-meta-list p { font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: .06em; margin: 0 0 8px; }
    .twitter-meta-list div { font-family: monospace; font-size: 11.5px; color: var(--text-secondary); line-height: 2; }
    .code-block { background: #0f172a; border-radius: var(--radius); padding: 14px; overflow-x: auto; }
    .code-block pre { margin: 0; font-size: 11.5px; color: #94a3b8; line-height: 1.8; }

    /* SweetAlert overrides */
    .swal2-popup { font-family: 'Inter', system-ui, sans-serif !important; border-radius: 14px !important; }
    .swal2-title { font-size: 17px !important; font-weight: 700 !important; }
</style>
@endpush

@section('content')

@php
    $totalPages   = $seoSettings->count();
    $filledCount  = $seoSettings->filter(fn($s) => !empty($s->title))->count();
    $missingCount = $totalPages - $filledCount;
@endphp

<div class="page-wrap">

    {{-- ── Page Header ── --}}
    <div class="page-header">
        <div>
            <h1><i class="bx bx-search-alt" style="vertical-align:-3px;margin-right:6px;color:var(--accent)"></i>SEO Settings</h1>
            <p>Manage meta tags, Open Graph &amp; Twitter Card for each page</p>
        </div>
    </div>

    {{-- ── Stats ── --}}
    <div class="stats-row">
        <div class="stat-pill accent">
            <i class="bx bx-file-blank"></i>
            <span><strong>{{ $totalPages }}</strong> Total Pages</span>
        </div>
        <div class="stat-pill green">
            <i class="bx bx-check-circle"></i>
            <span><strong>{{ $filledCount }}</strong> Configured</span>
        </div>
        @if($missingCount > 0)
        <div class="stat-pill amber">
            <i class="bx bx-error-circle"></i>
            <span><strong>{{ $missingCount }}</strong> Need Attention</span>
        </div>
        @endif
    </div>

    {{-- ── Table Card ── --}}
    <div class="table-card">
        <div class="table-toolbar">
            <div class="table-toolbar-title">
                <i class="bx bx-list-ul"></i> All Pages
            </div>
            <div class="search-box">
                <i class="bx bx-search"></i>
                <input type="text" id="seoSearch" placeholder="Search pages…" autocomplete="off">
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="seo-table" id="seoTable">
                <thead>
                    <tr>
                        <th style="width:44px">#</th>
                        <th>Page</th>
                        <th>Page Key</th>
                        <th>Meta Title</th>
                        <th class="hide-sm">Meta Description</th>
                        <th class="hide-sm">OG Image</th>
                        <th>Status</th>
                        <th style="width:80px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($seoSettings as $index => $seo)
                    <tr data-search="{{ strtolower($seo->page_name . ' ' . $seo->page_key) }}" id="row-{{ $seo->id }}">
                        <td style="color:var(--text-muted);font-size:12.5px;font-weight:600;">{{ $index + 1 }}</td>

                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="width:30px;height:30px;background:var(--accent-light);border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="bx bx-file" style="font-size:15px;color:var(--accent);"></i>
                                </div>
                                <span style="font-weight:600;font-size:13.5px;color:var(--text-primary);">{{ $seo->page_name }}</span>
                            </div>
                        </td>

                        <td>
                            <span class="page-key-badge"><i class="bx bx-hash"></i>{{ $seo->page_key }}</span>
                        </td>

                        <td class="title-cell">
                            @if($seo->title)
                                <span class="title-text" title="{{ $seo->title }}">{{ $seo->title }}</span>
                            @else
                                <span class="empty-text">— not set —</span>
                            @endif
                        </td>

                        <td class="desc-cell hide-sm">
                            @if($seo->meta_description)
                                <div class="desc-text">{{ $seo->meta_description }}</div>
                            @else
                                <span class="empty-text">— not set —</span>
                            @endif
                        </td>

                        <td class="hide-sm">
                            @if($seo->og_image)
                                <img src="{{ Storage::url($seo->og_image) }}" class="og-thumb" alt="OG Image">
                            @else
                                <div class="og-thumb-placeholder"><i class="bx bx-image"></i></div>
                            @endif
                        </td>

                        <td>
                            @if($seo->title && $seo->meta_description)
                                <span class="status-dot filled">Complete</span>
                            @else
                                <span class="status-dot empty">Incomplete</span>
                            @endif
                        </td>

                        <td>
                            <button type="button" class="btn btn-ghost btn-edit-seo"
                                    data-id="{{ $seo->id }}"
                                    data-name="{{ $seo->page_name }}"
                                    data-key="{{ $seo->page_key }}"
                                    data-update-url="{{ route('admin.seo.update', $seo->id) }}"
                                    data-edit-url="{{ route('admin.seo.edit', $seo->id) }}">
                                <i class="bx bx-edit"></i> Edit
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="bx bx-search-alt"></i>
                                <p>No SEO settings found. Run the seeder to create page entries.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>{{-- /page-wrap --}}

{{-- ════════════════════════════════════════════════════════════
     SEO EDIT MODAL
════════════════════════════════════════════════════════════ --}}
<div class="modal-backdrop" id="seoModal" role="dialog" aria-modal="true">
    <div class="modal-box">

        {{-- Header --}}
        <div class="modal-header">
            <div class="modal-header-left">
                <div class="modal-icon"><i class="bx bx-edit"></i></div>
                <div>
                    <p class="modal-title" id="modalTitle">SEO Settings</p>
                    <p class="modal-subtitle" id="modalSubtitle">Loading…</p>
                </div>
            </div>
            <button type="button" class="modal-close" id="modalCloseBtn" aria-label="Close">
                <i class="bx bx-x"></i>
            </button>
        </div>

        {{-- SEO Score --}}
        <div class="modal-score" id="modalScoreWrap" style="display:none;">
            <div class="modal-score-bar-wrap">
                <div class="modal-score-label">
                    <span><i class="bx bx-bar-chart-alt-2" style="vertical-align:-2px;margin-right:3px;color:var(--accent)"></i>SEO Completeness</span>
                    <strong id="mScoreText" style="font-size:12px;"></strong>
                </div>
                <div class="score-bar-bg">
                    <div class="score-bar-fill" id="mScoreBar" style="width:0%;background:#e2e8f0;"></div>
                </div>
            </div>
            <div class="score-checks" id="mScoreChecks"></div>
        </div>

        {{-- Body --}}
        <div class="modal-body" id="modalBody">
            <div class="modal-loading">
                <div class="loader"></div>
                <p>Loading SEO settings…</p>
            </div>
        </div>

        {{-- Footer --}}
        <div class="modal-footer" id="modalFooter" style="display:none;">
            <button type="button" class="mbtn mbtn-cancel" id="modalCancelBtn">
                <i class="bx bx-x"></i> Cancel
            </button>
            <button type="button" class="mbtn mbtn-save" id="modalSaveBtn">
                <i class="bx bx-save"></i> Save SEO Settings
            </button>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.all.min.js"></script>

<script>
/* ═══════════════════════════════════════════════════════════════
   TOAST HELPER
═══════════════════════════════════════════════════════════════ */
const Toast = Swal.mixin({
    toast: true, position: 'top-end',
    showConfirmButton: false, timer: 3500, timerProgressBar: true,
    didOpen: t => {
        t.addEventListener('mouseenter', Swal.stopTimer);
        t.addEventListener('mouseleave', Swal.resumeTimer);
    }
});

/* ═══════════════════════════════════════════════════════════════
   LIVE SEARCH
═══════════════════════════════════════════════════════════════ */
$('#seoSearch').on('input', function () {
    const q = $(this).val().toLowerCase().trim();
    $('#seoTable tbody tr').each(function () {
        $(this).toggle(!q || ($(this).data('search') || '').includes(q));
    });
});

/* ═══════════════════════════════════════════════════════════════
   MODAL STATE
═══════════════════════════════════════════════════════════════ */
let currentSeoId  = null;
let currentUpdateUrl = null;

function openModal() {
    $('#seoModal').addClass('open');
    $('body').css('overflow', 'hidden');
}

function closeModal() {
    $('#seoModal').removeClass('open');
    $('body').css('overflow', '');
    // Reset after transition
    setTimeout(() => {
        $('#modalBody').html('<div class="modal-loading"><div class="loader"></div><p>Loading SEO settings…</p></div>');
        $('#modalFooter, #modalScoreWrap').hide();
        currentSeoId = null;
        currentUpdateUrl = null;
    }, 220);
}

/* ─── Open via Edit button ─── */
$(document).on('click', '.btn-edit-seo', function () {
    const $btn      = $(this);
    const id        = $btn.data('id');
    const name      = $btn.data('name');
    const key       = $btn.data('key');
    const editUrl   = $btn.data('edit-url');
    const updateUrl = $btn.data('update-url');

    currentSeoId     = id;
    currentUpdateUrl = updateUrl;

    $('#modalTitle').text('SEO — ' + name);
    $('#modalSubtitle').html('Page key: <span style="font-family:monospace;background:var(--accent-light);color:var(--accent);padding:1px 7px;border-radius:20px;font-size:11px;font-weight:600;">#' + key + '</span>');

    openModal();

    // Fetch the partial form via AJAX
    $.ajax({
        url: editUrl,
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success(res) {
            $('#modalBody').html(res.html);
            $('#modalFooter').show();
            $('#modalScoreWrap').show();
            initModalForm();
        },
        error() {
            $('#modalBody').html('<div class="modal-loading"><p style="color:var(--danger);">Failed to load. Please try again.</p></div>');
        }
    });
});

/* ─── Close triggers ─── */
$('#modalCloseBtn, #modalCancelBtn').on('click', closeModal);
$('#seoModal').on('click', function (e) {
    if ($(e.target).is('#seoModal')) closeModal();
});
$(document).on('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
});

/* ═══════════════════════════════════════════════════════════════
   INIT FORM (called after partial HTML is injected)
═══════════════════════════════════════════════════════════════ */
function initModalForm() {

    /* ── Character Counters ── */
    const counters = [
        { field: 'mfield_title',            counter: 'mcnt_title',            ideal: 60  },
        { field: 'mfield_meta_description', counter: 'mcnt_meta_description', ideal: 160 },
        { field: 'mfield_og_description',   counter: 'mcnt_og_description',   ideal: 200 },
    ];
    counters.forEach(({ field, counter, ideal }) => {
        const el  = document.getElementById(field);
        const cnt = document.getElementById(counter);
        if (!el || !cnt) return;
        function update() {
            const len = el.value.length;
            cnt.textContent = len + '/' + ideal;
            cnt.className = 'char-counter' + (len > ideal * 1.15 ? ' over' : len > ideal ? ' warn' : '');
        }
        el.addEventListener('input', update);
        update();
    });

    /* ── OG Live Preview ── */
    function updateOgPreview() {
        const title = $('#mfield_og_title').val() || $('#mfield_title').val() || 'Page Title';
        const desc  = $('#mfield_og_description').val() || $('#mfield_meta_description').val() || 'Page description will appear here.';
        $('#mogPreviewTitle').text(title);
        $('#mogPreviewDesc').text(desc);
        $('#mtw_title').text(title.substring(0, 70) || '—');
        $('#mtw_desc').text(desc.substring(0, 60) || '—');
    }

    /* ── OG Image Preview ── */
    $('#mog_image_input').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            const $img = $('#mogImgEl');
            const $ph  = $('#mogImgPlaceholder');
            if ($img.length) {
                $img.attr('src', e.target.result);
            } else {
                $ph.replaceWith(`<img src="${e.target.result}" alt="" id="mogImgEl" style="width:100%;height:120px;object-fit:cover;display:block;">`);
            }
            calcScore();
        };
        reader.readAsDataURL(file);
    });

    /* ── Bind input events ── */
    $('#mfield_title, #mfield_meta_description, #mfield_og_title, #mfield_og_description, #mfield_meta_keywords')
        .on('input', function () { updateOgPreview(); calcScore(); });

    /* ── Initial render ── */
    updateOgPreview();
    calcScore();
}

/* ═══════════════════════════════════════════════════════════════
   TAB SWITCHING (modal tabs)
═══════════════════════════════════════════════════════════════ */
window.modalSwitchTab = function (id, btn) {
    document.querySelectorAll('.modal-tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.modal-tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('mpanel-' + id).classList.add('active');
    btn.classList.add('active');
};

/* ═══════════════════════════════════════════════════════════════
   SEO SCORE
═══════════════════════════════════════════════════════════════ */
function calcScore() {
    const checks = [
        { label: 'Meta Title',       pass: ($('#mfield_title').val() || '').trim().length >= 10 },
        { label: 'Meta Description', pass: ($('#mfield_meta_description').val() || '').trim().length >= 50 },
        { label: 'Meta Keywords',    pass: ($('#mfield_meta_keywords').val() || '').trim().length > 0 },
        { label: 'OG Title',         pass: ($('#mfield_og_title').val() || '').trim().length > 0 || ($('#mfield_title').val() || '').trim().length > 0 },
        { label: 'OG Description',   pass: ($('#mfield_og_description').val() || '').trim().length > 0 || ($('#mfield_meta_description').val() || '').trim().length > 0 },
        { label: 'OG Image',         pass: !!$('#mogImgEl').length || !!($('#mog_image_input').val()) },
    ];

    const passed   = checks.filter(c => c.pass).length;
    const pct      = Math.round((passed / checks.length) * 100);
    const barColor = pct >= 80 ? '#16a34a' : pct >= 50 ? '#d97706' : '#dc2626';

    $('#mScoreBar').css({ width: pct + '%', background: barColor });
    $('#mScoreText').text(pct + '% complete').css('color', barColor);

    const $list = $('#mScoreChecks').empty();
    checks.forEach(c => {
        $list.append(`<span class="score-check ${c.pass ? 'pass' : 'fail'}"><i class="bx ${c.pass ? 'bx-check' : 'bx-x'}"></i>${c.label}</span>`);
    });
}

/* ═══════════════════════════════════════════════════════════════
   AJAX SAVE
═══════════════════════════════════════════════════════════════ */
$('#modalSaveBtn').on('click', function () {
    if (!currentSeoId || !currentUpdateUrl) return;

    const $btn     = $(this);
    const origHTML = $btn.html();
    $btn.prop('disabled', true).html('<span class="spin"></span> Saving…');

    // Build FormData from all inputs inside modal body
    const formData = new FormData();
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
    formData.append('_method', 'PUT');

    // Text / select fields
    const fields = ['title', 'meta_description', 'meta_keywords', 'meta_robots',
                    'og_type', 'og_title', 'og_description', 'canonical'];
    fields.forEach(f => {
        const $el = $('#modalBody').find(`[name="${f}"]`);
        if ($el.length) formData.append(f, $el.val() || '');
    });

    // File field
    const fileInput = document.getElementById('mog_image_input');
    if (fileInput && fileInput.files[0]) {
        formData.append('og_image', fileInput.files[0]);
    }

    $.ajax({
        url: currentUpdateUrl,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success(res) {
            $btn.prop('disabled', false).html(origHTML);
            if (res.success) {
                Toast.fire({ icon: 'success', title: res.message });
                closeModal();
                // Update the row in the table live
                updateTableRow(res.seo);
            }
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
            Swal.fire({ icon: 'error', title: 'Save Failed', text: errMsg, confirmButtonColor: '#2563eb' });
        }
    });
});

/* ═══════════════════════════════════════════════════════════════
   LIVE TABLE ROW UPDATE (after save)
═══════════════════════════════════════════════════════════════ */
function updateTableRow(seo) {
    const $row = $(`#row-${seo.id}`);
    if (!$row.length) return;

    // Meta title cell
    const $titleCell = $row.find('.title-cell');
    if (seo.title) {
        $titleCell.html(`<span class="title-text" title="${seo.title}">${seo.title}</span>`);
    } else {
        $titleCell.html('<span class="empty-text">— not set —</span>');
    }

    // Meta description cell
    const $descCell = $row.find('.desc-cell');
    if (seo.meta_description) {
        $descCell.html(`<div class="desc-text">${seo.meta_description}</div>`);
    } else {
        $descCell.html('<span class="empty-text">— not set —</span>');
    }

    // Status dot
    const $statusCell = $row.find('.status-dot').parent();
    if (seo.title && seo.meta_description) {
        $statusCell.html('<span class="status-dot filled">Complete</span>');
    } else {
        $statusCell.html('<span class="status-dot empty">Incomplete</span>');
    }
}

/* ═══════════════════════════════════════════════════════════════
   FLASH MESSAGE
═══════════════════════════════════════════════════════════════ */
@if(session('success'))
    Toast.fire({ icon: 'success', title: @json(session('success')) });
@endif
</script>
@endpush