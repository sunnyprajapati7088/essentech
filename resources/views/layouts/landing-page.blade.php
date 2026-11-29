<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'EssenTechs - AC Repair Website')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Dynamic SEO Meta --}}
    <meta name="description" content="@yield('meta_description', 'Best AC repair and home appliance services in Kerala by EssenTechs.')">
    <meta name="keywords" content="@yield('meta_keywords', 'AC repair, appliance service, refrigerator repair, washing machine repair')">
    {{-- This old layout is only used by /home-appliances-repair-service, which repeats the homepage
         (7 H1s, Kerala-wide title). Kept reachable for any ad links, but hidden from search. --}}
    <meta name="robots" content="@yield('robots', 'noindex, follow')">
    <link rel="canonical" href="{{ \App\Support\Seo::url(html_entity_decode(trim($__env->yieldContent('canonical')), ENT_QUOTES) ?: null) }}">

    {{-- Schema / Structured Data --}}
    @yield('schema')

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}" />
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}" />

    <!-- Google Web Fonts with font-display: swap -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;600;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;600;800&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    </noscript>

    <!-- Icon Font Stylesheet (Single Deduplicated Font Awesome + Bootstrap Icons loaded asynchronously) -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}?v={{ filemtime(public_path('assets/vendor/fontawesome-free/css/all.min.css')) }}" media="print" onload="this.media='all'">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}?v={{ filemtime(public_path('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')) }}" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}?v={{ filemtime(public_path('assets/vendor/fontawesome-free/css/all.min.css')) }}">
        <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}?v={{ filemtime(public_path('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')) }}" rel="stylesheet">
    </noscript>

    <!-- Libraries Stylesheet (Asynchronously loaded non-critical CSS) -->
    <link href="{{ asset('lib/animate/animate.min.css') }}?v={{ filemtime(public_path('lib/animate/animate.min.css')) }}" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}?v={{ filemtime(public_path('lib/owlcarousel/assets/owl.carousel.min.css')) }}" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="{{ asset('lib/animate/animate.min.css') }}?v={{ filemtime(public_path('lib/animate/animate.min.css')) }}" rel="stylesheet">
        <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}?v={{ filemtime(public_path('lib/owlcarousel/assets/owl.carousel.min.css')) }}" rel="stylesheet">
    </noscript>

    <!-- Customized Bootstrap Stylesheet (Critical) -->
    <link href="{{ asset('css/bootstrap.min.css') }}?v={{ filemtime(public_path('css/bootstrap.min.css')) }}" rel="stylesheet">

    <!-- Template Stylesheet (Critical) -->
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
    @yield('style')
    @yield('preload')
    <style>
        .owl-carousel .owl-item img {
            width: auto !important;
            height: auto;
        }

        .owl-carousel .owl-stage {
            transition-timing-function: linear !important;
        }

        .item {
            text-align: center;
        }

        .item img {
            max-width: 100%;
        }
    </style>


    {{-- Google Tag Manager + call/WhatsApp click events (in <head>; GTM itself starts on first interaction or after 5 s) --}}
    @include('partials.gtm-head')
</head>

<body @hasSection('service_name') data-service="@yield('service_name')" @endif>
    @include('partials.gtm-body')

    <!-- Header Start -->
    @include('common.landing-header')
    <!-- Header End -->

    <!-- Content Start -->
    @yield('content')
    <!-- Content End -->

    <!-- Footer Start -->
    @include('common.landing-footer')
    <!-- Footer End -->

    <!-- WhatsApp & Call Buttons Start -->
    <div
        style="position: fixed; top: 50%; right: 20px; transform: translateY(-50%); z-index: 9999; display: flex; flex-direction: column; gap: 15px;">
        <a href="https://wa.me/919746700889" target="_blank" rel="noopener noreferrer" class="btn btn-success"
            style="border-radius: 50%; padding: 18px 20px;" aria-label="Chat with EssenTechs on WhatsApp">
            <i class="fab fa-whatsapp fa-2x text-white" aria-hidden="true"></i>
        </a>
        <a href="tel:+919746700889" class="btn btn-primary" style="border-radius: 50%; padding: 18px 20px;" aria-label="Call EssenTechs customer support">
            <i class="fas fa-phone-alt fa-2x text-white" aria-hidden="true"></i>
        </a>
    </div>
    <!-- WhatsApp & Call Buttons End -->

    <!-- JavaScript Libraries with defer to prevent render blocking (Upgraded to secure jQuery 3.7.1) -->
    <script src="{{ asset('js/vendor/jquery-3.7.1.min.js') }}?v={{ filemtime(public_path('js/vendor/jquery-3.7.1.min.js')) }}" defer></script>
    <script src="{{ asset('js/vendor/bootstrap-5.3.3.bundle.min.js') }}?v={{ filemtime(public_path('js/vendor/bootstrap-5.3.3.bundle.min.js')) }}" defer></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}?v={{ filemtime(public_path('lib/wow/wow.min.js')) }}" defer></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}?v={{ filemtime(public_path('lib/easing/easing.min.js')) }}" defer></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}?v={{ filemtime(public_path('lib/waypoints/waypoints.min.js')) }}" defer></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}?v={{ filemtime(public_path('lib/owlcarousel/owl.carousel.min.js')) }}" defer></script>
    <script src="{{ asset('lib/counterup/counterup.min.js') }}?v={{ filemtime(public_path('lib/counterup/counterup.min.js')) }}" defer></script>
    <script src="{{ asset('lib/parallax/parallax.min.js') }}?v={{ filemtime(public_path('lib/parallax/parallax.min.js')) }}" defer></script>
    <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}" defer></script>
    @yield('script')
</body>

</html>
