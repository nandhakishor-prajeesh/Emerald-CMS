@extends('frontend.layouts.app')

@section('content')


@php
    use App\Models\HomePageSection;
    use App\Models\Product;
    
    $heroContent = HomePageSection::getSection('hero');
    $aboutContent = HomePageSection::getSection('about');
    $productsContent = HomePageSection::getSection('products');
    $productCards = HomePageSection::getSection('product_cards');
    $whyChooseUsContent = HomePageSection::getSection('why_choose_us');
    $testimonialsContent = HomePageSection::getSection('testimonials');
    $faqContent = HomePageSection::getSection('faq');
    
    // Get products with status = 1 (active) - for future use if needed
    $products = Product::where('status', 1)
                       ->orderBy('id', 'asc')
                       ->take(8)
                       ->get();
    
    // Helper function to get image URL based on storage path
    function getImageUrl($path) {
        if (empty($path)) return null;

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        $path = ltrim($path, '/');

        return asset($path);
    }
@endphp

<!-- HERO SECTION CONTENT START -->
<section class="swiper heroBannerSwiper w-full">
    <div class="swiper-wrapper">
        @forelse($heroContent['slides'] ?? [] as $slide)
        <div class="swiper-slide">
            <div class="hero-section w-full pt-24 md:pt-28 px-5 sm:px-6 md:px-8 lg:px-10 overflow-hidden" 
            style="
            --back-gradient:{{ $slide['gradient'] ?? 'linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%)' }};
            --circle-back:{{ $slide['circle_back'] ?? 'radial-gradient(50% 50% at 50% 50%, #FFFFFF 0%, rgba(255, 255, 255, 0) 100%)' }};
            ">
                <div class="flex flex-col justify-center items-center gap-5 mt-14 relative z-3">
                    <h{{ $loop->first ? '1' : '2' }} class="lg:w-10/12 banner-headline banner-headline-from">{{ $slide['headline'] ?? '' }}</h{{ $loop->first ? '1' : '2' }}>

                    <div class="relative w-11/12 sm:w-10/12 md:w-9/12 lg:w-8/12 banner-image-from">
                        <img src="{{ !empty($slide['image']) ? getImageUrl($slide['image']) : asset('frontend/assets/images/default-banner.webp') }}" alt="banner image" loading="lazy">
                        <a href="{{ $slide['button_link'] ?? '#' }}" class="banner-button" style="--button-back:{{ $slide['button_color'] ?? '#6cd4ffcc' }};">
                            <i class="bx bx-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <!-- Default fallback slides if no data exists -->
        <div class="swiper-slide">
            <div class="hero-section w-full pt-24 md:pt-28 px-5 sm:px-6 md:px-8 lg:px-10 overflow-hidden" 
            style="
            --back-gradient:linear-gradient(180deg, #6CD4FF 0%, #0459C1 100%);
            --circle-back:radial-gradient(50% 50% at 50% 50%, #FFFFFF 0%, rgba(255, 255, 255, 0) 100%);
            ">
                <div class="flex flex-col justify-center items-center gap-5 mt-14 relative z-3">
                    <h1 class="lg:w-10/12 banner-headline banner-headline-from">Speed Meets Precision On Every Wave</h1>
                    <div class="relative w-11/12 sm:w-10/12 md:w-9/12 lg:w-8/12 banner-image-from">
                        <img src="{{ asset('frontend/assets/images/Speed_boat.webp') }}" alt="image" loading="lazy">
                        <a href="products.html?cat=boats" class="banner-button" style="--button-back:#6cd4ffcc;">
                            <i class="bx bx-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</section>
<!-- HERO SECTION CONTENT END -->

<!-- ABOUT SECTION START -->
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pt-6 pb-6 sm:pb-8 md:pb-12 lg:pb-14 overflow-hidden bg-white">
    <div class="flex flex-col md:flex-row gap-5 md:justify-between">
        <div class="flex flex-col justify-center w-full md:w-[47.5%]">
            <h2 class="montserrat text-lg font-medium text-[#022A5B] mb-4 reveal">About Us</h2>
            <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] reveal">
                {{ $aboutContent['heading'] ?? 'Made with Care.' }} <br> 
                <span class="text-[#6CD4FF]">{{ $aboutContent['heading_highlight'] ?? 'Built for You.' }}</span>
            </h3>
            <p class="section-paragraph mt-5 text-[#000C1C] reveal">{{ $aboutContent['paragraph_1'] ?? '' }}</p>
            <p class="section-paragraph mt-3 text-[#000C1C] reveal">{{ $aboutContent['paragraph_2'] ?? '' }}</p>
        </div>

        <div class="w-full md:w-[47.5%]">
            <img src="{{ !empty($aboutContent['image']) ? getImageUrl($aboutContent['image']) : asset('frontend/assets/images/about-section_image.webp') }}" class="rounded-3xl object-cover h-full reveal" alt="about image" loading="lazy">
        </div>
    </div>
</section>
<!-- ABOUT SECTION END -->

<!-- PRODUCTS SECTION START -->
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pb-6 sm:pb-8 md:pb-12 lg:pb-14 overflow-hidden bg-white">
    <div class="text-center w-full sm:w-11/12 md:w-10/12 lg:w-8/12 xl:w-7/12 mx-auto">
        <h2 class="montserrat text-lg font-medium text-[#6CD4FF] mb-4 reveal">{{ $productsContent['section_label'] ?? 'Products' }}</h2>
        <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#000C1C] reveal">{{ $productsContent['heading'] ?? 'Expertise That Drives Both Energy and Adventure' }}</h3>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 md:mt-7 lg:mt-8">
        @forelse($productCards['cards'] ?? [] as $index => $card)
        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ !empty($card['image']) ? getImageUrl($card['image']) : asset('frontend/assets/images/default-product.webp') }}" alt="{{ $card['name'] ?? 'Product' }}" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">{{ $card['name'] ?? '' }}</h4>
                <h5 class="poppins text-[#022A5B] mt-2">{{ $card['subtitle'] ?? '' }}</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">{{ $card['description'] ?? '' }}</p>
                <a href="{{ $card['button_link'] ?? '#' }}" class="product-button mt-5">View Details</a>
            </div>
        </div>
        @empty
        <!-- Fallback products if no data exists -->
        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ asset('frontend/assets/images/biogas_plant_product.webp') }}" alt="Biogas Plants" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">Biogas Plants</h4>
                <h5 class="poppins text-[#022A5B] mt-2">Transforming Waste into Energy, Naturally.</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">Designed for homes, institutions, farms, and industries, our plants reduce waste, cut costs, and promote a greener planet.</p>
                <a href="products.html?cat=biogas" class="product-button mt-5">View Details</a>
            </div>
        </div>

        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ asset('frontend/assets/images/speed_boat_product.webp') }}" alt="Speed Boat" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">Speed Boat</h4>
                <h5 class="poppins text-[#022A5B] mt-2">Built for Power, Precision, and Performance.</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">We design and manufacture high-performance speed boats that combine engineering excellence with safety and style.</p>
                <a href="products.html?cat=boats" class="product-button mt-5">View Details</a>
            </div>
        </div>

        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ asset('frontend/assets/images/pedal_boat_product.webp') }}" alt="Pedal Boat" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">Pedal Boat</h4>
                <h5 class="poppins text-[#022A5B] mt-2">Enjoy the Water, Naturally.</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">Built with durable materials and ergonomic design, they're ideal for parks, resorts, and recreation centers looking to offer safe and enjoyable water experiences.</p>
                <a href="products.html?cat=boats" class="product-button mt-5">View Details</a>
            </div>
        </div>

        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ asset('frontend/assets/images/solar_panel_banner.webp') }}" alt="Solar Panel" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">Solar Panel</h4>
                <h5 class="poppins text-[#022A5B] mt-2">One-Time Investment. Lifetime of Free Energy.</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">Harness the power of the sun with our high-quality solar panels, ideal for homes, apartments, and commercial buildings looking to cut electricity costs.</p>
                <a href="products.html?cat=solar" class="product-button mt-5">View Details</a>
            </div>
        </div>

        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ asset('frontend/assets/images/FRP-Door-product.webp') }}" alt="FRP Door" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">FRP Door</h4>
                <h5 class="poppins text-[#022A5B] mt-2">Durable Doors. Elegant Designs. Affordable Prices.</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">High-quality fiberglass-reinforced doors available in a variety of designs and colours, offering lasting strength and style for every home.</p>
                <a href="products.html?cat=frp" class="product-button mt-5">View Details</a>
            </div>
        </div>

        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ asset('frontend/assets/images/kayak_banner.webp') }}" alt="Kayak" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">Kayak</h4>
                <h5 class="poppins text-[#022A5B] mt-2">Glide Through the Water with Ease.</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">Lightweight, durable FRP kayaks designed for smooth solo or tandem paddling, perfect for lakes, rivers, and recreational waterways.</p>
                <a href="products.html?cat=boats" class="product-button mt-5">View Details</a>
            </div>
        </div>

        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ asset('frontend/assets/images/solar-water-heater-product.webp') }}" alt="Solar Water Heater" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">Solar Water Heater</h4>
                <h5 class="poppins text-[#022A5B] mt-2">Hot Water Around the Clock, Powered by the Sun.</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">Save on electricity and gas bills with our efficient solar water heaters, suitable for houses, apartments, flats, and hotels.</p>
                <a href="products.html?cat=solar" class="product-button mt-5">View Details</a>
            </div>
        </div>

        <div class="product-card reveal">
            <div class="product-card-image-container pt-8">
                <img src="{{ asset('frontend/assets/images/frp-fish-tank-product.webp') }}" alt="FRP Fish Tank" loading="lazy">
            </div>
            <div class="flex flex-col p-3.5 sm:p-4 md:p-6">
                <h4 class="poppins text-[22px] font-semibold text-[#000C1C]">FRP Fish Tank</h4>
                <h5 class="poppins text-[#022A5B] mt-2">Built to Last. Crafted for Every Space.</h5>
                <p class="montserrat text-[13px] font-light leading-6 mt-3">International-standard FRP fish tanks with a 10-year warranty, available in custom colours and dimensions for homes, farms, and aquaculture businesses.</p>
                <a href="products.html?cat=frp" class="product-button mt-5">View Details</a>
            </div>
        </div>
        @endforelse
    </div>
