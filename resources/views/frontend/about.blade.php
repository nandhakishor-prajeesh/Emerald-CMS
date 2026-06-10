{{-- resources/views/frontend/about.blade.php --}}
@extends('frontend.layouts.app')

@section('content')

{{-- ── HERO SECTION START ── --}}
<section class="w-full pt-24 md:pt-28 pb-6 sm:pb-8 md:pb-12 lg:pb-14 px-5 sm:px-6 md:px-8 lg:px-10 overflow-hidden about-hero">
    <div class="flex flex-col lg:flex-row lg:justify-between items-center lg:items-stretch gap-5">

        <div class="flex flex-col justify-center lg:w-[47.5%]">
            <h2 class="montserrat text-lg font-medium mb-4 flex items-center gap-3 text-[#BFBFBF] reveal">
                <a href="{{ route('home') }}">Home -</a>
                <span class="text-[#022A5B]">About Us</span>
            </h2>

            <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] reveal">
                {{ $heroData['heading'] }} <br>
                <span class="text-[#6CD4FF]">{{ $heroData['highlight_text'] }}</span>
            </h3>

            @if($heroData['paragraph'])
                <p class="section-paragraph mt-5 text-[#000C1C] reveal">
                    {{ $heroData['paragraph'] }}
                </p>
            @endif
        </div>

        <div class="w-full sm:w-4/5 md:w-3/4 lg:w-[47.5%]">
            <img src="{{ $heroData['image'] }}" alt="{{ $heroData['heading'] }}"
                 class="object-cover reveal" loading="lazy">
        </div>

    </div>
</section>
{{-- ── HERO SECTION END ── --}}

{{-- ── ABOUT SECTION START ── --}}
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pt-6 pb-6 sm:pb-8 md:pb-12 lg:pb-14 overflow-hidden bg-white">
    <div class="flex flex-col lg:flex-row lg:justify-between items-center lg:items-stretch gap-5">

        <div class="w-full sm:w-4/5 md:w-3/4 lg:w-[47.5%] flex items-center justify-center order-2 lg:order-1">
            <img src="{{ $aboutData['image'] }}" alt="About Emerald"
                 class="object-cover reveal" loading="lazy">
        </div>

        <div class="flex flex-col justify-center lg:w-[47.5%] text-center lg:text-start order-1 lg:order-2">
            <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] reveal">
                {{ $aboutData['heading'] }}
            </h3>

            @if($aboutData['paragraph_1'])
                <p class="section-paragraph mt-5 text-[#000C1C] reveal">
                    {{ $aboutData['paragraph_1'] }}
                </p>
            @endif

            @if($aboutData['paragraph_2'])
                <p class="section-paragraph mt-3 text-[#000C1C] reveal">
                    {{ $aboutData['paragraph_2'] }}
                </p>
            @endif
        </div>

    </div>
</section>
{{-- ── ABOUT SECTION END ── --}}

{{-- ── CORE VALUES SECTION START ── --}}
@if(!empty($coreValuesData['cards']))
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pt-6 pb-6 sm:pb-8 md:pb-12 lg:pb-14 overflow-hidden bg-white">

    <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] text-center reveal">
        {{ $coreValuesData['section_heading'] }}
    </h3>

    <div class="swiper valueSwiper mt-6 lg:mt-10 lg:w-10/12">
        <div class="swiper-wrapper py-6">

            @foreach($coreValuesData['cards'] as $card)
            <div class="swiper-slide">
                <div class="value-card reveal">
                    <img src="{{ $card['icon'] }}"
                         alt="{{ $card['title'] }}" loading="lazy" class="w-16">
                    <p class="poppins text-[16px] font-semibold text-[#022A5B]">
                        {{ $card['title'] }}
                    </p>
                </div>
            </div>
            @endforeach

        </div>
    </div>

</section>
@endif
{{-- ── CORE VALUES SECTION END ── --}}

{{-- ── MISSION SECTION START ── --}}
@if($missionData['heading'] || $missionData['paragraph'])
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pt-6 pb-6 sm:pb-8 md:pb-12 lg:pb-14 overflow-hidden bg-white">
    <div class="flex flex-col lg:flex-row lg:justify-between items-center lg:items-stretch gap-5">

        <div class="flex flex-col justify-center lg:w-[47.5%] text-center lg:text-start">
            <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] reveal">
                {{ $missionData['heading'] }}
            </h3>

            @if($missionData['paragraph'])
                <p class="section-paragraph mt-5 text-[#000C1C] reveal">
                    {{ $missionData['paragraph'] }}
                </p>
            @endif
        </div>

        <div class="w-full sm:w-4/5 md:w-3/4 lg:w-[47.5%] flex items-center justify-center">
            <img src="{{ $missionData['image'] }}" alt="Mission"
                 class="object-cover rounded-3xl reveal" loading="lazy">
        </div>

    </div>
</section>
@endif
{{-- ── MISSION SECTION END ── --}}

{{-- ── EXPERTISE / CREDENTIALS SECTION START ── --}}
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pt-6 pb-6 sm:pb-8 md:pb-12 lg:pb-14 overflow-hidden bg-white">

    <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] text-center reveal">
        {{ $expertiseData['section_heading'] }}
    </h3>

    @if($expertiseData['description'])
        <p class="section-paragraph mt-3 text-[#000C1C] text-center reveal">
            {{ $expertiseData['description'] }}
        </p>
    @endif

    @if(!empty($expertiseData['logos']))
        <div class="flex justify-center gap-5 flex-wrap mt-6 lg:mt-10">
            @foreach($expertiseData['logos'] as $logo)
                @if($logo['image'])
                    <img src="{{ $logo['image'] }}" alt="{{ $logo['name'] }}"
                         loading="lazy" class="w-32 reveal">
                @endif
            @endforeach
        </div>
    @endif

</section>
{{-- ── EXPERTISE / CREDENTIALS SECTION END ── --}}

@endsection