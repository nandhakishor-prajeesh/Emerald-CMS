<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\HomePageSection;
use Illuminate\Http\Request;

class HomePageController extends Controller
{

    private function deleteFile($path)
    {
        if (!$path) return;

        $fullPath = base_path(env('UPLOAD_PATH', 'public')) . '/' . $path;

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    private function saveHeroImage($file, int $index): ?string
    {
        if (!$file || !$file->isValid()) return null;

        $basePath     = base_path(env('UPLOAD_PATH', 'public'));
        $relativePath = 'uploads/hero';
        $directory    = $basePath . '/' . $relativePath;

        if (!is_dir($directory)) mkdir($directory, 0755, true);

        $fileName = 'hero_' . $index . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return $relativePath . '/' . $fileName;
    }

    private function saveAboutImage($file): ?string
    {
        if (!$file || !$file->isValid()) return null;

        $basePath     = base_path(env('UPLOAD_PATH', 'public'));
        $relativePath = 'uploads/about';
        $directory    = $basePath . '/' . $relativePath;

        if (!is_dir($directory)) mkdir($directory, 0755, true);

        $fileName = 'about_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return $relativePath . '/' . $fileName;
    }

    private function saveProductCardImage($file, int $index): ?string
    {
        if (!$file || !$file->isValid()) return null;

        $basePath     = base_path(env('UPLOAD_PATH', 'public'));
        $relativePath = 'uploads/product-cards';
        $directory    = $basePath . '/' . $relativePath;

        if (!is_dir($directory)) mkdir($directory, 0755, true);

        $fileName = 'product_card_' . $index . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return $relativePath . '/' . $fileName;
    }

    private function saveWhyChooseUsIcon($file, int $index): ?string
    {
        if (!$file || !$file->isValid()) return null;

        $basePath     = base_path(env('UPLOAD_PATH', 'public'));
        $relativePath = 'uploads/why-choose-us';
        $directory    = $basePath . '/' . $relativePath;

        if (!is_dir($directory)) mkdir($directory, 0755, true);

        $fileName = 'wcu_' . $index . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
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
        $hero        = HomePageSection::getSection('hero');
        $about       = HomePageSection::getSection('about');
        $products    = HomePageSection::getSection('products');
        $productCards = HomePageSection::getSection('product_cards');
        $whyChooseUs = HomePageSection::getSection('why_choose_us');
        $testimonials= HomePageSection::getSection('testimonials');
        $faq         = HomePageSection::getSection('faq');

        return view('backend.home.index', compact(
            'hero', 'about', 'products', 'productCards', 'whyChooseUs', 'testimonials', 'faq'
        ));
    }

    // ─────────────────────────────────────────────
    //  HERO SECTION
    // ─────────────────────────────────────────────
    public function updateHero(Request $request)
    {
        $request->validate([
            'slides'                    => 'required|array|min:1',
            'slides.*.headline'         => 'required|string|max:255',
            'slides.*.button_link'      => 'required|string|max:255',
            'slides.*.gradient'         => 'required|string',
            'slides.*.circle_back'      => 'required|string',
            'slides.*.button_color'     => 'required|string|max:30',
            'slides.*.image'            => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = HomePageSection::getSection('hero');
        $existingSlides = $existing['slides'] ?? [];

        $slides = $request->input('slides', []);

        foreach ($slides as $i => &$slide) {

            $slide['image'] = $existingSlides[$i]['image'] ?? '';

            if ($request->hasFile("slides.$i.image")) {

                if (!empty($existingSlides[$i]['image'])) {
                    $this->deleteFile($existingSlides[$i]['image']);
                }

                $slide['image'] = $this->saveHeroImage($request->file("slides.$i.image"), $i);
            }
        }

        HomePageSection::setSection('hero', ['slides' => $slides]);

        return $this->jsonOrRedirect('Hero section updated successfully.');
    }

    public function addHeroSlide(Request $request)
    {
        $request->validate([
            'headline'     => 'required|string|max:255',
            'button_link'  => 'required|string|max:255',
            'gradient'     => 'required|string',
            'circle_back'  => 'required|string',
            'button_color' => 'required|string|max:30',
            'image'        => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = HomePageSection::getSection('hero');
        $slides   = $existing['slides'] ?? [];

        $newSlide = $request->only(['headline', 'button_link', 'gradient', 'circle_back', 'button_color']);
        $newSlide['image'] = '';

        if ($request->hasFile('image')) {
            $newSlide['image'] = $this->saveHeroImage($request->file('image'), count($slides));
        }

        $slides[] = $newSlide;

        HomePageSection::setSection('hero', ['slides' => $slides]);

        return $this->jsonOrRedirect('New slide added.');
    }

    public function deleteHeroSlide(Request $request, int $index)
    {
        $existing = HomePageSection::getSection('hero');
        $slides   = $existing['slides'] ?? [];

        if (isset($slides[$index])) {

            if (!empty($slides[$index]['image'])) {
                $this->deleteFile($slides[$index]['image']);
            }

            array_splice($slides, $index, 1);
        }

        HomePageSection::setSection('hero', ['slides' => $slides]);

        return $this->jsonOrRedirect('Slide deleted.');
    }

    // ─────────────────────────────────────────────
    //  ABOUT SECTION
    // ─────────────────────────────────────────────
    public function updateAbout(Request $request)
    {
        $request->validate([
            'heading'           => 'required|string|max:255',
            'heading_highlight' => 'required|string|max:255',
            'paragraph_1'       => 'required|string',
            'paragraph_2'       => 'required|string',
            'image'             => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = HomePageSection::getSection('about');

        $data = $request->only(['heading', 'heading_highlight', 'paragraph_1', 'paragraph_2']);
        $data['image'] = $existing['image'] ?? '';

        if ($request->hasFile('image')) {

            if (!empty($existing['image'])) {
                $this->deleteFile($existing['image']);
            }

            $data['image'] = $this->saveAboutImage($request->file('image'));
        }

        HomePageSection::setSection('about', $data);

        return $this->jsonOrRedirect('About section updated successfully.');
    }

    // ─────────────────────────────────────────────
    //  PRODUCTS SECTION (headings only)
    // ─────────────────────────────────────────────
    public function updateProducts(Request $request)
    {
        $request->validate([
            'section_label' => 'required|string|max:100',
            'heading'       => 'required|string|max:255',
        ]);

        HomePageSection::setSection('products', $request->only(['section_label', 'heading']));

        return $this->jsonOrRedirect('Products section updated successfully.');
    }

    // ─────────────────────────────────────────────
    //  PRODUCT CARDS SECTION
    // ─────────────────────────────────────────────
    public function updateProductCards(Request $request)
    {
        $request->validate([
            'cards'                    => 'required|array|min:1',
            'cards.*.name'             => 'required|string|max:255',
            'cards.*.subtitle'         => 'required|string|max:255',
            'cards.*.description'      => 'required|string',
            'cards.*.button_link'      => 'required|string|max:255',
            'cards.*.image'            => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = HomePageSection::getSection('product_cards');
        $existingCards = $existing['cards'] ?? [];

        $cards = $request->input('cards', []);

        foreach ($cards as $i => &$card) {
            $card['image'] = $existingCards[$i]['image'] ?? '';

            if ($request->hasFile("cards.$i.image")) {
                if (!empty($existingCards[$i]['image'])) {
                    $this->deleteFile($existingCards[$i]['image']);
                }
                $card['image'] = $this->saveProductCardImage($request->file("cards.$i.image"), $i);
            }
        }
        unset($card);

        HomePageSection::setSection('product_cards', ['cards' => $cards]);

        return $this->jsonOrRedirect('Product cards updated successfully.');
    }

    public function addProductCard(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'subtitle'    => 'required|string|max:255',
            'description' => 'required|string',
            'button_link' => 'required|string|max:255',
            'image'       => 'nullable|image|mimes:webp,jpg,jpeg,png|max:4096',
        ]);

        $existing = HomePageSection::getSection('product_cards');
        $cards    = $existing['cards'] ?? [];

        $newCard = $request->only(['name', 'subtitle', 'description', 'button_link']);
        $newCard['image'] = '';

        if ($request->hasFile('image')) {
            $newCard['image'] = $this->saveProductCardImage($request->file('image'), count($cards));
        }

        $cards[] = $newCard;
        HomePageSection::setSection('product_cards', ['cards' => $cards]);

        return $this->jsonOrRedirect('New product card added.');
    }

    public function deleteProductCard(Request $request, int $index)
    {
        $existing = HomePageSection::getSection('product_cards');
        $cards    = $existing['cards'] ?? [];

        if (isset($cards[$index])) {
            if (!empty($cards[$index]['image'])) {
                $this->deleteFile($cards[$index]['image']);
            }
            array_splice($cards, $index, 1);
        }

        HomePageSection::setSection('product_cards', ['cards' => $cards]);

        return $this->jsonOrRedirect('Product card deleted.');
    }

    // ─────────────────────────────────────────────
    //  WHY CHOOSE US SECTION
    // ─────────────────────────────────────────────
    public function updateWhyChooseUs(Request $request)
    {
        $request->validate([
            'section_label'  => 'required|string|max:100',
            'heading'        => 'required|string|max:255',
            'description'    => 'required|string',
            'cards'          => 'required|array|min:1',
            'cards.*.title'  => 'required|string|max:255',
            'cards.*.text'   => 'required|string',
            'cards.*.icon'   => 'nullable|image|mimes:webp,jpg,jpeg,png|max:2048',
        ]);

        $existing      = HomePageSection::getSection('why_choose_us');
        $existingCards = $existing['cards'] ?? [];

        $cards = $request->input('cards', []);

        foreach ($cards as $i => &$card) {

            $card['icon'] = $existingCards[$i]['icon'] ?? '';

            if ($request->hasFile("cards.$i.icon")) {

                if (!empty($existingCards[$i]['icon'])) {
                    $this->deleteFile($existingCards[$i]['icon']);
                }

                $card['icon'] = $this->saveWhyChooseUsIcon($request->file("cards.$i.icon"), $i);
            }
        }

        HomePageSection::setSection('why_choose_us', [
            'section_label' => $request->section_label,
            'heading'       => $request->heading,
            'description'   => $request->description,
            'cards'         => $cards,
        ]);

        return $this->jsonOrRedirect('Why Choose Us section updated successfully.');
    }

    public function addWhyChooseUsCard(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'text'  => 'required|string',
            'icon'  => 'nullable|image|mimes:webp,jpg,jpeg,png|max:2048',
        ]);

        $existing = HomePageSection::getSection('why_choose_us');
        $cards    = $existing['cards'] ?? [];

        $newCard = $request->only(['title', 'text']);
        $newCard['icon'] = '';

        if ($request->hasFile('icon')) {
            $newCard['icon'] = $this->saveWhyChooseUsIcon(
                $request->file('icon'),
                count($cards)
            );
        }

        $cards[] = $newCard;
        $existing['cards'] = $cards;
        HomePageSection::setSection('why_choose_us', $existing);

        return $this->jsonOrRedirect('New card added.');
    }

    public function deleteWhyChooseUsCard(Request $request, int $index)
    {
        $existing = HomePageSection::getSection('why_choose_us');
        $cards    = $existing['cards'] ?? [];

        if (isset($cards[$index])) {

            if (!empty($cards[$index]['icon'])) {
                $this->deleteFile($cards[$index]['icon']);
            }

            array_splice($cards, $index, 1);
        }

        $existing['cards'] = $cards;
        HomePageSection::setSection('why_choose_us', $existing);

        return $this->jsonOrRedirect('Card deleted.');
    }

    // ─────────────────────────────────────────────
    //  TESTIMONIALS SECTION
    // ─────────────────────────────────────────────
    public function updateTestimonials(Request $request)
    {
        $request->validate([
            'section_label'      => 'required|string|max:100',
            'heading'            => 'required|string|max:255',
            'description'        => 'required|string',
            'items'              => 'required|array|min:1',
            'items.*.quote'      => 'required|string',
            'items.*.author'     => 'required|string|max:255',
            'items.*.role'       => 'required|string|max:255',
        ]);

        HomePageSection::setSection('testimonials', [
            'section_label' => $request->section_label,
            'heading'       => $request->heading,
            'description'   => $request->description,
            'items'         => $request->input('items', []),
        ]);

        return $this->jsonOrRedirect('Testimonials section updated successfully.');
    }

    public function addTestimonial(Request $request)
    {
        $request->validate([
            'quote'  => 'required|string',
            'author' => 'required|string|max:255',
            'role'   => 'required|string|max:255',
        ]);

        $existing = HomePageSection::getSection('testimonials');
        $items    = $existing['items'] ?? [];
        $items[]  = $request->only(['quote', 'author', 'role']);
        $existing['items'] = $items;
        HomePageSection::setSection('testimonials', $existing);

        return $this->jsonOrRedirect('Testimonial added.');
    }

    public function deleteTestimonial(Request $request, int $index)
    {
        $existing = HomePageSection::getSection('testimonials');
        $items    = $existing['items'] ?? [];

        if (isset($items[$index])) {
            array_splice($items, $index, 1);
        }

        $existing['items'] = $items;
        HomePageSection::setSection('testimonials', $existing);

        return $this->jsonOrRedirect('Testimonial deleted.');
    }

    // ─────────────────────────────────────────────
    //  FAQ SECTION
    // ─────────────────────────────────────────────
    public function updateFaq(Request $request)
    {
        $request->validate([
            'section_label'      => 'required|string|max:100',
            'heading'            => 'required|string|max:255',
            'description'        => 'required|string',
            'items'              => 'required|array|min:1',
            'items.*.question'   => 'required|string|max:500',
            'items.*.answer'     => 'required|string',
        ]);

        HomePageSection::setSection('faq', [
            'section_label' => $request->section_label,
            'heading'       => $request->heading,
            'description'   => $request->description,
            'items'         => $request->input('items', []),
        ]);

        return $this->jsonOrRedirect('FAQ section updated successfully.');
    }

    public function addFaqItem(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:500',
            'answer'   => 'required|string',
        ]);

        $existing = HomePageSection::getSection('faq');
        $items    = $existing['items'] ?? [];
        $items[]  = $request->only(['question', 'answer']);
        $existing['items'] = $items;
        HomePageSection::setSection('faq', $existing);

        return $this->jsonOrRedirect('FAQ item added.');
    }

    public function deleteFaqItem(Request $request, int $index)
    {
        $existing = HomePageSection::getSection('faq');
        $items    = $existing['items'] ?? [];

        if (isset($items[$index])) {
            array_splice($items, $index, 1);
        }

        $existing['items'] = $items;
        HomePageSection::setSection('faq', $existing);

        return $this->jsonOrRedirect('FAQ item deleted.');
    }
}