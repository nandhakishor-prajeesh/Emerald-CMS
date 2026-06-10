<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\HomePageSection;
use App\Models\AboutPageSection;
use App\Models\ContactPageSection;
use App\Models\FaqPageSection;
use App\Models\TermsPageSection;
use App\Models\FaqItem;
use App\Models\TermsItem;

class FrontendController extends Controller
{
    public function home()
    {
        // Get homepage sections from database
        $heroContent = HomePageSection::getSection('hero');
        $aboutContent = HomePageSection::getSection('about');
        $productsContent = HomePageSection::getSection('products');
        $whyChooseUsContent = HomePageSection::getSection('why_choose_us');
        $testimonialsContent = HomePageSection::getSection('testimonials');
        $faqContent = HomePageSection::getSection('faq');
        
        // Get active products (status = 1)
        $products = Product::where('status', 1)
                           ->orderBy('created_at', 'desc')
                           ->take(8)
                           ->get();
        
        return view('frontend.home', compact(
            'heroContent',
            'aboutContent',
            'productsContent',
            'whyChooseUsContent',
            'testimonialsContent',
            'faqContent',
            'products'
        ));
    }


    public function contactUs()
    {
        // Fetch all sections from database
        $hero = ContactPageSection::getSection('hero');
        $info = ContactPageSection::getSection('info');
        $form = ContactPageSection::getSection('form');
        $map = ContactPageSection::getSection('map');
        
        // Prepare Hero data with defaults
        $heroData = [
            'heading' => $hero['heading'] ?? 'Get In',
            'highlight_text' => $hero['highlight_text'] ?? 'Touch With Us',
            'description' => $hero['description'] ?? '',
            'image' => !empty($hero['image']) ? asset('storage/' . $hero['image']) : null,
        ];
        
        // Prepare Info Cards data
        $infoData = [
            'heading' => $info['heading'] ?? 'Contact Information',
            'description' => $info['description'] ?? '',
            'cards' => $info['cards'] ?? [],
        ];
        
        // Prepare Form data
        $formData = [
            'heading' => $form['heading'] ?? 'Send Us a Message',
            'description' => $form['description'] ?? '',
            'button_text' => $form['button_text'] ?? 'Send Message',
            'success_message' => $form['success_message'] ?? 'Thank you for reaching out to Emerald Enterprises. Our team will get back to you within 24 hours.',
        ];
        
        // Prepare Map data
        $mapData = [
            'heading' => $map['heading'] ?? 'Find Us Here',
            'description' => $map['description'] ?? '',
            'embed_code' => $map['embed_code'] ?? '',
        ];
        
        return view('frontend.contact', compact('heroData', 'infoData', 'formData', 'mapData'));
    }

    public function aboutUs()
    {
        // Fetch all sections from the database
        $hero = AboutPageSection::getSection('hero');
        $about = AboutPageSection::getSection('about');
        $coreValues = AboutPageSection::getSection('core_values');
        $mission = AboutPageSection::getSection('mission');
        $expertise = AboutPageSection::getSection('expertise');

        // Prepare hero data with defaults
        $heroData = [
            'heading' => $hero['heading'] ?? 'About',
            'highlight_text' => $hero['highlight_text'] ?? 'EMERALD ENTERPRISES',
            'paragraph' => $hero['paragraph'] ?? '',
            'image' => !empty($hero['image']) ? asset($hero['image']) : asset('assets/images/emerald_products.webp'),
        ];

        // Prepare about section data
        $aboutData = [
            'heading' => $about['heading'] ?? 'Sustainable Solutions. Advanced Technology.',
            'paragraph_1' => $about['paragraph_1'] ?? '',
            'paragraph_2' => $about['paragraph_2'] ?? '',
            'image' => !empty($about['image']) ? asset($about['image']) : asset('assets/images/about_emerald_imag.webp'),
        ];

        // Prepare core values data
        $coreValuesData = [
            'section_heading' => $coreValues['section_heading'] ?? 'Core Values',
            'cards' => array_map(function($card) {
                return [
                    'title' => $card['title'] ?? '',
                    'icon' => !empty($card['icon']) ? asset($card['icon']) : asset('assets/icons/quality.webp'),
                ];
            }, $coreValues['cards'] ?? []),
        ];

        // Prepare mission data
        $missionData = [
            'heading' => $mission['heading'] ?? 'Driving Our Mission',
            'paragraph' => $mission['paragraph'] ?? '',
            'image' => !empty($mission['image']) ? asset($mission['image']) : asset('assets/images/mission_image.webp'),
        ];

        // Prepare expertise/credentials data
        $expertiseData = [
            'section_heading' => $expertise['section_heading'] ?? 'Our Credentials & Expertise',
            'description' => $expertise['description'] ?? 'Emerald Enterprises has over 10 Years experience in the Fiber Glass field and is providing services to the following organizations.',
            'logos' => array_map(function($logo) {
                return [
                    'image' => !empty($logo['image']) ? asset($logo['image']) : null,
                    'name' => $logo['name'] ?? '',
                ];
            }, $expertise['logos'] ?? []),
        ];

        return view('frontend.about', compact(
            'heroData',
            'aboutData',
            'coreValuesData',
            'missionData',
            'expertiseData'
        ));
    }

