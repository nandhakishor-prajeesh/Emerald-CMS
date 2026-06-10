<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductsPageSection;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products with category filtering
     */
    public function index(Request $request)
    {
        $categorySlug = $request->get('cat');
        
        // Get categories
        $categories = Category::whereNull('deleted_at')
            ->where('status', 1)
            ->orderBy('name')
            ->get();
        
        // Get products with relationships
        $products = Product::with(['category', 'images' => function($q) {
            $q->where('is_primary', 1)->limit(1);
        }, 'highlights'])
        ->whereNull('deleted_at')
        ->where('status', 1)
        ->orderBy('created_at', 'desc')
        ->get();  // remove the ->when($categorySlug) entirely
        
        // Group products by category for display
        $productsByCategory = [];
        foreach ($products as $product) {
            $catSlug = $product->category->slug;
            if (!isset($productsByCategory[$catSlug])) {
                $productsByCategory[$catSlug] = [
                    'category' => $product->category,
                    'products' => []
                ];
            }
            $productsByCategory[$catSlug]['products'][] = $product;
        }
        
        // Get dynamic page content from database
        $heroContent = ProductsPageSection::getSection('hero');
        $statsContent = ProductsPageSection::getSection('stats');
        $categoriesMeta = ProductsPageSection::getSection('categories_metadata');
        $ctaContent = ProductsPageSection::getSection('cta');
        
        return view('frontend.products.index', compact(
            'productsByCategory', 
            'categories', 
            'categorySlug',
            'heroContent',
            'statsContent',
            'categoriesMeta',
            'ctaContent'
        ));
    }

    /**
     * Display a single product
     */
    public function show($slug)
    {
        $product = Product::with([
            'category',
            'images' => function($q) {
                $q->orderBy('sort_order');
            },
            'highlights' => function($q) {
                $q->orderBy('sort_order');
            },
            'specifications' => function($q) {
                $q->whereNull('variant_id')->orderBy('sort_order');
            },
            'variants' => function($q) {
                $q->whereNull('deleted_at')->orderBy('id');
            },
            'variants.specifications' => function($q) {
                $q->orderBy('sort_order');
            }
        ])
        ->whereNull('deleted_at')
        ->where('status', 1)
        ->where('slug', $slug)
        ->firstOrFail();

        // Determine product type
        $hasVariants = $product->variants->contains(function($variant) {
            return $variant->specifications->isNotEmpty();
        });

        // Get related products from same category
        $relatedProducts = Product::with(['images' => function($q) {
            $q->where('is_primary', 1)->limit(1);
        }])
        ->whereNull('deleted_at')
        ->where('status', 1)
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->limit(4)
        ->get();

        return view('frontend.products.show', compact('product', 'hasVariants', 'relatedProducts'));
    }

    public function getProductsForEnquiry()
    {
        $products = \App\Models\Product::whereNull('deleted_at')
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'status' => true,
            'data'   => $products
        ]);
    }
}