<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutPageSection;

class AboutPageSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────────
        //  1. HERO SECTION
        // ─────────────────────────────────────────────
        AboutPageSection::setSection('hero', [
            'heading'        => 'About',
            'highlight_text' => 'EMERALD ENTERPRISES',
            'paragraph'      => 'Pioneers in renewable energy and FRP solutions, known for patented biogas technology and trusted service across Kerala.',
            'image'          => '',   // upload via admin panel to replace
        ]);

        // ─────────────────────────────────────────────
        //  2. ABOUT BODY SECTION
        // ─────────────────────────────────────────────
        AboutPageSection::setSection('about', [
            'heading'     => 'Sustainable Solutions. Advanced Technology.',
            'paragraph_1' => 'Emerald Enterprises is focused on Renewable Energy Sector & fiberglass industry. Being an ISO Certified company and Service provider of Suchitwa mission Kerala and ANERT. We engaged in manufacturing and wholesale supplies of Portable & fixed Biogas plants, Tail harvesting water tank, Fish tanks, Solar panel, Solar water heater, Fiberglass doors, FRP Multipurpose boats.',
            'paragraph_2' => 'We earned a well admired name in the domain of fiber glass industry by introducing and upgrading our current product with technological innovation. Emerald Enterprises is the one and only company having patent on Level model high tech biogas plant India.',
            'image'       => '',   // upload via admin panel to replace
        ]);

        // ─────────────────────────────────────────────
        //  3. CORE VALUES SECTION
        //
        //  'icon' paths point to the existing static assets
        //  already on disk. Admin can later replace each
        //  one with an uploaded file via the panel.
        // ─────────────────────────────────────────────
        AboutPageSection::setSection('core_values', [
            'section_heading' => 'Core Values',
            'cards'           => [
                [
                    'title' => 'Quality',
                    'icon'  => 'frontend/assets/icons/quality.webp',
                ],
                [
                    'title' => 'Transparent & Honesty',
                    'icon'  => 'frontend/assets/icons/transparent_honesty.webp',
                ],
                [
                    'title' => 'Quality of Workmanship',
                    'icon'  => 'frontend/assets/icons/quality_of_workmanship.webp',
                ],
                [
                    'title' => 'Innovative Thinking',
                    'icon'  => 'frontend/assets/icons/innovative_thinking.webp',
                ],
                [
                    'title' => 'Integrity',
                    'icon'  => 'frontend/assets/icons/integrity.webp',
                ],
                [
                    'title' => 'Reliability',
                    'icon'  => 'frontend/assets/icons/reliability.webp',
                ],
                [
                    'title' => 'Affordability',
                    'icon'  => 'frontend/assets/icons/affordability.webp',
                ],
            ],
        ]);

        // ─────────────────────────────────────────────
        //  4. MISSION SECTION
        // ─────────────────────────────────────────────
        AboutPageSection::setSection('mission', [
            'heading'   => 'Driving Our Mission',
            'paragraph' => 'We regard our work ethics in highest nature, to be productive and pro-active in our projects to be accountable for all work undertaken by Emerald Enterprises. We pride ourselves in quality that speaks for itself without compromising safety and reliability. We respect that each project and further maintenance.',
            'image'     => '',   // upload via admin panel to replace
        ]);

        // ─────────────────────────────────────────────
        //  5. EXPERTISE / CREDENTIALS SECTION
        //
        //  Logo paths point to existing static assets.
        //  Admin can replace or add more via the panel.
        // ─────────────────────────────────────────────
        AboutPageSection::setSection('expertise', [
            'section_heading' => 'Our Credentials & Expertise',
            'description'     => 'Emerald Enterprises has over 10 Years experience in the Fiber Glass field and is providing services to the following organizations.',
            'logos'           => [
                ['image' => 'frontend/assets/icons/anert.webp'],
                ['image' => 'frontend/assets/icons/bmcert.webp'],
                ['image' => 'frontend/assets/icons/government.webp'],
                ['image' => 'frontend/assets/icons/iaf.webp'],
                ['image' => 'frontend/assets/icons/clean.webp'],
            ],
        ]);

        $this->command->info('About page sections seeded successfully.');
    }
}