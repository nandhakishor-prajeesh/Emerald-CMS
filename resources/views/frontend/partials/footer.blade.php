@php
    use App\Models\FooterSection;
    
    $footerData = FooterSection::getAllSections();
    
    $quickLinks = $footerData['quick_links']['links'] ?? [];
    $categoriesLinks = $footerData['categories']['links'] ?? [];
    $othersLinks = $footerData['others']['links'] ?? [];
    $contact = $footerData['contact'] ?? [];
    $copyright = $footerData['copyright'] ?? [];
    $socialLinks = $footerData['social_links']['links'] ?? [];
    $logo = $footerData['logo']['image'] ?? '';
@endphp

<!-- FOOTER SECTION START -->
<footer class="px-5 sm:px-6 md:px-8 lg:px-10 py-6 sm:py-8 md:py-12 lg:py-14 bg-white">
    <div class="flex flex-col lg:flex-row justify-between gap-10 lg:gap-5 reveal">
        <div class="flex flex-col sm:flex-row justify-between gap-10 sm:gap-5 lg:w-1/2">
            <div class="flex flex-col">
                <h4 class="footer-nav-headline">Quick Links</h4>
                <div class="flex flex-col gap-2.5 lg:mt-5 md:mt-4 mt-3">
                    @foreach($quickLinks as $link)
                        <a href="{{ $link['url'] }}" class="footer-nav-link">{{ $link['text'] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="flex flex-col">
                <h4 class="footer-nav-headline">Categories</h4>
                <div class="flex flex-col gap-2.5 lg:mt-5 md:mt-4 mt-3">
                    @foreach($categoriesLinks as $link)
                        <a href="{{ $link['url'] }}" class="footer-nav-link">{{ $link['text'] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="flex flex-col">
                <h4 class="footer-nav-headline">Others</h4>
                <div class="flex flex-col gap-2.5 lg:mt-5 md:mt-4 mt-3">
                    @foreach($othersLinks as $link)
                        <a href="{{ $link['url'] }}" class="footer-nav-link">{{ $link['text'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="lg:w-4/12">
            <h4 class="footer-nav-headline">{{ $contact['heading'] ?? 'Contact Information' }}</h4>
            <div class="flex flex-col gap-2.5 lg:mt-5 md:mt-4 mt-3">
                <a href="{{ $contact['address_url'] ?? '#' }}" target="_blank" class="footer-nav-link" style="font-weight:300;">
                    <i class="bx bx-location"></i>
                    <span>{{ $contact['address'] ?? '' }}</span>
                </a>
                <a href="tel:{{ $contact['phone'] ?? '' }}" class="footer-nav-link">
                    <i class="bx bx-phone"></i>
                    <span>{{ $contact['phone'] ?? '' }}</span>
                </a>
                <a href="mailto:{{ $contact['email'] ?? '' }}" class="footer-nav-link">
                    <i class="bx bx-envelope"></i> 
                    {{ $contact['email'] ?? '' }}
                </a>
            </div>
        </div>
    </div>
    <div class="flex justify-between items-end flex-wrap gap-6 mt-6 reveal">
        <a href="{{ route('home') }}">
            <img src="{{ $logo ? asset($logo) : asset('frontend/assets/EMERALD_LOGO.webp') }}" alt="LOGO" class="logo" loading="lazy">
        </a>
        <div class="flex flex-col grow">
            <div class="flex items-center justify-end gap-5">
                @foreach($socialLinks as $link)
                    <a href="{{ $link['url'] }}" target="_blank" class="social-media-link">
                        <i class="bx {{ $link['icon'] }}"></i>
                    </a>
                @endforeach
            </div>
            <div class="flex items-center justify-end gap-1 flex-wrap">
                <span class="text-xs montserrat leading-6">{{ $copyright['text'] ?? 'Copyright @' }} {{ $copyright['year'] ?? '2023' }} {{ $copyright['company_name'] ?? 'Emerald Enterprises' }}</span>
                -
                <span class="text-xs montserrat leading-6">All rights reserved</span>
            </div>
        </div>
    </div>
</footer>
<!-- FOOTER SECTION END -->