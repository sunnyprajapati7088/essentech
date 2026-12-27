{{-- Home cleaning service card (home page and /services). --}}
<div class="service-item bg-light rounded-3 p-4 mt-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-3"><img src="{{ asset('img/cleaning/full-home.webp') }}?v={{ filemtime(public_path('img/cleaning/full-home.webp')) }}" alt="Cleaner in an Essen Techs T-shirt vacuuming a bedroom" width="800" height="600" class="img-fluid rounded-3 w-100" loading="lazy" decoding="async"></div>
        <div class="col-lg-5 text-center text-lg-start">
            <h3 class="h5 fw-bold mb-2">Home Deep Cleaning</h3>
            <p class="text-muted small mb-0">Full home, kitchen and bathroom, or move-in and move-out cleaning for flats and houses in Kochi. Packages for 1 BHK homes up to villas, with sofa and mattress shampooing as extras.</p>
        </div>
        <div class="col-lg-4 d-flex flex-column gap-2">
            <a href="{{ url(config('cleaning.path')) }}" class="btn btn-primary">View Cleaning Packages</a>
            <a href="tel:{{ config('seo.business.phone_link') }}" class="btn btn-outline-dark btn-sm" aria-label="Call Now for Home Cleaning">Call Now</a>
        </div>
    </div>
</div>
