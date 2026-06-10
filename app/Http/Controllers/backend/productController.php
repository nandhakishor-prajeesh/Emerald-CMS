<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductHighlight;
use App\Models\ProductSpecification;
use App\Models\ProductVariant;

class ProductController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $categories = Category::whereNull('deleted_at')
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        return view('backend.admin.products.index', compact('categories'));
    }

    // =========================
    // TABLE (AJAX PARTIAL)
    // =========================
    public function table()
    {
        $products = Product::with([
            'category',
            'images' => fn($q) => $q->where('is_primary', 1)->limit(1),
            'variants',
        ])
        ->whereNull('deleted_at')
        ->latest()
        ->get();

        return view('backend.admin.products.partials.table', compact('products'));
    }

    // =========================
    // EDIT MODAL (AJAX PARTIAL)
    // =========================
    public function editModal($id)
    {
        $product = Product::with([
            'images'         => fn($q) => $q->orderBy('sort_order'),
            'highlights'     => fn($q) => $q->whereNull('deleted_at')->orderBy('sort_order'),
            'specifications' => fn($q) => $q->whereNull('variant_id')->whereNull('deleted_at')->orderBy('sort_order'),
            'variants'       => fn($q) => $q->whereNull('deleted_at')->orderBy('id'),
            'variants.specifications' => fn($q) => $q->whereNull('deleted_at')->orderBy('sort_order'),
        ])
        ->whereNull('deleted_at')
        ->findOrFail($id);

        return view('backend.admin.products.partials.edit-modal', compact('product'));
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'category_id'       => 'required|integer|exists:categories,id',
            'name'              => 'required|string|max:255',
            'short_description' => 'nullable|string|max:1000',
            'description'       => 'nullable|string',
        
            // Basic meta
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string|max:500',
            'meta_keywords'     => 'nullable|string|max:255',
            'meta_robots'       => 'nullable|string|max:255',
        
            // Open Graph
            'og_type'           => 'nullable|string|max:255',
            'og_title'          => 'nullable|string|max:255',
            'og_description'    => 'nullable|string',
            'og_image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        
            // Canonical
            'canonical'         => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::create([
                'category_id'       => $request->category_id,
                'name'              => $request->name,
                'slug'              => $this->generateSlug($request->name),
                'short_description' => $request->short_description,
                'description'       => $request->description,
                'meta_title'        => $request->meta_title,
                'meta_description'  => $request->meta_description,
                'meta_keywords'     => $request->meta_keywords,
                'meta_robots'       => $request->meta_robots ?? 'index, follow',
                'og_type'           => $request->og_type ?? 'website',
                'og_title'          => $request->og_title,
                'og_description'    => $request->og_description,
                'canonical'         => $request->canonical,
                'status'            => 1,
            ]);

            $this->saveProductData($product, $request);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Product "' . $product->name . '" created successfully.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id'       => 'required|integer|exists:categories,id',
            'name'              => 'required|string|max:255',
            'short_description' => 'nullable|string|max:1000',
            'description'       => 'nullable|string',
        
            // Basic meta
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string|max:500',
            'meta_keywords'     => 'nullable|string|max:255',
            'meta_robots'       => 'nullable|string|max:255',
        
            // Open Graph
            'og_type'           => 'nullable|string|max:255',
            'og_title'          => 'nullable|string|max:255',
            'og_description'    => 'nullable|string',
            'og_image'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        
            // Canonical
            'canonical'         => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::whereNull('deleted_at')->findOrFail($id);

            $product->update([
                'category_id'       => $request->category_id,
                'name'              => $request->name,
                'slug'              => $this->generateSlug($request->name, $id),
                'short_description' => $request->short_description,
                'description'       => $request->description,
                'meta_title'        => $request->meta_title,
                'meta_description'  => $request->meta_description,
                'meta_keywords'     => $request->meta_keywords,
                'meta_robots'       => $request->meta_robots ?? 'index, follow',
                'og_type'           => $request->og_type ?? 'website',
                'og_title'          => $request->og_title,
                'og_description'    => $request->og_description,
                'canonical'         => $request->canonical,
            ]);

            // ✅ Keep highlights logic SAME
            ProductHighlight::where('product_id', $id)->update(['deleted_at' => Carbon::now()]);

            // ❌ REMOVE OLD VARIANT DELETE BLOCK
            // (DO NOT delete variants here anymore)

            // ✅ Keep simple specs cleanup SAME
            ProductSpecification::where('product_id', $id)
                ->whereNull('variant_id')
                ->delete();

            // Images (unchanged)
            if ($request->hasFile('images')) {
                $this->deleteProductImages($id);
            }

            // 🔥 Important: pass $isUpdate = true
            $this->saveProductData($product, $request, true);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Product "' . $product->name . '" updated successfully.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // =========================
    // DESTROY (SOFT DELETE)
    // =========================
    public function destroy($id)
    {
        $product = Product::whereNull('deleted_at')->findOrFail($id);

        $product->deleted_at = Carbon::now();
        $product->save();

        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully.'
        ]);
    }

    // =========================
    // STATUS TOGGLE
    // =========================
    public function updateStatus($id)
    {
        $product = Product::whereNull('deleted_at')->findOrFail($id);

        $newStatus = $product->status ? 0 : 1;

        $product->update(['status' => $newStatus]);

        return response()->json([
            'status'     => true,
            'new_status' => $newStatus,
            'message'    => 'Status updated to ' . ($newStatus ? 'Active' : 'Inactive') . '.',
        ]);
    }

    // =========================
    // DELETE SINGLE IMAGE (AJAX)
    // =========================
    public function deleteImage($imageId)
    {
        $image = ProductImage::findOrFail($imageId);

        $this->removeFile($image->image_path);
        $image->delete();

        return response()->json(['status' => true, 'message' => 'Image deleted.']);
    }

    // =========================================================
    // PRIVATE HELPERS
    // =========================================================

    private function generateSlug(string $name, ?int $existingId = null): string
    {
        $base = Str::slug($name);
        $slug = $base . '-' . ($existingId ?? time());

        return $slug;
    }

    private function saveProductData(Product $product, Request $request, bool $isUpdate = false): void
    {
        // ── FEATURED IMAGE (unchanged) ────────────────
        if ($request->hasFile('featured_image')) {
            $path = $this->saveProductImage($request->file('featured_image'), $product->id);
            if ($path) {
                $product->update(['featured_image' => $path]);
            }
        }

        if ($request->hasFile('og_image')) {
            // Delete old og_image if exists
            if ($product->og_image) {
                $oldPath = base_path(env('UPLOAD_PATH', 'public')) . '/' . $product->og_image;
                if (file_exists($oldPath)) unlink($oldPath);
            }
        
            $ogPath = $this->saveProductImage($request->file('og_image'), $product->id);
            if ($ogPath) {
                $product->update(['og_image' => $ogPath]);
            }
        }

        // ── GALLERY IMAGES (unchanged) ────────────────
        if ($request->hasFile('images')) {
            $offset = ProductImage::where('product_id', $product->id)->max('sort_order') ?? -1;

            foreach ($request->file('images') as $i => $file) {
                $path = $this->saveProductImage($file, $product->id);
                if (!$path) continue;

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => ($offset === -1 && $i === 0) ? 1 : 0,
                    'sort_order' => $offset + 1 + $i,
                ]);
            }
        }

        // ── HIGHLIGHTS (unchanged logic) ────────────────
        foreach ($request->highlights ?? [] as $i => $h) {
            if (empty(trim($h['label'] ?? ''))) continue;

            ProductHighlight::create([
                'product_id' => $product->id,
                'label'      => $h['label'],
                'icon'       => $h['icon'] ?? null,
                'sort_order' => $i,
            ]);
        }

        $hasVariants = !empty($request->variants) &&
            collect($request->variants)->contains(fn($v) => !empty(trim($v['name'] ?? '')));

        if ($hasVariants) {

            // 🔥 UPSERT LOGIC START

            $existingVariantIds = $isUpdate
                ? ProductVariant::where('product_id', $product->id)->pluck('id')->toArray()
                : [];

            $incomingVariantIds = [];

            foreach ($request->variants as $vi => $variantData) {

                if (empty(trim($variantData['name'] ?? ''))) continue;

                // ✅ UPDATE EXISTING
                if ($isUpdate && !empty($variantData['id'])) {

                    $variant = ProductVariant::find($variantData['id']);
                    if (!$variant) continue;

                    $variant->update([
                        'name'  => $variantData['name'],
                        'price' => $variantData['price'] ?? null,
                    ]);

                    if (!empty($variantData['price_note'])) {
                        $variant->price_note = $variantData['price_note'];
                        $variant->save();
                    }

                    $incomingVariantIds[] = $variant->id;

                    // remove old specs
                    ProductSpecification::where('variant_id', $variant->id)->delete();

                } else {
                    // ➕ CREATE NEW
                    $variant = ProductVariant::create([
                        'product_id' => $product->id,
                        'name'       => $variantData['name'],
                        'sku'        => $variantData['sku'] ?? null,
                        'price'      => (isset($variantData['price']) && $variantData['price'] !== '')
                                            ? $variantData['price']
                                            : null,
                    ]);

                    if (!empty($variantData['price_note'])) {
                        $variant->price_note = $variantData['price_note'];
                        $variant->save();
                    }

                    $incomingVariantIds[] = $variant->id;
                }

                // specs
                foreach ($variantData['specifications'] ?? [] as $j => $spec) {
                    if (empty(trim($spec['key'] ?? ''))) continue;

                    ProductSpecification::create([
                        'product_id' => $product->id,
                        'variant_id' => $variant->id,
                        'group_name' => $spec['group_name'] ?? null,
                        'key_name'   => $spec['key'],
                        'value'      => $spec['value'] ?? '',
                        'sort_order' => $j,
                    ]);
                }
            }

            // 🗑 DELETE REMOVED VARIANTS
            if ($isUpdate) {
                $toDelete = array_diff($existingVariantIds, $incomingVariantIds);

                if (!empty($toDelete)) {
                    ProductVariant::whereIn('id', $toDelete)->delete();
                    ProductSpecification::whereIn('variant_id', $toDelete)->delete();
                }
            }

        } else {

            // ── SIMPLE PRODUCT (UNCHANGED) ────────────────
            foreach ($request->specifications ?? [] as $i => $spec) {
                if (empty(trim($spec['key'] ?? ''))) continue;

                ProductSpecification::create([
                    'product_id' => $product->id,
                    'variant_id' => null,
                    'group_name' => $spec['group_name'] ?? null,
                    'key_name'   => $spec['key'],
                    'value'      => $spec['value'] ?? '',
                    'sort_order' => $i,
                ]);
            }

            foreach ($request->pricing_tiers ?? [] as $ti => $tier) {
                if (empty(trim($tier['name'] ?? ''))) continue;

                $variant = ProductVariant::create([
                    'product_id' => $product->id,
                    'name'       => $tier['name'],
                    'sku'        => null,
                    'price'      => (isset($tier['price']) && $tier['price'] !== '')
                                        ? $tier['price']
                                        : null,
                ]);

                if (!empty($tier['price_note'])) {
                    $variant->price_note = $tier['price_note'];
                    $variant->save();
                }
            }
        }
    }

    private function saveProductImage($file, int $productId): ?string
    {
        if (!$file || !$file->isValid()) return null;

        $basePath     = base_path(env('UPLOAD_PATH', 'public'));
        $relativePath = 'uploads/products/images';
        $directory    = $basePath . '/' . $relativePath;

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $fileName = 'product_' . $productId . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return $relativePath . '/' . $fileName;
    }

    private function deleteProductImages(int $productId): void
    {
        $images = ProductImage::where('product_id', $productId)->get();
        foreach ($images as $image) {
            $this->removeFile($image->image_path);
        }
        ProductImage::where('product_id', $productId)->delete();
    }

    private function removeFile(?string $relativePath): void
    {
        if (!$relativePath) return;
        $fullPath = base_path(env('UPLOAD_PATH', 'public')) . '/' . $relativePath;
        if (file_exists($fullPath)) unlink($fullPath);
    }
}