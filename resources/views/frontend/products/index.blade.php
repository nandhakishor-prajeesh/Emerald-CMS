{{-- resources/views/frontend/products/index.blade.php --}}
@extends('frontend.layouts.app')

@section('title', $categorySlug ? ucfirst($categorySlug) . ' Products - Emerald Enterprises' : 'All Products - Emerald Enterprises')

@section('meta')
<meta name="description" content="Explore our complete range of high-quality products including biogas plants, solar solutions, FRP boats, and more. Sustainable solutions for your energy and adventure needs.">
@endsection

@section('content')

@php
    use App\Models\ProductsPageSection;

    // ── Load all four sections from DB ─────────────────────────────
    $heroContent       = ProductsPageSection::getSection('hero');
    $statsContent      = ProductsPageSection::getSection('stats');
    $categoriesContent = ProductsPageSection::getSection('categories_metadata');
    $ctaContent        = ProductsPageSection::getSection('cta');

    // ── Stats ───────────────────────────────────────────────────────
    // DB shape: { "stats": [ { "number": "10+", "label": "..." } ] }
    // Key is "number", NOT "value" — read from $statsContent['stats']
    $defaultStats = [
        ['number' => '10+', 'label' => 'Years Experience'],
        ['number' => '15+', 'label' => 'Product Lines'],
        ['number' => 'ISO', 'label' => 'Certified Company'],
    ];
    $statItems = $statsContent['stats'] ?? $defaultStats;

    // ── Category metadata ───────────────────────────────────────────
    // DB shape: { "categories": [ { slug, badge, title, description } ] }
    // section_key is "categories_metadata", inner key is "categories"
    $defaultCategoryData = [
        'biogas' => [
            'title'       => 'Biogas Plants',
            'badge'       => 'Biogas Solutions',
            'description' => 'India\'s only patent holder on the Level Model High-Tech Biogas Plant. Converting organic waste into clean, renewable energy since 2013.',
        ],
        'boats' => [
            'title'       => 'Boating Products',
            'badge'       => 'Watercraft Range',
            'description' => 'High-quality, durable boats — including speed, pedal, row boats, and kayaks — built for safe commercial use. Ideal for resorts, water parks, and tourism businesses.',
        ],
        'solar' => [
            'title'       => 'Solar Products',
            'badge'       => 'Solar Solutions',
            'description' => 'Efficient and eco-friendly solar solutions including solar water heaters, solar panels, and solar-powered incinerators.',
        ],
        'frp' => [
            'title'       => 'FRP Products',
            'badge'       => 'Other Products',
            'description' => 'Redefining durability with premium FRP Fish Tanks, Mini Fish Tanks, and Doors.',
        ],
    ];

    // Overlay DB entries on top of hard-coded defaults
    foreach ($categoriesContent['categories'] ?? [] as $item) {
        if (!empty($item['slug'])) {
            $defaultCategoryData[$item['slug']] = [
                'title'       => $item['title']       ?? ($defaultCategoryData[$item['slug']]['title']       ?? $item['slug']),
                'badge'       => $item['badge']       ?? ($defaultCategoryData[$item['slug']]['badge']       ?? ''),
                'description' => $item['description'] ?? ($defaultCategoryData[$item['slug']]['description'] ?? ''),
            ];
        }
    }
    $categoryData = $defaultCategoryData;
@endphp

