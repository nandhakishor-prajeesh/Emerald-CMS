<?php
// app/Http/Controllers/backend/TermsPageController.php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\TermsPageSection;
use App\Models\TermsItem;
use Illuminate\Http\Request;

class TermsPageController extends Controller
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
        $relativePath = 'uploads/terms-page/' . $folder;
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
        $hero = TermsPageSection::getSection('hero');
        $intro = TermsPageSection::getSection('intro');
        $questionsCard = TermsPageSection::getSection('questions_card');
        $commitmentCard = TermsPageSection::getSection('commitment_card');
        $termsItems = TermsItem::orderBy('order')->get();

        return view('backend.terms.index', compact('hero', 'intro', 'questionsCard', 'commitmentCard', 'termsItems'));
    }

    // Hero Section
    public function updateHero(Request $request)
    {
        $request->validate([
            'heading'        => 'required|string|max:255',
            'highlight_text' => 'required|string|max:255',
            'paragraph'      => 'required|string',
            'image'          => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = TermsPageSection::getSection('hero');
        $data = $request->only(['heading', 'highlight_text', 'paragraph']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) $this->deleteFile($existing['image']);
            $data['image'] = $this->saveFile($request->file('image'), 'hero', 'terms_hero');
        }

        TermsPageSection::setSection('hero', $data);
        return $this->jsonOrRedirect('Hero section updated successfully.');
    }

    // Intro Section
    public function updateIntro(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        TermsPageSection::setSection('intro', ['content' => $request->content]);
        return $this->jsonOrRedirect('Intro section updated successfully.');
    }

    // Questions Card Section
    public function updateQuestionsCard(Request $request)
    {
        $request->validate([
            'heading'       => 'required|string|max:255',
            'paragraph'     => 'required|string',
            'email'         => 'required|email',
            'phone'         => 'required|string|max:50',
            'address'       => 'required|string',
            'button_text'   => 'required|string|max:100',
            'button_link'   => 'required|string|max:255',
            'image'         => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = TermsPageSection::getSection('questions_card');
        $data = $request->only(['heading', 'paragraph', 'email', 'phone', 'address', 'button_text', 'button_link']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) $this->deleteFile($existing['image']);
            $data['image'] = $this->saveFile($request->file('image'), 'questions-card', 'questions_card');
        }

        TermsPageSection::setSection('questions_card', $data);
        return $this->jsonOrRedirect('Questions card updated successfully.');
    }

    // Commitment Card Section
    public function updateCommitmentCard(Request $request)
    {
        $request->validate([
            'icon'          => 'required|string|max:100',
            'heading'       => 'required|string|max:255',
            'paragraph'     => 'required|string',
            'badges'        => 'required|array|min:1',
            'badges.*'      => 'required|string|max:100',
        ]);

        TermsPageSection::setSection('commitment_card', [
            'icon'    => $request->icon,
            'heading' => $request->heading,
            'paragraph' => $request->paragraph,
            'badges'  => $request->badges,
        ]);

        return $this->jsonOrRedirect('Commitment card updated successfully.');
    }

    // Terms Items CRUD
    public function getTermsItem($id)
    {
        $termsItem = TermsItem::findOrFail($id);
        return response()->json($termsItem);
    }

    public function createTermsItem(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'order'   => 'integer',
            'status'  => 'boolean',
        ]);

        TermsItem::create([
            'title'   => $request->title,
            'content' => $request->content,
            'order'   => $request->input('order', 0),
            'status'  => $request->input('status', 1),
        ]);

        return $this->jsonOrRedirect('Terms item created successfully.');
    }

    public function updateTermsItem(Request $request, $id)
    {
        $termsItem = TermsItem::findOrFail($id);
        
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'order'   => 'integer',
            'status'  => 'boolean',
        ]);

        $termsItem->update([
            'title'   => $request->title,
            'content' => $request->content,
            'order'   => $request->input('order', 0),
            'status'  => $request->input('status', 1),
        ]);

        return $this->jsonOrRedirect('Terms item updated successfully.');
    }

    public function deleteTermsItem($id)
    {
        $termsItem = TermsItem::findOrFail($id);
        $termsItem->delete();
        return $this->jsonOrRedirect('Terms item deleted successfully.');
    }
}