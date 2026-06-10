{{-- resources/views/backend/products/index.blade.php --}}
@extends('backend.layouts.app')

@section('title', 'Products Page Editor')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.min.css">
<style>
    :root {
        --accent: #2563eb; --accent-light: #eff6ff; --accent-hover: #1d4ed8;
        --success: #16a34a; --danger: #dc2626;
        --surface: #ffffff; --surface-2: #f8fafc; --surface-3: #f1f5f9;
        --border: #e2e8f0; --border-strong: #cbd5e1;
        --text-primary: #0f172a; --text-secondary: #475569; --text-muted: #94a3b8;
        --shadow-md: 0 4px 6px rgba(0,0,0,.07), 0 2px 4px rgba(0,0,0,.06);
        --radius: 10px; --radius-sm: 6px; --radius-lg: 14px;
    }
    * { box-sizing: border-box; }
    body { background: #f1f5f9; font-family: 'Inter', system-ui, sans-serif; }

    .page-wrap { margin: 0 auto; padding: 28px 20px 60px; }
    .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
    .page-header h1 { font-size: 20px; font-weight: 700; color: var(--text-primary); letter-spacing: -.3px; margin: 0; }
    .page-header p { font-size: 13px; color: var(--text-muted); margin: 2px 0 0; }
    .btn-preview { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: var(--surface); border: 1px solid var(--border-strong); border-radius: var(--radius-sm); font-size: 13px; font-weight: 500; color: var(--text-secondary); text-decoration: none; transition: all .15s; }
    .btn-preview:hover { background: var(--surface-3); color: var(--text-primary); }

    .info-notice { display: flex; align-items: flex-start; gap: 10px; padding: 12px 16px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 13px; color: #1d4ed8; line-height: 1.5; }
    .info-notice i { font-size: 16px; margin-top: 1px; flex-shrink: 0; }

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

    .inner-tabs { display: flex; border-bottom: 1px solid var(--border); padding: 0 20px; background: var(--surface-2); }
    .inner-tab { padding: 11px 16px; font-size: 13px; font-weight: 500; color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; margin-bottom: -1px; transition: all .15s; background: none; border-top: none; border-left: none; border-right: none; }
    .inner-tab:hover { color: var(--text-secondary); }
    .inner-tab.active { color: var(--accent); border-bottom-color: var(--accent); }
    .tab-panel { display: none; padding: 20px; }
    .tab-panel.active { display: block; }

    .form-area { padding: 20px; }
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

    .thumb-wrap { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
    .thumb-img { width: 64px; height: 64px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border); }

    .form-actions { display: flex; gap: 10px; align-items: center; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border); }
    .save-note { font-size: 12px; color: var(--text-muted); }

    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 600; cursor: pointer; border: none; text-decoration: none; transition: all .15s; line-height: 1; font-family: inherit; }
    .btn-primary { background: var(--accent); color: #fff; }
    .btn-primary:hover { background: var(--accent-hover); }
    .btn-success { background: var(--success); color: #fff; }
    .btn-success:hover { background: #15803d; }
    .btn-danger-ghost { background: transparent; color: var(--danger); border: 1px solid #fecaca; }
    .btn-danger-ghost:hover { background: #fef2f2; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    .btn i { font-size: 15px; }

    .btn .spin { display: inline-block; width: 13px; height: 13px; border: 2px solid rgba(255,255,255,.3); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }
    .btn-danger-ghost .spin { border-color: rgba(220,38,38,.25); border-top-color: var(--danger); }
    @keyframes spin { to { transform: rotate(360deg); } }

    .item-list { display: flex; flex-direction: column; gap: 10px; }
    .item-card { border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; transition: opacity .25s, transform .25s; }
    .item-card-header { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: var(--surface-2); border-bottom: 1px solid var(--border); }
    .item-badge { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; background: var(--accent); color: #fff; border-radius: 50%; font-size: 11px; font-weight: 700; flex-shrink: 0; }
    .item-card-header strong { font-size: 13px; font-weight: 600; color: var(--text-primary); flex: 1; }
    .item-card-body { padding: 16px 14px; }

    .stats-edit-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; }
    .stat-edit-card { border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 14px; background: var(--surface); display: flex; flex-direction: column; gap: 10px; }
    .stat-edit-card .stat-num-preview { font-size: 24px; font-weight: 800; color: var(--accent); text-align: center; line-height: 1; }
    .stat-edit-card .stat-label-preview { font-size: 11px; color: var(--text-muted); text-align: center; }

    .slug-badge { display: inline-flex; align-items: center; padding: 2px 8px; background: var(--surface-3); border: 1px solid var(--border-strong); border-radius: 4px; font-size: 11px; font-family: monospace; color: var(--text-secondary); flex-shrink: 0; }

    .empty-state { text-align: center; padding: 32px 20px; color: var(--text-muted); }
    .empty-state i { font-size: 36px; display: block; margin-bottom: 8px; opacity: .4; }
    .empty-state p { font-size: 13px; }

    .icon-blue   { background: #eff6ff; color: #2563eb; }
    .icon-amber  { background: #fffbeb; color: #d97706; }
    .icon-green  { background: #f0fdf4; color: #16a34a; }
    .icon-violet { background: #f5f3ff; color: #7c3aed; }
    .icon-teal   { background: #f0fdfa; color: #0d9488; }

    .swal2-popup { font-family: 'Inter', system-ui, sans-serif !important; border-radius: 14px !important; }
    .swal2-title { font-size: 17px !important; font-weight: 700 !important; }
    
    .badge-active { background: #16a34a; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
    .badge-inactive { background: #dc2626; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
</style>
@endpush

@section('content')

@php
    function getProdAdminImageUrl($path) {
        if (empty($path)) return null;
        if (filter_var($path, FILTER_VALIDATE_URL)) return $path;
        return asset(ltrim($path, '/'));
    }
@endphp

<div class="page-wrap">

    {{-- ── Page Header ── --}}
    <div class="page-header">
        <div>
            <h1>Products Page Editor</h1>
            <p>Manage static content on the public products listing page</p>
        </div>
        <a href="{{ route('frontend.products.index') }}" target="_blank" class="btn-preview">
            <i class="bx bx-link-external"></i> Preview
        </a>
    </div>

    <div class="info-notice">
        <i class="bx bx-info-circle"></i>
        <span>
            This editor manages <strong>static content</strong> — hero text, stats bar, category descriptions, and the CTA banner.
            Individual products and category names are managed via Products and Categories sections.
        </span>
    </div>

    {{-- ══════════════════════════════════════════
         HERO SECTION
         DB: { heading, highlight_text, paragraph, image }
    ══════════════════════════════════════════ --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('hero')">
            <div class="section-icon icon-blue"><i class="bx bx-home-alt"></i></div>
            <div class="section-meta">
                <h2>Hero Section</h2>
                <span>Page headline, highlight text &amp; intro paragraph</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-hero"></i>
        </div>
        <div class="section-body" id="body-hero">
            <form class="ajax-form" action="{{ route('admin.products-page.hero.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field">
                            <label>Main Heading *</label>
                            <input type="text" name="heading" class="form-control"
                                   value="{{ $hero['heading'] ?? 'Our Complete Product Range' }}" required>
                            <small>Plain text part of the H2</small>
                        </div>
                        <div class="field">
                            <label>Highlight Text *</label>
                            <input type="text" name="highlight_text" class="form-control"
                                   value="{{ $hero['highlight_text'] ?? 'Product Range' }}" required>
                            <small>Shown in brand blue on the second line</small>
                        </div>
                        <div class="field span-2">
                            <label>Intro Paragraph *</label>
                            <textarea name="paragraph" class="form-control" rows="4" required>{{ $hero['paragraph'] ?? '' }}</textarea>
                        </div>
                        <div class="field span-2">
                            <label>Hero Image <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                            @if(!empty($hero['image']))
                            <div class="thumb-wrap">
                                <img src="{{ getProdAdminImageUrl($hero['image']) }}" class="thumb-img" alt="">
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
         STATS BAR
         DB: { "stats": [ { "number": "10+", "label": "Years Experience" } ] }
    ══════════════════════════════════════════ --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('stats')">
            <div class="section-icon icon-teal"><i class="bx bx-bar-chart-alt-2"></i></div>
            <div class="section-meta">
                <h2>Stats Bar</h2>
                <span>{{ count($stats['stats'] ?? []) }} stat item{{ count($stats['stats'] ?? []) !== 1 ? 's' : '' }} · Displayed below the hero</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-stats"></i>
        </div>
        <div class="section-body" id="body-stats">
            <form class="ajax-form" action="{{ route('admin.products-page.stats.update') }}" method="POST">
                @csrf
                <div class="form-area">
                    @php
                        $defaultStats = [
                            ['number' => '10+', 'label' => 'Years Experience'],
                            ['number' => '15+', 'label' => 'Product Lines'],
                            ['number' => 'ISO', 'label' => 'Certified Company'],
                        ];
                        $statItems = $stats['stats'] ?? $defaultStats;
                    @endphp

                    <div class="stats-edit-grid">
                        @foreach($statItems as $i => $stat)
                        <div class="stat-edit-card">
                            <div class="stat-num-preview" id="stat-preview-num-{{ $i }}">{{ $stat['number'] ?? '' }}</div>
                            <div class="stat-label-preview" id="stat-preview-lbl-{{ $i }}">{{ $stat['label'] ?? '' }}</div>
                            <div class="field">
                                <label>Number / Value *</label>
                                <input type="text" name="stats[{{ $i }}][number]"
                                       class="form-control stat-num-input" data-preview="stat-preview-num-{{ $i }}"
                                       value="{{ $stat['number'] ?? '' }}" placeholder="10+" required>
                            </div>
                            <div class="field">
                                <label>Label *</label>
                                <input type="text" name="stats[{{ $i }}][label]"
                                       class="form-control stat-lbl-input" data-preview="stat-preview-lbl-{{ $i }}"
                                       value="{{ $stat['label'] ?? '' }}" placeholder="Years Experience" required>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save Stats</button>
                        <span class="save-note">Edit values above, then save</span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         CATEGORY MANAGEMENT (Metadata + Actual Categories)
    ══════════════════════════════════════════ --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('categories')">
            <div class="section-icon icon-green"><i class="bx bx-category"></i></div>
            <div class="section-meta">
                <h2>Category Management</h2>
                <span>Manage category metadata &amp; actual categories</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-categories"></i>
        </div>
        <div class="section-body" id="body-categories">
            <div class="inner-tabs">
                <button class="inner-tab active" onclick="switchTab(event,'categories','manage')">Metadata</button>
                <button class="inner-tab" onclick="switchTab(event,'categories','add')">+ Add Metadata</button>
                <button class="inner-tab" onclick="switchTab(event,'categories','categories-list')">Categories DB</button>
            </div>

            {{-- Manage Metadata Tab --}}
            <div class="tab-panel active" id="tab-categories-manage">
                <div class="info-notice" style="margin-bottom:16px;">
                    <i class="bx bx-info-circle"></i>
                    <span>
                        The <strong>Slug</strong> must exactly match your DB category slug
                        (e.g. <code style="font-family:monospace;font-size:12px;">biogas</code>,
                        <code style="font-family:monospace;font-size:12px;">boats</code>,
                        <code style="font-family:monospace;font-size:12px;">solar</code>,
                        <code style="font-family:monospace;font-size:12px;">frp</code>).
                        The products page uses this to look up the title, badge, and description.
                    </span>
                </div>

                <form class="ajax-form" action="{{ route('admin.products-page.categories.meta.update') }}" method="POST">
                    @csrf
                    <div class="item-list">
                        @forelse($categories['categories'] ?? [] as $i => $item)
                        <div class="item-card">
                            <div class="item-card-header">
                                <span class="item-badge">{{ $i + 1 }}</span>
                                <strong>{{ $item['title'] ?? 'Category '.($i+1) }}</strong>
                                <span class="slug-badge">{{ $item['slug'] ?? '—' }}</span>
                                <button type="button" class="btn btn-sm btn-danger-ghost delete-metadata-btn"
                                        data-url="{{ route('admin.products-page.categories.meta.delete', $i) }}"
                                        data-confirm="Delete this category description?"
                                        data-subtitle="Only removes the static description. Products and categories are unaffected.">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </div>
                            <div class="item-card-body">
                                <div class="form-grid">
                                    <div class="field">
                                        <label>Category Slug *</label>
                                        <input type="text" name="categories[{{ $i }}][slug]"
                                               class="form-control" value="{{ $item['slug'] ?? '' }}"
                                               placeholder="biogas" required>
                                        <small>Exact DB slug</small>
                                    </div>
                                    <div class="field">
                                        <label>Section Title *</label>
                                        <input type="text" name="categories[{{ $i }}][title]"
                                               class="form-control" value="{{ $item['title'] ?? '' }}"
                                               placeholder="Biogas Plants" required>
                                    </div>
                                    <div class="field">
                                        <label>Badge Text *</label>
                                        <input type="text" name="categories[{{ $i }}][badge]"
                                               class="form-control" value="{{ $item['badge'] ?? '' }}"
                                               placeholder="Biogas Solutions" required>
                                        <small>Small tag above the title</small>
                                    </div>
                                    <div class="field span-2">
                                        <label>Description *</label>
                                        <textarea name="categories[{{ $i }}][description]"
                                                  class="form-control" rows="3" required>{{ $item['description'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="bx bx-category"></i>
                            <p>No category descriptions yet. Use the <strong>Add Metadata</strong> tab.</p>
                        </div>
                        @endforelse
                    </div>
                    @if(count($categories['categories'] ?? []))
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save All Metadata</button>
                    </div>
                    @endif
                </form>
            </div>

            {{-- Add Metadata Tab --}}
            <div class="tab-panel" id="tab-categories-add">
                <form class="ajax-form" action="{{ route('admin.products-page.categories.meta.add') }}" method="POST">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label>Category Slug *</label>
                            <select name="slug" class="form-control" required>
                                <option value="">Select a category from database</option>
                                @foreach($allCategories ?? [] as $cat)
                                    @php
                                        $exists = collect($categories['categories'] ?? [])->firstWhere('slug', $cat->slug);
                                    @endphp
                                    <option value="{{ $cat->slug }}" {{ $exists ? 'disabled' : '' }}>
                                        {{ $cat->name }} ({{ $cat->slug }}) 
                                        @if($exists) - Already configured @endif
                                    </option>
                                @endforeach
                            </select>
                            <small>Select a category from the database to add metadata</small>
                        </div>
                        <div class="field">
                            <label>Section Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="Biogas Plants" required>
                        </div>
                        <div class="field">
                            <label>Badge Text *</label>
                            <input type="text" name="badge" class="form-control" placeholder="Biogas Solutions" required>
                            <small>Small tag displayed above the title</small>
                        </div>
                        <div class="field span-2">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" rows="4"
                                      placeholder="India's only patent holder…" required></textarea>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-success"><i class="bx bx-plus"></i> Add Category Metadata</button>
                    </div>
                </form>
            </div>

            {{-- Categories Database Tab (Actual Categories CRUD) --}}
            <div class="tab-panel" id="tab-categories-categories-list">
                <div class="info-notice" style="margin-bottom:16px;">
                    <i class="bx bx-info-circle"></i>
                    <span>
                        This manages the <strong>actual categories</strong> in the database. Categories are used to organize products.
                        Deleting a category will affect products associated with it.
                    </span>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <button type="button" class="btn btn-success" onclick="openCreateCategoryModal()">
                        <i class="bx bx-plus"></i> Create New Category
                    </button>
                </div>
                
                <div class="item-list" id="categories-list-container">
                    @forelse($allCategories ?? [] as $category)
                    <div class="item-card" data-category-id="{{ $category->id }}">
                        <div class="item-card-header">
                            <span class="item-badge">{{ $loop->iteration }}</span>
                            <strong>{{ $category->name }}</strong>
                            <span class="slug-badge">{{ $category->slug }}</span>
                            <span class="{{ $category->status ? 'badge-active' : 'badge-inactive' }}">
                                {{ $category->status ? 'Active' : 'Inactive' }}
                            </span>
                            <button type="button" class="btn btn-sm btn-primary" onclick="editCategory({{ $category->id }}, '{{ $category->name }}', '{{ $category->slug }}', {{ $category->status }})">
                                <i class="bx bx-edit"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger-ghost" onclick="deleteCategory({{ $category->id }})">
                                <i class="bx bx-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="bx bx-category"></i>
                        <p>No categories found. Create your first category above.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         CTA BANNER
         DB: { heading, paragraph, button_text, button_link, image }
    ══════════════════════════════════════════ --}}
    <div class="section-card">
        <div class="section-header" onclick="toggleSection('cta')">
            <div class="section-icon icon-violet"><i class="bx bx-bullseye"></i></div>
            <div class="section-meta">
                <h2>CTA Banner</h2>
                <span>Bottom call-to-action — heading, paragraph &amp; button</span>
            </div>
            <i class="bx bx-chevron-down section-chevron" id="chevron-cta"></i>
        </div>
        <div class="section-body" id="body-cta">
            <form class="ajax-form" action="{{ route('admin.products-page.cta.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-area">
                    <div class="form-grid">
                        <div class="field span-2">
                            <label>Heading *</label>
                            <input type="text" name="heading" class="form-control"
                                   value="{{ $cta['heading'] ?? "Can't find what you're looking for?" }}" required>
                        </div>
                        <div class="field span-2">
                            <label>Paragraph *</label>
                            <textarea name="paragraph" class="form-control" rows="3" required>{{ $cta['paragraph'] ?? '' }}</textarea>
                        </div>
                        <div class="field">
                            <label>Button Text *</label>
                            <input type="text" name="button_text" class="form-control"
                                   value="{{ $cta['button_text'] ?? 'Contact Us' }}" required>
                        </div>
                        <div class="field">
                            <label>Button Link *</label>
                            <input type="text" name="button_link" class="form-control"
                                   value="{{ $cta['button_link'] ?? '/contact' }}" required>
                            <small>e.g. /contact or {{ route('contact') }}</small>
                        </div>
                        <div class="field span-2">
                            <label>Background Image <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                            @if(!empty($cta['image']))
                            <div class="thumb-wrap">
                                <img src="{{ getProdAdminImageUrl($cta['image']) }}" class="thumb-img" alt="">
                                <span style="font-size:12px;color:var(--text-muted)">Current image (upload to replace)</span>
                            </div>
                            @endif
                            <input type="file" name="image" class="form-control" accept="image/webp,image/jpeg,image/png">
                            <small>WebP, JPG, PNG · Max 4 MB</small>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save"></i> Save CTA</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>{{-- /page-wrap --}}
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.6/sweetalert2.all.min.js"></script>
<script>
/* ─── Accordion ─── */
function toggleSection(id) {
    const body    = document.getElementById('body-' + id);
    const chevron = document.getElementById('chevron-' + id);
    const header  = body.previousElementSibling;
    const isOpen  = body.classList.contains('open');
    body.classList.toggle('open');
    chevron.classList.toggle('open');
    header.classList.toggle('active', !isOpen);
}

/* ─── Inner tabs ─── */
function switchTab(e, section, tab) {
    const tabList = e.target.closest('.inner-tabs');
    if (tabList) {
        tabList.querySelectorAll('.inner-tab').forEach(t => t.classList.remove('active'));
        e.target.classList.add('active');
    }
    document.querySelectorAll('[id^="tab-' + section + '-"]').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + section + '-' + tab).classList.add('active');
}

/* ─── Live stat preview ─── */
$(document).on('input', '.stat-num-input', function () {
    const id = $(this).data('preview');
    if (id) $('#' + id).text($(this).val());
});
$(document).on('input', '.stat-lbl-input', function () {
    const id = $(this).data('preview');
    if (id) $('#' + id).text($(this).val());
});

/* ─── Toast ─── */
const Toast = Swal.mixin({
    toast: true, position: 'top-end', showConfirmButton: false,
    timer: 3500, timerProgressBar: true,
    didOpen: t => {
        t.addEventListener('mouseenter', Swal.stopTimer);
        t.addEventListener('mouseleave', Swal.resumeTimer);
    }
});
function toastSuccess(msg) { Toast.fire({ icon: 'success', title: msg }); }
function toastError(msg)   { Toast.fire({ icon: 'error',   title: msg }); }

/* ─── AJAX form submit ─── */
$(document).on('submit', '.ajax-form', function (e) {
    e.preventDefault();
    const $form    = $(this);
    const $btn     = $form.find('[type="submit"]');
    const origHTML = $btn.html();
    const isAdd    = $btn.hasClass('btn-success');
    $btn.prop('disabled', true).html('<span class="spin"></span> Saving…');

    $.ajax({
        url: $form.attr('action'), 
        method: 'POST',
        data: new FormData(this), 
        processData: false, 
        contentType: false,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        success: function (res) {
            $btn.prop('disabled', false).html(origHTML);
            if (isAdd) {
                $form[0].reset();
                setTimeout(() => location.reload(), 1500);
            }
            toastSuccess(res && res.message ? res.message : 'Saved successfully.');
        },
        error: function (xhr) {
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

/* ─── Delete Category Metadata ─── */
$(document).on('click', '.delete-metadata-btn', function () {
    const $btn = $(this);
    const url  = $btn.data('url');
    Swal.fire({
        title: $btn.data('confirm') || 'Are you sure?',
        text:  $btn.data('subtitle') || 'This action cannot be undone.',
        icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#dc2626', cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Yes, delete it', cancelButtonText: 'Cancel',
        reverseButtons: true,
    }).then(result => {
        if (!result.isConfirmed) return;
        $btn.prop('disabled', true).html('<span class="spin"></span>');
        $.ajax({
            url: url, 
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function (res) {
                const $card = $btn.closest('.item-card');
                $card.css({ transition: 'opacity .25s, transform .25s', opacity: 0, transform: 'translateX(12px)' });
                setTimeout(() => {
                    $card.remove();
                    toastSuccess(res && res.message ? res.message : 'Deleted successfully.');
                    if ($('.item-card').length === 0) {
                        setTimeout(() => location.reload(), 1000);
                    }
                }, 260);
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html('<i class="bx bx-trash"></i> Delete');
                toastError(xhr.responseJSON?.message || 'Delete failed. Please try again.');
            }
        });
    });
});

/* ─── Create Category Modal ─── */
function openCreateCategoryModal() {
    Swal.fire({
        title: 'Create New Category',
        html: `
            <input type="text" id="category-name" class="swal2-input" placeholder="Category Name (e.g., Biogas)">
            <input type="text" id="category-slug" class="swal2-input" placeholder="Category Slug (e.g., biogas)">
            <select id="category-status" class="swal2-select">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        `,
        showCancelButton: true,
        confirmButtonText: 'Create',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const name   = document.getElementById('category-name').value.trim();
            const slug   = document.getElementById('category-slug').value.trim();
            const status = document.getElementById('category-status').value;
            if (!name || !slug) { Swal.showValidationMessage('Name and slug are required'); return false; }
            if (!/^[a-z0-9-]+$/.test(slug)) { Swal.showValidationMessage('Slug: lowercase letters, numbers, hyphens only'); return false; }
            return { name, slug, status: parseInt(status) };
        }
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            url: '{{ route("admin.products-page.categories.db.create") }}',
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', ...result.value },
            success: res => { toastSuccess(res.message); setTimeout(() => location.reload(), 1500); },
            error: xhr => toastError(xhr.responseJSON?.message || 'Failed to create category')
        });
    });
}

/* ─── Edit Category ─── */
function editCategory(id, name, slug, status) {
    Swal.fire({
        title: 'Edit Category',
        html: `
            <input type="text" id="category-name" class="swal2-input" value="${name}" placeholder="Category Name">
            <input type="text" id="category-slug" class="swal2-input" value="${slug}" placeholder="Category Slug">
            <select id="category-status" class="swal2-select">
                <option value="1" ${status == 1 ? 'selected' : ''}>Active</option>
                <option value="0" ${status == 0 ? 'selected' : ''}>Inactive</option>
            </select>
        `,
        showCancelButton: true,
        confirmButtonText: 'Update',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const newName   = document.getElementById('category-name').value.trim();
            const newSlug   = document.getElementById('category-slug').value.trim();
            const newStatus = document.getElementById('category-status').value;
            if (!newName || !newSlug) { Swal.showValidationMessage('Name and slug are required'); return false; }
            if (!/^[a-z0-9-]+$/.test(newSlug)) { Swal.showValidationMessage('Slug: lowercase letters, numbers, hyphens only'); return false; }
            return { name: newName, slug: newSlug, status: parseInt(newStatus) };
        }
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            url: `/admin/products-page/categories/db/${id}`,   // matches new route
            method: 'POST',                                      // POST + _method spoof for PUT
            data: { _token: '{{ csrf_token() }}', _method: 'PUT', ...result.value },
            success: res => { toastSuccess(res.message); setTimeout(() => location.reload(), 1500); },
            error: xhr => toastError(xhr.responseJSON?.message || 'Failed to update category')
        });
    });
}

/* ─── Delete Category ─── */
function deleteCategory(id) {
    Swal.fire({
        title: 'Delete Category?',
        text: 'This cannot be undone. Products in this category will be affected.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            url: `/admin/products-page/categories/db/${id}`,    // matches new route
            method: 'POST',                                       // POST + _method spoof for DELETE
            data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
            success: res => {
                toastSuccess(res.message);
                $(`[data-category-id="${id}"]`).css({ transition: 'opacity .25s', opacity: 0 });
                setTimeout(() => location.reload(), 1500);
            },
            error: xhr => toastError(xhr.responseJSON?.message || 'Failed to delete category')
        });
    });
}
</script>
@endpush