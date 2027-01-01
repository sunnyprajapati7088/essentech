@extends('layouts.app')
@section('service_name', 'AC Service & Repair')

@section('title', 'AC Service & Repair in Kochi | EssenTechs')
@section('meta_description', 'AC service and repair in Kochi, Kakkanad and Ernakulam by EssenTechs. Doorstep fixes for poor cooling, water leakage, gas refill and other AC faults.')
@section('og_image', asset('img/og-ac.jpg'))
@section('meta_keywords', 'AC repair Kochi, AC service Ernakulam, air conditioner maintenance, AC gas charging R32, split AC repair, inverter AC technician, Kakkanad, Kerala')
@section('canonical', url('/ac-service-repair-kochi'))

@section('schema')
{{-- Service + provider + breadcrumb + FAQ (built in App\Support\Schema) --}}
{!! \App\Support\Schema::script([
    \App\Support\Schema::service([
        'name' => 'AC Service & Repair in Kochi',
        'serviceType' => 'Air Conditioning Service and Repair',
        'path' => '/ac-service-repair-kochi',
        'description' => 'Professional AC service and repair at your doorstep in Kochi, Kakkanad and Ernakulam. Get reliable assistance for cooling problems, water leakage, electrical issues and other AC faults.',
    ]),
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Services' => '/services', 'AC Service & Repair' => '/ac-service-repair-kochi']),
    \App\Support\Schema::faq('/ac-service-repair-kochi', $faqs ?? []),
]) !!}
@endsection

@section('content')
<!-- Breadcrumbs Start -->
<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/services') }}" class="text-decoration-none">Services</a></li>
                <li class="breadcrumb-item active" aria-current="page">AC Service & Repair</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Breadcrumbs End -->

<!-- Hero Section Start -->
<section class="py-5 bg-white border-bottom" aria-labelledby="ac-hero-title">
    <div class="container">
        <div class="row align-items-center gy-5 gx-lg-5">
            <div class="col-lg-7">
                <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill text-uppercase mb-3 d-inline-block text-wrap">
                    <i class="fas fa-snowflake me-1" aria-hidden="true"></i> Doorstep AC Care Across Kochi & Ernakulam
                </span>
                <h1 id="ac-hero-title" class="display-4 fw-bold text-dark mb-4">AC Service & Repair in Kochi</h1>
                <p class="lead text-muted mb-4">
                    EssenTechs services and repairs split and window ACs, inverter and non-inverter, at your home in Kochi, Kakkanad and across Ernakulam. We handle poor cooling, water leaks, gas leak diagnosis and refilling, PCB faults, jet cleaning and installation. The technician gives a quote before any work starts. Call or WhatsApp +91 97467 00889, or use the Request a Visit form on this page.
                </p>
                <p class="text-secondary mb-4">
                    Beat the tropical heat with dependable air conditioning solutions from EssenTechs. From high-pressure jet washing and pure refrigerant charging to intricate inverter PCB diagnostics and outdoor compressor repairs, our trained cooling engineers ensure uninterrupted indoor comfort.
                </p>
                <p class="mb-3"><i class="fas fa-star text-warning me-1" aria-hidden="true"></i><a href="{{ config('seo.business.google_maps_url') }}" target="_blank" rel="noopener" class="fw-semibold">{{ config('seo.business.google_rating') }} on Google, {{ config('seo.business.google_reviews') }} reviews</a></p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="tel:+919746700889" class="btn btn-primary btn-lg px-4 py-3" aria-label="Book AC Service by calling +91 97467 00889">
                        <i class="fas fa-phone-alt me-2" aria-hidden="true"></i> Book AC Service
                    </a>
                    <a href="tel:+919746700889" class="btn btn-outline-dark btn-lg px-4 py-3" aria-label="Call Now: EssenTechs technician">
                        <i class="fas fa-phone me-2" aria-hidden="true"></i> Call Now
                    </a>
                </div>
                <div class="row g-3 pt-3 border-top">
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-tools text-primary fs-4 me-2" aria-hidden="true"></i>
                            <span class="small fw-semibold">Inverter AC Specialists</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-gas-pump text-primary fs-4 me-2" aria-hidden="true"></i>
                            <span class="small fw-semibold">Pure R32 / R410A Gas</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-shield-alt text-primary fs-4 me-2" aria-hidden="true"></i>
                            <span class="small fw-semibold">Gas Leak Checks</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <img src="{{ asset('img/technician-ac.webp') }}" class="img-fluid w-100" alt="EssenTechs trained technician servicing air conditioner split system in Kochi" width="600" height="400" style="object-fit: cover; max-height: 400px;">
                    <div class="card-body p-4 bg-light">
                        <h2 class="h5 fw-bold mb-2">Need an AC Mechanic in Kochi?</h2>
                        <p class="small text-muted mb-3">Get direct telephone guidance or dispatch a trained technician to your home today.</p>
                        <a href="https://wa.me/919746700889" target="_blank" rel="noopener noreferrer" class="btn btn-success w-100 py-2 fw-semibold">
                            <i class="fab fa-whatsapp me-2" aria-hidden="true"></i> WhatsApp Us: +91 97467 00889
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero Section End -->

