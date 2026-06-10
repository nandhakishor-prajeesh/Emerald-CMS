{{--
    edit-modal.blade.php
    Loaded via AJAX into #editModalContainer
    Variable: $product (Product with relations eager-loaded)
--}}
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header px-4 py-3" style="background:#6366f1;">
                <h5 class="modal-title fw-semibold text-white mb-0" id="editProductModalLabel">
                    <i class="bx bx-edit me-2"></i>Edit — {{ $product->name }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="editProductForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body p-0">
                    @include('backend.admin.products.partials._product_form', [
                        'mode'       => 'edit',
                        'product'    => $product,
                        'categories' => \App\Models\Category::whereNull('deleted_at')
                                            ->where('status', 1)
                                            ->orderBy('name')
                                            ->get(),
                    ])
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3">
                    <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">
                        <i class="bx bx-x me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">
                        <i class="bx bx-save me-1"></i>Update Product
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>