<?php
// app/Http/Controllers/backend/FooterController.php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\FooterSection;
use Illuminate\Http\Request;

class FooterController extends Controller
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
        $relativePath = 'uploads/footer/' . $folder;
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
        $footerData = FooterSection::getAllSections();
        return view('backend.footer.index', compact('footerData'));
    }

    // Quick Links Section
    public function updateQuickLinks(Request $request)
    {
        $request->validate([
            'links' => 'required|array|min:1',
            'links.*.text' => 'required|string|max:100',
            'links.*.url' => 'required|string|max:255',
        ]);

        FooterSection::setSection('quick_links', ['links' => $request->links]);
        return $this->jsonOrRedirect('Quick links updated successfully.');
    }

    public function addQuickLink(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:100',
            'url' => 'required|string|max:255',
        ]);

        $existing = FooterSection::getSection('quick_links');
        $links = $existing['links'] ?? [];
        
        $links[] = ['text' => $request->text, 'url' => $request->url];
        
        FooterSection::setSection('quick_links', ['links' => $links]);
        return $this->jsonOrRedirect('Quick link added successfully.');
    }

    public function deleteQuickLink($index)
    {
        $existing = FooterSection::getSection('quick_links');
        $links = $existing['links'] ?? [];
        
        if (isset($links[$index])) {
            array_splice($links, $index, 1);
        }
        
        FooterSection::setSection('quick_links', ['links' => $links]);
        return $this->jsonOrRedirect('Quick link deleted successfully.');
    }

    // Categories Section
    public function updateCategories(Request $request)
    {
        $request->validate([
            'links' => 'required|array|min:1',
            'links.*.text' => 'required|string|max:100',
            'links.*.url' => 'required|string|max:255',
        ]);

        FooterSection::setSection('categories', ['links' => $request->links]);
        return $this->jsonOrRedirect('Categories links updated successfully.');
    }

    public function addCategoryLink(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:100',
            'url' => 'required|string|max:255',
        ]);

        $existing = FooterSection::getSection('categories');
        $links = $existing['links'] ?? [];
        
        $links[] = ['text' => $request->text, 'url' => $request->url];
        
        FooterSection::setSection('categories', ['links' => $links]);
        return $this->jsonOrRedirect('Category link added successfully.');
    }

    public function deleteCategoryLink($index)
    {
        $existing = FooterSection::getSection('categories');
        $links = $existing['links'] ?? [];
        
        if (isset($links[$index])) {
            array_splice($links, $index, 1);
        }
        
        FooterSection::setSection('categories', ['links' => $links]);
        return $this->jsonOrRedirect('Category link deleted successfully.');
    }

    // Others Section
    public function updateOthers(Request $request)
    {
        $request->validate([
            'links' => 'required|array|min:1',
            'links.*.text' => 'required|string|max:100',
            'links.*.url' => 'required|string|max:255',
        ]);

        FooterSection::setSection('others', ['links' => $request->links]);
        return $this->jsonOrRedirect('Others links updated successfully.');
    }

    public function addOtherLink(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:100',
            'url' => 'required|string|max:255',
        ]);

        $existing = FooterSection::getSection('others');
        $links = $existing['links'] ?? [];
        
        $links[] = ['text' => $request->text, 'url' => $request->url];
        
        FooterSection::setSection('others', ['links' => $links]);
        return $this->jsonOrRedirect('Other link added successfully.');
    }

    public function deleteOtherLink($index)
    {
        $existing = FooterSection::getSection('others');
        $links = $existing['links'] ?? [];
        
        if (isset($links[$index])) {
            array_splice($links, $index, 1);
        }
        
        FooterSection::setSection('others', ['links' => $links]);
        return $this->jsonOrRedirect('Other link deleted successfully.');
    }

    // Contact Section
    public function updateContact(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'address' => 'required|string',
            'address_url' => 'nullable|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email',
        ]);

        FooterSection::setSection('contact', [
            'heading' => $request->heading,
            'address' => $request->address,
            'address_url' => $request->address_url,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);
        
        return $this->jsonOrRedirect('Contact information updated successfully.');
    }

    // Copyright Section
    public function updateCopyright(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:255',
            'year' => 'required|string|max:10',
            'company_name' => 'required|string|max:100',
        ]);

        FooterSection::setSection('copyright', [
            'text' => $request->text,
            'year' => $request->year,
            'company_name' => $request->company_name,
        ]);
        
        return $this->jsonOrRedirect('Copyright information updated successfully.');
    }

    // Social Links Section
    public function updateSocialLinks(Request $request)
    {
        $request->validate([
            'links' => 'required|array',
            'links.*.platform' => 'required|string|max:50',
            'links.*.url' => 'required|url|max:255',
            'links.*.icon' => 'required|string|max:100',
        ]);

        FooterSection::setSection('social_links', ['links' => $request->links]);
        return $this->jsonOrRedirect('Social links updated successfully.');
    }

    public function addSocialLink(Request $request)
    {
        $request->validate([
            'platform' => 'required|string|max:50',
            'url' => 'required|url|max:255',
            'icon' => 'required|string|max:100',
        ]);

        $existing = FooterSection::getSection('social_links');
        $links = $existing['links'] ?? [];
        
        $links[] = [
            'platform' => $request->platform,
            'url' => $request->url,
            'icon' => $request->icon,
        ];
        
        FooterSection::setSection('social_links', ['links' => $links]);
        return $this->jsonOrRedirect('Social link added successfully.');
    }

    public function deleteSocialLink($index)
    {
        $existing = FooterSection::getSection('social_links');
        $links = $existing['links'] ?? [];
        
        if (isset($links[$index])) {
            array_splice($links, $index, 1);
        }
        
        FooterSection::setSection('social_links', ['links' => $links]);
        return $this->jsonOrRedirect('Social link deleted successfully.');
    }
    
    // Logo Section
    public function updateLogo(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:webp,jpg,jpeg,png|max:2048',
        ]);

        $existing = FooterSection::getSection('logo');
        
        if ($request->hasFile('image')) {
            if (!empty($existing['image'])) $this->deleteFile($existing['image']);
            $data['image'] = $this->saveFile($request->file('image'), 'logo', 'footer_logo');
        }
        
        FooterSection::setSection('logo', $data);
        return $this->jsonOrRedirect('Logo updated successfully.');
    }
}