{{-- resources/views/frontend/contact.blade.php --}}
@extends('frontend.layouts.app')

@section('content')

{{-- HERO SECTION START --}}
<section class="w-full pt-24 md:pt-28 pb-6 sm:pb-8 md:pb-12 lg:pb-14 px-5 sm:px-6 md:px-8 lg:px-10 overflow-hidden contact-hero">
    <div class="flex flex-col items-center gap-5 pt-6 sm:pt-8 md:pt-12 lg:pt-14">
        <div class="flex flex-col items-center justify-center md:w-4/5 xl:w-1/2 text-center">
            <h3 class="montserrat text-lg font-medium mb-4 flex items-center gap-3 text-[#BFBFBF] reveal">
                <a href="{{ route('home') }}">Home -</a>
                <span class="text-[#022A5B]">Contact Us</span>
            </h3>
            <h2 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 lg:text-[46px] lg:leading-13.5 text-[#022A5B] reveal">
                {{ $heroData['heading'] }} <br><span class="text-[#6CD4FF]">{{ $heroData['highlight_text'] }}</span>
            </h2>
            <p class="section-paragraph mt-5 text-[#000C1C] reveal">
                {{ $heroData['description'] }}
            </p>
        </div>

        {{-- Info Cards --}}
        <div class="w-full lg:w-4/5 grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($infoData['cards'] as $card)
                @if(!empty($card['link']))
                    <a href="{{ $card['link'] }}" target="{{ str_starts_with($card['link'], 'http') ? '_blank' : '_self' }}" 
                       class="contact-info-card reveal" style="text-decoration:none;">
                        <div class="contact-info-icon">
                            <i class="{{ $card['icon'] }}"></i>
                        </div>
                        <div>
                            <p class="contact-info-label">{{ $card['label'] }}</p>
                            <p class="contact-info-value">{{ $card['value'] }}</p>
                        </div>
                    </a>
                @else
                    <div class="contact-info-card reveal">
                        <div class="contact-info-icon">
                            <i class="{{ $card['icon'] }}"></i>
                        </div>
                        <div>
                            <p class="contact-info-label">{{ $card['label'] }}</p>
                            <p class="contact-info-value">{{ $card['value'] }}</p>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
{{-- HERO SECTION END --}}

{{-- FORM + MAP SECTION START --}}
<section class="px-5 sm:px-6 md:px-8 lg:px-10 py-6 sm:py-8 md:py-12 lg:py-14 overflow-hidden bg-white">
    <div class="flex flex-col lg:flex-row lg:justify-between gap-8 lg:gap-10 items-start">

        {{-- Contact Form --}}
        <div class="w-full lg:w-[55%]">
            <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 text-[#022A5B] mb-2 reveal">
                {{ $formData['heading'] }}
            </h3>
            <p class="section-paragraph text-[#000C1C] mb-6 reveal">
                {{ $formData['description'] }}
            </p>

            <div class="contact-form-wrap reveal">
                <form id="contactForm" method="POST" action="">
                    @csrf
                    <div style="display:flex; flex-direction:column; gap:18px;">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="full-name">Full Name *</label>
                                <input type="text" id="full-name" name="name" placeholder="John Doe">
                                <span class="field-error-msg" id="err-name"><i class="bx bx-error-circle"></i>Please enter your full name.</span>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" placeholder="+91 XXXXX XXXXX">
                                <span class="field-error-msg" id="err-phone"><i class="bx bx-error-circle"></i>Enter a valid phone number.</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" placeholder="you@example.com">
                            <span class="field-error-msg" id="err-email"><i class="bx bx-error-circle"></i>Enter a valid email address.</span>
                        </div>

                        <div class="form-group">
                            <label for="product">Product of Interest</label>
                            <select id="product" name="product">
                                <option value="" disabled selected>Select a product</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Tell us about your requirements..."></textarea>
                            <span class="field-error-msg" id="err-message"><i class="bx bx-error-circle"></i>Please write your message.</span>
                        </div>

                        <button type="submit" class="submit-button" id="submit-btn">
                            {{ $formData['button_text'] }} <i class="bx bx-send"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Map --}}
        <div class="w-full lg:w-[40%]">
            <h3 class="poppins font-black text-3xl leading-9 md:text-[36px] md:leading-10 text-[#022A5B] mb-2 reveal">
                {{ $mapData['heading'] }}
            </h3>
            <p class="section-paragraph text-[#000C1C] mb-6 reveal">
                {{ $mapData['description'] }}
            </p>
            <div class="map-container reveal">
                {!! $mapData['embed_code'] !!}
            </div>
        </div>

    </div>
</section>
{{-- FORM + MAP SECTION END --}}

{{-- Success Popup Start --}}
<div class="popup-overlay" id="successPopup">
    <div class="popup-card">
        <div class="popup-icon-wrap">
            <i class="bx bx-check"></i>
        </div>
        <p class="popup-title">Message Sent!</p>
        <p class="popup-body">{{ $formData['success_message'] }}</p>
        <button class="popup-close-btn" id="pop-up-close">Got it, thanks!</button>
    </div>
</div>
{{-- Success Popup End --}}

@endsection

@push('scripts')
<script>
    fetch('/enquiry/products')
        .then(function(res) { return res.json(); })
        .then(function(res) {
            if (!res.status) return;
            var select = document.getElementById('product');
            res.data.forEach(function(p) {
                var option = document.createElement('option');
                option.value = p.name;
                option.textContent = p.name;
                select.appendChild(option);
            });
        })
        .catch(function(err) {
            console.error('Failed to load products:', err);
        });
document.getElementById('submit-btn').onclick = function(e) {
    e.preventDefault();
    e.stopPropagation();

    var name    = document.getElementById('full-name').value.trim();
    var phone   = document.getElementById('phone').value.trim();
    var email   = document.getElementById('email').value.trim();
    var message = document.getElementById('message').value.trim();
    var product = document.getElementById('product').value || null;


    if (!name || !phone || !email) {
        alert('Please fill all required fields.');
        return;
    }

    document.getElementById('submit-btn').disabled = true;

    fetch("{{ config('services.crm.url') }}/api/enquiries", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            name: name,
            phone: phone,
            email: email,
            product_name: product,
            message: message,
            location: null,
            quantity: null,
        })
    })
    .then(function(res) { return res.json(); })
    .then(function(res) {
        console.log(res);
        if (res.status) {
            document.getElementById('contactForm').reset();
            document.getElementById('successPopup').classList.add('show');
        } else {
            alert('Something went wrong.');
        }
    })
    .catch(function(err) {
        console.error(err);
        alert('Submission failed.');
    })
    .finally(function() {
        document.getElementById('submit-btn').disabled = false;
    });
};

document.getElementById('pop-up-close').onclick = function() {
    document.getElementById('successPopup').classList.remove('show');
};
</script>
@endpush