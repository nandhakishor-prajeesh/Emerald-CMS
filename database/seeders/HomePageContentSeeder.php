<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomePageSection;

class HomePageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ==================== HERO SECTION ====================
        HomePageSection::setSection('hero', [
            'slides' => [
                [
                    'headline' => 'Speed Meets Precision On Every Wave',
                    'button_link' => 'products.html?cat=boats',
                    'gradient' => 'linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%)',
                    'circle_back' => 'radial-gradient(50% 50% at 50% 50%, #FFFFFF 0%, rgba(255, 255, 255, 0) 100%)',
                    'button_color' => '#6cd4ffcc',
                    'image' => 'assets/images/Speed_boat.webp'
                ],
                [
                    'headline' => 'Nature Meets Energy In Every Cycle',
                    'button_link' => 'products.html?cat=biogas',
                    'gradient' => 'linear-gradient(180deg, #A0FFC3 0%, #1B5A02 100%)',
                    'circle_back' => 'radial-gradient(50% 50% at 50% 50%, #EEF980 0%, rgba(238, 249, 128, 0) 100%)',
                    'button_color' => '#fccb00cc',
                    'image' => 'assets/images/BIOGAS_PLANT2.webp'
                ],
                [
                    'headline' => 'Clean Energy from Nature\'s Light',
                    'button_link' => 'products.html?cat=solar',
                    'gradient' => 'linear-gradient(0deg, #05168E 0%, #D3E3FF 100%)',
                    'circle_back' => 'radial-gradient(50% 50% at 50% 50%, #A5E5FF 0%, rgba(165, 229, 255, 0) 100%)',
                    'button_color' => '#a5e5ffcc',
                    'image' => 'assets/images/solar_panel_banner.webp'
                ],
                [
                    'headline' => 'Nature Brings Warmth in Every Drop',
                    'button_link' => 'products.html?cat=solar',
                    'gradient' => 'linear-gradient(0deg, #44527D 0%, #D5D5D5 100%)',
                    'circle_back' => 'radial-gradient(50% 50% at 50% 50%, #A7A7A7 0%, rgba(167, 167, 167, 0) 100%)',
                    'button_color' => '#a6a6a6cc',
                    'image' => 'assets/images/solar_water_heater_banner.webp'
                ],
                [
                    'headline' => 'Eco Adventure in Every Pedal',
                    'button_link' => 'products.html?cat=boats',
                    'gradient' => 'linear-gradient(0deg, #FCDD62 0%, #FFF5CF 100%)',
                    'circle_back' => 'radial-gradient(50% 50% at 50% 50%, #F5CF30 0%, rgba(245, 207, 48, 0) 100%)',
                    'button_color' => '#f5cd2ecc',
                    'image' => 'assets/images/pedal_boat_banner.webp'
                ],
                [
                    'headline' => 'Adventure Meets Nature in Every Stroke',
                    'button_link' => 'products.html?cat=boats',
                    'gradient' => 'linear-gradient(0deg, #CC7A01 0%, #FFF1DD 100%)',
                    'circle_back' => 'radial-gradient(50% 50% at 50% 50%, #A43F24 0%, rgba(164, 63, 36, 0) 100%)',
                    'button_color' => '#a44024cc',
                    'image' => 'assets/images/kayak_banner.webp'
                ]
            ]
        ]);

        // ==================== ABOUT SECTION ====================
        HomePageSection::setSection('about', [
            'heading' => 'Made with Care.',
            'heading_highlight' => 'Built for You.',
            'paragraph_1' => 'Welcome to Emerald Enterprises! We are a leading company in the Renewable Energy and Fiberglass industries. With a focus on providing innovative and sustainable solutions, we have established ourselves as a trusted provider of high-quality products and services.',
            'paragraph_2' => 'As an ISO Certified company and a Service provider for the Suchitwa Mission in Kerala and ANERT, we are dedicated to meeting the highest standards of quality and performance. We specialize in manufacturing and wholesale supplies of portable and fixed biogas plants, tail harvesting water tanks, fish tanks, solar panels, solar water heaters, fiberglass doors, and FRP multipurpose boats. Our products are designed to meet the demands of a changing world, providing reliable and cost-effective solutions for a wide range of applications.',
            'image' => 'assets/images/about-section_image.webp'
        ]);

        // ==================== PRODUCTS SECTION ====================
        HomePageSection::setSection('products', [
            'section_label' => 'Products',
            'heading' => 'Expertise That Drives Both Energy and Adventure',
            // Note: Product cards are managed separately in products table
            // This section only stores the heading content
        ]);

        // ==================== WHY CHOOSE US SECTION ====================
        HomePageSection::setSection('why_choose_us', [
            'section_label' => 'Why Choose Us',
            'heading' => 'Innovative Solutions for a Sustainable Future',
            'description' => 'At Emerald Enterprises, we combine years of experience, advanced technology, and a deep commitment to quality. Whether you\'re choosing a biogas system for your energy needs or a boat built for performance and safety — we ensure reliability, durability, and complete customer satisfaction.',
            'cards' => [
                [
                    'title' => 'Engineering Excellence',
                    'text' => 'Our team designs and manufactures with precision, using high-grade materials and modern techniques to ensure long-lasting performance.',
                    'icon' => 'assets/icons/engineering_excellence.webp'
                ],
                [
                    'title' => 'Sustainability at the Core',
                    'text' => 'Every biogas system and boat is built with eco-friendly principles, reducing carbon impact and promoting cleaner living.',
                    'icon' => 'assets/icons/sustainability_at_the_core.webp'
                ],
                [
                    'title' => 'Custom-Built Solutions',
                    'text' => 'We understand that every customer has unique requirements — that\'s why we tailor every product, from plant capacity to boat design, to suit your exact needs.',
                    'icon' => 'assets/icons/custom_built_solutions.webp'
                ],
                [
                    'title' => 'ISO Certified Quality',
                    'text' => 'As an ISO certified company and an authorised service provider for Suchitwa Mission Kerala and ANERT, every product we deliver meets rigorous national quality standards.',
                    'icon' => 'assets/icons/integrity.webp'
                ],
                [
                    'title' => '10+ Years of Expertise',
                    'text' => 'With over a decade of hands-on experience in the fiberglass and renewable energy industries, we bring proven knowledge and trusted craftsmanship to every project we undertake.',
                    'icon' => 'assets/icons/reliability.webp'
                ],
                [
                    'title' => 'Affordable & Accessible',
                    'text' => 'We believe clean energy and quality products should be within everyone\'s reach. Our competitive pricing and flexible options make sustainable living accessible for homes, farms, and institutions alike.',
                    'icon' => 'assets/icons/affordability.webp'
                ]
            ]
        ]);

        // ==================== TESTIMONIALS SECTION ====================
        HomePageSection::setSection('testimonials', [
            'section_label' => 'Testimonials',
            'heading' => 'What Our Customers Say',
            'description' => 'Our clients\' satisfaction is our greatest achievement. Here\'s what they say about their experience with Emerald Enterprises.',
            'items' => [
                [
                    'quote' => 'Our biogas plant from Emerald Enterprises has been a game changer for our farm. We\'ve cut our LPG costs completely and the slurry works beautifully as fertiliser. The installation team was professional and the after-sales support is outstanding.',
                    'author' => 'Ravi Kumar',
                    'role' => 'Farm Owner – Thrissur, Kerala'
                ],
                [
                    'quote' => 'We purchased two speed boats from Emerald for our resort on Vembanad Lake. The build quality is exceptional — strong, lightweight, and beautifully finished. Our guests love the experience and the boats have required zero major maintenance in two years.',
                    'author' => 'Anoop Mathew',
                    'role' => 'Resort Manager – Kumarakom, Kerala'
                ],
                [
                    'quote' => 'As a Suchitwa Mission partner, we\'ve installed Emerald\'s biogas units across multiple households in our district. The technology is reliable, the plants are easy to maintain, and the communities are genuinely benefiting from clean energy every single day.',
                    'author' => 'Sreeja Nair',
                    'role' => 'District Coordinator – Ernakulam, Kerala'
                ]
            ]
        ]);

        // ==================== FAQ SECTION ====================
        HomePageSection::setSection('faq', [
            'section_label' => 'Frequently Asked Questions',
            'heading' => 'Do You Have Any Questions?',
            'description' => 'Find answers to common questions about our biogas solutions and services.',
            'items' => [
                [
                    'question' => 'What is a biogas plant and how does it work?',
                    'answer' => 'A biogas plant converts organic waste — such as food scraps, cow dung, or agricultural residue — into biogas, a clean and renewable fuel used for cooking, heating, or electricity generation. At Emerald Enterprises, our patented Level Model High-Tech Biogas Plants use an airtight digester tank where anaerobic bacteria break down the organic matter, producing methane-rich biogas and nutrient-rich organic slurry that can be used as natural fertiliser.'
                ],
                [
                    'question' => 'What materials are your boats made from?',
                    'answer' => 'All our boats — including Speed Boats, Pedal Boats, Row Boats, and Kayaks — are crafted from high-grade Fibre Reinforced Plastic (FRP). FRP is lightweight yet exceptionally strong, resistant to corrosion, saltwater, and UV exposure, making it ideal for Kerala\'s waterways and coastal environments. Each vessel is manufactured with precision engineering to ensure safety, durability, and long service life.'
                ],
                [
                    'question' => 'Can I customize my boat?',
                    'answer' => 'Yes! Emerald Enterprises offers custom-built boat solutions tailored to your specific requirements. You can customise seating capacity, hull dimensions, colour, finish, and onboard fittings. Whether you need a boat for tourism, recreation, fishing, or institutional use, our team will work closely with you to design and manufacture a vessel that perfectly suits your needs and budget.'
                ],
                [
                    'question' => 'How long does installation take?',
                    'answer' => 'Installation timelines vary depending on the product type and site conditions. A standard portable biogas plant can typically be installed within 1–2 days, while larger fixed or industrial biogas systems may take 3–7 days. Boat deliveries are coordinated based on your location and order specifications. Our experienced installation team ensures minimal disruption and a smooth handover process at every site.'
                ]
            ]
        ]);

        $this->command->info('Home page content seeded successfully!');
    }
}