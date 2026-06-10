<!-- HEADER SECTION START -->
    <div class="flex justify-center pt-4 md:pt-6 fixed w-full z-10 header-reveal">
        <header class="px-4 sm:px-6 md:px-8 lg:px-10 py-3 w-11/12 lg:w-8/12 relative">
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" >
                    <img src="{{ asset('frontend/assets/EMERALD_LOGO.webp') }}" alt="Emerald Logo" class="logo" loading="lazy">
                </a>

                <nav class="md:flex items-center justify-between gap-6 p-4 md:p-0 w-full navigation">

                    <div class="flex flex-col md:flex-row items-center justify-center gap-2 md:gap-5 lg:gap-6 w-full">
                        <a href="{{ route('home') }}" class="nav-link">Home</a>
                        <a href="{{ route('about') }}" class="nav-link">About Us</a>
                        <div class="drop-down w-full md:w-auto">
                            <div class="drop-button flex items-center justify-center gap-1 nav-link">
                                <button class="cursor-pointer">Products</button>
                                <i class="bx bx-chevron-down"></i>
                            </div>

                            <div class="drop-down-content">
                                <div class="flex flex-col gap-2 p-3">
                                    <a href="{{ route('frontend.products.index') }}" class="nav-link">All Products</a>
                                    <a href="{{ route('frontend.products.index') }}?cat=biogas" class="nav-link">Biogas</a>
                                    <a href="{{ route('frontend.products.index') }}?cat=solar" class="nav-link">Solar Panels</a>
                                    <a href="{{ route('frontend.products.index') }}?cat=boats" class="nav-link">Speed Boats</a>
                                    <a href="{{ route('frontend.products.index') }}?cat=frp" class="nav-link">Other Products</a>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('contact') }}" class="nav-link">Contact Us</a>
                    </div>

                    <button class="primary-button">ENQUIRY NOW</button>
                </nav>

                <button class="menu-toggle flex md:hidden">
                    <i class="bx bx-menu"></i>
                </button>
            </div>
        </header>
    </div>
    <!-- HEADER SECTION END -->