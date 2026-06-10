<?php
// database/seeders/ProductsPageSectionsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductsPageSection;

class ProductsPageSectionsSeeder extends Seeder
{
    public function run()
    {
        // Hero Section
        ProductsPageSection::setSection('hero', [
            'heading' => 'Our Complete Product Range',
            'highlight_text' => 'Product Range',
            'paragraph' => 'From patented biogas technology and renewable solar solutions to high-performance FRP boats and custom water storage — everything Emerald Enterprises makes is built to last, made to perform, and designed for a sustainable future.',
            'image' => ''
        ]);

        // Stats Section
        ProductsPageSection::setSection('stats', [
            'stats' => [
                ['number' => '10+', 'label' => 'Years Experience'],
                ['number' => '15+', 'label' => 'Product Lines'],
                ['number' => 'ISO', 'label' => 'Certified Company']
            ]
        ]);

        // Categories Metadata
        ProductsPageSection::setSection('categories_metadata', [
            'categories' => [
                [
                    'slug' => 'biogas',
                    'badge' => 'Biogas Solutions',
                    'title' => 'Biogas Plants',
                    'description' => "India's only patent holder on the Level Model High-Tech Biogas Plant. Converting organic waste into clean, renewable energy since 2013."
                ],
                [
                    'slug' => 'boats',
                    'badge' => 'Watercraft Range',
                    'title' => 'Boating Products',
                    'description' => 'High-quality, durable boats—including speed, pedal, row boats, and kayaks—built for safe commercial use. Ideal for resorts, water parks, and tourism businesses needing reliable, low-maintenance solutions.'
                ],
                [
                    'slug' => 'solar',
                    'badge' => 'Solar Solutions',
                    'title' => 'Solar Products',
                    'description' => 'Efficient and eco-friendly solar solutions including solar water heaters, solar panels, and solar-powered incinerators. Designed for residential, commercial, and industrial applications—helping reduce energy costs while promoting sustainable and clean energy usage.'
                ],
                [
                    'slug' => 'frp',
                    'badge' => 'Other Products',
                    'title' => 'FRP Products',
                    'description' => 'Redefining durability with premium FRP Fish Tanks, Mini Fish Tanks, and Doors. Combining cutting-edge technology with superior craftsmanship to deliver reliable, maintenance-free solutions.'
                ]
            ]
        ]);

        // CTA Section
        ProductsPageSection::setSection('cta', [
            'heading' => "Can't find what you're looking for?",
            'paragraph' => "Our team is ready to help you find the right product or build a custom solution tailored to your specific needs. Reach out today.",
            'button_text' => 'Contact Us',
            'button_link' => '/contact',
            'image' => ''
        ]);
    }
}