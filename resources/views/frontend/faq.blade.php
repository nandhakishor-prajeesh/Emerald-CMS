{{-- resources/views/frontend/faq.blade.php --}}
@extends('frontend.layouts.app')

@section('title', 'Frequently Asked Questions - Emerald Enterprises')

@section('meta')
<meta name="description" content="{{ $heroContent['meta_description'] ?? 'Got questions about our biogas plants, solar solutions, FRP boats, or services? Find clear answers below or reach out to our team directly.' }}">
@endsection

@section('content')

@php
    $heroContent = $hero ?? [];
    $statsContent = $stats ?? [];
    $faqItems = $items ?? collect();
    $ctaContent = $cta ?? [];
    
    // Group FAQ items by category
    $groupedFaqs = $faqItems->where('status', 1)->groupBy('category');
    
    // Define category icons and display names
    $categoryIcons = [
        'biogas' => 'bx-leaf',
        'boats' => 'bx-water',
        'solar' => 'bx-sun',
        'frp' => 'bx-cube',
        'general' => 'bx-info-circle'
    ];
    
    $categoryDisplayNames = [
        'biogas' => 'Biogas',
        'boats' => 'Boats',
        'solar' => 'Solar',
        'frp' => 'FRP Products',
        'general' => 'General'
    ];
    
    // Get unique categories that have active items
    $activeCategories = $faqItems->where('status', 1)->pluck('category')->unique()->values();
@endphp