<!-- ─── HERO ─── -->
<section class="w-full pt-24 md:pt-28 pb-10 md:pb-12 lg:pb-14 px-5 sm:px-6 md:px-8 lg:px-10 overflow-hidden products-hero">
    <div class="flex flex-col items-center text-center pt-6 sm:pt-8 md:pt-12 lg:pt-14 relative z-2">
        <h3 class="montserrat text-lg font-medium mb-4 flex items-center gap-3 text-[#BFBFBF] reveal">
            <a href="{{ route('home') }}">Home -</a>
            <span class="text-[#022A5B]">{{ $categorySlug ? ucfirst($categorySlug) : 'All Products' }}</span>
        </h3>
        <h2 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] reveal">
            {{ $heroContent['heading'] ?? 'Our Complete Product Range' }}
            <br><span class="text-[#6CD4FF]">{{ $heroContent['highlight_text'] ?? 'Product Range' }}</span>
        </h2>
        <p class="section-paragraph mt-5 text-[#000C1C] xl:w-1/2 lg:w-2/3 md:w-3/4 sm:w-11/12 w-full reveal">
            {{ $heroContent['paragraph'] ?? 'From patented biogas technology and renewable solar solutions to high-performance FRP boats and custom water storage — everything Emerald Enterprises makes is built to last, made to perform, and designed for a sustainable future.' }}
        </p>
        <div class="filter-tabs mt-6 reveal" id="heroFilterTabs">
            <button class="filter-tab {{ !$categorySlug ? 'active' : '' }}" data-cat="all">All Products</button>
            @foreach($categories as $cat)
                <button class="filter-tab {{ $categorySlug == $cat->slug ? 'active' : '' }}" data-cat="{{ $cat->slug }}">{{ $cat->name }}</button>
            @endforeach
        </div>
    </div>
</section>

<!-- ─── STATS BAR ─── -->
{{-- Reading $stat['number'] (not 'value') to match the DB field name --}}
<div class="stats-bar px-5 sm:px-6 md:px-8 lg:px-10 py-6 sm:mx-auto rounded-2xl mx-4 sm:w-11/12 md:w-4/5 lg:w-2/3 xl:w-1/2">
    <div class="flex items-center justify-center gap-6 sm:gap-10 md:gap-14 flex-wrap">
        @foreach($statItems as $i => $stat)
            @if($i > 0)
            <div class="stat-divider hidden sm:block"></div>
            @endif
            <div class="stat-item">
                <span class="stat-number">{{ $stat['number'] }}</span>
                <span class="stat-label">{{ $stat['label'] }}</span>
            </div>
        @endforeach
    </div>
</div>

<!-- ─── STICKY FILTER BAR ─── -->
<div class="filter-sticky mx-auto w-10/12 lg:w-7/12 px-5 sm:px-6 md:px-8 py-4 reveal">
    <div class="filter-tabs" id="stickyFilterTabs">
        <button class="filter-tab {{ !$categorySlug ? 'active' : '' }}" data-cat="all">All</button>
        @foreach($categories as $cat)
            <button class="filter-tab {{ $categorySlug == $cat->slug ? 'active' : '' }}" data-cat="{{ $cat->slug }}">{{ $cat->name }}</button>
        @endforeach
    </div>
</div>