@include('common.price-table', ['priceKey' => 'ac'])
@include('common.google-reviews', ['reviewKey' => 'ac'])

<!-- Services Section Start -->
<section class="py-5 bg-light" aria-labelledby="ac-services-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h2 id="ac-services-heading" class="display-6 fw-bold mb-3">Specialized Air Conditioner (AC) Services</h2>
            <p class="text-muted">
                Complete cooling lifecycle support for residential split ACs, inverter units, window air conditioners, and light commercial cassette systems in Kochi.
            </p>
        </div>
        <div class="row g-4">
            @foreach($services as $svc)
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 transition-hover">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 p-3" style="width: 56px; height: 56px;">
                            <i class="{{ $svc['icon'] }} fs-4" aria-hidden="true"></i>
                        </div>
                        <span class="badge bg-light text-primary border small">{{ $svc['badge'] ?? 'AC Care' }}</span>
                    </div>
                    <h3 class="h5 fw-bold mb-3">{{ $svc['title'] }}</h3>
                    <p class="text-muted small mb-4 flex-grow-1">{{ $svc['description'] }}</p>
                    <a href="tel:+919746700889" class="btn btn-sm btn-outline-primary fw-semibold rounded-pill" aria-label="{{ $svc['cta_text'] }} for {{ $svc['title'] }}">
                        {{ $svc['cta_text'] }} <i class="fas fa-arrow-right ms-1 small" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Services Section End -->

<!-- Common Problems Section Start -->
<section class="py-5 bg-white border-top border-bottom" aria-labelledby="ac-problems-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 850px;">
            <span class="badge bg-danger-subtle text-danger fw-bold px-3 py-2 rounded-pill text-uppercase mb-2 d-inline-block">
                Troubleshooting & Diagnostics
            </span>
            <h2 id="ac-problems-heading" class="display-6 fw-bold mb-3">Common AC Problems We Fix in Kochi</h2>
            <p class="text-muted">
                Facing cooling drops, water leakage, or compressor humming? Here are the most frequent air conditioner problems our technicians diagnose and resolve on-site across Kochi, Kakkanad, and Ernakulam.
            </p>
        </div>
        <div class="row g-4">
            @foreach($problems as $problem)
            <div class="col-lg-6">
                <div class="card h-100 border rounded-3 p-4 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-primary-subtle text-primary p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-wrench small" aria-hidden="true"></i>
                        </div>
                        <h3 class="h5 fw-bold text-dark mb-0">{{ $problem['title'] }}</h3>
                    </div>
                    <div class="mb-2">
                        <strong class="text-dark small"><i class="fas fa-exclamation-triangle text-warning me-1"></i> Symptom:</strong>
                        <span class="text-muted small">{{ $problem['symptom'] }}</span>
                    </div>
                    <div class="mb-2">
                        <strong class="text-dark small"><i class="fas fa-search text-primary me-1"></i> Cause:</strong>
                        <span class="text-muted small">{{ $problem['cause'] }}</span>
                    </div>
                    <div class="mb-3">
                        <strong class="text-dark small"><i class="fas fa-check-circle text-success me-1"></i> Solution:</strong>
                        <span class="text-muted small">{{ $problem['solution'] }}</span>
                    </div>
                    @if (isset($problem['guide'], $guides[$problem['guide']]))
                    <p class="small mb-3"><a href="{{ url('/blog/' . $problem['guide']) }}">Read the guide: {{ $guides[$problem['guide']] }}</a></p>
                    @endif
                    <div class="pt-2 border-top mt-auto d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i> Kochi Doorstep Fix</span>
                        <a href="tel:+919746700889" class="btn btn-sm btn-link text-primary text-decoration-none fw-semibold p-0">
                            Book Fix <i class="fas fa-chevron-right small ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Common Problems Section End -->

