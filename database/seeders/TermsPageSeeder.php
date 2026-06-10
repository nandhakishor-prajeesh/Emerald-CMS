<?php
// database/seeders/TermsPageSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TermsPageSection;
use App\Models\TermsItem;

class TermsPageSeeder extends Seeder
{
    public function run()
    {
        // ============================================
        // 1. HERO SECTION
        // ============================================
        TermsPageSection::setSection('hero', [
            'heading' => 'Terms &',
            'highlight_text' => 'Conditions',
            'paragraph' => 'Please read these terms carefully before using our products and services. By engaging with Emerald Enterprises, you agree to be bound by the following terms.',
            'last_updated' => 'January 2025',
            'meta_description' => 'Please read these terms carefully before using our products and services. By engaging with Emerald Enterprises, you agree to be bound by the following terms.',
            'image' => '',
        ]);

        // ============================================
        // 2. INTRO SECTION
        // ============================================
        TermsPageSection::setSection('intro', [
            'content' => '<p>Welcome to Emerald Enterprises. These Terms and Conditions govern your use of our website and the purchase of our products including Biogas Plants, FRP Boats, Solar Panels, and related services. By accessing our website or placing an order, you accept these terms in full.</p>'
        ]);

        // ============================================
        // 3. QUESTIONS CARD SECTION
        // ============================================
        TermsPageSection::setSection('questions_card', [
            'heading' => 'Have Questions?',
            'paragraph' => 'If you have any questions about these Terms & Conditions or require clarification on any clause, our team is ready to help.',
            'email' => 'emeraldfrp2013@gmail.com',
            'phone' => '8714704086',
            'address' => 'Door no:16/1435, VAT Rd, Edakochi, Kochi, Kerala 682010',
            'button_text' => 'Contact Us',
            'button_link' => '/contact',
            'image' => '',
        ]);

        // ============================================
        // 4. COMMITMENT CARD SECTION
        // ============================================
        TermsPageSection::setSection('commitment_card', [
            'icon' => 'bx-check-shield',
            'heading' => 'Our Commitment',
            'paragraph' => 'As an ISO Certified company and a registered service provider of <strong>Suchitwa Mission Kerala</strong> and <strong>ANERT</strong>, we are committed to transparency, quality, and customer satisfaction in everything we do.',
            'badges' => ['ISO Certified', 'ANERT Partner', 'Patent Holder'],
        ]);

        // ============================================
        // 5. TERMS ITEMS (11 items as per HTML)
        // ============================================
        
        $termsItems = [
            [
                'title' => 'Acceptance of Terms',
                'content' => '<p>By accessing the Emerald Enterprises website at <strong>emeraldenterprisesindia.com</strong> or by purchasing any of our products or services, you confirm that you are at least 18 years of age and have the legal authority to enter into this agreement on behalf of yourself or your organisation.</p><p>If you do not agree with any part of these terms, you must discontinue use of our website and services immediately. Continued use of the website following any changes to these terms constitutes your acceptance of those changes.</p>',
                'order' => 1,
                'status' => true
            ],
            [
                'title' => 'Products & Services',
                'content' => '<p>Emerald Enterprises manufactures and supplies the following product categories:</p><ul><li>Portable and Fixed Biogas Plants (including patented Level Model High-Tech Biogas Plants)</li><li>FRP Multipurpose Boats including Speed Boats, Pedal Boats, Row Boats, and Kayaks</li><li>Solar Panels and Solar Water Heaters</li><li>Fiberglass Doors, FRP Fish Tanks, and other FRP products</li></ul><p>All product specifications, capacities, and dimensions listed on our website or in promotional materials are subject to change without prior notice. We reserve the right to discontinue any product at any time. Images shown may differ slightly from the actual product delivered.</p>',
                'order' => 2,
                'status' => true
            ],
            [
                'title' => 'Orders & Payments',
                'content' => '<p>All orders placed through enquiry forms, telephone, email, or in-person are subject to acceptance and availability. An order is confirmed only upon written acknowledgment from Emerald Enterprises.</p><ul><li>Payment terms will be communicated at the time of order confirmation.</li><li>For custom-manufactured products, an advance payment may be required before production commences.</li><li>Prices are quoted in Indian Rupees (INR) and are exclusive of applicable taxes (GST) unless otherwise stated.</li><li>Emerald Enterprises reserves the right to revise pricing without prior notice. Confirmed order prices will not be changed.</li></ul><div class="terms-callout" style="margin-top: 12px;"><p>For bulk or institutional orders (Government, ANERT, Suchitwa Mission), special pricing agreements shall be governed by a separate quotation and contract.</p></div>',
                'order' => 3,
                'status' => true
            ],
            [
                'title' => 'Delivery & Installation',
                'content' => '<p>Delivery timelines are estimated and may vary depending on product type, order quantity, and site conditions. Emerald Enterprises will communicate estimated delivery schedules at the time of order confirmation.</p><ul><li>The customer is responsible for ensuring site readiness before the scheduled installation date.</li><li>Risk of loss or damage passes to the customer upon delivery to the site or agreed handover point.</li><li>Installation services are provided where specified in the agreement. Additional charges may apply for installations in remote or inaccessible locations.</li><li>Delays caused by factors outside our control (weather, government regulations, force majeure) shall not be grounds for cancellation or penalties.</li></ul>',
                'order' => 4,
                'status' => true
            ],
            [
                'title' => 'Warranty & After-Sales Service',
                'content' => '<p>Emerald Enterprises warrants its products to be free from manufacturing defects for a period as specified in the product documentation. The warranty covers defects in materials and workmanship under normal use conditions.</p><p><strong>The warranty does not cover:</strong></p><ul><li>Damage caused by improper installation, misuse, neglect, or accidents.</li><li>Normal wear and tear, or damage due to natural disasters.</li><li>Modifications or repairs made by unauthorised personnel.</li><li>Consumable parts such as seals, gaskets, or fittings unless failure is due to manufacturing defect.</li></ul><p>Warranty claims must be submitted in writing to our service team within the warranty period. Our ISO certification ensures all after-sales service is carried out to the highest standards.</p>',
                'order' => 5,
                'status' => true
            ],
            [
                'title' => 'Returns & Cancellations',
                'content' => '<p>Due to the custom and made-to-order nature of our products, returns and cancellations are subject to the following conditions:</p><ul><li>Cancellations must be submitted in writing before production has commenced. Orders cancelled after production has started may attract a cancellation fee.</li><li>Returns will only be accepted in the case of manufacturing defects or incorrect product delivery verified by our team.</li><li>Returned products must be unused, in original condition, and returned within 7 days of delivery with prior written authorisation.</li><li>Refunds, if applicable, will be processed within 15–21 working days of return verification.</li></ul>',
                'order' => 6,
                'status' => true
            ],
            [
                'title' => 'Intellectual Property',
                'content' => '<p>Emerald Enterprises holds a <strong>registered patent on the Level Model High-Tech Biogas Plant</strong> — making us the only company in India with this patent. All intellectual property, including but not limited to product designs, patents, trademarks, logos, website content, and technology, is the exclusive property of Emerald Enterprises.</p><ul><li>No content from this website may be reproduced, distributed, or used for commercial purposes without prior written consent.</li><li>Unauthorised replication of our patented biogas technology or boat designs is strictly prohibited and actionable under Indian IP law.</li><li>All trademarks and brand names appearing on this site belong to their respective owners.</li></ul>',
                'order' => 7,
                'status' => true
            ],
            [
                'title' => 'Limitation of Liability',
                'content' => '<p>To the maximum extent permitted by applicable law, Emerald Enterprises shall not be liable for any indirect, incidental, consequential, or punitive damages arising from the use of our products or services, including but not limited to:</p><ul><li>Loss of profits, revenue, data, or business opportunities.</li><li>Personal injury or property damage arising from misuse of products.</li><li>Any claim arising from third-party actions or events beyond our reasonable control.</li></ul><p>Our total liability in any matter arising out of or related to these terms shall not exceed the amount paid for the specific product or service giving rise to the claim.</p>',
                'order' => 8,
                'status' => true
            ],
            [
                'title' => 'Privacy & Data Protection',
                'content' => '<p>Emerald Enterprises is committed to protecting your personal information. Any personal data collected through our website (contact forms, enquiries) is used solely for responding to your enquiries, processing orders, and improving our services.</p><ul><li>We do not sell, rent, or share your personal data with third parties for marketing purposes.</li><li>Data is stored securely and handled in accordance with applicable Indian data protection laws.</li><li>You may request deletion or correction of your personal data by contacting us at <strong>emeraldfrp2013@gmail.com</strong>.</li></ul>',
                'order' => 9,
                'status' => true
            ],
            [
                'title' => 'Governing Law & Jurisdiction',
                'content' => '<p>These Terms and Conditions shall be governed by and construed in accordance with the laws of India. Any disputes arising out of or in connection with these terms shall be subject to the exclusive jurisdiction of the courts in <strong>Ernakulam, Kerala, India</strong>.</p><p>We encourage any disputes or concerns to be first resolved through direct communication with our team at <strong>emeraldfrp2013@gmail.com</strong> or by calling <strong>8714704086</strong>.</p>',
                'order' => 10,
                'status' => true
            ],
            [
                'title' => 'Amendments to Terms',
                'content' => '<p>Emerald Enterprises reserves the right to modify these Terms and Conditions at any time without prior notice. Updated terms will be posted on this page with a revised "Last Updated" date. It is your responsibility to review these terms periodically.</p><p>Continued use of our website or services following any amendments constitutes your acceptance of the revised terms.</p>',
                'order' => 11,
                'status' => true
            ],
        ];

        // Clear existing items (optional - comment out if you want to keep existing)
        TermsItem::truncate();
        
        // Insert all terms items
        foreach ($termsItems as $item) {
            TermsItem::create($item);
        }

        // Output message for console
        $this->command->info('Terms & Conditions page seeded successfully!');
        $this->command->info('Total terms items: ' . count($termsItems));
        $this->command->info('Sections: Hero, Intro, Questions Card, Commitment Card');
    }
}