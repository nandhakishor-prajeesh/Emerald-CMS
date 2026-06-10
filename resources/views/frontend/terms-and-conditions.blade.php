@extends('frontend.layouts.app')

@section('title', 'Terms & Conditions - Emerald Enterprises')

@section('meta')
<meta name="description" content="{{ $hero['meta_description'] }}">
@endsection

@section('content')

<!-- HERO SECTION CONTENT START -->
<section class="w-full pt-24 md:pt-28 pb-6 sm:pb-8 md:pb-12 lg:pb-14 px-5 sm:px-6 md:px-8 lg:px-10 overflow-hidden about-hero"
    @if($hero['image']) style="background-image: url('{{ asset($hero['image']) }}'); background-size: cover; background-position: center; position: relative;"
    @endif>
    @if($hero['image'])
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255, 255, 255, 0.85); z-index: 1;"></div>
    @endif
    
    <div class="flex flex-col items-center text-center pt-6 md:pt-8 lg:pt-10 relative z-2">
        <h2 class="montserrat text-lg font-medium mb-4 flex items-center gap-3 text-[#BFBFBF] reveal">
            <a href="{{ route('home') }}">Home -</a> 
            <span class="text-[#022A5B]">{{ $hero['highlight_text'] }}</span>
        </h2>
        <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] reveal">
            {{ $hero['heading'] }} 
            <br> 
            <span class="text-[#6CD4FF]">{{ $hero['highlight_text'] }}</span>
        </h3>
        <p class="section-paragraph mt-5 text-[#000C1C] xl:w-1/2 lg:w-2/3 md:w-3/4 sm:w-11/12 w-full reveal">
            {{ $hero['paragraph'] }}
        </p>
        <div class="last-updated mt-5">
            <i class="bx bx-calendar"></i>
            Last Updated: {{ $hero['last_updated'] }}
        </div>
    </div>
</section>
<!-- HERO SECTION CONTENT END -->

<!-- INTRO SECTION START -->
<section class="bg-white px-10 py-10">
    <div class="max-w-215 mx-auto">
        <div class="terms-callout">
            {!! $intro['content'] !!}
        </div>
    </div>
</section>
<!-- INTRO SECTION END -->

<!-- TERMS ACCORDION SECTION START -->
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pb-6 sm:pb-8 md:pb-12 lg:pb-14 overflow-hidden bg-white">
    <div class="faq-container max-w-215 mx-auto flex flex-col gap-4" id="termsContainer">
        @forelse($termsItems as $index => $item)
        <div class="terms-box faq-box px-5 py-6 {{ $index == 0 ? 'open' : '' }}" data-id="{{ $item->id }}">
            <div class="faq-question">
                <div class="flex items-center gap-2.5">
                    <span class="terms-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}.</span>
                    <h4>{{ $item->title }}</h4>
                </div>
                <i class="bx bx-chevron-right"></i>
            </div>
            <div class="faq-answer">
                {!! $item->content !!}
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <i class="bx bx-file-text" style="font-size: 48px; color: #ccc;"></i>
            <p class="mt-4 text-gray-500">No terms and conditions items found. Please check back later.</p>
        </div>
        @endforelse
    </div>
</section>

<!-- CARDS SECTION START -->
<section class="px-5 sm:px-6 md:px-8 lg:px-10 pb-6 sm:pb-8 md:pb-12 lg:pb-14 overflow-hidden bg-white">
    <div class="max-w-215 mx-auto grid grid-cols-1 lg:grid-cols-2 gap-5">
        
        <!-- Questions Card -->
        <div class="contact-highlight-card p-4 sm:p-6 md:p-8 lg:p-10"
             @if($questionsCard['image']) style="background-image: url('{{ asset($questionsCard['image']) }}'); background-size: cover; background-position: center;" @endif>
            <h4 class="poppins text-white font-black text-lg md:text-xl lg:text-2xl">{{ $questionsCard['heading'] }}</h4>
            <p class="montserrat text-sm leading-6 text-[#F2F2F2]">{{ $questionsCard['paragraph'] }}</p>
            <div class="contact-info-item">
                <i class="bx bx-envelope"></i>
                <span>{{ $questionsCard['email'] }}</span>
            </div>
            <div class="contact-info-item">
                <i class="bx bx-phone"></i>
                <span>{{ $questionsCard['phone'] }}</span>
            </div>
            <div class="contact-info-item">
                <i class="bx bx-location"></i>
                <span>{{ $questionsCard['address'] }}</span>
            </div>
            <a href="{{ $questionsCard['button_link'] }}" class="contact-button">{{ $questionsCard['button_text'] }}</a>
        </div>

        <!-- Commitment Card -->
        <div class="bg-[#F2FBFF] rounded-3xl p-4 sm:p-6 md:p-8 lg:p-10 flex flex-col gap-4 justify-center border border-[#6CD4FF]">
            <div class="w-12 h-12 bg-[linear-gradient(135deg,#6CD4FF,#4db8e8)] rounded-2xl flex items-center justify-center">
                <i class="bx {{ $commitmentCard['icon'] }} text-3xl text-white"></i>
            </div>
            <h4 class="poppins text-[#022A5B] text-xl font-bold">{{ $commitmentCard['heading'] }}</h4>
            <p class="montserrat text-sm leading-6 text-#3a3a4c">
                {!! $commitmentCard['paragraph'] !!}
            </p>
            <div class="flex gap-2 flex-wrap mt-1" id="badgesContainer">
                @foreach($commitmentCard['badges'] as $badge)
                <span class="commit-stat">{{ $badge }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- CARDS SECTION END -->
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Accordion functionality for terms boxes
    $('.terms-box .faq-question').on('click', function() {
        var $box = $(this).closest('.terms-box');
        var isOpen = $box.hasClass('open');
        
        // Optional: Close all other terms boxes
        // $('.terms-box').not($box).removeClass('open');
        
        // Toggle current box
        $box.toggleClass('open');
    });
    
    // Optional: Initialize first term as open if needed
    if ($('.terms-box').first().length && !$('.terms-box').first().hasClass('open')) {
        $('.terms-box').first().addClass('open');
    }
});
</script>
@endpush