{{--
    _product_form.blade.php
    Variables:
        $mode       — 'create' | 'edit'
        $product    — Product model | null
        $categories — Collection
--}}
@php
    $isEdit = $mode === 'edit' && $product !== null;

    $hasVariants = $isEdit && $product->variants->contains(fn($v) => $v->specifications->isNotEmpty());

    $pricingTiers  = ($isEdit && !$hasVariants) ? $product->variants : collect();
    $variantModels = ($isEdit && $hasVariants)  ? $product->variants : collect();
    $simpleSpecs   = ($isEdit && !$hasVariants) ? $product->specifications : collect();
@endphp

@if($isEdit)
    <input type="hidden" id="edit_product_id" value="{{ $product->id }}">
@endif

<div class="product-form-wrap">

    {{-- ── SECTION 1: Basic Info ─────────────────────────── --}}
    <div class="form-section">
        <div class="section-title"><i class="bx bx-info-circle"></i>Product Information</div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small">Product Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control"
                    id="{{ $isEdit ? 'edit_' : 'create_' }}name"
                    name="name"
                    value="{{ $isEdit ? $product->name : '' }}"
                    placeholder="e.g. Floating Biogas Plant"
                    maxlength="255" required>
                <div class="invalid-feedback" id="{{ $isEdit ? 'edit_' : 'create_' }}name_error"></div>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                <select class="form-select"
                    id="{{ $isEdit ? 'edit_' : 'create_' }}category_id"
                    name="category_id" required>
                    <option value="">Select category…</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ $isEdit && $product->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <div class="invalid-feedback" id="{{ $isEdit ? 'edit_' : 'create_' }}category_id_error"></div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Short Description</label>
                <input type="text" class="form-control" name="short_description"
                    value="{{ $isEdit ? $product->short_description : '' }}"
                    placeholder="One-line tagline shown in product cards" maxlength="1000">
                <div class="form-text" style="font-size:.72rem;">Shown in listing cards.</div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold small">Full Description</label>
                <textarea class="form-control" name="description" rows="4"
                    placeholder="Detailed product description…">{{ $isEdit ? $product->description : '' }}</textarea>
            </div>
        </div>
    </div>

    {{-- ── SECTION 2: Spec Chips (Highlights) ─────────────── --}}
    <div class="form-section">
        <div class="section-title">
            <i class="bx bx-badge-check"></i>Spec Chips
            <span style="font-size:.7rem;font-weight:400;color:#94a3b8;text-transform:none;letter-spacing:0;">
                — Quick highlight badges shown below the product title
            </span>
        </div>

        <div class="d-flex gap-3 mb-2" style="font-size:.68rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.04em;padding-left:.6rem;">
            <span style="width:38px;">Icon</span>
            <span>Label</span>
        </div>

        <div class="highlights-wrap">
            @if($isEdit && $product->highlights->isNotEmpty())
                @foreach($product->highlights as $h)
                @php
                    $iconClass  = $h->icon ?? '';
                    $hasIconSet = !empty($iconClass);
                @endphp
                <div class="rep-row">
                    <button type="button"
                        class="icon-pick-btn js-icon-pick {{ $hasIconSet ? 'has-icon' : '' }}"
                        title="Pick icon"
                        onclick="openIconPicker(this)">
                        @if($hasIconSet)
                            <i class="{{ $iconClass }}"></i>
                        @else
                            <i class="bx bx-image-alt" style="opacity:.4"></i>
                        @endif
                    </button>
                    <input type="hidden" class="icon-hidden-input"
                        name="highlights[{{ $loop->index }}][icon]"
                        value="{{ $iconClass }}">
                    <input type="text" class="form-control form-control-sm"
                        name="highlights[{{ $loop->index }}][label]"
                        value="{{ $h->label }}"
                        placeholder="e.g. FRP Material, Eco-Friendly…">
                    <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                        style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                </div>
                @endforeach
            @else
                <div class="rep-row">
                    <button type="button" class="icon-pick-btn js-icon-pick" title="Pick icon" onclick="openIconPicker(this)">
                        <i class="bx bx-image-alt" style="opacity:.4"></i>
                    </button>
                    <input type="hidden" class="icon-hidden-input" name="highlights[0][icon]" value="">
                    <input type="text" class="form-control form-control-sm" name="highlights[0][label]"
                        placeholder="e.g. FRP Material, Eco-Friendly…">
                    <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                        style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                </div>
            @endif
        </div>

        <button type="button" class="btn-add-row mt-2 js-add-highlight">
            <i class="bx bx-plus"></i> Add Chip
        </button>
    </div>

    {{-- ── SECTION 3: Media ────────────────────────────────── --}}
    <div class="form-section">
        <div class="section-title"><i class="bx bx-image"></i>Product Images</div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Featured Image</label>
                @if($isEdit && $product->featured_image)
                    <div class="mb-2 featured-img-preview">
                        <img src="{{ asset($product->featured_image) }}" alt="Featured"
                            style="height:76px;border-radius:8px;object-fit:cover;border:1px solid #e2e8f0;">
                        <div class="form-text" style="font-size:.72rem;">Upload below to replace.</div>
                    </div>
                @else
                    <div class="mb-2 featured-img-preview" style="display:none;"></div>
                @endif
                <input type="file" class="form-control form-control-sm" name="featured_image" accept="image/*">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Gallery Images</label>
                @if($isEdit && $product->images->isNotEmpty())
                    <div class="img-thumb-grid existing-images-grid mb-1">
                        @foreach($product->images->sortBy('sort_order') as $img)
                        <div class="img-thumb-item" id="existing-img-{{ $img->id }}">
                            <img src="{{ asset($img->image_path) }}" alt="">
                            @if($img->is_primary)<div class="img-primary-pip">Main</div>@endif
                            <button type="button" class="img-thumb-del js-del-existing-img"
                                data-image-id="{{ $img->id }}">
                                <i class="bx bx-x"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="img-thumb-grid existing-images-grid mb-1"></div>
                @endif
                <input type="file" class="form-control form-control-sm images-input"
                    name="images[]" multiple accept="image/*">
                <div class="img-thumb-grid new-images-preview mt-1"></div>
            </div>
        </div>
    </div>

    {{-- ── SECTION 4: Specs & Pricing ──────────────────────── --}}
    <div class="form-section">
        <div class="section-title"><i class="bx bx-list-ul"></i>Specifications & Pricing</div>

        {{-- Mode Toggle --}}
        <div class="mode-toggle-wrap">
            <button type="button" class="mode-btn btn-mode-simple {{ !$hasVariants ? 'active' : '' }}">
                <span class="mode-btn-title"><i class="bx bx-box me-1"></i>Simple Product</span>
                <span class="mode-btn-sub">Flat specs + optional pricing tiers</span>
            </button>
            <button type="button" class="mode-btn btn-mode-variant {{ $hasVariants ? 'active' : '' }}">
                <span class="mode-btn-title"><i class="bx bx-git-branch me-1"></i>Variant Product</span>
                <span class="mode-btn-sub">Multiple models, each with its own specs</span>
            </button>
        </div>

        {{-- ── SIMPLE MODE ────────────────────────────────── --}}
        <div class="simple-mode-wrap" style="{{ $hasVariants ? 'display:none;' : '' }}">

            <div class="rep-section-label">Specifications</div>
            <div class="d-flex gap-3 mb-1" style="font-size:.67rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.04em;padding-left:.6rem;">
                <span style="width:150px;">Group</span>
                <span style="flex:1;">Key / Label</span>
                <span style="flex:1.2;">Value</span>
                <span style="width:36px;"></span>
            </div>
            <div class="simple-specs-wrap">
                @if($simpleSpecs->isNotEmpty())
                    @foreach($simpleSpecs as $s)
                    <div class="rep-row">
                        <select class="form-select form-select-sm"
                            name="specifications[{{ $loop->index }}][group_name]"
                            style="max-width:150px;flex-shrink:0;">
                            @foreach([['','Select Group'],['General','General'],['Product Description','Product Description'],['Measurement & Size','Measurement & Size'],['Engine Details','Engine Details'],['Performance','Performance'],['Electrical','Electrical'],['Other','Other']] as $opt)
                                <option value="{{ $opt[0] }}" {{ $s->group_name == $opt[0] && $opt[0] ? 'selected' : '' }}>{{ $opt[1] }}</option>
                            @endforeach
                        </select>
                        <input type="text" class="form-control form-control-sm"
                            name="specifications[{{ $loop->index }}][key]"
                            value="{{ $s->key_name }}" placeholder="Key / Label">
                        <input type="text" class="form-control form-control-sm"
                            name="specifications[{{ $loop->index }}][value]"
                            value="{{ $s->value }}" placeholder="Value">
                        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                    </div>
                    @endforeach
                @else
                    <div class="rep-row">
                        <select class="form-select form-select-sm" name="specifications[0][group_name]"
                            style="max-width:150px;flex-shrink:0;">
                            <option value="">Select Group</option>
                            <option value="General">General</option>
                            <option value="Product Description">Product Description</option>
                            <option value="Measurement & Size">Measurement & Size</option>
                            <option value="Engine Details">Engine Details</option>
                            <option value="Performance">Performance</option>
                            <option value="Electrical">Electrical</option>
                            <option value="Other">Other</option>
                        </select>
                        <input type="text" class="form-control form-control-sm" name="specifications[0][key]" placeholder="Key / Label">
                        <input type="text" class="form-control form-control-sm" name="specifications[0][value]" placeholder="Value">
                        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                    </div>
                @endif
            </div>
            <button type="button" class="btn-add-row mt-2 js-add-spec">
                <i class="bx bx-plus"></i> Add Spec Row
            </button>

            <div class="rep-section-label mt-4">
                Pricing Tiers
                <span style="text-transform:none;font-weight:400;font-size:.68rem;"> — optional (e.g. seat variants, capacity tiers)</span>
            </div>
            <div class="d-flex gap-3 mb-1" style="font-size:.67rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.04em;padding-left:.6rem;">
                <span style="flex:1.2;">Tier Label</span>
                <span style="width:130px;">Price (₹)</span>
                <span style="flex:1;">Note</span>
                <span style="width:36px;"></span>
            </div>
            <div class="pricing-tiers-wrap">
                @if($pricingTiers->isNotEmpty())
                    @foreach($pricingTiers as $t)
                    <div class="rep-row">
                        <input type="hidden" name="pricing_tiers[{{ $loop->index }}][id]" value="{{ $t->id }}">
                        <input type="text" class="form-control form-control-sm"
                            name="pricing_tiers[{{ $loop->index }}][name]"
                            value="{{ $t->name }}" placeholder="e.g. 6 Seat">
                        <input type="number" class="form-control form-control-sm"
                            name="pricing_tiers[{{ $loop->index }}][price]"
                            value="{{ $t->price }}" placeholder="₹ Price" step="0.01" style="max-width:130px;">
                        <input type="text" class="form-control form-control-sm"
                            name="pricing_tiers[{{ $loop->index }}][price_note]"
                            value="{{ $t->price_note }}" placeholder="e.g. Incl. GST">
                        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                    </div>
                    @endforeach
                @else
                    <div class="rep-row">
                        <input type="text" class="form-control form-control-sm" name="pricing_tiers[0][name]" placeholder="e.g. 6 Seat">
                        <input type="number" class="form-control form-control-sm" name="pricing_tiers[0][price]" placeholder="₹ Price" step="0.01" style="max-width:130px;">
                        <input type="text" class="form-control form-control-sm" name="pricing_tiers[0][price_note]" placeholder="e.g. Incl. GST">
                        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                    </div>
                @endif
            </div>
            <button type="button" class="btn-add-row mt-2 js-add-tier">
                <i class="bx bx-plus"></i> Add Pricing Tier
            </button>

        </div>{{-- /simple-mode-wrap --}}

        {{-- ── VARIANT MODE ───────────────────────────────── --}}
        <div class="variant-mode-wrap" style="{{ !$hasVariants ? 'display:none;' : '' }}">

            <div class="variants-wrap">
                @if($variantModels->isNotEmpty())
                    @foreach($variantModels as $vi => $variant)
                    <input type="hidden" name="variants[{{ $vi }}][id]" value="{{ $variant->id }}">
                    <div class="variant-block" data-vi="{{ $vi }}">
                        <div class="var-header js-variant-toggle">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bx bx-git-branch text-primary" style="font-size:.9rem;"></i>
                                <span class="fw-semibold small variant-name-label">{{ $variant->name ?: 'Variant '.($vi+1) }}</span>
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
                                        name="variants[{{ $vi }}][name]"
                                        value="{{ $variant->name }}"
                                        placeholder="e.g. 0.5m³ Water Jacket Model">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Price (₹)</label>
                                    <input type="number" class="form-control form-control-sm"
                                        name="variants[{{ $vi }}][price]"
                                        value="{{ $variant->price }}"
                                        placeholder="Optional" step="0.01">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Price Note</label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="variants[{{ $vi }}][price_note]"
                                        value="{{ $variant->price_note }}"
                                        placeholder="e.g. Incl. GST">
                                </div>
                            </div>
                            <div class="rep-section-label">Specifications</div>
                            <div class="variant-specs-wrap">
                                @if($variant->specifications->isNotEmpty())
                                    @foreach($variant->specifications->sortBy('sort_order') as $si => $spec)
                                    <div class="rep-row">
                                        <select class="form-select form-select-sm"
                                            name="variants[{{ $vi }}][specifications][{{ $si }}][group_name]"
                                            style="max-width:140px;flex-shrink:0;">
                                            @foreach([['','Select Group'],['General','General'],['Product Description','Product Description'],['Measurement & Size','Measurement & Size'],['Engine Details','Engine Details'],['Performance','Performance'],['Electrical','Electrical'],['Other','Other']] as $opt)
                                                <option value="{{ $opt[0] }}" {{ $spec->group_name == $opt[0] && $opt[0] ? 'selected' : '' }}>{{ $opt[1] }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" class="form-control form-control-sm"
                                            name="variants[{{ $vi }}][specifications][{{ $si }}][key]"
                                            value="{{ $spec->key_name }}" placeholder="Key / Label">
                                        <input type="text" class="form-control form-control-sm"
                                            name="variants[{{ $vi }}][specifications][{{ $si }}][value]"
                                            value="{{ $spec->value }}" placeholder="Value">
                                        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                                            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="rep-row">
                                        <select class="form-select form-select-sm"
                                            name="variants[{{ $vi }}][specifications][0][group_name]"
                                            style="max-width:140px;flex-shrink:0;">
                                            <option value="">Select Group</option>
                                            <option value="General">General</option>
                                            <option value="Product Description">Product Description</option>
                                            <option value="Measurement & Size">Measurement & Size</option>
                                            <option value="Engine Details">Engine Details</option>
                                            <option value="Performance">Performance</option>
                                            <option value="Electrical">Electrical</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        <input type="text" class="form-control form-control-sm"
                                            name="variants[{{ $vi }}][specifications][0][key]" placeholder="Key / Label">
                                        <input type="text" class="form-control form-control-sm"
                                            name="variants[{{ $vi }}][specifications][0][value]" placeholder="Value">
                                        <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                                            style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" class="btn-add-row mt-2 js-add-vspec">
                                <i class="bx bx-plus"></i> Add Spec Row
                            </button>
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- Default empty variant block for create / empty edit --}}
                    <div class="variant-block" data-vi="0">
                        <div class="var-header js-variant-toggle">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bx bx-git-branch text-primary" style="font-size:.9rem;"></i>
                                <span class="fw-semibold small variant-name-label">Variant 1</span>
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
                                        name="variants[0][name]" placeholder="e.g. 0.5m³ Water Jacket Model">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Price (₹)</label>
                                    <input type="number" class="form-control form-control-sm"
                                        name="variants[0][price]" placeholder="Optional" step="0.01">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Price Note</label>
                                    <input type="text" class="form-control form-control-sm"
                                        name="variants[0][price_note]" placeholder="e.g. Incl. GST">
                                </div>
                            </div>
                            <div class="rep-section-label">Specifications</div>
                            <div class="variant-specs-wrap">
                                <div class="rep-row">
                                    <select class="form-select form-select-sm"
                                        name="variants[0][specifications][0][group_name]"
                                        style="max-width:140px;flex-shrink:0;">
                                        <option value="">Select Group</option>
                                        <option value="General">General</option>
                                        <option value="Product Description">Product Description</option>
                                        <option value="Measurement & Size">Measurement & Size</option>
                                        <option value="Engine Details">Engine Details</option>
                                        <option value="Performance">Performance</option>
                                        <option value="Electrical">Electrical</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <input type="text" class="form-control form-control-sm"
                                        name="variants[0][specifications][0][key]" placeholder="Key / Label">
                                    <input type="text" class="form-control form-control-sm"
                                        name="variants[0][specifications][0][value]" placeholder="Value">
                                    <button type="button" class="btn btn-sm btn-outline-danger js-rep-del flex-shrink-0"
                                        style="padding:.25rem .5rem;"><i class="bx bx-trash"></i></button>
                                </div>
                            </div>
                            <button type="button" class="btn-add-row mt-2 js-add-vspec">
                                <i class="bx bx-plus"></i> Add Spec Row
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <button type="button" class="btn-add-row mt-2 js-add-variant">
                <i class="bx bx-plus"></i> Add Variant / Model
            </button>

        </div>{{-- /variant-mode-wrap --}}
    </div>

    {{-- ── SECTION 5: SEO ──────────────────────────────────── --}}
    <div class="form-section">
        <a class="d-flex align-items-center gap-2 text-decoration-none mb-2"
            data-bs-toggle="collapse"
            href="#{{ $isEdit ? 'edit' : 'create' }}SeoCollapse"
            role="button" style="color:#374151;">
            <i class="bx bx-search-alt" style="color:#6366f1;font-size:1rem;"></i>
            <span class="fw-semibold" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.05em;">SEO / Meta</span>
            <i class="bx bx-chevron-down ms-auto text-muted"></i>
        </a>

        <div class="collapse" id="{{ $isEdit ? 'edit' : 'create' }}SeoCollapse">
            <div class="row g-3 pt-1">

                {{-- ── Basic Meta ── --}}
                <div class="col-12">
                    <div class="rep-section-label">Basic Meta</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Meta Title</label>
                    <input type="text" class="form-control form-control-sm" name="meta_title"
                        value="{{ $isEdit ? $product->meta_title : '' }}"
                        maxlength="255"
                        placeholder="SEO page title (defaults to product name)">
                    <div class="form-text" style="font-size:.7rem;">Recommended: 50–60 characters.</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Meta Keywords</label>
                    <input type="text" class="form-control form-control-sm" name="meta_keywords"
                        value="{{ $isEdit ? $product->meta_keywords : '' }}"
                        maxlength="255"
                        placeholder="e.g. biogas plant, Kerala, renewable energy">
                    <div class="form-text" style="font-size:.7rem;">Comma-separated keywords.</div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Meta Description</label>
                    <textarea class="form-control form-control-sm" name="meta_description"
                        rows="2" maxlength="500"
                        placeholder="SEO description shown in search results (max 160 chars recommended)">{{ $isEdit ? $product->meta_description : '' }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Meta Robots</label>
                    <select class="form-select form-select-sm" name="meta_robots">
                        @foreach(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $opt)
                            <option value="{{ $opt }}"
                                {{ ($isEdit ? ($product->meta_robots ?? 'index, follow') : 'index, follow') === $opt ? 'selected' : '' }}>
                                {{ $opt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Canonical URL</label>
                    <input type="text" class="form-control form-control-sm" name="canonical"
                        value="{{ $isEdit ? $product->canonical : '' }}"
                        placeholder="e.g. /products/floating-biogas-plant">
                    <div class="form-text" style="font-size:.7rem;">Leave blank to auto-generate from slug.</div>
                </div>

                {{-- ── Open Graph ── --}}
                <div class="col-12 mt-2">
                    <div class="rep-section-label">Open Graph (Social Sharing)</div>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">OG Type</label>
                    <select class="form-select form-select-sm" name="og_type">
                        @foreach(['website', 'article', 'product'] as $opt)
                            <option value="{{ $opt }}"
                                {{ ($isEdit ? ($product->og_type ?? 'website') : 'website') === $opt ? 'selected' : '' }}>
                                {{ $opt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-8">
                    <label class="form-label small fw-semibold">OG Title</label>
                    <input type="text" class="form-control form-control-sm" name="og_title"
                        value="{{ $isEdit ? $product->og_title : '' }}"
                        maxlength="255"
                        placeholder="Defaults to Meta Title if left blank">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">OG Description</label>
                    <textarea class="form-control form-control-sm" name="og_description"
                        rows="2"
                        placeholder="Shown when shared on Facebook, WhatsApp, LinkedIn etc. Defaults to Meta Description.">{{ $isEdit ? $product->og_description : '' }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">OG Image</label>
                    @if($isEdit && $product->og_image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $product->og_image) }}"
                                alt="OG Image"
                                style="height:64px;border-radius:8px;object-fit:cover;border:1px solid #e2e8f0;">
                            <div class="form-text" style="font-size:.72rem;">Upload below to replace.</div>
                        </div>
                    @endif
                    <input type="file" class="form-control form-control-sm" name="og_image" accept="image/*">
                    <div class="form-text" style="font-size:.7rem;">Recommended: 1200×630px. Leave blank to use featured image.</div>
                </div>

            </div>
        </div>
    </div>

</div>{{-- /product-form-wrap --}}