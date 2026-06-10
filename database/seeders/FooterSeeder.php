<?php
// database/seeders/FooterSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FooterSection;

class FooterSeeder extends Seeder
{
    public function run()
    {
        // Quick Links
        FooterSection::setSection('quick_links', [
            'links' => [
                ['text' => 'Home', 'url' => '/'],
                ['text' => 'About Us', 'url' => '/about'],
                ['text' => 'Products', 'url' => '/products'],
                ['text' => 'Contact Us', 'url' => '/contact']
            ]
        ]);
        
        // Categories Links
        FooterSection::setSection('categories', [
            'links' => [
                ['text' => 'Speed Boat', 'url' => '/products?cat=boats'],
                ['text' => 'Biogas Plant', 'url' => '/products?cat=biogas'],
                ['text' => 'Solar Panels', 'url' => '/products?cat=solar'],
                ['text' => 'Other Products', 'url' => '/products?cat=frp']
            ]
        ]);
        
        // Others Links
        FooterSection::setSection('others', [
            'links' => [
                ['text' => 'FAQ', 'url' => '/faq'],
                ['text' => 'Blog', 'url' => '#'],
                ['text' => 'Terms & Conditions', 'url' => '/terms-and-conditions']
            ]
        ]);
        
        // Contact Information
        FooterSection::setSection('contact', [
            'heading' => 'Contact Information',
            'address' => 'Door no:16/1435, Emerald Enterprises, VAT Rd, Edakochi, Kochi, Kerala 682010',
            'address_url' => 'https://maps.google.com/?q=Emerald+Enterprises+Edakochi+Kochi+Kerala',
            'phone' => '8714704086',
            'email' => 'emeraldfrp2013@gmail.com'
        ]);
        
        // Copyright
        FooterSection::setSection('copyright', [
            'text' => 'Copyright @',
            'year' => '2023',
            'company_name' => 'Emerald Enterprises'
        ]);
        
        // Social Links
        FooterSection::setSection('social_links', [
            'links' => [
                ['platform' => 'Facebook', 'url' => 'https://www.facebook.com/', 'icon' => 'bxl-facebook'],
                ['platform' => 'Twitter', 'url' => 'https://x.com/', 'icon' => 'bxl-twitter-x'],
                ['platform' => 'WhatsApp', 'url' => 'https://wa.me/918714704086', 'icon' => 'bxl-whatsapp'],
                ['platform' => 'Instagram', 'url' => 'https://www.instagram.com/', 'icon' => 'bxl-instagram-alt']
            ]
        ]);
        
        // Logo (optional - can be uploaded via admin)
        FooterSection::setSection('logo', ['image' => '']);
        
        $this->command->info('Footer data seeded successfully!');
    }
}