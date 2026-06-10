<?php
// database/seeders/FaqPageSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FaqPageSection;
use App\Models\FaqItem;

class FaqPageSeeder extends Seeder
{
    public function run()
    {
        // ============================================
        // 1. HERO SECTION
        // ============================================
        FaqPageSection::setSection('hero', [
            'heading' => 'Frequently Asked <br><span class="text-[#6CD4FF]">Questions</span>',
            'highlight_text' => 'Questions',
            'paragraph' => 'Got a question about our biogas plants, solar solutions, FRP boats, or services? Find clear answers below — or reach out to our team directly.',
            'breadcrumb_text' => 'FAQ',
            'meta_description' => 'Got questions about our biogas plants, solar solutions, FRP boats, or services? Find clear answers below or reach out to our team directly.',
            'image' => '',
        ]);

        // ============================================
        // 2. STATS SECTION
        // ============================================
        FaqPageSection::setSection('stats', [
            'stats' => [
                [
                    'icon' => 'bx-help-circle',
                    'text' => '20+ Questions answered'
                ],
                [
                    'icon' => 'bx-categories',
                    'text' => '5 Categories'
                ],
                [
                    'icon' => 'bx-headphone-alt',
                    'text' => 'Live support available'
                ]
            ]
        ]);

        // ============================================
        // 3. CTA SECTION
        // ============================================
        FaqPageSection::setSection('cta', [
            'heading' => "Still have questions?",
            'paragraph' => "Our team is ready to help you with any questions about our products and services.",
            'button_text' => 'Contact Us',
            'button_link' => '/contact',
            'image' => '',
        ]);

        // ============================================
        // 4. FAQ ITEMS - BIOGAS CATEGORY
        // ============================================
        
        // Biogas FAQ Items (6 items)
        $biogasItems = [
            [
                'category' => 'biogas',
                'question' => 'What is a biogas plant and how does it work?',
                'answer' => 'A biogas plant converts organic waste — such as food scraps, cow dung, or agricultural residue — into biogas, a clean renewable fuel used for cooking, heating, or power generation. Inside an airtight tank, anaerobic bacteria break down the waste, releasing a methane-rich gas that can be directly piped to stoves or generators, and a nutrient-rich slurry that works as an excellent organic fertilizer.',
                'order' => 1,
                'status' => true
            ],
            [
                'category' => 'biogas',
                'question' => 'What types of waste can be fed into the biogas plant?',
                'answer' => 'Our biogas plants can process a wide variety of organic material including kitchen food waste, vegetable peels, cow and poultry dung, fish waste, agricultural crop residue, and wastewater sludge. Non-organic materials like plastic, glass, or metals should never be fed into the plant.',
                'order' => 2,
                'status' => true
            ],
            [
                'category' => 'biogas',
                'question' => 'How much gas does the plant produce per day?',
                'answer' => 'Gas output depends on the plant capacity and the type/quantity of waste input. As a general guideline, 1 kg of food waste produces approximately 100–150 litres of biogas, which can fuel a standard burner for 30–45 minutes. Our team can help you choose the right plant size based on your household or institutional waste volume.',
                'order' => 3,
                'status' => true
            ],
            [
                'category' => 'biogas',
                'question' => 'How long does installation take, and what is required?',
                'answer' => 'For portable biogas plants, installation typically takes 1–2 days and requires a flat surface with access to water and organic waste. Fixed dome plants may take 3–7 days depending on the size and site preparation required. Our team handles the complete installation and provides hands-on training on plant operation and maintenance.',
                'order' => 4,
                'status' => true
            ],
            [
                'category' => 'biogas',
                'question' => 'Is Emerald\'s biogas plant patented?',
                'answer' => 'Yes. Emerald Enterprises is the one and only company in India holding a patent on the Level Model High-Tech Biogas Plant. This patented design offers superior gas retention, easier maintenance, and higher efficiency compared to conventional dome-type plants.',
                'order' => 5,
                'status' => true
            ],
            [
                'category' => 'biogas',
                'question' => 'Are government subsidies available for biogas plants?',
                'answer' => 'Yes. As an authorised service provider for ANERT (Agency for New and Renewable Energy Research and Technology) and the Suchitwa Mission Kerala, we assist customers in applying for available government subsidies. Subsidy eligibility depends on the plant size, location, and current government scheme guidelines. Contact us for the latest information.',
                'order' => 6,
                'status' => true
            ],
        ];

        // Boats FAQ Items (4 items)
        $boatsItems = [
            [
                'category' => 'boats',
                'question' => 'What materials are your boats made from?',
                'answer' => 'All our boats are manufactured using high-grade Fibre Reinforced Plastic (FRP) with Isophthalic resin and Isophthalic gelcoat. This material combination provides excellent strength-to-weight ratio, corrosion resistance, UV stability, and a long operational lifespan — making it ideal for Kerala\'s backwaters, lakes, rivers, and coastal waters.',
                'order' => 7,
                'status' => true
            ],
            [
                'category' => 'boats',
                'question' => 'Can I customise the size, colour, or seating of my boat?',
                'answer' => 'Absolutely. We offer customisation for hull length, seating capacity (6, 8, or 10 seats for speed boats), colour scheme, interior layout, and motor type. Our design team will work with you to finalise specifications before manufacturing begins. Lead time for custom orders is typically 3–6 weeks depending on complexity.',
                'order' => 8,
                'status' => true
            ],
            [
                'category' => 'boats',
                'question' => 'What engine options are available for the speed boat?',
                'answer' => 'Our standard speed boats use an OBM (Outboard Motor) with a maximum engine capacity of 115 HP. We can accommodate different engine brands and capacities based on your intended use — recreational, commercial, or rescue operations. Transportation of the boat to your location will be charged separately.',
                'order' => 9,
                'status' => true
            ],
            [
                'category' => 'boats',
                'question' => 'Do your boats come with a warranty?',
                'answer' => 'Yes. All Emerald boats come with a manufacturer\'s warranty covering structural integrity and FRP workmanship. Engine warranties are subject to the respective motor manufacturer\'s terms. Our after-sales service team is available across Kerala for maintenance, repairs, and spare parts support.',
                'order' => 10,
                'status' => true
            ],
        ];

        // Solar FAQ Items (3 items)
        $solarItems = [
            [
                'category' => 'solar',
                'question' => 'What types of solar panels does Emerald supply?',
                'answer' => 'We supply both monocrystalline and polycrystalline solar panels suited for rooftop installations, ground-mounted systems, and off-grid setups. All panels are ANERT-approved and sourced from reputable manufacturers. We also offer solar water heaters in flat-plate and evacuated tube configurations.',
                'order' => 11,
                'status' => true
            ],
            [
                'category' => 'solar',
                'question' => 'How much can I save on my electricity bill with solar panels?',
                'answer' => 'Savings depend on your system size, consumption pattern, and local tariff rates. Typically, a well-sized residential solar system in Kerala can offset 70–100% of daytime electricity usage, resulting in significant monthly bill reductions. We provide a free site assessment and energy audit to give you an accurate savings estimate.',
                'order' => 12,
                'status' => true
            ],
            [
                'category' => 'solar',
                'question' => 'What maintenance do solar panels require?',
                'answer' => 'Solar panels require very little maintenance — primarily periodic cleaning to remove dust and bird droppings, which can reduce output by 10–20%. We recommend a professional inspection once a year to check connections, inverter performance, and mounting integrity. Our team offers annual maintenance contracts for complete peace of mind.',
                'order' => 13,
                'status' => true
            ],
        ];

        // FRP FAQ Items (3 items)
        $frpItems = [
            [
                'category' => 'frp',
                'question' => 'What FRP products other than boats does Emerald make?',
                'answer' => 'Beyond boats, our FRP product range includes fish tanks for aquaculture, tail harvesting rainwater storage tanks, fiberglass doors, septic tanks, and fully custom fabricated structures. All products are manufactured at our Edakochi facility using the same high-grade FRP materials used in our marine products.',
                'order' => 14,
                'status' => true
            ],
            [
                'category' => 'frp',
                'question' => 'Are your FRP fish tanks food-safe?',
                'answer' => 'Yes. Our FRP fish tanks are manufactured using food-grade, non-toxic resin systems. The smooth interior surface prevents biofilm and algae buildup, and the tanks are completely corrosion-free — ideal for fresh water fish farming, prawn culture, and ornamental fish breeding. We supply in capacities from 500 litres to over 20,000 litres.',
                'order' => 15,
                'status' => true
            ],
            [
                'category' => 'frp',
                'question' => 'How durable are fiberglass doors compared to wood or steel?',
                'answer' => 'FRP doors significantly outperform wood and steel in Kerala\'s humid, coastal climate. They are completely termite-proof, rust-proof, warp-resistant, and require zero painting or polishing over their lifespan. They maintain their structural integrity and surface finish for 20+ years even under heavy monsoon exposure.',
                'order' => 16,
                'status' => true
            ],
        ];

        // General FAQ Items (4 items)
        $generalItems = [
            [
                'category' => 'general',
                'question' => 'Is Emerald Enterprises ISO certified?',
                'answer' => 'Yes. Emerald Enterprises is an ISO-certified company and an authorised service provider for ANERT and the Suchitwa Mission Kerala. We also hold a patent on the Level Model High-Tech Biogas Plant — the only company in India to do so — underscoring our commitment to quality and innovation.',
                'order' => 17,
                'status' => true
            ],
            [
                'category' => 'general',
                'question' => 'Where is Emerald Enterprises located and where do you deliver?',
                'answer' => 'Our manufacturing facility and main office are located at Door No. 16/1435, VAT Road, Edakochi, Kochi, Kerala 682010. We serve customers across Kerala for installation and after-sales support. Wholesale supplies of products like biogas plants and FRP items can be shipped to other states; transportation charges will apply.',
                'order' => 18,
                'status' => true
            ],
            [
                'category' => 'general',
                'question' => 'How do I place an order or get a price quote?',
                'answer' => 'You can contact us via phone at <strong>+91 87147 04086</strong>, email us at <strong>emeraldfrp2013@gmail.com</strong>, or fill out the enquiry form on our Contact page. Our team will reach out within 24 hours to discuss your requirements and provide a detailed quotation. You can also use the WhatsApp button on our website for a faster response.',
                'order' => 19,
                'status' => true
            ],
            [
                'category' => 'general',
                'question' => 'Do you offer after-sales service and maintenance?',
                'answer' => 'Yes. We provide comprehensive after-sales support including installation supervision, user training, periodic maintenance visits, and spare parts supply for all our products — biogas plants, solar systems, and FRP products. Our Kerala-wide service network ensures timely support wherever you are in the state.',
                'order' => 20,
                'status' => true
            ],
        ];

        // ============================================
        // 5. INSERT ALL FAQ ITEMS
        // ============================================
        
        // Clear existing items to avoid duplicates (optional - comment out if you want to keep existing)
        FaqItem::truncate();
        
        // Insert all items
        $allItems = array_merge($biogasItems, $boatsItems, $solarItems, $frpItems, $generalItems);
        
        foreach ($allItems as $item) {
            FaqItem::create($item);
        }
        
        // Output message for console
        $this->command->info('FAQ Page seeded successfully!');
        $this->command->info('Total FAQ items: ' . count($allItems));
        $this->command->info('Categories: Biogas (' . count($biogasItems) . '), Boats (' . count($boatsItems) . '), Solar (' . count($solarItems) . '), FRP (' . count($frpItems) . '), General (' . count($generalItems) . ')');
    }
}