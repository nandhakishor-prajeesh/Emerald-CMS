<?php
// app/Http/Controllers/backend/ContactPageController.php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\ContactPageSection;
use Illuminate\Http\Request;

class ContactPageController extends Controller
{
    private function uploadImage($file, $folder, $existingPath = null): ?string
    {
        if (!$file || !$file->isValid()) return $existingPath;
        
        // Delete existing if provided
        if ($existingPath) {
            $this->deleteFile($existingPath);
        }
        
        $path = $file->store("uploads/contact/{$folder}", 'public');
        return $path;
    }
    
    private function deleteFile($path)
    {
        if (!$path) return;
        
        // Remove asset() or URL wrapper if present
        $path = str_replace(asset(''), '', $path);
        $path = ltrim($path, '/');
        
        $fullPath = storage_path('app/public/' . $path);
        
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    public function index()
    {
        $hero = ContactPageSection::getSection('hero');
        $info = ContactPageSection::getSection('info');
        $form = ContactPageSection::getSection('form');
        $map = ContactPageSection::getSection('map');

        return view('backend.contact.index', compact('hero', 'info', 'form', 'map'));
    }

    // ─────────────────────────────────────────────
    //  HERO SECTION
    // ─────────────────────────────────────────────
    public function updateHero(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'highlight_text' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = ContactPageSection::getSection('hero');
        
        $data = [
            'heading' => $request->heading,
            'highlight_text' => $request->highlight_text,
            'description' => $request->description,
            'image' => $existing['image'] ?? null,
        ];
        
        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'hero', $data['image']);
        }
        
        ContactPageSection::setSection('hero', $data);
        
        return response()->json(['message' => 'Hero section updated successfully.']);
    }

    // ─────────────────────────────────────────────
    //  INFO CARDS SECTION
    // ─────────────────────────────────────────────
    public function updateInfo(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cards' => 'required|array|min:1',
            'cards.*.icon' => 'required|string|max:50',
            'cards.*.label' => 'required|string|max:255',
            'cards.*.value' => 'required|string|max:500',
            'cards.*.link' => 'nullable|string|max:500',
        ]);

        ContactPageSection::setSection('info', [
            'heading' => $request->heading,
            'description' => $request->description,
            'cards' => $request->cards,
        ]);
        
        return response()->json(['message' => 'Contact info cards updated successfully.']);
    }

    public function addInfoCard(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:50',
            'label' => 'required|string|max:255',
            'value' => 'required|string|max:500',
            'link' => 'nullable|string|max:500',
        ]);

        $existing = ContactPageSection::getSection('info');
        $cards = $existing['cards'] ?? [];
        
        $cards[] = [
            'icon' => $request->icon,
            'label' => $request->label,
            'value' => $request->value,
            'link' => $request->link,
        ];
        
        ContactPageSection::setSection('info', [
            'heading' => $existing['heading'] ?? 'Contact Information',
            'description' => $existing['description'] ?? '',
            'cards' => $cards,
        ]);
        
        return response()->json(['message' => 'Info card added successfully.']);
    }

    public function deleteInfoCard(Request $request, int $index)
    {
        $existing = ContactPageSection::getSection('info');
        $cards = $existing['cards'] ?? [];
        
        if (isset($cards[$index])) {
            array_splice($cards, $index, 1);
        }
        
        ContactPageSection::setSection('info', [
            'heading' => $existing['heading'] ?? 'Contact Information',
            'description' => $existing['description'] ?? '',
            'cards' => $cards,
        ]);
        
        return response()->json(['message' => 'Info card deleted successfully.']);
    }

    // ─────────────────────────────────────────────
    //  FORM SECTION
    // ─────────────────────────────────────────────
    public function updateForm(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'success_message' => 'required|string|max:500',
            'button_text' => 'nullable|string|max:50',
        ]);

        ContactPageSection::setSection('form', [
            'heading' => $request->heading,
            'description' => $request->description,
            'success_message' => $request->success_message,
            'button_text' => $request->button_text ?? 'Send Message',
        ]);
        
        return response()->json(['message' => 'Form section updated successfully.']);
    }

    // ─────────────────────────────────────────────
    //  MAP SECTION
    // ─────────────────────────────────────────────
    public function updateMap(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'embed_code' => 'required|string',
        ]);

        ContactPageSection::setSection('map', [
            'heading' => $request->heading,
            'description' => $request->description,
            'embed_code' => $request->embed_code,
        ]);
        
        return response()->json(['message' => 'Map section updated successfully.']);
    }

}