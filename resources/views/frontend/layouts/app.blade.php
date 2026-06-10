
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO Meta --}}
    <title>@yield('title', $seo?->title ?? 'Emerald Enterprises - Biogas, Solar & FRP Products')</title>
    <meta name="description" content="@yield('meta_description', $seo?->meta_description ?? 'Emerald Enterprises offers patented biogas plants...')">
    <meta name="keywords"    content="@yield('meta_keywords',    $seo?->meta_keywords    ?? 'biogas plant, solar panels, FRP boats, Kerala')">
    <meta name="robots"      content="@yield('meta_robots',      $seo?->meta_robots      ?? 'index, follow')">
    <link rel="canonical"    href="@yield('canonical',           $seo?->canonical        ?? url()->current())">

    {{-- Open Graph --}}
    <meta property="og:type"        content="@yield('og_type',        $seo?->og_type        ?? 'website')">
    <meta property="og:title"       content="@yield('og_title',       $seo?->og_title       ?? $seo?->title ?? 'Emerald Enterprises')">
    <meta property="og:description" content="@yield('og_description',  $seo?->og_description ?? $seo?->meta_description ?? '')">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta property="og:image"       content="@yield('og_image',        $seo?->og_image ? Storage::url($seo->og_image) : asset('frontend/assets/EMERALD_LOGO.webp'))">
    <meta property="og:site_name"   content="Emerald Enterprises">

    {{-- Twitter Card --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="@yield('og_title',      $seo?->og_title       ?? $seo?->title ?? 'Emerald Enterprises')">
    <meta name="twitter:description" content="@yield('og_description', $seo?->og_description ?? $seo?->meta_description ?? '')">
    <meta name="twitter:image"       content="@yield('og_image',       $seo?->og_image ? Storage::url($seo->og_image) : asset('frontend/assets/EMERALD_LOGO.webp'))">

    {{-- Structured Data --}}
    @stack('schema')

    <link rel="icon" href="{{ asset('backend/assets/images/brand-logos/logo-small.png') }}" type="image/x-icon">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('frontend/css/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/custom-style.css') }}">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body>

    @include('frontend.partials.header')
    @yield('content')
    @include('frontend.partials.footer')

    @include('frontend.partials.enquiry')
    @include('frontend.partials.floating-buttons')

    <script src="{{ asset('frontend/js/swiper.min.js') }}"></script>
    <script defer src="{{ asset('frontend/js/script.js') }}"></script>
    @stack('scripts')

</body>
</html>