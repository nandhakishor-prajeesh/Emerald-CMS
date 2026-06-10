{{--
    AJAX-loaded into #productsTableContainer
    data-* attributes drive client-side filtering + stats
--}}
@if($products->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="bx bx-package" style="font-size:2.5rem;display:block;margin-bottom:.5rem;opacity:.3;"></i>
        No products found. Click <strong>Add New Product</strong> to create one.
    </div>
@else
<div class="table-responsive">
    <table class="table table-hover align-middle" id="productsTable">
        <thead class="bg-light">
            <tr>
                <th width="50">#</th>
                <th>Product</th>
                <th>Category</th>
                <th>Type</th>
                <th>Status</th>
                <th width="130">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            @php
                $primaryImage = $product->images->first();
                // Check if product has variant-based specifications
                $hasVariantSpecs = $product->variants->contains(function($v) {
                    return $v->specifications->isNotEmpty();
                });
                $variantCount = $product->variants->count();
            @endphp
            <tr
                data-status="{{ $product->status }}"
                data-category-id="{{ $product->category_id }}"
                data-type="{{ $hasVariantSpecs ? 'variant' : 'simple' }}"
            >
                <td class="text-center text-muted small">{{ $loop->iteration }}</td>

                <td>
                    <div class="d-flex align-items-center gap-2">
                        @if($primaryImage)
                            <img src="{{ asset($primaryImage->image_path) }}"
                                alt="{{ $product->name }}"
                                class="product-thumb"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="product-thumb-placeholder" style="display:none;">
                                <i class="bx bx-image"></i>
                            </div>
                        @elseif($product->featured_image)
                            <img src="{{ asset($product->featured_image) }}"
                                alt="{{ $product->name }}"
                                class="product-thumb"
                                onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="product-thumb-placeholder" style="display:none;">
                                <i class="bx bx-image"></i>
                            </div>
                        @else
                            <div class="product-thumb-placeholder">
                                <i class="bx bx-image"></i>
                            </div>
                        @endif
                        <div>
                            <div class="fw-semibold" style="color:#0f172a;">{{ $product->name }}</div>
                            @if($product->short_description)
                                <div class="text-muted" style="font-size:.75rem;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $product->short_description }}
                                </div>
                            @endif
                        </div>
                    </div>
                </td>

                <td>
                    @if($product->category)
                        <span class="badge badge-cat rounded-pill">{{ $product->category->name }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>

                <td>
                    @if($hasVariantSpecs)
                        <span class="badge badge-variant rounded-pill">
                            <i class="bx bx-git-branch me-1"></i>Variant ({{ $variantCount }})
                        </span>
                    @elseif($variantCount > 0)
                        <span class="badge badge-simple rounded-pill">
                            <i class="bx bx-box me-1"></i>Simple + Pricing
                        </span>
                    @else
                        <span class="badge badge-simple rounded-pill">
                            <i class="bx bx-box me-1"></i>Simple
                        </span>
                    @endif
                </td>

                <td>
                    @if($product->status)
                        <span class="badge badge-active rounded-pill">
                            <i class="bx bx-circle me-1" style="font-size:.55rem;"></i>Active
                        </span>
                    @else
                        <span class="badge badge-inactive rounded-pill">
                            <i class="bx bx-circle me-1" style="font-size:.55rem;"></i>Inactive
                        </span>
                    @endif
                </td>

                <td>
                    <div class="d-flex gap-1 justify-content-center">
                        <button type="button"
                            class="btn btn-wave btn-primary edit-product-btn"
                            data-id="{{ $product->id }}"
                            data-bs-toggle="tooltip" title="Edit Product">
                            <i class="bx bx-edit-alt"></i>
                        </button>

                        <button type="button"
                            class="btn btn-wave btn-secondary toggle-status-btn"
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                            data-status="{{ $product->status }}"
                            data-bs-toggle="tooltip" title="{{ $product->status ? 'Deactivate' : 'Activate' }}">
                            <i class="bx {{ $product->status ? 'bx-toggle-right' : 'bx-toggle-left' }}"></i>
                        </button>

                        <button type="button"
                            class="btn btn-wave btn-danger delete-product-btn"
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                            data-bs-toggle="tooltip" title="Delete Product">
                            <i class="bx bx-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif