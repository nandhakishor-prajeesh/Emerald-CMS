<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SeoSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $pages = [
            // ---------------------------------------------------------------
            // HOME PAGE
            // ---------------------------------------------------------------
            [
                'page_key'         => 'home',
                'page_name'        => 'Home Page',
                'title'            => 'Emerald Enterprises | Biogas Plants, Solar Panels & FRP Boats in Kerala',
                'meta_description' => 'Emerald Enterprises — ISO certified manufacturer and supplier of portable & fixed biogas plants, solar panels, solar water heaters, FRP boats, and fiberglass products in Kerala. Trusted partner of Suchitwa Mission & ANERT.',
                'meta_keywords'    => 'biogas plant Kerala, solar panels Kerala, FRP boats, speed boat Kerala, solar water heater, fiberglass products, Emerald Enterprises, renewable energy Kerala, ANERT supplier',
                'meta_robots'      => 'index, follow',
                'og_type'          => 'website',
                'og_title'         => 'Emerald Enterprises | Biogas Plants, Solar Panels & FRP Boats in Kerala',
                'og_description'   => 'ISO certified manufacturer of biogas plants, solar panels, FRP boats and renewable energy solutions. Serving Kerala with patented technology and trusted quality.',
                'og_image'         => null,
                'canonical'        => '/',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],

            // ---------------------------------------------------------------
            // ABOUT PAGE
            // ---------------------------------------------------------------
            [
                'page_key'         => 'about',
                'page_name'        => 'About Page',
                'title'            => 'About Emerald Enterprises | ISO Certified Renewable Energy Company in Kerala',
                'meta_description' => 'Learn about Emerald Enterprises — pioneers in renewable energy and FRP solutions. ISO certified, an approved service provider of Suchitwa Mission Kerala and ANERT, with patented biogas technology and decades of trusted service across Kerala.',
                'meta_keywords'    => 'about Emerald Enterprises, ISO certified company Kerala, renewable energy company Kerala, Suchitwa Mission service provider, ANERT approved, biogas manufacturer Kerala, FRP solutions Kerala',
                'meta_robots'      => 'index, follow',
                'og_type'          => 'website',
                'og_title'         => 'About Emerald Enterprises | ISO Certified Renewable Energy Company in Kerala',
                'og_description'   => 'Pioneers in renewable energy and FRP solutions. ISO certified and approved by Suchitwa Mission Kerala & ANERT. Specialists in biogas plants, solar products, and fiberglass manufacturing.',
                'og_image'         => null,
                'canonical'        => '/about',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],

            // ---------------------------------------------------------------
            // PRODUCTS PAGE (All Products)
            // ---------------------------------------------------------------
            [
                'page_key'         => 'products',
                'page_name'        => 'Products Page',
                'title'            => 'Products | Biogas Plants, Solar Panels, FRP Boats & More — Emerald Enterprises',
                'meta_description' => 'Explore the complete product range of Emerald Enterprises: patented biogas plants, solar panels, solar water heaters, speed boats, kayaks, FRP fish tanks, fiberglass doors, and incinerators. Built to last, designed for a sustainable future.',
                'meta_keywords'    => 'biogas plant price Kerala, solar panel supplier Kerala, FRP speed boat, kayak Kerala, solar water heater, fiberglass door, FRP fish tank, incinerator Kerala, pedal boat, row boat, Emerald Enterprises products',
                'meta_robots'      => 'index, follow',
                'og_type'          => 'website',
                'og_title'         => 'Products | Biogas Plants, Solar Panels, FRP Boats & More — Emerald Enterprises',
                'og_description'   => 'Browse Emerald Enterprises\' full product catalogue — from patented biogas technology and solar solutions to high-performance FRP boats and custom water storage products.',
                'og_image'         => null,
                'canonical'        => '/products',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],

            // ---------------------------------------------------------------
            // CONTACT PAGE
            // ---------------------------------------------------------------
            [
                'page_key'         => 'contact',
                'page_name'        => 'Contact Page',
                'title'            => 'Contact Emerald Enterprises | Get in Touch for Enquiries — Kochi, Kerala',
                'meta_description' => 'Contact Emerald Enterprises for product enquiries, pricing, and support. Visit us at Edakochi, Kochi, Kerala or call us at 8714704086. We\'re happy to assist with biogas plants, solar solutions, FRP boats, and more.',
                'meta_keywords'    => 'contact Emerald Enterprises, biogas enquiry Kerala, solar panel enquiry Kochi, FRP boat enquiry Kerala, Emerald Enterprises Kochi, Edakochi renewable energy',
                'meta_robots'      => 'index, follow',
                'og_type'          => 'website',
                'og_title'         => 'Contact Emerald Enterprises | Kochi, Kerala',
                'og_description'   => 'Get in touch with Emerald Enterprises at Edakochi, Kochi, Kerala. Send an enquiry for biogas plants, solar panels, FRP boats, or any of our renewable energy solutions.',
                'og_image'         => null,
                'canonical'        => '/contact',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],

            // ---------------------------------------------------------------
            // FAQ PAGE
            // ---------------------------------------------------------------
            [
                'page_key'         => 'faq',
                'page_name'        => 'Faq',
                'title'            => 'FAQ | Frequently Asked Questions — Emerald Enterprises Kerala',
                'meta_description' => 'Find answers to the most frequently asked questions about Emerald Enterprises\' products and services — including biogas plants, solar panels, FRP boats, installation, warranty, and maintenance in Kerala.',
                'meta_keywords'    => 'biogas plant FAQ Kerala, solar panel questions Kerala, FRP boat FAQ, Emerald Enterprises support, biogas maintenance, solar installation Kerala, renewable energy FAQ',
                'meta_robots'      => 'index, follow',
                'og_type'          => 'website',
                'og_title'         => 'FAQ | Frequently Asked Questions — Emerald Enterprises Kerala',
                'og_description'   => 'Have questions about our products or services? Browse our FAQ for quick answers on biogas plants, solar panels, FRP boats, maintenance, installation, and more.',
                'og_image'         => null,
                'canonical'        => '/faq',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],

            // ---------------------------------------------------------------
            // TERMS AND CONDITIONS PAGE
            // ---------------------------------------------------------------
            [
                'page_key'         => 'terms-and-conditions',
                'page_name'        => 'Terms and Conditions',
                'title'            => 'Terms and Conditions | Emerald Enterprises',
                'meta_description' => 'Read the terms and conditions governing the use of Emerald Enterprises\' website and services. Understand your rights and obligations as a customer or visitor.',
                'meta_keywords'    => 'Emerald Enterprises terms and conditions, website terms of use, legal policy Kerala',
                'meta_robots'      => 'noindex, follow',
                'og_type'          => 'website',
                'og_title'         => 'Terms and Conditions | Emerald Enterprises',
                'og_description'   => 'Review the terms and conditions for using Emerald Enterprises\' website and purchasing our products and services.',
                'og_image'         => null,
                'canonical'        => '/terms-and-conditions',
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ];

        // Use upsert to avoid duplicates on re-run (requires page_key to be unique in DB)
        foreach ($pages as $page) {
            DB::table('seo_settings')->updateOrInsert(
                ['page_key' => $page['page_key']],
                $page
            );
        }
    }
}