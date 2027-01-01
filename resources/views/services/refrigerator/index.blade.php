@extends('layouts.app')
@section('service_name', 'Refrigerator Repair & Service')

@section('title', 'Fridge Repair & Refrigerator Service in Kochi | EssenTechs')
@section('meta_description', 'Fridge repair in Kochi, Kakkanad and Ernakulam by EssenTechs: refrigerators not cooling, leaking water, freezing up or making noise. Call +91 97467 00889.')
@section('og_image', asset('img/og-refrigerator.jpg'))
@section('meta_keywords', 'refrigerator repair in Kochi, fridge service Kochi, refrigerator repair Kakkanad, fridge service Ernakulam, double door fridge repair, inverter refrigerator repair, Kochi, Kerala')
@section('canonical', url('/refrigerator-repair-service-kochi'))

@section('schema')
{{-- Service + provider + breadcrumb + FAQ (built in App\Support\Schema) --}}
{!! \App\Support\Schema::script([
    \App\Support\Schema::service([
        'name' => 'Fridge Repair & Refrigerator Service in Kochi',
        'serviceType' => 'Refrigerator Repair and Fridge Maintenance',
        'path' => '/refrigerator-repair-service-kochi',
        'description' => 'Professional refrigerator and fridge repair service in Kochi, Kakkanad and Ernakulam for cooling problems, water leakage, freezer issues, unusual noise and other common refrigerator faults.',
    ]),
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Services' => '/services', 'Refrigerator Service & Repair' => '/refrigerator-repair-service-kochi']),
    \App\Support\Schema::faq('/refrigerator-repair-service-kochi', $faqs ?? []),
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
                <li class="breadcrumb-item active" aria-current="page">Refrigerator Repair & Service</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Breadcrumbs End -->

<!-- Hero Section Start -->
<section class="py-5 bg-white border-bottom" aria-labelledby="refrigerator-hero-title">
    <div class="container">
        <div class="row align-items-center gy-5 gx-lg-5">
            <div class="col-lg-7">
                <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill text-uppercase mb-3 d-inline-block text-wrap">
                    <i class="fas fa-snowflake me-1" aria-hidden="true"></i> Doorstep Fridge Care Across Kochi & Ernakulam
                </span>
                <h1 id="refrigerator-hero-title" class="display-4 fw-bold text-dark mb-4">Fridge Repair & Refrigerator Service in Kochi</h1>
                <p class="lead text-muted mb-4">
                    EssenTechs repairs single door, double door, side-by-side and inverter refrigerators at your home in Kochi, Kakkanad and Ernakulam. We fix fridges that don't cool, freeze up, leak water, make noise or have compressor and gas problems, including R600a and R134a refilling. Call or WhatsApp +91 97467 00889 or use our contact page.
                </p>
                <p class="text-secondary mb-4">
                    Whether you have a single door direct cool fridge, a frost-free double door, or a premium side-by-side smart inverter refrigerator, EssenTechs provides doorstep diagnostics, original-specification spare replacements, and eco-friendly gas refilling across Kochi, Kakkanad, and Ernakulam.
                </p>
                <p class="mb-3"><i class="fas fa-star text-warning me-1" aria-hidden="true"></i><a href="{{ config('seo.business.google_maps_url') }}" target="_blank" rel="noopener" class="fw-semibold">{{ config('seo.business.google_rating') }} on Google, {{ config('seo.business.google_reviews') }} reviews</a></p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="tel:+919746700889" class="btn btn-primary btn-lg px-4 py-3" aria-label="Book Refrigerator Service by calling +91 97467 00889">
                        <i class="fas fa-phone-alt me-2" aria-hidden="true"></i> Book Refrigerator Service
                    </a>
                    <a href="tel:+919746700889" class="btn btn-outline-dark btn-lg px-4 py-3" aria-label="Call Now: EssenTechs technician">
                        <i class="fas fa-phone me-2" aria-hidden="true"></i> Call Now
                    </a>
                </div>
                <div class="row g-3 pt-3 border-top">
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-bolt text-primary fs-4 me-2" aria-hidden="true"></i>
                            <span class="small fw-semibold">Doorstep Visit</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-cogs text-primary fs-4 me-2" aria-hidden="true"></i>
                            <span class="small fw-semibold">Inverter Compressor Experts</span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-shield-alt text-primary fs-4 me-2" aria-hidden="true"></i>
                            <span class="small fw-semibold">R600a and R134a Gas Refilling</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <img src="{{ asset('img/technician-refrigerator.webp') }}" class="img-fluid w-100" alt="EssenTechs professional technician repairing refrigerator compressor in Kochi" width="600" height="400" style="object-fit: cover; max-height: 400px;">
                    <div class="card-body p-4 bg-light">
                        <h2 class="h5 fw-bold mb-2">Need a Fridge Mechanic in Kochi?</h2>
                        <p class="small text-muted mb-3">Speak directly with a refrigeration specialist to explain your fridge symptoms.</p>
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

@include('common.price-table', ['priceKey' => 'refrigerator'])
@include('common.google-reviews', ['reviewKey' => 'refrigerator'])

<!-- Services Section Start -->
<section class="py-5 bg-light" aria-labelledby="refrigerator-services-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h2 id="refrigerator-services-heading" class="display-6 fw-bold mb-3">Specialized Refrigerator & Fridge Services</h2>
            <p class="text-muted">
                Complete cooling lifecycle solutions for single-door, frost-free double door, side-by-side, and multi-door inverter refrigerators in Kochi.
            </p>
        </div>
        <div class="row g-4">
            @foreach($services as $svc)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 transition-hover">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 p-3" style="width: 56px; height: 56px;">
                            <i class="{{ $svc['icon'] }} fs-4" aria-hidden="true"></i>
                        </div>
                        <span class="badge bg-light text-primary border small">{{ $svc['badge'] }}</span>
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
<section class="py-5 bg-white border-top border-bottom" aria-labelledby="problems-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 850px;">
            <span class="badge bg-danger-subtle text-danger fw-bold px-3 py-2 rounded-pill text-uppercase mb-2 d-inline-block">
                Troubleshooting & Diagnostics
            </span>
            <h2 id="problems-heading" class="display-6 fw-bold mb-3">Common Refrigerator Problems We Fix</h2>
            <p class="text-muted">
                Experiencing fridge cooling issues, water pooling, or unusual sounds? Here are the most frequent refrigerator problems our technicians diagnose and resolve on-site across Kochi, Kakkanad, and Ernakulam.
            </p>
        </div>
        <div class="row g-4">
            @foreach($problems as $pIndex => $problem)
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
<section class="py-5 bg-light" aria-labelledby="refrigerator-brands-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 800px;">
            <h2 id="refrigerator-brands-heading" class="display-6 fw-bold mb-3">REFRIGERATOR BRANDS WE SERVICE</h2>
            <p class="text-muted">
                We provide independent, component-level repair and maintenance solutions for leading refrigerator brands across Kochi. Click any brand to view dedicated model troubleshooting, error codes, and technical service details.
            </p>
        </div>
        <div class="row g-3">
            @foreach($brands as $b)
            @php $logo = \App\Services\ApplianceCatalogService::getBrandLogo($b['slug']); @endphp
            <div class="col-lg-4 col-md-6">
                <a href="{{ url('/refrigerator/' . $b['slug']) }}" class="card text-decoration-none h-100 border rounded-3 p-3 shadow-sm hover-shadow transition bg-white d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <div class="d-flex align-items-center" style="height: 48px;">
                            @if($logo)
                                <img src="{{ $logo }}" loading="lazy" decoding="async" alt="{{ $b['name'] }} Logo" class="img-fluid" width="130" height="40" style="max-height: 40px; max-width: 130px; object-fit: contain; object-position: left center;">
                            @else
                                <span class="h5 fw-bold text-dark mb-0">{{ $b['name'] }}</span>
                            @endif
                        </div>
                        <span class="badge bg-light text-primary border small">View Brand Page <i class="fas fa-chevron-right ms-1 small" aria-hidden="true"></i></span>
                    </div>
                    <p class="small text-muted mb-0 mt-auto">
                        {{ $b['badge'] }} — single door, double door, and inverter support.
                    </p>
                </a>
            </div>
            @endforeach
        </div>
        <div class="mt-4 p-3 bg-white rounded border text-center small text-muted">
            <i class="fas fa-info-circle me-1" aria-hidden="true"></i>
            <em>Disclaimer: EssenTechs is an independent home appliance service provider and is not affiliated with or an authorized service center of the respective brand manufacturers. All brand names are used strictly for identification purposes.</em>
        </div>
    </div>
</section>
<!-- Brands Section End -->

<!-- Process Section Start -->
<section class="py-5 bg-white border-top border-bottom" aria-labelledby="process-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <h2 id="process-heading" class="display-6 fw-bold mb-3">Our 4-Step Refrigerator Repair Process</h2>
            <p class="text-muted">Transparent, safe, and efficient doorstep refrigeration service in Kochi.</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">1</div>
                    <h3 class="h6 fw-bold">Doorstep Inspection</h3>
                    <p class="small text-muted">Technician inspects compressor amp-draw, thermostat continuity, fan motors, and refrigerant pressures.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">2</div>
                    <h3 class="h6 fw-bold">Upfront Estimate</h3>
                    <p class="small text-muted">Clear upfront quotation covering necessary replacement components (relays, sensors, gas refilling) before work starts.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">3</div>
                    <h3 class="h6 fw-bold">Expert Component Repair</h3>
                    <p class="small text-muted">Precision installation of replacement parts, high-vacuum system purging, and digital weight-controlled gas charging.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold fs-4 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">4</div>
                    <h3 class="h6 fw-bold">Cooling & Seal Verification</h3>
                    <p class="small text-muted">We verify sub-zero freezer temperature drop, fresh food airflow, and magnetic door seal airtightness before handover.</p>
                </div>
            </div>
        </div>
        @include('common.area-links', ['service' => 'fridge repair'])
    </div>
</section>
<!-- Process Section End -->

@include('common.symptom-table', [
    'tableId' => 'fridge-symptom-table',
    'tableTitle' => 'Fridge Problems: Likely Cause and What to Do',
    'tableIntro' => 'Common single door, double door and side-by-side refrigerator problems, what usually causes them, and what you can safely check first.',
    'rows' => [
        ['Fridge not cooling but the freezer is cold', 'Fan or damper fault, or an iced-up evaporator in frost-free models', 'Book a technician; do not chip ice off with sharp tools'],
        ['Neither section is cooling', 'Compressor, relay or thermostat fault, or a gas leak', 'Check the power supply and stabiliser, then call a technician'],
        ['Water on the floor', 'Blocked defrost drain or a damaged door gasket', 'Clean the drain hole; if water keeps coming, book a check'],
        ['Loud noise or repeated clicking', 'Fan blade touching ice, or the compressor relay failing to start', 'Unplug for 5 minutes; if it repeats, call a technician'],
        ['Too much frost in the freezer', 'Door seal leak, or a defrost heater or timer fault', 'Make sure the door closes fully; book a technician for defrost faults'],
        ['Fridge runs all the time', 'Dirty condenser coils, no space for ventilation, or low gas', 'Leave space behind the fridge; book a service if it continues'],
    ],
])
@include('common.related-guides', ['guideKeywords' => ['refrigerator', 'fridge'], 'guideTitle' => 'Helpful Fridge Repair Guides'])

<!-- FAQ Section Start -->
<section class="py-5 bg-light" aria-labelledby="faq-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 750px;">
            <h2 id="faq-heading" class="display-6 fw-bold mb-3">Frequently Asked Questions About Refrigerator Repair</h2>
            <p class="text-muted">Answers to common questions regarding refrigerator issues, gas refilling, and doorstep service in Kochi.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion" id="refrigeratorFaqAccordion">
                    @foreach($faqs as $index => $faq)
                    <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                        <h3 class="accordion-header" id="faqHeading{{ $index }}">
                            <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $index }}">
                                {{ $faq['q'] }}
                            </button>
                        </h3>
                        <div id="faqCollapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="faqHeading{{ $index }}" data-bs-parent="#refrigeratorFaqAccordion">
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

<!-- CTA Banner Start -->
<section class="py-5 bg-primary text-white" aria-label="Book Refrigerator Repair">
    <div class="container text-center py-3">
        <h2 class="display-6 fw-bold text-white mb-3">Restore Your Refrigerator Today</h2>
        <p class="lead mb-4 mx-auto" style="max-width: 650px;">
            Fast, reliable, and affordable doorstep refrigerator repair across Kochi, Kakkanad, and Ernakulam.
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