    public function faq()
    {
        // Get dynamic content from database
        $hero = FaqPageSection::getSection('hero');
        $stats = FaqPageSection::getSection('stats');
        $cta = FaqPageSection::getSection('cta');
        $items = FaqItem::where('status', 1)->orderBy('order')->get();
        
        return view('frontend.faq', compact('hero', 'stats', 'cta', 'items'));
    }

    public function termsAndConditions()
    {
        // Get all dynamic content from database
        $hero = TermsPageSection::getSection('hero');
        $intro = TermsPageSection::getSection('intro');
        $questionsCard = TermsPageSection::getSection('questions_card');
        $commitmentCard = TermsPageSection::getSection('commitment_card');
        
        // Get all active terms items ordered by 'order' field
        $termsItems = TermsItem::where('status', 1)
            ->orderBy('order')
            ->get();
        
        // Prepare data for view
        $data = [
            'hero' => [
                'heading' => $hero['heading'] ?? 'Terms &',
                'highlight_text' => $hero['highlight_text'] ?? 'Conditions',
                'paragraph' => $hero['paragraph'] ?? 'Please read these terms carefully before using our products and services. By engaging with Emerald Enterprises, you agree to be bound by the following terms.',
                'image' => $hero['image'] ?? '',
                'last_updated' => $hero['last_updated'] ?? 'January 2025',
                'meta_description' => $hero['meta_description'] ?? 'Please read these terms carefully before using our products and services. By engaging with Emerald Enterprises, you agree to be bound by the following terms.'
            ],
            'intro' => [
                'content' => $intro['content'] ?? '<p>Welcome to Emerald Enterprises. These Terms and Conditions govern your use of our website and the purchase of our products including Biogas Plants, FRP Boats, Solar Panels, and related services. By accessing our website or placing an order, you accept these terms in full.</p>'
            ],
            'questionsCard' => [
                'heading' => $questionsCard['heading'] ?? 'Have Questions?',
                'paragraph' => $questionsCard['paragraph'] ?? 'If you have any questions about these Terms & Conditions or require clarification on any clause, our team is ready to help.',
                'email' => $questionsCard['email'] ?? 'emeraldfrp2013@gmail.com',
                'phone' => $questionsCard['phone'] ?? '8714704086',
                'address' => $questionsCard['address'] ?? 'Door no:16/1435, VAT Rd, Edakochi, Kochi, Kerala 682010',
                'button_text' => $questionsCard['button_text'] ?? 'Contact Us',
                'button_link' => $questionsCard['button_link'] ?? '/contact',
                'image' => $questionsCard['image'] ?? ''
            ],
            'commitmentCard' => [
                'icon' => $commitmentCard['icon'] ?? 'bx-check-shield',
                'heading' => $commitmentCard['heading'] ?? 'Our Commitment',
                'paragraph' => $commitmentCard['paragraph'] ?? 'As an ISO Certified company and a registered service provider of <strong>Suchitwa Mission Kerala</strong> and <strong>ANERT</strong>, we are committed to transparency, quality, and customer satisfaction in everything we do.',
                'badges' => $commitmentCard['badges'] ?? ['ISO Certified', 'ANERT Partner', 'Patent Holder']
            ],
            'termsItems' => $termsItems
        ];
        
        return view('frontend.terms-and-conditions', $data);
    }
}
