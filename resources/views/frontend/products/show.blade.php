@extends('frontend.layouts.app')

@section('title', $product->name . ' - Emerald Enterprises')

@section('title',            $product->meta_title       ?: $product->name . ' – Emerald Enterprises')
@section('meta_description', $product->meta_description ?: Str::limit(strip_tags($product->description), 160))
@section('meta_keywords',    $product->name . ', ' . $product->category->name . ', Emerald Enterprises')
@section('og_title',         $product->meta_title       ?: $product->name)
@section('og_description',   $product->meta_description ?: Str::limit(strip_tags($product->description), 160))
@section('og_image',         $product->featured_image   ? asset($product->featured_image) : asset('frontend/assets/EMERALD_LOGO.webp'))

@section('content')

<!-- MAIN PRODUCT SECTION -->
<main class="pt-24 md:pt-28 px-5 sm:px-6 md:px-8 lg:px-10 pb-10 md:pb-14 bg-white">

    <!-- Breadcrumb -->
    <div class="flex justify-end pt-6 md:pt-8 lg:pt-10">
        <div class="breadcrumb mb-6 reveal w-full lg:w-[53.5%]">
            <a href="{{ route('home') }}">Home</a>
            <i class="bx bx-chevron-right"></i>
            <a href="{{ route('frontend.products.index') }}">Products</a>
            <i class="bx bx-chevron-right"></i>
            <a href="{{ route('frontend.products.index', ['cat' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            <i class="bx bx-chevron-right"></i>
            <span class="current">{{ $product->name }}</span>
        </div>
    </div>

    <!-- Product Layout -->
    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start">

        <!-- LEFT — Gallery Images -->
        <div class="w-full lg:w-[44%] lg:sticky lg:top-28 reveal">
            @if($product->images->isNotEmpty())
                <div class="swiper productGallerySwiper mb-4">
                    <div class="swiper-wrapper">
                        @foreach($product->images->sortBy('sort_order') as $image)
                        <div class="swiper-slide">
                            <div class="product-img-wrap">
                                <img src="{{ asset($image->image_path) }}" loading="lazy" alt="{{ $product->name }}">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                @if($product->images->count() > 1)
                <div class="swiper productThumbsSwiper">
                    <div class="swiper-wrapper">
                        @foreach($product->images->sortBy('sort_order') as $image)
                        <div class="swiper-slide">
                            <img src="{{ asset($image->image_path) }}" alt="{{ $product->name }}" class="cursor-pointer">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @elseif($product->featured_image)
                <div class="product-img-wrap">
                    <img src="{{ asset($product->featured_image) }}" loading="lazy" alt="{{ $product->name }}">
                </div>
            @else
                <div class="product-img-wrap bg-gray-100 flex items-center justify-center" style="min-height: 400px;">
                    <i class="bx bx-image" style="font-size: 80px; color: #ccc;"></i>
                </div>
            @endif
        </div>

        <!-- RIGHT — Details -->
        <div class="w-full lg:w-[56%] flex flex-col gap-6">

            <!-- Title + Description -->
            <div class="reveal">
                <h1 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B]">{{ $product->name }}</h1>
                
                <!-- Quick spec chips (highlights) -->
                @if($product->highlights->isNotEmpty())
                <div class="spec-chips">
                    @foreach($product->highlights as $highlight)
                        <span class="spec-chip">
                            @if($highlight->icon)<i class="bx {{ $highlight->icon }}"></i>@endif
                            {{ $highlight->label }}
                        </span>
                    @endforeach
                </div>
                @endif
                
                <div class="section-paragraph mt-5 text-[#000C1C]">
                    {!! nl2br(e($product->description)) !!}
                </div>
                
                <button class="book-btn mt-5" onclick="openEnquiryModal('{{ $product->name }}')">
                    <i class="bx bx-calendar-check"></i> BOOK NOW
                </button>
            </div>

            @if(!$hasVariants)
                {{-- SIMPLE PRODUCT DISPLAY --}}
                
                @if($product->specifications->isNotEmpty())
                    @php
                        $groupedSpecs = $product->specifications->groupBy('group_name');
                    @endphp
                    
                    @foreach($groupedSpecs as $groupName => $specs)
                    <div class="info-card reveal">
                        <div class="info-card-header">
                            <h4>{{ $groupName ?: 'Specifications' }}</h4>
                        </div>
                        <table class="info-table">
                            @foreach($specs as $spec)
                              <tr>
                                <td>{{ $spec->key_name }}</td>
                                <td>{{ $spec->value }}</td>
                              </tr>
                            @endforeach
                        </table>
                    </div>
                    @endforeach
                @endif
                
                @if($product->variants->isNotEmpty())
                <div class="rates-card reveal">
                    <div class="rates-card-header">
                        <h4>Rates</h4>
                    </div>
                    @foreach($product->variants as $variant)
                    <div class="rate-row">
                        <span class="rate-label"><i class="bx bx-group"></i> {{ $variant->name }}</span>
                        <div>
                            <p class="rate-price">₹ {{ number_format($variant->price) }}/-</p>
                            @php
                                $priceNote = $variant->price_note;
                            @endphp
                            @if($priceNote)
                                <p class="rate-gst">{{ $priceNote }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                    <div class="px-5 py-4">
                        <p class="transport-note">
                            <i class="bx bx-info-circle"></i>
                            Note: Transportation charges will be extra.
                        </p>
                    </div>
                </div>
                @endif
                
            @else
                {{-- VARIANT PRODUCT DISPLAY --}}
                @foreach($product->variants as $variant)
                <div class="info-card reveal">

                    <!-- HEADER -->
                    <div class="info-card-header">
                        <h4>{{ $variant->name }}</h4>
                    </div>

                    <!-- SPEC TABLE -->
                    @if($variant->specifications->isNotEmpty())
                    <table class="info-table">
                        @foreach($variant->specifications->sortBy('sort_order') as $spec)
                        <tr>
                            <td>{{ $spec->key_name }}</td>
                            <td>{{ $spec->value }}</td>
                        </tr>
                        @endforeach
                    </table>
                    @endif

                    <!-- ✅ PRICE SECTION (MATCHES HTML DESIGN) -->
                    @if($variant->price)
                    <div class="rate-row">
                        <span class="rate-label">
                            <i class="bx bx-tag"></i> Price
                        </span>

                        <div>
                            <p class="rate-price">
                                ₹ {{ number_format($variant->price) }}/-
                            </p>

                            @if($variant->price_note)
                                <p class="rate-gst">
                                    {{ $variant->price_note }}
                                </p>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>
                @endforeach
                
                <div class="rates-card reveal">
                    <div class="px-5 py-4">
                        <p class="transport-note">
                            <i class="bx bx-info-circle"></i>
                            Note: Transportation charges will be extra. Prices vary by model — contact us for a customised quote.
                        </p>
                    </div>
                </div>
            @endif

        </div>
    </div>
</main>

<!-- RELATED PRODUCTS -->
@if($relatedProducts->isNotEmpty())
<section class="px-5 sm:px-6 md:px-8 lg:px-10 py-8 md:py-12 lg:py-14 bg-[#F2FBFF]">
    <h2 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] mb-2 reveal">Related Products</h2>
    <p class="section-paragraph text-[#000C1C] mb-8 reveal">Explore more from our {{ $product->category->name }} range.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($relatedProducts as $related)
        <div class="product-card-new reveal">
            <a href="{{ route('frontend.products.show', $related->slug) }}" class="product-card-img">
                @php
                    $primaryImage = $related->images->first();
                @endphp
                @if($primaryImage)
                    <img src="{{ asset($primaryImage->image_path) }}" alt="{{ $related->name }}" loading="lazy">
                @else
                    <img src="{{ asset($related->featured_image ?? 'assets/images/placeholder.jpg') }}" alt="{{ $related->name }}" loading="lazy">
                @endif
                <div class="product-card-img-overlay"></div>
            </a>
            <div class="product-card-body">
                <h4 class="product-card-title">{{ $related->name }}</h4>
                <p class="product-card-subtitle">{{ $related->short_description ?: Str::limit(strip_tags($related->description), 50) }}</p>
                <div class="product-card-footer">
                    <button class="product-enquiry-btn" onclick="openEnquiryModal('{{ $related->name }}')">Enquire</button>
                    <a href="{{ route('frontend.products.show', $related->slug) }}" class="product-detail-btn">View Details <i class="bx bx-right-arrow-alt"></i></a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize gallery swiper
    if ($('.productGallerySwiper').length) {
        const gallerySwiper = new Swiper('.productGallerySwiper', {
            loop: true,
            spaceBetween: 10,
            slidesPerView: 1,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
        
        // Thumbnail swiper if exists
        if ($('.productThumbsSwiper').length) {
            const thumbsSwiper = new Swiper('.productThumbsSwiper', {
                loop: false,
                spaceBetween: 10,
                slidesPerView: 4,
                freeMode: true,
                watchSlidesProgress: true,
            });
            gallerySwiper.controller.control = thumbsSwiper;
            thumbsSwiper.controller.control = gallerySwiper;
        }
    }
});
</script>
@endpush