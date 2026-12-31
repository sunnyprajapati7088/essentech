<!-- Footer Start -->
@php
    use App\Models\Menu;

    // Fetch top-level menus with pages only (limit 2 for footer)
    $footerMenus = Menu::with('page')
        ->whereNull('parent_id')
        ->where('status', 1)
        ->whereHas('page', function ($q) {
            $q->whereNotNull('menu_id');
        })
        ->orderBy('order', 'asc')
        ->take(2)
        ->get();
@endphp

<footer class="container-fluid bg-dark footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s" aria-label="Footer">
    <div class="container py-5">
        <!-- EssenTechs Logo & Description -->
        <div class="row mb-5">
            <div class="col-lg-8 col-md-10">
                <div class="h3 fw-bold text-white mb-4 d-flex align-items-center">
                    <img class="img-fluid me-3" src="{{ asset('img/icon/icon-02-light.png') }}" alt="EssenTechs Logo" width="40" height="40">
                    EssenTechs
                </div>
                <p class="text-white">
                    At EssenTechs, your comfort comes first. We deliver fast, dependable, and cost-effective repair
                    services you can count on. With easy booking by phone or WhatsApp, our expert technicians are always
                    ready to restore your home appliances to perfect working condition. We do more than fix appliances — we bring peace of mind to your home.
                </p>
            </div>
        </div>

        <!-- 5 Columns Layout -->
        <div class="row g-5">

            <!-- Get in Touch -->
            <div class="col-lg-3 col-md-6">
                <h2 class="h5 text-light mb-4">Get In Touch</h2>
                <p class="text-white-50 mb-2">
                    <i class="fa fa-map-marker-alt me-3 text-primary" aria-hidden="true"></i>
                    {{ config('seo.business.street') }},<br>
                    <span class="ps-4">{{ config('seo.business.locality') }}, {{ config('seo.business.district') }}, {{ config('seo.business.region') }} {{ config('seo.business.postal_code') }}, {{ config('seo.business.country') }}</span>
                </p>
                <p class="text-white-50 mb-2">
                    <i class="fa fa-phone-alt me-3 text-primary" aria-hidden="true"></i>
                    <a href="tel:+919746700889" class="text-white text-decoration-none" aria-label="Call EssenTechs at +91 97467 00889">
                        +91 97467 00889
                    </a>
                </p>
                <p class="text-white-50 mb-3" style="white-space: nowrap">
                    <i class="fa fa-envelope me-3 text-primary" aria-hidden="true"></i>
                    <a href="mailto:info@essentechs.com" class="text-white text-decoration-none" aria-label="Email EssenTechs at info@essentechs.com">
                        info@essentechs.com
                    </a>
                </p>

                <p class="text-white-50 mb-3">
                    <i class="fa fa-clock me-3 text-primary" aria-hidden="true"></i>Opening hours
                    @foreach (\App\Support\Seo::openingHours() as $days => $hours)
                        <br><span class="ps-4">{{ $days }}: {{ $hours }}</span>
                    @endforeach
                </p>

                <!-- Social Icons with Accessible Names -->
                <div class="d-flex mt-3">
                    <a class="btn btn-square rounded-circle me-1" href="https://x.com/TechsEssen" target="_blank" rel="noopener noreferrer" aria-label="Follow EssenTechs on X">
                        <span class="fw-bold">X</span>
                    </a>
                    <a class="btn btn-square rounded-circle me-1" href="https://www.facebook.com/profile.php?id=61579061198660" target="_blank" rel="noopener noreferrer" aria-label="Follow EssenTechs on Facebook">
                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a class="btn btn-square rounded-circle me-1" href="https://www.instagram.com/essentechs/" target="_blank" rel="noopener noreferrer" aria-label="Follow EssenTechs on Instagram">
                        <i class="fab fa-instagram" aria-hidden="true"></i>
                    </a>
                    <a class="btn btn-square rounded-circle me-1" href="https://www.linkedin.com/in/essentechs-info-57464b37b/" target="_blank" rel="noopener noreferrer" aria-label="Follow EssenTechs on LinkedIn">
                        <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                    </a>
                </div>

                <!-- Google Business Profile -->
                <p class="mt-3 mb-0 small">
                    <a href="{{ config('seo.business.google_maps_url') }}" class="text-white text-decoration-none me-3" target="_blank" rel="noopener">
                        <i class="fas fa-map-marker-alt text-primary me-1" aria-hidden="true"></i> Find us on Google
                    </a>
                    <a href="{{ config('seo.business.google_review_url') }}" class="text-white text-decoration-none" target="_blank" rel="noopener">
                        <i class="fas fa-star text-primary me-1" aria-hidden="true"></i> Write a review
                    </a>
                </p>
            </div>

            <!-- Our Services -->
            <div class="col-lg-3 col-md-6">
                <h2 class="h5 text-light mb-4">Our Services</h2>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/ac-service-repair-kochi') }}">Air Conditioner (AC) Service</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/refrigerator-repair-service-kochi') }}">Fridge & Refrigerator Repair</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/washing-machine-repair-service-kochi') }}">Washing Machine Repair</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/microwave-oven-repair-kochi') }}">Microwave Oven Repair</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/water-purifier') }}">RO & Water Purifier Service</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/geyser-repair-kochi') }}">Water Heater & Geyser Repair</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/home-cleaning-services-kochi') }}">Home Cleaning</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/service/amc') }}">Annual Maintenance (AMC)</a>
                <a class="btn btn-link text-warning text-start fw-semibold" href="{{ url('/offers') }}">Offers & Deals</a>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-3 col-md-6">
                <h2 class="h5 text-light mb-4">Quick Links</h2>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/') }}">Home</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/brands') }}">Supported Brands</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/offers') }}">Current Offers</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/blog') }}">Appliance Blog & DIY Tips</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/gallery') }}">Work Gallery</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/about') }}">About Us</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/contact') }}">Contact Us</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/terms') }}">Terms & Conditions</a>
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                @php
                    // Ad landing pages are hidden from the footer unless SHOW_AD_PAGES_IN_MENUS=true
                    $footerAds = config('seo.show_ad_pages_in_menus')
                        ? \App\Models\AdLandingPage::where('status', 'published')->take(3)->get()
                        : collect();
                @endphp
                @foreach($footerAds as $fad)
                    <a class="btn btn-link text-warning text-start" href="{{ url('/' . $fad->slug) }}"><i class="fas fa-bolt me-1 small"></i> {{ $fad->title }}</a>
                @endforeach
            </div>

            <!-- Areas We Serve -->
            <div class="col-lg-3 col-md-6">
                <h2 class="h5 text-light mb-4">Areas We Serve</h2>
                @foreach (config('areas') as $areaSlug => $footerArea)
                    <a class="btn btn-link text-white-50 text-start" href="{{ url('/appliance-repair-' . $areaSlug) }}">Appliance Repair in {{ $footerArea['name'] }}</a>
                @endforeach
                <a class="btn btn-link text-white-50 text-start" href="{{ url('/service-areas') }}">All service areas</a>
            </div>

            <!-- Dynamic Menus -->
            @foreach($footerMenus as $menu)
                <div class="col-lg-3 col-md-6">
                    <h2 class="h5 text-light mb-4">{{ $menu->title }}</h2>
                    @foreach($menu->page as $page)
                        <a class="btn btn-link text-white-50 text-start"
                           href="{{ route('pages.show', ['menu_slug' => $menu->slug, 'page_slug' => $page->slug]) }}">
                            {{ $page->title }}
                        </a>
                    @endforeach
                </div>
            @endforeach

        </div>
    </div>

    <p class="container text-white-50 small">EssenTechs is an independent service provider, not an authorised service centre for any appliance brand. Brand names belong to their owners.</p>

    <!-- Copyright -->
    <div class="container-fluid copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0 text-white-50">
                    &copy; <a href="{{ url('/') }}" class="text-white text-decoration-none">EssenTechs</a>. All Rights Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end text-white-50">
                    Trusted Appliance Care Across Kochi & Ernakulam
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Footer End -->