</section>
<!-- PRODUCTS SECTION END -->

<!-- WHY CHOOSE US SECTION START -->
<section class="px-5 sm:px-6 md:px-8 lg:px-10 py-6 sm:py-8 md:py-12 lg:py-14 bg-[#022A5B]">
    <div class="text-center w-full sm:w-11/12 md:w-10/12 lg:w-9/12 xl:w-8/12 mx-auto">
        <h2 class="montserrat text-lg font-medium text-[#6CD4FF] mb-4 reveal">{{ $whyChooseUsContent['section_label'] ?? 'Why Choose Us' }}</h2>
        <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-white reveal">{{ $whyChooseUsContent['heading'] ?? 'Innovative Solutions for a Sustainable Future' }}</h3>
        <p class="section-paragraph text-[#F5F5F5] mt-4 reveal">{{ $whyChooseUsContent['description'] ?? 'At Emerald Enterprises, we combine years of experience, advanced technology, and a deep commitment to quality. Whether you\'re choosing a biogas system for your energy needs or a boat built for performance and safety — we ensure reliability, durability, and complete customer satisfaction.' }}</p>
    </div>

    <div class="swiper chooseUsSwiper mt-10">
        <div class="swiper-wrapper pb-7">
            @forelse($whyChooseUsContent['cards'] ?? [] as $card)
            <div class="swiper-slide">
                <div class="choose-card p-4 sm:p-5 md:p-6 reveal">
                    <img src="{{ !empty($card['icon']) ? getImageUrl($card['icon']) : asset('frontend/assets/icons/default-icon.webp') }}" alt="icon" loading="lazy">
                    <h4 class="poppins text-[22px] font-semibold text-[#000C1C] mt-5">{{ $card['title'] ?? '' }}</h4>
                    <p class="montserrat text-[13px] font-light leading-6 mt-3">{{ $card['text'] ?? '' }}</p>
                </div>
            </div>
            @empty
            <!-- Fallback cards if no data exists -->
            <div class="swiper-slide">
                <div class="choose-card p-4 sm:p-5 md:p-6 reveal">
                    <img src="{{ asset('frontend/assets/icons/engineering_excellence.webp') }}" alt="icon" loading="lazy">
                    <h4 class="poppins text-[22px] font-semibold text-[#000C1C] mt-5">Engineering Excellence</h4>
                    <p class="montserrat text-[13px] font-light leading-6 mt-3">Our team designs and manufactures with precision, using high-grade materials and modern techniques to ensure long-lasting performance.</p>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="choose-card p-4 sm:p-5 md:p-6 reveal">
                    <img src="{{ asset('frontend/assets/icons/sustainability_at_the_core.webp') }}" alt="icon" loading="lazy">
                    <h4 class="poppins text-[22px] font-semibold text-[#000C1C] mt-5">Sustainability at the Core</h4>
                    <p class="montserrat text-[13px] font-light leading-6 mt-3">Every biogas system and boat is built with eco-friendly principles, reducing carbon impact and promoting cleaner living.</p>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="choose-card p-4 sm:p-5 md:p-6 reveal">
                    <img src="{{ asset('frontend/assets/icons/custom_built_solutions.webp') }}" alt="icon" loading="lazy">
                    <h4 class="poppins text-[22px] font-semibold text-[#000C1C] mt-5">Custom-Built Solutions</h4>
                    <p class="montserrat text-[13px] font-light leading-6 mt-3">We understand that every customer has unique requirements — that's why we tailor every product, from plant capacity to boat design, to suit your exact needs.</p>
                </div>
            </div>
            @endforelse
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>
<!-- WHY CHOOSE US SECTION END -->