<!-- Brands Section Start -->
<section class="py-5 bg-light" aria-labelledby="ac-brands-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h2 id="ac-brands-heading" class="display-6 fw-bold mb-3">AC BRANDS WE SERVICE</h2>
            <p class="text-muted">
                We provide independent, expert repair and maintenance for leading air conditioner brands across Kochi. Click any brand to explore specific model support, common error codes, and troubleshooting solutions.
            </p>
        </div>
        <div class="row g-3">
            @foreach($brands as $b)
            @php $logo = \App\Services\ApplianceCatalogService::getBrandLogo($b['slug']); @endphp
            <div class="col-lg-4 col-md-6">
                <a href="{{ url('/ac/' . $b['slug']) }}" class="card text-decoration-none h-100 border rounded-3 p-3 shadow-sm hover-shadow transition bg-white d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <div class="d-flex align-items-center" style="height: 48px;">
                            @if($logo)
                                <img src="{{ $logo }}" loading="lazy" decoding="async" alt="{{ $b['name'] }} Logo" class="img-fluid" width="130" height="40" style="max-height: 40px; max-width: 130px; object-fit: contain; object-position: left center;">
                            @else
                                <span class="h5 fw-bold text-dark mb-0">{{ $b['name'] }}</span>
                            @endif
                        </div>
                        <span class="badge bg-light text-primary border small">View Brand <i class="fas fa-chevron-right ms-1 small" aria-hidden="true"></i></span>
                    </div>
                    <p class="small text-muted mb-0 mt-auto">
                        {{ $b['badge'] }} — inverter split and window AC repair.
                    </p>
                </a>
            </div>
            @endforeach
        </div>
        <div class="mt-4 p-3 bg-white border rounded text-center small text-muted">
            <i class="fas fa-info-circle me-1" aria-hidden="true"></i>
            <em>Disclaimer: EssenTechs is an independent air conditioner service provider and is not affiliated with or an authorized service center of the respective brand manufacturers. All brand names are used strictly for identification purposes.</em>
        </div>
    </div>
</section>
<!-- Brands Section End -->

<!-- Process Section Start -->
<section class="py-5 bg-white border-top border-bottom" aria-labelledby="ac-process-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <h2 id="ac-process-heading" class="display-6 fw-bold mb-3">Our 4-Step AC Service Process</h2>
            <p class="text-muted">High-precision diagnostics, pressure-tested repairs, and clean completion.</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">1</div>
                    <h3 class="h6 fw-bold">Full Diagnostics</h3>
                    <p class="small text-muted">We test operating pressure, delta-T temperature differential, and electrical amp draw.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">2</div>
                    <h3 class="h6 fw-bold">Upfront Quote</h3>
                    <p class="small text-muted">Clear pricing on required components, nitrogen testing, or gas charging with no surprises.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">3</div>
                    <h3 class="h6 fw-bold">Precision Execution</h3>
                    <p class="small text-muted">High-pressure jet wash, brazing, board repair, or precision digital refrigerant refilling.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">4</div>
                    <h3 class="h6 fw-bold">Cooling Verification</h3>
                    <p class="small text-muted">We verify subcooling, superheat, and airflow throw before handing the unit back to you.</p>
                </div>
            </div>
        </div>
        @include('common.area-links', ['service' => 'AC service and repair'])
    </div>
