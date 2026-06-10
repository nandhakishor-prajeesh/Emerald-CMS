<?php

// app/Http/Controllers/backend/ProductPageController.php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\ProductsPageSection;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductsPageController extends Controller
{
    // ─────────────────────────────────────────────
    //  HELPERS
    // ─────────────────────────────────────────────

    private function deleteFile(?string $path): void
    {
        if (!$path) return;
        $fullPath = base_path(env('UPLOAD_PATH', 'public')) . '/' . $path;
        if (file_exists($fullPath)) unlink($fullPath);
    }

    private function saveFile($file, string $folder, string $prefix): ?string
    {
        if (!$file || !$file->isValid()) return null;

        $basePath     = base_path(env('UPLOAD_PATH', 'public'));
        $relativePath = 'uploads/' . $folder;
        $directory    = $basePath . '/' . $relativePath;

        if (!is_dir($directory)) mkdir($directory, 0755, true);

        $fileName = $prefix . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return $relativePath . '/' . $fileName;
    }

    private function jsonOrRedirect(string $message)
    {
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['message' => $message]);
        }
        return back()->with('success', $message);
    }

    // ─────────────────────────────────────────────
    //  INDEX
    // ─────────────────────────────────────────────

    public function index()
    {
        $hero       = ProductsPageSection::getSection('hero');
        $stats      = ProductsPageSection::getSection('stats');
        $categories = ProductsPageSection::getSection('categories_metadata');
        $cta        = ProductsPageSection::getSection('cta');

        // ✅ ADD THIS LINE
        $allCategories = Category::orderBy('name')->get();

        return view('backend.products.index', compact(
            'hero',
            'stats',
            'categories',
            'cta',
            'allCategories' // ✅ VERY IMPORTANT
        ));
    }

    // ─────────────────────────────────────────────
    //  HERO SECTION
    //  DB shape: { heading, highlight_text, paragraph, image }
    // ─────────────────────────────────────────────

    public function updateHero(Request $request)
    {
        $request->validate([
            'heading'        => 'required|string|max:255',
            'highlight_text' => 'required|string|max:255',
            'paragraph'      => 'required|string',
            'image'          => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = ProductsPageSection::getSection('hero');

        $data = $request->only(['heading', 'highlight_text', 'paragraph']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) $this->deleteFile($existing['image']);
            $data['image'] = $this->saveFile($request->file('image'), 'products/hero', 'products_hero');
        }

        ProductsPageSection::setSection('hero', $data);

        return $this->jsonOrRedirect('Hero section updated successfully.');
    }

    // ─────────────────────────────────────────────
    //  STATS BAR
    //  DB shape: { "stats": [ { "number": "10+", "label": "Years Experience" } ] }
    //  The key inside each item is "number", NOT "value".
    // ─────────────────────────────────────────────

    public function updateStats(Request $request)
    {
        $request->validate([
            'stats'          => 'required|array|min:1',
            'stats.*.number' => 'required|string|max:50',
            'stats.*.label'  => 'required|string|max:100',
        ]);

        ProductsPageSection::setSection('stats', [
            'stats' => $request->input('stats', []),
        ]);

        return $this->jsonOrRedirect('Stats bar updated successfully.');
    }

    // ─────────────────────────────────────────────
    //  CATEGORY DESCRIPTIONS
    //  DB section_key: "categories_metadata"
    //  DB shape: { "categories": [ { slug, badge, title, description } ] }
    // ─────────────────────────────────────────────

    public function updateCategories(Request $request)
    {
        $request->validate([
            'categories'               => 'required|array|min:1',
            'categories.*.slug'        => 'required|string|max:100',
            'categories.*.title'       => 'required|string|max:255',
            'categories.*.badge'       => 'required|string|max:255',
            'categories.*.description' => 'required|string',
        ]);

        ProductsPageSection::setSection('categories_metadata', [
            'categories' => $request->input('categories', []),
        ]);

        return $this->jsonOrRedirect('Category descriptions updated successfully.');
    }

    public function addCategoryItem(Request $request)
    {
        $request->validate([
            'slug'        => 'required|string|max:100',
            'title'       => 'required|string|max:255',
            'badge'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $existing   = ProductsPageSection::getSection('categories_metadata');
        $categories = $existing['categories'] ?? [];
        $categories[] = $request->only(['slug', 'title', 'badge', 'description']);

        ProductsPageSection::setSection('categories_metadata', ['categories' => $categories]);

        return $this->jsonOrRedirect('Category description added.');
    }

    public function deleteCategoryItem(Request $request, int $index)
    {
        $existing   = ProductsPageSection::getSection('categories_metadata');
        $categories = $existing['categories'] ?? [];

        if (isset($categories[$index])) {
            array_splice($categories, $index, 1);
        }

        ProductsPageSection::setSection('categories_metadata', ['categories' => $categories]);

        return $this->jsonOrRedirect('Category description deleted.');
    }

    // ─────────────────────────────────────────────
    //  CTA BANNER
    //  DB shape: { heading, paragraph, button_text, button_link, image }
    // ─────────────────────────────────────────────

    public function updateCta(Request $request)
    {
        $request->validate([
            'heading'     => 'required|string|max:255',
            'paragraph'   => 'required|string',
            'button_text' => 'required|string|max:100',
            'button_link' => 'required|string|max:255',
            'image'       => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = ProductsPageSection::getSection('cta');

        $data = $request->only(['heading', 'paragraph', 'button_text', 'button_link']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) $this->deleteFile($existing['image']);
            $data['image'] = $this->saveFile($request->file('image'), 'products/cta', 'products_cta');
        }

        ProductsPageSection::setSection('cta', $data);

        return $this->jsonOrRedirect('CTA banner updated successfully.');
    }

    public function updateCategoriesMetadata(Request $request)
    {
        $request->validate([
            'categories'               => 'required|array',
            'categories.*.slug'        => 'required|string|max:100',
            'categories.*.title'       => 'required|string|max:255',
            'categories.*.badge'       => 'required|string|max:255',
            'categories.*.description' => 'required|string',
        ]);

        ProductsPageSection::setSection('categories_metadata', [
            'categories' => $request->input('categories', []),
        ]);

        return $this->jsonOrRedirect('Category metadata updated successfully.');
    }

    public function addCategoryMetadata(Request $request)
    {
        $request->validate([
            'slug'        => 'required|string|max:100',
            'title'       => 'required|string|max:255',
            'badge'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $existing = ProductsPageSection::getSection('categories_metadata');
        $categories = $existing['categories'] ?? [];

        // Check if category with this slug already exists
        $exists = collect($categories)->firstWhere('slug', $request->slug);
        if ($exists) {
            return response()->json(['message' => 'Category with this slug already exists.'], 422);
        }

        $categories[] = $request->only(['slug', 'title', 'badge', 'description']);

        ProductsPageSection::setSection('categories_metadata', ['categories' => $categories]);

        return $this->jsonOrRedirect('Category metadata added successfully.');
    }

    public function deleteCategoryMetadata(Request $request, int $index)
    {
        $existing = ProductsPageSection::getSection('categories_metadata');
        $categories = $existing['categories'] ?? [];

        if (isset($categories[$index])) {
            array_splice($categories, $index, 1);
        }

        ProductsPageSection::setSection('categories_metadata', ['categories' => $categories]);

        return $this->jsonOrRedirect('Category metadata deleted successfully.');
    }

    public function getCategories()
    {
        $categories = Category::whereNull('deleted_at')
            ->orderBy('name')
            ->get();
        
        return response()->json($categories);
    }

    /**
     * Create a new category
     */
    public function createCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'status' => 'sometimes|boolean',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'status' => $request->status ?? 1,
        ]);

        return $this->jsonOrRedirect('Category created successfully.');
    }

    /**
     * Update an existing category
     */
    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'slug' => 'required|string|max:255|unique:categories,slug,' . $id,
            'status' => 'sometimes|boolean',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'status' => $request->status ?? $category->status,
        ]);

        return $this->jsonOrRedirect('Category updated successfully.');
    }

    /**
     * Delete a category (soft delete)
     */
    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        
        // Only count products that are NOT soft-deleted
        if ($category->products()->whereNull('deleted_at')->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete category with associated products.'
            ], 422);
        }
        
        $category->delete();
        
        return $this->jsonOrRedirect('Category deleted successfully.');
    }

    /**
     * Restore a soft-deleted category
     */
    public function restoreCategory($id)
    {
        $category = Category::withTrashed()->findOrFail($id);
        $category->restore();
        
        return $this->jsonOrRedirect('Category restored successfully.');
    }
}