<!-- TESTIMONIALS SECTION START -->
<section class="px-5 sm:px-6 md:px-8 lg:px-10 py-6 sm:py-8 md:py-12 lg:py-14 bg-white">
    <div class="flex flex-col md:flex-row md:justify-between gap-5">
        <div class="w-full md:w-2/5 flex flex-col justify-center">
            <h2 class="montserrat text-lg font-medium text-[#6CD4FF] mb-4 reveal">{{ $testimonialsContent['section_label'] ?? 'Testimonials' }}</h2>
            <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#000C1C] reveal">{{ $testimonialsContent['heading'] ?? 'What Our Customers Say' }}</h3>
            <p class="section-paragraph mt-6 reveal">{{ $testimonialsContent['description'] ?? 'Our clients\' satisfaction is our greatest achievement. Here\'s what they say about their experience with Emerald Enterprises.' }}</p>
        </div>

        <div class="w-full md:w-[47.5%]">
            <div class="swiper testimonialsSwiper">
                <div class="swiper-wrapper">
                    @forelse($testimonialsContent['items'] ?? [] as $item)
                    <div class="swiper-slide">
                        <div class="testimonial-card p-8 sm:p-9 md:p-10 relative">
                            <img src="{{ asset('frontend/assets/icons/message.webp') }}" loading="lazy" alt="icon">
                            <p class="testimonial-paragraph">"{{ $item['quote'] ?? '' }}"</p>
                            <h4 class="poppins text-[16px] font-semibold text-white mt-4">{{ $item['author'] ?? '' }}{{ isset($item['role']) ? ', ' . $item['role'] : '' }}</h4>
                        </div>
                    </div>
                    @empty
                    <!-- Fallback testimonials if no data exists -->
                    <div class="swiper-slide">
                        <div class="testimonial-card p-8 sm:p-9 md:p-10 relative">
                            <img src="{{ asset('frontend/assets/icons/message.webp') }}" loading="lazy" alt="icon">
                            <p class="testimonial-paragraph">"Our biogas plant from Emerald Enterprises has been a game changer for our farm. We've cut our LPG costs completely and the slurry works beautifully as fertiliser. The installation team was professional and the after-sales support is outstanding."</p>
                            <h4 class="poppins text-[16px] font-semibold text-white mt-4">Ravi Kumar, Farm Owner – Thrissur, Kerala</h4>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="testimonial-card p-8 sm:p-9 md:p-10 relative">
                            <img src="{{ asset('frontend/assets/icons/message.webp') }}" loading="lazy" alt="icon">
                            <p class="testimonial-paragraph">"We purchased two speed boats from Emerald for our resort on Vembanad Lake. The build quality is exceptional — strong, lightweight, and beautifully finished. Our guests love the experience and the boats have required zero major maintenance in two years."</p>
                            <h4 class="poppins text-[16px] font-semibold text-white mt-4">Anoop Mathew, Resort Manager – Kumarakom, Kerala</h4>
                        </div>
                    </div>
                    @endforelse
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </div>
</section>
<!-- TESTIMONIALS SECTION END -->