</section>
<!-- Process Section End -->

@include('common.symptom-table', [
    'tableId' => 'ac-symptom-table',
    'tableTitle' => 'AC Problems: Likely Cause and What to Do',
    'tableIntro' => 'Common split and inverter AC problems we see in Kochi homes, what usually causes them, and which ones are safe to check yourself.',
    'rows' => [
        ['AC runs but the room does not cool', 'Clogged filter, dirty coil, or low gas from a leak', 'Clean the filters; if it is still weak, book a technician to check the gas pressure'],
        ['Water dripping from the indoor unit', 'Blocked drain pipe or indoor unit not level', 'Switch off and book a technician to flush the drain line'],
        ['Bad smell when the AC starts', 'Mould on the coil, drain tray or blower wheel', 'Book a deep jet cleaning of the indoor unit'],
        ['Outdoor unit fan not spinning', 'Weak capacitor or faulty fan motor', 'Switch off and call a technician (electrical work)'],
        ['Ice on the copper pipes', 'Low gas or a very dirty filter', 'Switch off, clean the filters, then call a technician'],
        ['AC trips the MCB or stabiliser', 'Compressor, capacitor or wiring fault', 'Do not keep restarting it; call a technician'],
        ['Error code on the display', 'Sensor, PCB or communication fault (codes differ by brand)', 'Note the code and share it when you book'],
    ],
])
@include('common.related-guides', ['guideKeywords' => ['ac', 'air conditioner'], 'guideTitle' => 'Helpful AC Repair Guides'])

<!-- FAQ Section Start -->
<section class="py-5 bg-light" aria-labelledby="ac-faq-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 750px;">
            <h2 id="ac-faq-heading" class="display-6 fw-bold mb-3">Frequently Asked Questions About AC Service</h2>
            <p class="text-muted">Answers to common queries regarding air conditioner maintenance, cooling issues, and booking.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion" id="acFaqAccordion">
                    @foreach($faqs as $index => $faq)
                    <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                        <h3 class="accordion-header" id="faqHeading{{ $index }}">
                            <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $index }}">
                                {{ $faq['q'] }}
                            </button>
                        </h3>
                        <div id="faqCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="faqHeading{{ $index }}" data-bs-parent="#acFaqAccordion">
                            <div class="accordion-body text-muted">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<!-- FAQ Section End -->

@include('common.booking-form', ['service' => 'AC Service & Repair', 'formTitle' => 'Book AC Service in Kochi'])

<!-- CTA Banner Start -->
<section class="py-5 bg-primary text-white" aria-label="Book AC Service">
    <div class="container text-center py-3">
        <h2 class="display-6 fw-bold text-white mb-3">Stay Cool with EssenTechs</h2>
        <p class="lead mb-4 mx-auto" style="max-width: 650px;">
            Prompt, doorstep AC service and repair across Kochi, Kakkanad, and Ernakulam.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="tel:+919746700889" class="btn btn-light btn-lg px-4 py-3 fw-bold text-primary" aria-label="Call +91 97467 00889">
                <i class="fas fa-phone-alt me-2" aria-hidden="true"></i> Call +91 97467 00889
            </a>
            <a href="https://wa.me/919746700889" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg px-4 py-3 fw-bold">
                <i class="fab fa-whatsapp me-2" aria-hidden="true"></i> WhatsApp Now
            </a>
        </div>
    </div>
</section>
<!-- CTA Banner End -->
@endsection