<!-- HERO SECTION START -->
<section class="w-full pt-24 md:pt-28 pb-8 md:pb-12 lg:pb-14 px-5 sm:px-6 md:px-8 lg:px-10 overflow-hidden faq-hero"
    @if(!empty($heroContent['image'])) style="background-image: url('{{ asset($heroContent['image']) }}'); background-size: cover; background-position: center; position: relative;"
    @endif>
    @if(!empty($heroContent['image']))
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255, 255, 255, 0.85); z-index: 1;"></div>
    @endif
    
    <div class="flex flex-col items-center gap-8 relative z-2">
        <div class="md:w-4/5 xl:w-1/2 text-center">
            <h2 class="montserrat text-lg font-medium mb-4 flex items-center justify-center gap-3 text-center text-[#BFBFBF]">
                <a href="{{ route('home') }}">Home -</a>
                <span class="text-[#022A5B]">{{ $heroContent['highlight_text'] ?? 'FAQ' }}</span>
            </h2>
            <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B]">
                {{ $heroContent['heading'] ?? 'Frequently Asked' }} 
                <br>
                <span class="text-[#6CD4FF]">{{ $heroContent['highlight_text'] ?? 'Questions' }}</span>
            </h3>
            <p class="section-paragraph mt-5 text-[#000C1C]">
                {{ $heroContent['paragraph'] ?? 'Got a question about our biogas plants, solar solutions, FRP boats, or services? Find clear answers below — or reach out to our team directly.' }}
            </p>

            <!-- Stats -->
            @if(!empty($statsContent['stats']) && count($statsContent['stats']) > 0)
            <div class="faq-stats mt-6">
                @foreach($statsContent['stats'] as $stat)
                <div class="faq-stat">
                    <div class="faq-stat-icon"><i class="bx {{ $stat['icon'] ?? 'bx-help-circle' }}"></i></div>
                    <span>{{ $stat['text'] ?? '' }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>
<!-- HERO SECTION END -->
<!-- FAQ CONTENT -->
<section class="px-5 sm:px-6 md:px-8 lg:px-10 py-8 md:py-12 lg:py-14 bg-[#F5F5F5]">

    <div class="w-full lg:w-10/12 xl:w-9/12 mx-auto flex flex-col mb-5">
        <p class="poppins font-semibold text-[#022A5B] mb-3">Search your question</p>
        <div class="faq-search-wrap">
            <i class="bx bx-search"></i>
            <input type="text" class="faq-search" id="faqSearch" placeholder="e.g. How does biogas work?">
            <i class="bx bx-x search-clear" id="searchClear"></i>
        </div>
        <p class="montserrat text-xs text-[#aaa] mt-3">Start typing to filter questions instantly.</p>

        <!-- Category tabs -->
        <div class="faq-category-tabs mt-5" id="catTabs">
            <button class="faq-cat-tab active" data-cat="all"><i class="bx bx-grid-alt"></i> All</button>
            @foreach($activeCategories as $category)
                <button class="faq-cat-tab" data-cat="{{ $category }}">
                    <i class="bx {{ $categoryIcons[$category] ?? 'bx-category' }}"></i> 
                    {{ $categoryDisplayNames[$category] ?? ucfirst($category) }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="w-full lg:w-10/12 xl:w-9/12 mx-auto flex flex-col gap-10" id="faqContent">
        
        @forelse($activeCategories as $category)
            @php
                $categoryItems = $groupedFaqs->get($category, collect());
            @endphp
            
            @if($categoryItems->count() > 0)
            <!-- {{ strtoupper($category) }} SECTION -->
            <div class="faq-group reveal" id="group-{{ $category }}" data-cat="{{ $category }}">
                <div class="faq-group-label-text mb-4">
                    <i class="bx {{ $categoryIcons[$category] ?? 'bx-category' }} text-[13px] align-middle mr-1"></i> 
                    {{ $categoryDisplayNames[$category] ?? ucfirst($category) }}
                </div>

                <div class="faq-container flex flex-col gap-3">
                    @foreach($categoryItems as $index => $item)
                    <div class="faq-box px-5 py-6 {{ $index == 0 ? 'open' : '' }}">
                        <div class="faq-question">
                            <div class="flex items-center gap-2.5">
                                <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}.</span>
                                <h4>{{ $item->question }}</h4>
                            </div>
                            <i class="bx bx-arrow-right-stroke"></i>
                        </div>
                        <div class="faq-answer">
                            {!! nl2br(e($item->answer)) !!}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @empty
            <!-- No FAQ Items -->
            <div class="text-center py-12">
                <i class="bx bx-question-mark" style="font-size: 48px; color: #ccc;"></i>
                <p class="mt-4 text-gray-500">No FAQ items found. Please check back later.</p>
            </div>
        @endforelse

        <!-- No results message -->
        <div class="no-faq-results" id="noFaqResults" style="display: none;">
            <i class="bx bx-search-alt"></i>
            No questions matched your search. Try different keywords or 
            <a href="{{ route('contact') }}" style="color: #6CD4FF; font-weight: 600;">contact us directly</a>.
        </div>

    </div>
</section>
<!-- FAQ CONTENT END -->

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Search and Filter Functionality
    const searchInput = document.getElementById('faqSearch');
    const searchClear = document.getElementById('searchClear');
    const categoryTabs = document.querySelectorAll('.faq-cat-tab');
    const faqGroups = document.querySelectorAll('.faq-group');
    const faqBoxes = document.querySelectorAll('.faq-box');
    const noResultsDiv = document.getElementById('noFaqResults');
    
    let currentCategory = 'all';
    let currentSearchTerm = '';
    
    function filterFaqs() {
        let hasVisible = false;
        
        faqGroups.forEach(group => {
            const groupCategory = group.getAttribute('data-cat');
            const groupFaqs = group.querySelectorAll('.faq-box');
            let groupHasVisible = false;
            
            groupFaqs.forEach(faq => {
                const question = faq.querySelector('.faq-question h4')?.innerText.toLowerCase() || '';
                const answer = faq.querySelector('.faq-answer')?.innerText.toLowerCase() || '';
                const matchesSearch = currentSearchTerm === '' || 
                    question.includes(currentSearchTerm) || 
                    answer.includes(currentSearchTerm);
                
                const matchesCategory = currentCategory === 'all' || groupCategory === currentCategory;
                
                if (matchesSearch && matchesCategory) {
                    faq.style.display = '';
                    groupHasVisible = true;
                    hasVisible = true;
                } else {
                    faq.style.display = 'none';
                }
            });
            
            // Show/hide group based on whether it has visible FAQs
            if (groupHasVisible && (currentCategory === 'all' || groupCategory === currentCategory)) {
                group.style.display = '';
            } else {
                group.style.display = 'none';
            }
        });
        
        // Show/hide no results message
        if (noResultsDiv) {
            noResultsDiv.style.display = hasVisible ? 'none' : 'flex';
        }
    }
    
    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            currentSearchTerm = e.target.value.toLowerCase().trim();
            if (searchClear) {
                searchClear.style.display = currentSearchTerm ? 'flex' : 'none';
            }
            filterFaqs();
        });
    }
    
    // Clear search
    if (searchClear) {
        searchClear.addEventListener('click', function() {
            if (searchInput) {
                searchInput.value = '';
                currentSearchTerm = '';
                searchClear.style.display = 'none';
                filterFaqs();
            }
        });
    }
    
    // Category filter
    categoryTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const category = this.getAttribute('data-cat');
            currentCategory = category;
            
            // Update active state
            categoryTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            filterFaqs();
        });
    });
    
    // FAQ Accordion functionality
    faqBoxes.forEach(box => {
        const question = box.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', function() {
                const isOpen = box.classList.contains('open');
                
                // Close all other FAQs in the same group (optional - uncomment if you want only one open at a time)
                // const parentGroup = box.closest('.faq-group');
                // if (parentGroup) {
                //     parentGroup.querySelectorAll('.faq-box').forEach(otherBox => {
                //         if (otherBox !== box && otherBox.classList.contains('open')) {
                //             otherBox.classList.remove('open');
                //         }
                //     });
                // }
                
                // Toggle current FAQ
                box.classList.toggle('open');
            });
        }
    });
});
</script>
@endpush