<!-- FAQ SECTION START -->
<section class="px-5 sm:px-6 md:px-8 lg:px-10 py-6 sm:py-8 md:py-12 lg:py-14 bg-[#F5F5F5]">
    <div class="flex flex-col justify-center items-center text-center">
        <h2 class="montserrat text-lg font-medium text-[#6CD4FF] mb-4 reveal">{{ $faqContent['section_label'] ?? 'Frequently Asked Questions' }}</h2>
        <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#000C1C] reveal">{{ $faqContent['heading'] ?? 'Do You Have Any Questions?' }}</h3>
        <p class="section-paragraph mt-6 reveal">{{ $faqContent['description'] ?? 'Find answers to common questions about our biogas solutions and services.' }}</p>
    </div>

    <div class="w-full sm:w-11/12 md:w-10/12 lg:w-9/12 xl:w-8/12 mx-auto flex flex-col gap-4 faq-container mt-6">
        @forelse($faqContent['items'] ?? [] as $index => $item)
        <div class="faq-box px-5 py-6 {{ $loop->first ? 'open' : '' }} reveal">
            <div class="faq-question">
                <div class="flex items-center gap-2.5">
                    <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}.</span>
                    <h4>{{ $item['question'] ?? '' }}</h4>
                </div>
                <i class="bx bx-arrow-right-stroke"></i>
            </div>
            <div class="faq-answer">
                {{ $item['answer'] ?? '' }}
            </div>
        </div>
        @empty
        <!-- Fallback FAQ if no data exists -->
        <div class="faq-box px-5 py-6 open reveal">
            <div class="faq-question">
                <div class="flex items-center gap-2.5">
                    <span>01.</span>
                    <h4>What is a biogas plant and how does it work?</h4>
                </div>
                <i class="bx bx-arrow-right-stroke"></i>
            </div>
            <div class="faq-answer">
                A biogas plant converts organic waste — such as food scraps, cow dung, or agricultural residue — into biogas, a clean and renewable fuel used for cooking, heating, or electricity generation. At Emerald Enterprises, our patented Level Model High-Tech Biogas Plants use an airtight digester tank where anaerobic bacteria break down the organic matter, producing methane-rich biogas and nutrient-rich organic slurry that can be used as natural fertiliser.
            </div>
        </div>
        <div class="faq-box px-5 py-6 reveal">
            <div class="faq-question">
                <div class="flex items-center gap-2.5">
                    <span>02.</span>
                    <h4>What materials are your boats made from?</h4>
                </div>
                <i class="bx bx-arrow-right-stroke"></i>
            </div>
            <div class="faq-answer">
                All our boats — including Speed Boats, Pedal Boats, Row Boats, and Kayaks — are crafted from high-grade Fibre Reinforced Plastic (FRP). FRP is lightweight yet exceptionally strong, resistant to corrosion, saltwater, and UV exposure, making it ideal for Kerala's waterways and coastal environments. Each vessel is manufactured with precision engineering to ensure safety, durability, and long service life.
            </div>
        </div>
        @endforelse
    </div>
</section>
<!-- FAQ SECTION END -->

@endsection