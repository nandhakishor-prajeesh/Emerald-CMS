<!-- Start::app-sidebar -->
@php
    use Illuminate\Support\Str;

    $currentRoute = Route::currentRouteName();

    $isPagesActive = Str::startsWith($currentRoute, [
        'admin.home',
        'admin.about',
        'admin.contact',
        'admin.products-page',
        'admin.faq-page',
        'admin.terms-page',
        'admin.footer',
        'admin.floating-buttons',
    ]);

    $isProductsActive = Str::startsWith($currentRoute, [
        'admin.products.'
    ]);

    $isDashboardActive = Str::startsWith($currentRoute, [
        'admin.dashboard'
    ]);

    $isSeoActive = Str::startsWith($currentRoute, [
        'admin.seo.'
    ]);
@endphp
        <aside class="app-sidebar sticky" id="sidebar">

            <!-- Start::main-sidebar-header -->
            <div class="main-sidebar-header">
                <a href="index.html" class="header-logo">
                    <img src="{{ asset('backend/assets/images/brand-logos/logo-1.png') }}" alt="logo" class="desktop-logo">
                    <img src="{{ asset('backend/assets/images/brand-logos/logo-small.png') }}" alt="logo" class="toggle-logo">
                    <img src="{{ asset('backend/assets/images/brand-logos/logo-1.png') }}" alt="logo" class="desktop-dark">
                    <img src="{{ asset('backend/assets/images/brand-logos/logo-small.png') }}" alt="logo" class="toggle-dark">
                    <img src="{{ asset('backend/assets/images/brand-logos/logo-1.png') }}" alt="logo" class="desktop-white">
                    <img src="{{ asset('backend/assets/images/brand-logos/logo-small.png') }}" alt="logo" class="toggle-white">
                </a>
            </div>
            <!-- End::main-sidebar-header -->

            <!-- Start::main-sidebar -->
            <div class="main-sidebar" id="sidebar-scroll">

                <!-- Start::nav -->
                <nav class="main-menu-container nav nav-pills flex-column sub-open">
                    <div class="slide-left" id="slide-left">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path> </svg>
                    </div>
                    <ul class="main-menu">
                        <!-- Start::slide__category -->
                        <li class="slide__category"><span class="category-name">Main</span></li>
                        <!-- End::slide__category -->

                        <!-- Start::slide -->
                        <li class="slide {{ $isDashboardActive ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" 
                               class="side-menu__item {{ $isDashboardActive ? 'active' : '' }}">
                                <i class="bx bx-home side-menu__icon"></i>
                                <span class="side-menu__label">Dashboards</span>
                            </a>
                        </li>
                        <!-- End::slide -->
                        <!-- Start::slide -->
                        <li class="slide {{ $isProductsActive ? 'active' : '' }}">
                            <a href="{{ route('admin.products.index') }}" 
                            class="side-menu__item {{ $isProductsActive ? 'active' : '' }}">
                                <i class="bx bx-package side-menu__icon"></i>
                                <span class="side-menu__label">Products</span>
                            </a>
                        </li>
                        <!-- End::slide -->

                        <!-- Start::slide -->
                        <li class="slide {{ $isSeoActive ? 'active' : '' }}">
                            <a href="{{ route('admin.seo.index') }}" 
                            class="side-menu__item {{ $isSeoActive ? 'active' : '' }}">
                                <i class="bx bx-search-alt-2 side-menu__icon"></i>
                                <span class="side-menu__label">Seo Management</span>
                            </a>
                        </li>
                        <!-- End::slide -->

                        <li class="slide has-sub {{ $isPagesActive ? 'active open' : '' }}">

                            <a href="javascript:void(0);" 
                            class="side-menu__item {{ $isPagesActive ? 'active open' : '' }}">
                                <i class="bx bx-file side-menu__icon"></i>
                                <span class="side-menu__label">Pages</span>
                                <i class="fe fe-chevron-right side-menu__angle"></i>
                            </a>

                            <ul class="slide-menu child1 {{ $isPagesActive ? 'open' : '' }}">

                                <li>
                                    <a href="{{ route('admin.home.index') }}" 
                                    class="side-menu__item {{ Request::routeIs('admin.home.*') ? 'active' : '' }}">
                                        Home
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('admin.products-page.index') }}"
                                    class="side-menu__item {{ Request::routeIs('admin.products-page.*') ? 'active' : '' }}">
                                        Products Page
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('admin.about.index') }}" 
                                    class="side-menu__item {{ Request::routeIs('admin.about.*') ? 'active' : '' }}">
                                        About-us
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('admin.contact.index') }}" 
                                    class="side-menu__item {{ Request::routeIs('admin.contact.*') ? 'active' : '' }}">
                                        Contact-us
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.faq-page.index') }}" 
                                    class="side-menu__item {{ Request::routeIs('admin.faq-page.*') ? 'active' : '' }}">
                                        Faq
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.terms-page.index') }}" 
                                    class="side-menu__item {{ Request::routeIs('admin.terms-page.*') ? 'active' : '' }}">
                                        Terms and conditions
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.footer.index') }}" 
                                    class="side-menu__item {{ Request::routeIs('admin.footer.*') ? 'active' : '' }}">
                                        Footer
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.floating-buttons.index') }}" 
                                    class="side-menu__item {{ Request::routeIs('admin.floating-buttons.*') ? 'active' : '' }}">
                                        Floating Buttons
                                    </a>
                                </li>

                            </ul>
                        </li>
                    </ul>
                    <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24"> <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path> </svg></div>
                </nav>
                <!-- End::nav -->

            </div>
            <!-- End::main-sidebar -->

        </aside>
        <!-- End::app-sidebar -->