<!-- Popup Modal Start -->
@unless (request()->is('home-cleaning-services-kochi')) {{-- a repair popup would cover the cleaning packages --}}
<div class="modal fade" id="popupServiceModal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="popupServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="popupServiceModalLabel">Need Emergency Repair Service?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close emergency service dialog"></button>
            </div>
            <div class="modal-body">
                <div class="row text-center g-3">
                    <div class="col-4">
                        <a href="{{ url('/ac-service-repair-kochi') }}" class="text-decoration-none text-dark">
                            <img src="{{ asset('img/air-conditioner.png') }}" alt="Air Conditioner Repair" width="40" height="40">
                            <div class="small mt-2 fw-semibold">AC Repair</div>
                        </a>
                    </div>
                    <div class="col-4">
                        <a href="{{ url('/refrigerator-repair-service-kochi') }}" class="text-decoration-none text-dark">
                            <img src="{{ asset('img/fridge-repair.png') }}" alt="Refrigerator Repair" width="40" height="40">
                            <div class="small mt-2 fw-semibold">Refrigerator</div>
                        </a>
                    </div>
                    <div class="col-4">
                        <a href="{{ url('/washing-machine-repair-service-kochi') }}" class="text-decoration-none text-dark">
                            <img src="{{ asset('img/washer.png') }}" alt="Washing Machine Repair" width="40" height="40">
                            <div class="small mt-2 fw-semibold">Washing Machine</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ url('/microwave-oven-repair-kochi') }}" class="text-decoration-none text-dark">
                            <img src="{{ asset('img/microwave-oven.png') }}" alt="Microwave Oven Repair" width="40" height="40">
                            <div class="small mt-2 fw-semibold">Microwave Oven</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ url('/service/installation-uninstallation') }}" class="text-decoration-none text-dark">
                            <img src="{{ asset('img/wrench.png') }}" alt="Installation and Uninstallation" width="40" height="40">
                            <div class="small mt-2 fw-semibold">Installation</div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="tel:+919746700889" class="btn btn-primary" aria-label="Call Now: EssenTechs at +91 97467 00889">Call Now</a>
            </div>
        </div>
    </div>
