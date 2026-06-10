<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\AboutPageSection;
use Illuminate\Http\Request;

class AboutPageController extends Controller
{
    // ─────────────────────────────────────────────
    //  HELPERS
    // ─────────────────────────────────────────────

    private function deleteFile(?string $path): void
    {
        if (!$path) return;

        $fullPath = base_path(env('UPLOAD_PATH', 'public')) . '/' . $path;

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    private function saveFile($file, string $folder, string $prefix): ?string
    {
        if (!$file || !$file->isValid()) return null;

        $basePath     = base_path(env('UPLOAD_PATH', 'public'));
        $relativePath = 'uploads/' . $folder;
        $directory    = $basePath . '/' . $relativePath;

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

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
        $hero        = AboutPageSection::getSection('hero');
        $about       = AboutPageSection::getSection('about');
        $coreValues  = AboutPageSection::getSection('core_values');
        $mission     = AboutPageSection::getSection('mission');
        $expertise   = AboutPageSection::getSection('expertise');

        return view('backend.about.index', compact(
            'hero', 'about', 'coreValues', 'mission', 'expertise'
        ));
    }

    // ─────────────────────────────────────────────
    //  HERO SECTION
    // ─────────────────────────────────────────────

    public function updateHero(Request $request)
    {
        $request->validate([
            'heading'          => 'required|string|max:255',
            'highlight_text'   => 'required|string|max:255',
            'paragraph'        => 'required|string',
            'image'            => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = AboutPageSection::getSection('hero');

        $data = $request->only(['heading', 'highlight_text', 'paragraph']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) {
                $this->deleteFile($existing['image']);
            }
            $data['image'] = $this->saveFile($request->file('image'), 'about/hero', 'about_hero');
        }

        AboutPageSection::setSection('hero', $data);

        return $this->jsonOrRedirect('About page hero section updated successfully.');
    }

    // ─────────────────────────────────────────────
    //  ABOUT SECTION
    // ─────────────────────────────────────────────

    public function updateAbout(Request $request)
    {
        $request->validate([
            'heading'     => 'required|string|max:255',
            'paragraph_1' => 'required|string',
            'paragraph_2' => 'required|string',
            'image'       => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = AboutPageSection::getSection('about');

        $data = $request->only(['heading', 'paragraph_1', 'paragraph_2']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) {
                $this->deleteFile($existing['image']);
            }
            $data['image'] = $this->saveFile($request->file('image'), 'about/about', 'about_img');
        }

        AboutPageSection::setSection('about', $data);

        return $this->jsonOrRedirect('About section updated successfully.');
    }

    // ─────────────────────────────────────────────
    //  CORE VALUES SECTION
    // ─────────────────────────────────────────────

    public function updateCoreValues(Request $request)
    {
        $request->validate([
            'section_heading'    => 'required|string|max:255',
            'cards'              => 'required|array|min:1',
            'cards.*.title'      => 'required|string|max:255',
            'cards.*.icon'       => 'nullable|image|mimes:webp,jpg,jpeg,png|max:2048',
        ]);

        $existing      = AboutPageSection::getSection('core_values');
        $existingCards = $existing['cards'] ?? [];

        $cards = $request->input('cards', []);

        foreach ($cards as $i => &$card) {
            $card['icon'] = $existingCards[$i]['icon'] ?? '';

            if ($request->hasFile("cards.$i.icon")) {
                if (!empty($existingCards[$i]['icon'])) {
                    $this->deleteFile($existingCards[$i]['icon']);
                }
                $card['icon'] = $this->saveFile(
                    $request->file("cards.$i.icon"),
                    'about/core-values',
                    'cv_' . $i
                );
            }
        }
        unset($card);

        AboutPageSection::setSection('core_values', [
            'section_heading' => $request->section_heading,
            'cards'           => $cards,
        ]);

        return $this->jsonOrRedirect('Core Values section updated successfully.');
    }

    public function addCoreValueCard(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'icon'  => 'nullable|image|mimes:webp,jpg,jpeg,png|max:2048',
        ]);

        $existing = AboutPageSection::getSection('core_values');
        $cards    = $existing['cards'] ?? [];

        $newCard = ['title' => $request->title, 'icon' => ''];

        if ($request->hasFile('icon')) {
            $newCard['icon'] = $this->saveFile(
                $request->file('icon'),
                'about/core-values',
                'cv_' . count($cards)
            );
        }

        $cards[] = $newCard;
        $existing['cards'] = $cards;
        AboutPageSection::setSection('core_values', $existing);

        return $this->jsonOrRedirect('Core value card added.');
    }

    public function deleteCoreValueCard(Request $request, int $index)
    {
        $existing = AboutPageSection::getSection('core_values');
        $cards    = $existing['cards'] ?? [];

        if (isset($cards[$index])) {
            if (!empty($cards[$index]['icon'])) {
                $this->deleteFile($cards[$index]['icon']);
            }
            array_splice($cards, $index, 1);
        }

        $existing['cards'] = $cards;
        AboutPageSection::setSection('core_values', $existing);

        return $this->jsonOrRedirect('Core value card deleted.');
    }

    // ─────────────────────────────────────────────
    //  MISSION SECTION
    // ─────────────────────────────────────────────

    public function updateMission(Request $request)
    {
        $request->validate([
            'heading'   => 'required|string|max:255',
            'paragraph' => 'required|string',
            'image'     => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = AboutPageSection::getSection('mission');

        $data = $request->only(['heading', 'paragraph']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) {
                $this->deleteFile($existing['image']);
            }
            $data['image'] = $this->saveFile($request->file('image'), 'about/mission', 'mission_img');
        }

        AboutPageSection::setSection('mission', $data);

        return $this->jsonOrRedirect('Mission section updated successfully.');
    }

    // ─────────────────────────────────────────────
    //  EXPERTISE / CREDENTIALS SECTION
    // ─────────────────────────────────────────────

    public function updateExpertise(Request $request)
    {
        $request->validate([
            'section_heading' => 'required|string|max:255',
            'description'     => 'required|string',
            'logos'           => 'nullable|array',
            'logos.*.image'   => 'nullable|image|mimes:webp,jpg,jpeg,png|max:2048',
        ]);

        $existing      = AboutPageSection::getSection('expertise');
        $existingLogos = $existing['logos'] ?? [];

        $logos = $request->input('logos', []);

        foreach ($logos as $i => &$logo) {
            $logo['image'] = $existingLogos[$i]['image'] ?? '';

            if ($request->hasFile("logos.$i.image")) {
                if (!empty($existingLogos[$i]['image'])) {
                    $this->deleteFile($existingLogos[$i]['image']);
                }
                $logo['image'] = $this->saveFile(
                    $request->file("logos.$i.image"),
                    'about/expertise',
                    'credential_' . $i
                );
            }
        }
        unset($logo);

        AboutPageSection::setSection('expertise', [
            'section_heading' => $request->section_heading,
            'description'     => $request->description,
            'logos'           => $logos,
        ]);

        return $this->jsonOrRedirect('Credentials & Expertise section updated successfully.');
    }

    public function addExpertiseLogo(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:webp,jpg,jpeg,png|max:2048',
        ]);

        $existing = AboutPageSection::getSection('expertise');
        $logos    = $existing['logos'] ?? [];

        $newLogo = ['image' => ''];

        if ($request->hasFile('image')) {
            $newLogo['image'] = $this->saveFile(
                $request->file('image'),
                'about/expertise',
                'credential_' . count($logos)
            );
        }

        $logos[] = $newLogo;
        $existing['logos'] = $logos;
        AboutPageSection::setSection('expertise', $existing);

        return $this->jsonOrRedirect('Credential logo added.');
    }

    public function deleteExpertiseLogo(Request $request, int $index)
    {
        $existing = AboutPageSection::getSection('expertise');
        $logos    = $existing['logos'] ?? [];

        if (isset($logos[$index])) {
            if (!empty($logos[$index]['image'])) {
                $this->deleteFile($logos[$index]['image']);
            }
            array_splice($logos, $index, 1);
        }

        $existing['logos'] = $logos;
        AboutPageSection::setSection('expertise', $existing);

        return $this->jsonOrRedirect('Credential logo deleted.');
    }
}