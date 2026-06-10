@php
    $floatingSettings = \App\Models\FloatingButton::getSettings();
@endphp

<div class="floating-buttons">
    <a href="tel:+{{ $floatingSettings->phone }}" class="float-btn float-call">
        <i class="bx bx-phone"></i>
    </a>
    <a href="https://wa.me/{{ $floatingSettings->whatsapp }}" target="_blank" class="float-btn float-whatsapp">
        <i class="bxl bx-whatsapp"></i>
    </a>
</div>