<!-- ─── DYNAMIC PRODUCT SECTIONS ─── -->
@if(!empty($productsByCategory))
    @foreach($productsByCategory as $catSlug => $data)
        @php
            $category = $data['category'];
            $products = $data['products'];
            $bgClass  = $loop->index % 2 == 0 ? 'bg-white' : 'bg-[#F5F5F5]';

            $catMeta = $categoryData[$catSlug] ?? [
                'title'       => $category->name,
                'badge'       => $category->name . ' Products',
                'description' => 'Discover our premium range of ' . $category->name . ' products designed for quality and performance.',
            ];
        @endphp

        <section class="category-section px-5 sm:px-6 md:px-8 lg:px-10 pt-10 pb-6 sm:pb-8 md:pb-12 {{ $bgClass }}"
                 data-cat="{{ $catSlug }}" id="cat-{{ $catSlug }}">

            <div class="category-badge reveal">{{ $catMeta['badge'] }}</div>
            <div class="mb-6">
                <h3 class="poppins font-black text-2xl md:text-3xl lg:text-[36px] text-[#022A5B] reveal">
                    {{ $catMeta['title'] }}
                </h3>
                <p class="section-paragraph text-[#000C1C] mt-2 lg:w-7/12 reveal">
                    {{ $catMeta['description'] }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                <div class="product-card-new reveal">
                    <a href="{{ route('frontend.products.show', $product->slug) }}" class="product-card-img">
                        @php $primaryImage = $product->images->first(); @endphp
                        @if($primaryImage)
                            <img src="{{ asset($primaryImage->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                        @elseif($product->featured_image)
                            <img src="{{ asset($product->featured_image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <img src="{{ asset('assets/images/placeholder.jpg') }}" alt="{{ $product->name }}" loading="lazy">
                        @endif
                        <div class="product-card-img-overlay"></div>
                    </a>
                    <div class="product-card-body">
                        <h4 class="product-card-title">{{ $product->name }}</h4>
                        <p class="product-card-subtitle">{{ $product->short_description ?: Str::limit(strip_tags($product->description), 60) }}</p>
                        <div class="product-card-footer">
                            <button class="product-enquiry-btn" onclick="openEnquiryModal('{{ $product->name }}')">Enquire</button>
                            <a href="{{ route('frontend.products.show', $product->slug) }}" class="product-detail-btn">View Details <i class="bx bx-right-arrow-alt"></i></a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    @endforeach
@endif


{{-- Always render no-results, hidden by default --}}
<div class="no-results px-5 py-16 text-center" id="noResults" style="display:none;">
    <i class="bx bx-search-alt" style="font-size:48px; color:#ccc;"></i>
    <p class="poppins font-semibold text-xl text-[#022A5B] mt-4">No products found in this category.</p>
</div>

<!-- ─── CTA BANNER ─── -->
{{-- DB shape: { heading, paragraph, button_text, button_link, image } --}}
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pt-6 pb-10 sm:pb-12 md:pb-14 bg-white">
    <div class="cta-banner px-8 sm:px-10 md:px-14 py-10 md:py-14 flex flex-col md:flex-row items-center justify-between gap-8">
        <div class="relative z-1 text-center md:text-left" style="width: 68%;">
            <h3 class="poppins font-black text-2xl md:text-3xl lg:text-[36px] text-white leading-tight reveal" style="width: 45%;">
                {{ $ctaContent['heading'] ?? "Can't find what you're looking for?" }}
            </h3>
            <p class="montserrat text-sm font-light text-[rgba(255,255,255,0.8)] mt-3 leading-6 md:w-10/12 reveal">
                {{ $ctaContent['paragraph'] ?? 'Our team is ready to help you find the right product or build a custom solution tailored to your specific needs. Reach out today.' }}
            </p>
        </div>
        <div class="relative z-1 flex flex-col sm:flex-row gap-3 shrink-0 reveal">
            <a href="{{ $ctaContent['button_link'] ?? route('contact') }}"
               class="primary-button text-center bg-[#6CD4FF] text-[#022A5B] font-bold">
                {{ $ctaContent['button_text'] ?? 'Contact Us' }}
            </a>
            <button type="button" class="primary-outline-button quote-button text-center" onclick="openEnquiryModal()">
                Get a Quote
            </button>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const filterButtons    = $('.filter-tab');
    const categorySections = $('.category-section');

    function filterProducts(category) {
        let hasVisible = false;

        categorySections.each(function() {
            const sectionCat = $(this).data('cat');
            if (category === 'all' || sectionCat === category) {
                $(this).css('display', '');  // reset to default instead of .show()
                hasVisible = true;
            } else {
                $(this).css('display', 'none');
            }
        });

        $('#noResults').toggle(!hasVisible);

        filterButtons.removeClass('active');
        $('.filter-tab[data-cat="' + category + '"]').addClass('active');

        const url = new URL(window.location.href);
        if (category === 'all') {
            url.searchParams.delete('cat');
        } else {
            url.searchParams.set('cat', category);
        }
        window.history.pushState({}, '', url);
    }
    filterButtons.on('click', function() {
        filterProducts($(this).data('cat'));
    });

    // On page load, apply filter from URL or show all
    const activeCat = new URLSearchParams(window.location.search).get('cat');
    if (activeCat) {
        filterProducts(activeCat);
    } else {
        filterProducts('all');
    }
});
</script>
@endpush