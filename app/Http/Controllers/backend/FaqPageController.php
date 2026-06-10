<?php
// app/Http/Controllers/backend/FaqPageController.php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\FaqPageSection;
use App\Models\FaqItem;
use Illuminate\Http\Request;

class FaqPageController extends Controller
{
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
        $relativePath = 'uploads/faq-page/' . $folder;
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

    public function index()
    {
        $hero      = FaqPageSection::getSection('hero');
        $stats     = FaqPageSection::getSection('stats');
        $cta       = FaqPageSection::getSection('cta');
        $faqItems  = FaqItem::orderBy('order')->get();
        $categories = FaqItem::select('category')->distinct()->orderBy('category')->pluck('category');

        return view('backend.faq.index', compact('hero', 'stats', 'cta', 'faqItems', 'categories'));
    }

    // ── Hero Section ──────────────────────────────────────────────────────────
    public function updateHero(Request $request)
    {
        $request->validate([
            'heading'        => 'required|string|max:255',
            'highlight_text' => 'required|string|max:255',
            'paragraph'      => 'required|string',
            'image'          => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing        = FaqPageSection::getSection('hero');
        $data            = $request->only(['heading', 'highlight_text', 'paragraph']);
        $data['image']   = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) $this->deleteFile($existing['image']);
            $data['image'] = $this->saveFile($request->file('image'), 'hero', 'faq_hero');
        }

        FaqPageSection::setSection('hero', $data);
        return $this->jsonOrRedirect('Hero section updated successfully.');
    }

    // ── Stats Section ─────────────────────────────────────────────────────────
    public function updateStats(Request $request)
    {
        $request->validate([
            'stats'        => 'required|array|size:3',   // frontend always renders exactly 3
            'stats.*.icon' => 'required|string|max:100',
            'stats.*.text' => 'required|string|max:100',
        ]);

        FaqPageSection::setSection('stats', ['stats' => $request->stats]);
        return $this->jsonOrRedirect('Stats updated successfully.');
    }

    // ── FAQ Items ─────────────────────────────────────────────────────────────

    /** GET /admin/faq-page/items/{id}  — used by JS editFaqItem() */
    public function getFaqItem($id)
    {
        $faqItem = FaqItem::findOrFail($id);
        return response()->json($faqItem);
    }

    public function createFaqItem(Request $request)
    {
        $request->validate([
            'category' => 'required|string|in:biogas,boats,solar,frp,general',
            'question' => 'required|string',
            'answer'   => 'required|string',
            'order'    => 'nullable|integer',
            'status'   => 'nullable|boolean',
        ]);

        FaqItem::create([
            'category' => $request->category,
            'question' => $request->question,
            'answer'   => $request->answer,
            'order'    => $request->input('order', 0),
            'status'   => $request->input('status', 1),
        ]);

        return $this->jsonOrRedirect('FAQ item created successfully.');
    }

    public function updateFaqItem(Request $request, $id)
    {
        $faqItem = FaqItem::findOrFail($id);

        $request->validate([
            'category' => 'required|string|in:biogas,boats,solar,frp,general',
            'question' => 'required|string',
            'answer'   => 'required|string',
            'order'    => 'nullable|integer',
            'status'   => 'nullable|boolean',
        ]);

        $faqItem->update([
            'category' => $request->category,
            'question' => $request->question,
            'answer'   => $request->answer,
            'order'    => $request->input('order', 0),
            'status'   => $request->input('status', 1),
        ]);

        return $this->jsonOrRedirect('FAQ item updated successfully.');
    }

    public function deleteFaqItem($id)
    {
        $faqItem = FaqItem::findOrFail($id);
        $faqItem->delete();
        return $this->jsonOrRedirect('FAQ item deleted successfully.');
    }

    // ── CTA Section ───────────────────────────────────────────────────────────
    public function updateCta(Request $request)
    {
        $request->validate([
            'heading'     => 'required|string|max:255',
            'paragraph'   => 'required|string',
            'button_text' => 'required|string|max:100',
            'button_link' => 'required|string|max:255',
            'image'       => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing      = FaqPageSection::getSection('cta');
        $data          = $request->only(['heading', 'paragraph', 'button_text', 'button_link']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) $this->deleteFile($existing['image']);
            $data['image'] = $this->saveFile($request->file('image'), 'cta', 'faq_cta');
        }

        FaqPageSection::setSection('cta', $data);
        return $this->jsonOrRedirect('CTA section updated successfully.');
    }
}