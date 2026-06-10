<?php

// app/Http/Controllers/backend/SeoSettingController.php
namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SeoSettingController extends Controller
{
    public function index()
    {
        $seoSettings = SeoSetting::all();
        return view('backend.seo.index', compact('seoSettings'));
    }

    public function edit($id)
    {
        $seo = SeoSetting::findOrFail($id);

        // If AJAX request, return the partial view as HTML
        if (request()->ajax()) {
            return response()->json([
                'html' => view('backend.seo.partials.edit-form', compact('seo'))->render(),
                'seo'  => $seo,
            ]);
        }

        // Fallback: redirect to index (no standalone edit page needed)
        return redirect()->route('admin.seo.index');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'            => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords'    => 'nullable|string|max:500',
            'meta_robots'      => 'nullable|string|max:100',
            'og_type'          => 'nullable|string|max:50',
            'og_title'         => 'nullable|string|max:255',
            'og_description'   => 'nullable|string|max:500',
            'og_image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'canonical'        => 'nullable|url|max:500',
        ]);

        $seo  = SeoSetting::findOrFail($id);
        $data = $request->except(['_token', '_method', 'og_image']);

        if ($request->hasFile('og_image')) {
            $path          = $request->file('og_image')->store('seo', 'public');
            $data['og_image'] = $path;
        }

        $seo->update($data);

        // Clear the frontend cache so new values reflect immediately
        Cache::forget("seo_{$seo->page_key}");

        // Always return JSON (called via AJAX from modal)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'SEO settings updated for ' . $seo->page_name,
                'seo'     => $seo->fresh(),
            ]);
        }

        return redirect()->route('admin.seo.index')
                         ->with('success', 'SEO settings updated for ' . $seo->page_name);
    }
}