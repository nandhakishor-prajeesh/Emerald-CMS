<?php
// database/seeders/ContactPageSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactPageSection;

class ContactPageSeeder extends Seeder
{
    public function run(): void
    {
        // Hero Section Data
        ContactPageSection::setSection('hero', [
            'heading' => 'Get In',
            'highlight_text' => 'Touch With Us',
            'description' => 'Have a question, need a quote, or want to learn more about our products? We\'d love to hear from you. Reach out and our team will get back to you shortly.',
            'image' => null, // Will be uploaded via admin
        ]);

        // Info Cards Section Data
        ContactPageSection::setSection('info', [
            'heading' => 'Contact Information',
            'description' => '',
            'cards' => [
                [
                    'icon' => 'bx bx-map',
                    'label' => 'Our Location',
                    'value' => 'Door no:16/1435, Emerald Enterprises, VAT Rd, Edakochi, Kochi, Kerala 682010',
                    'link' => 'https://maps.google.com/?q=Emerald+Enterprises+Edakochi+Kochi+Kerala',
                ],
                [
                    'icon' => 'bx bx-phone',
                    'label' => 'Phone Number',
                    'value' => '+91 87147 04086',
                    'link' => 'tel:8714704086',
                ],
                [
                    'icon' => 'bx bx-envelope',
                    'label' => 'Email Address',
                    'value' => 'emeraldfrp2013@gmail.com',
                    'link' => 'mailto:emeraldfrp2013@gmail.com',
                ],
                [
                    'icon' => 'bx bx-clock',
                    'label' => 'Business Hours',
                    'value' => 'Mon – Sat: 9:00 AM – 6:00 PM',
                    'link' => null,
                ],
            ],
        ]);

        // Form Section Data
        ContactPageSection::setSection('form', [
            'heading' => 'Send Us a Message',
            'description' => 'Fill out the form below and we\'ll get back to you as soon as possible.',
            'success_message' => 'Thank you for reaching out to Emerald Enterprises. Our team will get back to you within 24 hours.',
            'button_text' => 'Send Message',
        ]);

        // Map Section Data
        ContactPageSection::setSection('map', [
            'heading' => 'Find Us Here',
            'description' => 'Visit our facility at Edakochi, Kochi, Kerala.',
            'embed_code' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3929.045247882!2d76.27119!3d9.96485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b080c80eaf2063d%3A0xe5d1c4b39d5b8e0b!2sEdakochi%2C%20Kochi%2C%20Kerala%20682010!5e0!3m2!1sen!2sin!4v1700000000000" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Emerald Enterprises Location"></iframe>',
        ]);
    }
}