</div>
@endunless
<!-- Popup Modal End -->

<!-- JavaScript for Popup Modal -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let modalEl = document.getElementById('popupServiceModal');
        if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            let popupModal = new bootstrap.Modal(modalEl);
            let pageKey = "popupClosed_" + window.location.pathname;

            if (!sessionStorage.getItem(pageKey)) {
                setTimeout(() => {
                    popupModal.show();
                }, 3000);

                modalEl.addEventListener('hidden.bs.modal', function () {
                    sessionStorage.setItem(pageKey, "1");
                });
            }
        }

        const form = document.querySelector("form");
        const submitBtn = document.getElementById("submitBtn");
        const loadingBtn = document.getElementById("loadingBtn");

        if (form && submitBtn && loadingBtn) {
            form.addEventListener("submit", function () {
                submitBtn.classList.add("d-none");
                loadingBtn.classList.remove("d-none");
            });
        }
    });

    window.addEventListener('load', function () {
        if (typeof jQuery !== 'undefined') {
            if (jQuery('.partner-carousel').length && typeof jQuery.fn.owlCarousel !== 'undefined') {
                jQuery('.partner-carousel').owlCarousel({
                    loop: true,
                    margin: 20,
                    nav: false,
                    dots: false,
                    autoplay: true,
                    autoplayTimeout: 2000,
                    autoplaySpeed: 1000,
                    smartSpeed: 1000,
                    slideTransition: 'linear',
                    autoplayHoverPause: false,
                    responsive: {
                        0: { items: 2 },
                        576: { items: 3 },
                        768: { items: 4 },
                        992: { items: 5 }
                    }
                });
            }

            if (jQuery('.testimonial-carousel').length && typeof jQuery.fn.owlCarousel !== 'undefined') {
                jQuery(".testimonial-carousel").owlCarousel({
                    autoplay: true,
                    smartSpeed: 1000,
                    items: 1,
                    dots: false,
                    loop: true,
                    nav: true,
                    navText : [
                        '<i class="bi bi-chevron-left" aria-label="Previous testimonial"></i>',
                        '<i class="bi bi-chevron-right" aria-label="Next testimonial"></i>'
                    ]
                });
            }

            if (typeof jQuery.fn.counterUp !== 'undefined' && jQuery('[data-toggle="counter-up"]').length) {
                jQuery('[data-toggle="counter-up"]').counterUp({
                    delay: 10,
                    time: 1500
                });
            }
        }
    });
</script>
