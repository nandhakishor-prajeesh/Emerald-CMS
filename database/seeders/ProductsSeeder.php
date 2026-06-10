<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // ── Category IDs (already in DB) ────────────────────────────────────
        // 1 = Biogas | 2 = Solar | 3 = Boats | 4 = FRP Products

        // ════════════════════════════════════════════════════════════════════
        // PRODUCTS
        // ════════════════════════════════════════════════════════════════════
        $products = [

            // ── 1. Floating Biogas Plant ─────────────────────────────────
            [
                'id'                => null,
                'category_id'       => 1,
                'name'              => 'Floating Biogas Plant',
                'slug'              => 'floating-biogas-plant',
                'short_description' => 'Compact. Efficient. Eco-Friendly.',
                'description'       => "Floating type biogas system is specifically designed to convert organic waste materials into biogas. The system is made up of a floating platform that is anchored to the shore or a pier, and is equipped with a digester tank where the waste is processed. The floating platform allows for easy access to the system for maintenance and harvesting of the biogas produced. The system can process a wide range of organic materials such as agricultural waste, food waste, and sewage, and can be customized to meet the specific needs of the facility. The system is made of durable and corrosion-resistant materials, ensuring a long lifespan. The biogas produced can be used for various applications such as power generation, heating, and cooking.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',  'label' => 'FRP Material'],
                    ['icon' => 'bx bx-water', 'label' => 'Floating Type'],
                    ['icon' => 'bx bx-leaf',  'label' => 'Eco-Friendly'],
                ],
                // Variant product – each model is a variant with specs
                'variants' => [
                    [
                        'name'       => '0.5m³ Water Jacket Model',
                        'price'      => null,
                        'price_note' => null,
                        'specs' => [
                            ['group' => 'General', 'key' => 'Diameter × Height',   'value' => '75 cm × 75 cm'],
                            ['group' => 'General', 'key' => 'Starting Cow Dung',   'value' => '125 kg'],
                            ['group' => 'General', 'key' => 'Digester Volume',     'value' => '320 L'],
                            ['group' => 'General', 'key' => 'Gas Holder Volume',   'value' => '180 L'],
                            ['group' => 'General', 'key' => 'Gas Production / Day','value' => '45 min'],
                            ['group' => 'General', 'key' => 'Output Slurry / Day', 'value' => '1.5 ltr'],
                            ['group' => 'General', 'key' => 'Waste Input / Day',   'value' => '2.5 kg'],
                        ],
                    ],
                    [
                        'name'       => '0.75m³ Water Jacket Model',
                        'price'      => null,
                        'price_note' => null,
                        'specs' => [
                            ['group' => 'General', 'key' => 'Diameter × Height',   'value' => '85 cm × 85 cm'],
                            ['group' => 'General', 'key' => 'Starting Cow Dung',   'value' => '150 kg'],
                            ['group' => 'General', 'key' => 'Digester Volume',     'value' => '530 L'],
                            ['group' => 'General', 'key' => 'Gas Holder Volume',   'value' => '220 L'],
                            ['group' => 'General', 'key' => 'Gas Production / Day','value' => '1 hr – 1.30 hr'],
                            ['group' => 'General', 'key' => 'Output Slurry / Day', 'value' => '3 ltr'],
                            ['group' => 'General', 'key' => 'Waste Input / Day',   'value' => '5 kg'],
                        ],
                    ],
                    [
                        'name'       => '1m³ Water Jacket Model',
                        'price'      => null,
                        'price_note' => null,
                        'specs' => [
                            ['group' => 'General', 'key' => 'Diameter × Height',   'value' => '1 Mtr × 90 cm'],
                            ['group' => 'General', 'key' => 'Starting Cow Dung',   'value' => '200 kg'],
                            ['group' => 'General', 'key' => 'Digester Volume',     'value' => '700 L'],
                            ['group' => 'General', 'key' => 'Gas Holder Volume',   'value' => '300 L'],
                            ['group' => 'General', 'key' => 'Gas Production / Day','value' => '2 hrs'],
                            ['group' => 'General', 'key' => 'Output Slurry / Day', 'value' => '5 ltr'],
                            ['group' => 'General', 'key' => 'Waste Input / Day',   'value' => '7.5 kg'],
                        ],
                    ],
                    [
                        'name'       => '1.5m³ Water Jacket Model',
                        'price'      => null,
                        'price_note' => null,
                        'specs' => [
                            ['group' => 'General', 'key' => 'Diameter × Height',   'value' => '1.15 m × 120 cm'],
                            ['group' => 'General', 'key' => 'Starting Cow Dung',   'value' => '300 kg'],
                            ['group' => 'General', 'key' => 'Digester Volume',     'value' => '1000 L'],
                            ['group' => 'General', 'key' => 'Gas Holder Volume',   'value' => '500 L'],
                            ['group' => 'General', 'key' => 'Gas Production / Day','value' => '3 hrs'],
                            ['group' => 'General', 'key' => 'Output Slurry / Day', 'value' => '5 ltr'],
                            ['group' => 'General', 'key' => 'Waste Input / Day',   'value' => '12 kg'],
                        ],
                    ],
                    [
                        'name'       => '2m³ Water Jacket Model',
                        'price'      => null,
                        'price_note' => null,
                        'specs' => [
                            ['group' => 'General', 'key' => 'Diameter × Height',   'value' => '120 cm × 120 cm'],
                            ['group' => 'General', 'key' => 'Starting Cow Dung',   'value' => '500 kg'],
                            ['group' => 'General', 'key' => 'Digester Volume',     'value' => '1500 L'],
                            ['group' => 'General', 'key' => 'Gas Holder Volume',   'value' => '500 L'],
                            ['group' => 'General', 'key' => 'Gas Production / Day','value' => '4 hrs'],
                            ['group' => 'General', 'key' => 'Output Slurry / Day', 'value' => '15 ltr'],
                            ['group' => 'General', 'key' => 'Waste Input / Day',   'value' => '20 kg'],
                        ],
                    ],
                    [
                        'name'       => '3m³ Water Jacket Model',
                        'price'      => null,
                        'price_note' => null,
                        'specs' => [
                            ['group' => 'General', 'key' => 'Diameter × Height',   'value' => '120 cm × 160 cm'],
                            ['group' => 'General', 'key' => 'Starting Cow Dung',   'value' => '800 kg'],
                            ['group' => 'General', 'key' => 'Digester Volume',     'value' => '2200 L'],
                            ['group' => 'General', 'key' => 'Gas Holder Volume',   'value' => '800 L'],
                            ['group' => 'General', 'key' => 'Gas Production / Day','value' => '5 hrs'],
                            ['group' => 'General', 'key' => 'Output Slurry / Day', 'value' => '20 ltr'],
                            ['group' => 'General', 'key' => 'Waste Input / Day',   'value' => '30 kg'],
                        ],
                    ],
                ],
                'simple_specs'    => [],
                'pricing_tiers'   => [],
            ],

            // ── 2. Industrial Biogas Plant ───────────────────────────────
            [
                'category_id'       => 1,
                'name'              => 'Industrial Biogas Plant',
                'slug'              => 'industrial-biogas-plant',
                'short_description' => 'Powering Industries with Clean Energy.',
                'description'       => "Industrial biogas system is designed to convert organic waste materials into biogas, which can be used as a source of renewable energy. The system can process a wide range of organic materials such as agricultural waste, food waste, and sewage, and can be customized to meet the specific needs of the industrial facility. The system is made of durable and corrosion-resistant materials, ensuring a long lifespan. It can be easily installed and maintained, and can be configured to maximize energy output and efficiency. The biogas produced can be used for various industrial applications such as power generation, heating, and cooking. Industrial biogas system can help to reduce the facility's dependence on traditional energy sources, lower energy costs, and decrease carbon emissions. It is also a great solution for facilities that want to implement sustainable practices and reduce their environmental impact. By using the organic waste materials generated by the facility, the system can also help to reduce waste disposal costs and decrease the environmental impact of waste disposal.",
                'highlights' => [
                    ['icon' => 'bx bx-buildings',     'label' => 'Industrial Grade'],
                    ['icon' => 'bx bx-leaf',           'label' => 'Eco-Friendly'],
                    ['icon' => 'bx bx-size-freeform',  'label' => 'Customisable'],
                ],
                'variants'      => [],
                'simple_specs'  => [
                    ['group' => 'Key Benefits', 'key' => 'Energy Applications',     'value' => 'Power Generation, Heating, Cooking'],
                    ['group' => 'Key Benefits', 'key' => 'Waste Input',             'value' => 'Agricultural, Food Waste, Sewage'],
                    ['group' => 'Key Benefits', 'key' => 'Build Material',          'value' => 'Durable & Corrosion-Resistant FRP'],
                    ['group' => 'Key Benefits', 'key' => 'Installation',            'value' => 'Easy to Install & Maintain'],
                    ['group' => 'Key Benefits', 'key' => 'Customisation',           'value' => 'Configurable to Facility Needs'],
                    ['group' => 'Key Benefits', 'key' => 'Environmental Impact',    'value' => 'Reduces Carbon Emissions & Waste Costs'],
                ],
                'pricing_tiers' => [],
            ],

            // ── 3. High Pressure Biogas Plant ───────────────────────────
            [
                'category_id'       => 1,
                'name'              => 'High Pressure Biogas Plant',
                'slug'              => 'high-pressure-biogas-plant',
                'short_description' => 'Maximized Gas Storage. Optimized Energy.',
                'description'       => "Biogas system is made from fiberglass-reinforced plastic (FRP). It features a lever option, which allows for easy and efficient control of the biogas flow. The FRP material makes the system durable and resistant to corrosion, ensuring a long lifespan. The biogas produced can be used for various applications such as cooking, heating, and generating electricity. This system is a cost-effective and environmentally friendly solution for generating clean energy.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',   'label' => 'FRP Material'],
                    ['icon' => 'bx bx-slider', 'label' => 'Lever Control'],
                    ['icon' => 'bx bx-shield', 'label' => 'Corrosion Resistant'],
                    ['icon' => 'bx bx-leaf',   'label' => 'Eco-Friendly'],
                ],
                'variants'      => [],
                'simple_specs'  => [
                    ['group' => 'Product Highlights', 'key' => 'Build Material',       'value' => 'Fiberglass-Reinforced Plastic (FRP)'],
                    ['group' => 'Product Highlights', 'key' => 'Flow Control',         'value' => 'Lever Option for Easy Regulation'],
                    ['group' => 'Product Highlights', 'key' => 'Durability',           'value' => 'Corrosion-Resistant, Long Lifespan'],
                    ['group' => 'Product Highlights', 'key' => 'Energy Applications',  'value' => 'Cooking, Heating, Electricity Generation'],
                    ['group' => 'Product Highlights', 'key' => 'Solution Type',        'value' => 'Cost-Effective & Environmentally Friendly'],
                ],
                'pricing_tiers' => [],
            ],

            // ── 4. Mixed Lever Biogas Plant ─────────────────────────────
            [
                'category_id'       => 1,
                'name'              => 'Mixed Lever Biogas Plant',
                'slug'              => 'mixed-lever-biogas-plant',
                'short_description' => 'Enhanced Agitation. Consistent Performance.',
                'description'       => "Biogas Plant is made from fiberglass reinforced plastic (FRP). The FRP material makes the system durable and resistant to corrosion, ensuring a long lifespan. The biogas produced can be used for various applications such as cooking, heating, and generating electricity. This system is a cost-effective and environmentally friendly solution for generating clean energy. It can convert organic matter such as agricultural waste, kitchen waste and sewage into useful biogas.\n\nThe system can be easily installed and maintained, and can be customized to meet specific energy needs. Biogas produced in this system is a clean, renewable and sustainable source of energy. It is a great solution for households, small businesses, and agricultural operations, as well as for remote or off-grid areas, where access to traditional energy sources may be limited.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',      'label' => 'FRP Material'],
                    ['icon' => 'bx bx-shield',    'label' => 'Corrosion Resistant'],
                    ['icon' => 'bx bx-leaf',      'label' => 'Eco-Friendly'],
                    ['icon' => 'bx bx-customize', 'label' => 'Customisable'],
                ],
                // Variant product – each model has specs + price
                'variants' => [
                    [
                        'name'       => '0.5 m³ Mixed Lever Model',
                        'price'      => 22000,
                        'price_note' => 'Inclusive of GST',
                        'specs' => [
                            ['group' => 'General', 'key' => 'Waste Capacity',        'value' => '3 kg (Waste + Water)'],
                            ['group' => 'General', 'key' => 'Gas Production / Day',  'value' => '20 – 40 mins (approx.)'],
                            ['group' => 'General', 'key' => 'Diameter × Height',     'value' => '76 cm × 120 cm'],
                        ],
                    ],
                    [
                        'name'       => '0.75 m³ Mixed Lever Model',
                        'price'      => 30000,
                        'price_note' => 'Inclusive of GST',
                        'specs' => [
                            ['group' => 'General', 'key' => 'Waste Capacity',        'value' => '6 kg (Waste + Water)'],
                            ['group' => 'General', 'key' => 'Gas Production / Day',  'value' => '30 min – 1.30 hrs (approx.)'],
                            ['group' => 'General', 'key' => 'Diameter × Height',     'value' => '92 cm × 120 cm'],
                        ],
                    ],
                    [
                        'name'       => '1 m³ Mixed Lever Model',
                        'price'      => 37000,
                        'price_note' => 'Inclusive of GST',
                        'specs' => [
                            ['group' => 'General', 'key' => 'Waste Capacity',        'value' => '10 kg (Waste + Water)'],
                            ['group' => 'General', 'key' => 'Gas Production / Day',  'value' => '1 hr – 2.30 hrs (approx.)'],
                            ['group' => 'General', 'key' => 'Diameter × Height',     'value' => '105 cm × 120 cm'],
                        ],
                    ],
                    [
                        'name'       => '1.5 m³ Mixed Lever Model',
                        'price'      => 44000,
                        'price_note' => 'Inclusive of GST',
                        'specs' => [
                            ['group' => 'General', 'key' => 'Waste Capacity',        'value' => '15 kg (Waste + Water)'],
                            ['group' => 'General', 'key' => 'Gas Production / Day',  'value' => '1 hr – 2.30 hrs (approx.)'],
                            ['group' => 'General', 'key' => 'Diameter × Height',     'value' => '118 cm × 120 cm'],
                        ],
                    ],
                    [
                        'name'       => '2 m³ Mixed Lever Model',
                        'price'      => 55000,
                        'price_note' => 'Inclusive of GST',
                        'specs' => [
                            ['group' => 'General', 'key' => 'Waste Capacity',        'value' => '20 kg (Waste + Water)'],
                            ['group' => 'General', 'key' => 'Gas Production / Day',  'value' => '3 hrs – 4 hrs (approx.)'],
                            ['group' => 'General', 'key' => 'Diameter × Height',     'value' => '150 cm × 120 cm'],
                        ],
                    ],
                ],
                'simple_specs'  => [],
                'pricing_tiers' => [],
            ],

            // ── 5. Solar Water Heater ────────────────────────────────────
            [
                'category_id'       => 2,
                'name'              => 'Solar Water Heater',
                'slug'              => 'solar-water-heater',
                'short_description' => 'High Efficiency. Low Energy Cost.',
                'description'       => "For 24 hours, you can have hot water at your home with our solar water heater. We distribute solar water heaters to houses, apartments, flats, hotels etc. You can save electricity charge or cooking gas by having a low-price solar water heater at your home.",
                'highlights' => [
                    ['icon' => 'bx bx-sun',   'label' => 'Solar Powered'],
                    ['icon' => 'bx bx-clock', 'label' => '24-Hour Hot Water'],
                    ['icon' => 'bx bx-home',  'label' => 'Home & Commercial'],
                    ['icon' => 'bx bx-leaf',  'label' => 'Energy Saving'],
                ],
                'variants'      => [],
                'simple_specs'  => [
                    ['group' => 'Key Highlights', 'key' => 'Hot Water Availability', 'value' => '24 Hours'],
                    ['group' => 'Key Highlights', 'key' => 'Suitable For',           'value' => 'Houses, Apartments, Flats, Hotels'],
                    ['group' => 'Key Highlights', 'key' => 'Energy Source',          'value' => 'Solar (Zero Fuel Cost)'],
                    ['group' => 'Key Highlights', 'key' => 'Savings',                'value' => 'Reduces Electricity & Cooking Gas Bills'],
                ],
                'pricing_tiers' => [],
            ],

            // ── 6. Solar Panel ───────────────────────────────────────────
            [
                'category_id'       => 2,
                'name'              => 'Solar Panel',
                'slug'              => 'solar-panel',
                'short_description' => 'High Output. Reliable Energy.',
                'description'       => "We know that as the electricity charge increases, it's very difficult for the common man to bare its cost. Solar energy is totally free, effective, nature friendly and always gets without any break. For solar panels, it's a onetime investment and we get electricity continuously. With the latest technology, we distribute high quality solar panels to houses, apartments, commercial buildings etc.",
                'highlights' => [
                    ['icon' => 'bx bx-sun',       'label' => 'Solar Powered'],
                    ['icon' => 'bx bx-infinite',  'label' => 'Continuous Electricity'],
                    ['icon' => 'bx bx-buildings', 'label' => 'Home & Commercial'],
                    ['icon' => 'bx bx-leaf',      'label' => 'Nature Friendly'],
                ],
                'variants'      => [],
                'simple_specs'  => [
                    ['group' => 'Key Highlights', 'key' => 'Energy Source',          'value' => 'Solar (Totally Free & Uninterrupted)'],
                    ['group' => 'Key Highlights', 'key' => 'Investment Type',        'value' => 'One-Time, Continuous Returns'],
                    ['group' => 'Key Highlights', 'key' => 'Technology',             'value' => 'Latest High-Efficiency Solar Panels'],
                    ['group' => 'Key Highlights', 'key' => 'Suitable For',           'value' => 'Houses, Apartments, Commercial Buildings'],
                    ['group' => 'Key Highlights', 'key' => 'Environmental Impact',   'value' => 'Zero Emissions, Nature Friendly'],
                ],
                'pricing_tiers' => [],
            ],

            // ── 7. Speed Boat ────────────────────────────────────────────
            [
                'category_id'       => 3,
                'name'              => 'Speed Boat',
                'slug'              => 'speed-boat',
                'short_description' => 'Performance Meets Comfort on Water.',
                'description'       => "Speed boat is designed for high-speed performance on lakes, rivers, and other bodies of water. Made from durable, high-quality materials, this boat is built to last and can withstand the rigors of high-speed use. Whether you're looking for an adrenaline rush or just want to enjoy a day on the water with friends and family, our speed boat is the perfect choice. It's also great for water sports such as skiing, wakeboarding or tubing. Our speed boat is easy to maintain and comes with a warranty for your peace of mind. Order now and experience the thrill of high-speed boating in your very own speed boat.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',  'label' => 'FRP Material'],
                    ['icon' => 'bx bx-wind',  'label' => '115 HP Engine'],
                    ['icon' => 'bx bx-ruler', 'label' => '5.5 MTR Length'],
                    ['icon' => 'bx bx-group', 'label' => 'Up to 10 Seats'],
                ],
                'variants'     => [],
                'simple_specs' => [
                    ['group' => 'Product Description', 'key' => 'Material',              'value' => 'Fibre Reinforced Plastic (FRP)'],
                    ['group' => 'Product Description', 'key' => 'Resin',                 'value' => 'Isophthalic'],
                    ['group' => 'Product Description', 'key' => 'Gelcoat',               'value' => 'Isophthalic'],
                    ['group' => 'Product Description', 'key' => 'Motor',                 'value' => 'OBM (Out Board Motor)'],
                    ['group' => 'Product Description', 'key' => 'Max. Engine Capacity',  'value' => '115 HP'],
                    ['group' => 'Measurement & Size',  'key' => 'Length',                'value' => '5.5 MTR'],
                    ['group' => 'Measurement & Size',  'key' => 'Width',                 'value' => '1.65 MTR'],
                    ['group' => 'Measurement & Size',  'key' => 'Draft',                 'value' => '0.25 MTR'],
                    ['group' => 'Measurement & Size',  'key' => 'Height',                'value' => '1 MTR'],
                    ['group' => 'Measurement & Size',  'key' => 'Approximate Weight',    'value' => '380 KG'],
                ],
                'pricing_tiers' => [
                    ['name' => '06 Seat', 'price' => 275000, 'price_note' => 'Inclusive of GST'],
                    ['name' => '08 Seat', 'price' => 280000, 'price_note' => 'Inclusive of GST'],
                    ['name' => '10 Seat', 'price' => 290000, 'price_note' => 'Inclusive of GST'],
                ],
            ],

            // ── 8. Pedal Boat ────────────────────────────────────────────
            [
                'category_id'       => 3,
                'name'              => 'Pedal Boat',
                'slug'              => 'pedal-boat',
                'short_description' => 'Relaxing Rides. Smooth Pedaling.',
                'description'       => "Introduce our high-quality pedal boat, designed for recreational use on lakes, rivers, and other bodies of water. Made from durable, high-quality materials, this boat is built to last and can withstand the rigors of outdoor use. The pedal boat is designed to be powered by the pedaling motion of the users, providing a fun and low-impact workout while enjoying the outdoors. It features comfortable seats and adjustable footrests that can be customized to fit the individual users, ensuring a comfortable and secure fit. Our pedal boat is easy to maintain and comes with a warranty for your peace of mind. Order now and experience the freedom and tranquility of being out on the water in your own pedal boat.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',  'label' => 'FRP Material'],
                    ['icon' => 'bx bx-ruler', 'label' => '2.75 MTR Length'],
                    ['icon' => 'bx bx-group', 'label' => 'Up to 5 Seats'],
                ],
                'variants'     => [],
                'simple_specs' => [
                    ['group' => 'Product Description',  'key' => 'Material',          'value' => 'Fibre Reinforced Plastic (FRP)'],
                    ['group' => 'Product Description',  'key' => 'Resin',             'value' => 'Isophthalic'],
                    ['group' => 'Product Description',  'key' => 'Gelcoat',           'value' => 'Isophthalic'],
                    ['group' => 'Product Description',  'key' => 'Steel Fittings',    'value' => '316'],
                    ['group' => 'Warranty',             'key' => 'FRP',               'value' => '3 years Warranty'],
                    ['group' => 'Warranty',             'key' => 'Maintenance',       'value' => '1 Year Warranty (Steel Fittings)'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Length',           'value' => '275 CM'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Width',            'value' => '165 CM'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Draft',            'value' => '20 CM'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Height',           'value' => '60 CM'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Approximate Weight','value' => '150 kG'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Length',           'value' => '235 CM'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Width',            'value' => '165 CM'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Draft',            'value' => '20 CM'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Height',           'value' => '90 CM'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Approximate Weight','value' => '130 kG'],
                ],
                'pricing_tiers' => [
                    ['name' => '02 Seat',              'price' => 65000,  'price_note' => 'Inclusive of GST'],
                    ['name' => '02 Seat Swan Type',    'price' => 101000, 'price_note' => 'Inclusive of GST'],
                    ['name' => '04-05 Seat',           'price' => 85000,  'price_note' => 'Inclusive of GST'],
                    ['name' => 'Extra Fittings CANOPPY','price' => 8500,  'price_note' => null],
                ],
            ],

            // ── 9. Row Boat ──────────────────────────────────────────────
            [
                'category_id'       => 3,
                'name'              => 'Row Boat',
                'slug'              => 'row-boat',
                'short_description' => 'Built for Stability & Ease.',
                'description'       => "Our row boats are designed for recreational use on lakes, rivers, and other bodies of water. Made from durable, high-quality materials, this boat is built to last and can withstand the rigors of outdoor use. The lightweight and easy-to-maneuver design of this row boat makes it perfect for solo trips or for use by one or more people. The comfortable seats provide optimal comfort and support for the users, and the adjustable footrests can be customized to fit the individual users, ensuring a comfortable and secure fit.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',  'label' => 'FRP Material'],
                    ['icon' => 'bx bx-ruler', 'label' => '2.75 MTR Length'],
                    ['icon' => 'bx bx-group', 'label' => 'Up to 5 Seats'],
                ],
                'variants'     => [],
                'simple_specs' => [
                    ['group' => 'Product Description',  'key' => 'Material',  'value' => 'Fibre Reinforced Plastic (FRP)'],
                    ['group' => 'Product Description',  'key' => 'Resin',     'value' => 'Isophthalic'],
                    ['group' => 'Product Description',  'key' => 'Gelcoat',   'value' => 'Isophthalic'],
                    ['group' => 'Warranty',             'key' => 'FRP',       'value' => '3 years Warranty'],
                    ['group' => 'Warranty',             'key' => 'Maintenance','value' => '1 Year Warranty (Steel Fittings)'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Length',           'value' => '275 CM'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Width',            'value' => '165 CM'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Draft',            'value' => '20 CM'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Height',           'value' => '60 CM'],
                    ['group' => 'Measurement & Size (5 Seater)', 'key' => 'Approximate Weight','value' => '150 kG'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Length',           'value' => '235 CM'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Width',            'value' => '165 CM'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Draft',            'value' => '20 CM'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Height',           'value' => '90 CM'],
                    ['group' => 'Measurement & Size (2 Seater)', 'key' => 'Approximate Weight','value' => '130 kG'],
                ],
                'pricing_tiers' => [
                    ['name' => '02 Seat',              'price' => 65000, 'price_note' => 'Inclusive of GST'],
                    ['name' => '02 Seat Swan Type',    'price' => 75000, 'price_note' => 'Inclusive of GST'],
                    ['name' => '04-05 Seat',           'price' => 85000, 'price_note' => 'Inclusive of GST'],
                    ['name' => 'Extra Fittings CANOPPY','price' => 8500, 'price_note' => null],
                ],
            ],

            // ── 10. Double Seated Kayak ──────────────────────────────────
            [
                'category_id'       => 3,
                'name'              => 'Double Seated Kayak',
                'slug'              => 'double-seated-kayak',
                'short_description' => 'Comfort, Stability & Performance Combined.',
                'description'       => "Double seated kayak is designed for recreational use on lakes, rivers, and other bodies of water. It is made from durable, high-quality materials that make it resistant to wear and tear and able to withstand the rigors of outdoor use. The kayak is designed to be lightweight and easy to maneuver, making it ideal for trips with a companion or for use by two people.\n\nThe kayak features two comfortable seats and backrests, providing optimal comfort and support for the users. The kayak also has adjustable footrests that can be customized to fit the individual users, providing a comfortable and secure fit. The kayak has a sleek, streamlined design that allows it to glide through the water smoothly and easily.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',  'label' => 'FRP Material'],
                    ['icon' => 'bx bx-ruler', 'label' => '4.1 MTR Length'],
                ],
                'variants'     => [],
                'simple_specs' => [
                    ['group' => 'Measurement & Size', 'key' => 'Length', 'value' => '410 CM'],
                    ['group' => 'Measurement & Size', 'key' => 'Width',  'value' => '86 CM'],
                ],
                'pricing_tiers' => [
                    ['name' => '02 Seat', 'price' => 32000, 'price_note' => 'Inclusive of GST'],
                ],
            ],

            // ── 11. Single Seated Kayak ──────────────────────────────────
            [
                'category_id'       => 3,
                'name'              => 'Single Seated Kayak',
                'slug'              => 'single-seated-kayak',
                'short_description' => 'Lightweight. Fast. Agile.',
                'description'       => "Single seated kayak is designed for recreational use on lakes, rivers, and other bodies of water. It is made from durable, high-quality materials that make it resistant to wear and tear and able to withstand the rigors of outdoor use. The kayak is designed to be lightweight and easy to maneuver, making it ideal for solo trips or for use by one person. The kayak features a comfortable seat and backrest, providing optimal comfort and support for the user. The kayak also has adjustable footrests that can be customized to fit the individual user, providing a comfortable and secure fit. The kayak has a sleek, streamlined design that allows it to glide through the water smoothly and easily.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',  'label' => 'FRP Material'],
                    ['icon' => 'bx bx-ruler', 'label' => '3.1 MTR Length'],
                ],
                'variants'     => [],
                'simple_specs' => [
                    ['group' => 'Measurement & Size', 'key' => 'Length', 'value' => '320 CM'],
                    ['group' => 'Measurement & Size', 'key' => 'Width',  'value' => '82 CM'],
                ],
                'pricing_tiers' => [
                    ['name' => '01 Seat', 'price' => 26000, 'price_note' => 'Inclusive of GST'],
                ],
            ],

            // ── 12. FRP Fish Tanks ───────────────────────────────────────
            [
                'category_id'       => 4,
                'name'              => 'FRP Fish Tanks',
                'slug'              => 'frp-fish-tanks',
                'short_description' => 'Ideal for Modern Aquaculture.',
                'description'       => "Now you can have fish at your home as pets or as a profitable business. For this, we made FRP fish tanks in international standard with having 10 year warranty in low price compare to market price. You can choose the colour and dimensions of the tank according to your space at home.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',           'label' => 'FRP Material'],
                    ['icon' => 'bx bx-certification',  'label' => 'International Standard'],
                    ['icon' => 'bx bx-shield-quarter', 'label' => '10 Year Warranty'],
                    ['icon' => 'bx bx-palette',        'label' => 'Custom Colour & Size'],
                ],
                'variants'      => [],
                'simple_specs'  => [
                    ['group' => 'Key Highlights', 'key' => 'Build Material',  'value' => 'Fiberglass-Reinforced Plastic (FRP)'],
                    ['group' => 'Key Highlights', 'key' => 'Standard',        'value' => 'International Quality Standard'],
                    ['group' => 'Key Highlights', 'key' => 'Warranty',        'value' => '10 Years'],
                    ['group' => 'Key Highlights', 'key' => 'Customisation',   'value' => 'Choice of Colour & Dimensions'],
                    ['group' => 'Key Highlights', 'key' => 'Ideal For',       'value' => 'Home Pets, Aquaculture & Fish Business'],
                    ['group' => 'Key Highlights', 'key' => 'Pricing',         'value' => 'Below Market Rate'],
                ],
                'pricing_tiers' => [],
            ],

            // ── 13. Mini FRP Fish Tank ───────────────────────────────────
            [
                'category_id'       => 4,
                'name'              => 'Mini FRP Fish Tank',
                'slug'              => 'mini-frp-fish-tank',
                'short_description' => 'Engineered for Compact Efficiency.',
                'description'       => "Mini fiberglass reinforced plastic (FRP) fish tank, perfect for small spaces or as a starter tank for fish hobbyists. Made with high-quality, durable FRP materials, this tank is built to last and can withstand the rigors of daily use. This mini fish tank has a compact, space-saving design, perfect for small apartments, or offices.\n\nIt has a clear, acrylic viewing panel that allows you to easily observe your fish and keep an eye on the water conditions. It comes with a built-in filter and lighting system that helps keep the water clean and healthy for your fish. Our mini FRP fish tank is the perfect choice for keeping a small school of fish, and is also great for those who want to enjoy the calming and relaxing effects of having fish in their surroundings.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',          'label' => 'FRP Material'],
                    ['icon' => 'bx bx-square-rounded', 'label' => 'Compact Design'],
                    ['icon' => 'bx bx-water-drop',    'label' => 'Built-in Filter'],
                    ['icon' => 'bx bx-screen-light',  'label' => 'Built-in Lighting'],
                ],
                'variants'      => [],
                'simple_specs'  => [
                    ['group' => 'Key Highlights', 'key' => 'Build Material',  'value' => 'High-Quality Fiberglass-Reinforced Plastic (FRP)'],
                    ['group' => 'Key Highlights', 'key' => 'Viewing Panel',   'value' => 'Clear Acrylic for Easy Observation'],
                    ['group' => 'Key Highlights', 'key' => 'Filtration',      'value' => 'Built-in Filter System'],
                    ['group' => 'Key Highlights', 'key' => 'Lighting',        'value' => 'Built-in Lighting System'],
                    ['group' => 'Key Highlights', 'key' => 'Design',          'value' => 'Compact & Space-Saving'],
                    ['group' => 'Key Highlights', 'key' => 'Ideal For',       'value' => 'Apartments, Offices & Fish Hobbyists'],
                ],
                'pricing_tiers' => [],
            ],

            // ── 14. FRP Door ─────────────────────────────────────────────
            [
                'category_id'       => 4,
                'name'              => 'FRP Door',
                'slug'              => 'frp-door',
                'short_description' => 'Corrosion-Free. Long-Lasting.',
                'description'       => "We assure you high quality FRP Doors for your home at a low cost in a variety of designs and colours.",
                'highlights' => [
                    ['icon' => 'bx bx-chip',          'label' => 'FRP Material'],
                    ['icon' => 'bx bx-palette',       'label' => 'Variety of Designs & Colours'],
                    ['icon' => 'bx bx-shield',        'label' => 'High Quality'],
                    ['icon' => 'bx bx-purchase-tag',  'label' => 'Low Cost'],
                ],
                'variants'      => [],
                'simple_specs'  => [
                    ['group' => 'Key Highlights', 'key' => 'Build Material',   'value' => 'Fiberglass-Reinforced Plastic (FRP)'],
                    ['group' => 'Key Highlights', 'key' => 'Quality',          'value' => 'High Quality & Durable'],
                    ['group' => 'Key Highlights', 'key' => 'Customisation',    'value' => 'Variety of Designs & Colours'],
                    ['group' => 'Key Highlights', 'key' => 'Pricing',          'value' => 'Low Cost'],
                    ['group' => 'Key Highlights', 'key' => 'Ideal For',        'value' => 'Homes, Apartments & Commercial Spaces'],
                ],
                'pricing_tiers' => [],
            ],

            // ── 15. Incinerator ──────────────────────────────────────────
            [
                'category_id'       => 4,
                'name'              => 'Incinerator',
                'slug'              => 'incinerator',
                'short_description' => 'Engineered for Safe & Efficient Operation.',
                'description'       => "Waste management is a common issue in every house. We can help you to handle this with thermal treatment by our incinerator. You don't need any fuel or electricity power for this purpose and is intended to reduce adverse effects of waste on human health, the environment, planetary resources and aesthetics. You can use it even in the rainy season and dispose of paper, napkins, diapers etc and it is portable, which makes it easier to handle.",
                'highlights' => [
                    ['icon' => 'bx bx-move',        'label' => 'Portable'],
                    ['icon' => 'bx bx-bolt-alt',    'label' => 'No Fuel or Electricity'],
                    ['icon' => 'bx bx-cloud-rain',  'label' => 'All-Weather Use'],
                    ['icon' => 'bx bx-recycle',     'label' => 'Thermal Treatment'],
                ],
                'variants'      => [],
                'simple_specs'  => [
                    ['group' => 'Key Highlights', 'key' => 'Treatment Method',   'value' => 'Thermal (No Fuel or Electricity Needed)'],
                    ['group' => 'Key Highlights', 'key' => 'Suitable Waste',     'value' => 'Paper, Napkins, Diapers & More'],
                    ['group' => 'Key Highlights', 'key' => 'Portability',        'value' => 'Portable & Easy to Handle'],
                    ['group' => 'Key Highlights', 'key' => 'Weather Resistance', 'value' => 'Usable in All Seasons incl. Rainy Season'],
                    ['group' => 'Key Highlights', 'key' => 'Purpose',            'value' => 'Reduces Health, Environmental & Aesthetic Impact of Waste'],
                ],
                'pricing_tiers' => [],
            ],
        ];

        // ════════════════════════════════════════════════════════════════════
        // INSERT LOOP
        // ════════════════════════════════════════════════════════════════════
        foreach ($products as $data) {

            // ── Insert product ───────────────────────────────────────────
            $productId = DB::table('products')->insertGetId([
                'category_id'       => $data['category_id'],
                'name'              => $data['name'],
                'slug'              => $data['slug'],
                'featured_image'    => null,
                'short_description' => $data['short_description'],
                'description'       => $data['description'],
                'status'            => 1,
                'meta_title'        => $data['name'] . ' - Emerald Enterprises',
                'meta_description'  => $data['short_description'],
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            // ── Insert highlights ────────────────────────────────────────
            foreach ($data['highlights'] as $i => $h) {
                DB::table('product_highlights')->insert([
                    'product_id' => $productId,
                    'label'      => $h['label'],
                    'icon'       => $h['icon'],
                    'sort_order' => $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // ── Insert variants with specs (variant-type product) ────────
            foreach ($data['variants'] as $vi => $variant) {
                $attributes = [];
                if (!empty($variant['price_note'])) {
                    $attributes['price_note'] = $variant['price_note'];
                }

                $variantId = DB::table('product_variants')->insertGetId([
                    'product_id' => $productId,
                    'name'       => $variant['name'],
                    'sku'        => null,
                    'price'      => $variant['price'],
                    'attributes' => !empty($attributes) ? json_encode($attributes) : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($variant['specs'] as $si => $spec) {
                    DB::table('product_specifications')->insert([
                        'product_id' => $productId,
                        'variant_id' => $variantId,
                        'group_name' => $spec['group'],
                        'key_name'   => $spec['key'],
                        'value'      => $spec['value'],
                        'sort_order' => $si,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            // ── Insert simple (product-level) specs ──────────────────────
            foreach ($data['simple_specs'] as $i => $spec) {
                DB::table('product_specifications')->insert([
                    'product_id' => $productId,
                    'variant_id' => null,
                    'group_name' => $spec['group'],
                    'key_name'   => $spec['key'],
                    'value'      => $spec['value'],
                    'sort_order' => $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // ── Insert pricing tiers (simple product with price rows) ────
            foreach ($data['pricing_tiers'] as $ti => $tier) {
                $attributes = [];
                if (!empty($tier['price_note'])) {
                    $attributes['price_note'] = $tier['price_note'];
                }

                DB::table('product_variants')->insert([
                    'product_id' => $productId,
                    'name'       => $tier['name'],
                    'sku'        => null,
                    'price'      => $tier['price'],
                    'attributes' => !empty($attributes) ? json_encode($attributes) : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $this->command->info('✅ ProductsSeeder complete — 15 products inserted.');
    }
}