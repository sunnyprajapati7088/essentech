@extends('layouts.app')
@section('service_name', 'Appliance Installation & Uninstallation')

@section('title', 'Appliance Installation & Uninstallation, Kochi | EssenTechs')
@section('meta_description', 'Installation and uninstallation of ACs, washing machines, refrigerators and microwaves in Kochi and Ernakulam by trained EssenTechs technicians.')
@section('og_image', asset('img/og-ac.jpg'))
@section('schema')
{{-- Service + provider + breadcrumb (built in App\Support\Schema) --}}
{!! \App\Support\Schema::script([
    \App\Support\Schema::service([
        'name' => 'Appliance Installation & Uninstallation in Kochi',
        'serviceType' => 'Home Appliance Installation and Uninstallation',
        'path' => '/service/installation-uninstallation',
        'description' => 'Professional installation and uninstallation of ACs, washing machines, refrigerators, microwaves and more in Kochi, Ernakulam and Kerala.',
    ]),
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Services' => '/services', 'Installation & Uninstallation' => '/service/installation-uninstallation']),
    \App\Support\Schema::faq('/service/installation-uninstallation', [
        ['q' => 'What appliances do you install and uninstall?', 'a' => 'We provide installation and uninstallation for ACs, washing machines, refrigerators, microwaves, TVs, chimneys, dishwashers, and water purifiers. We also handle commercial appliances for offices and shops.'],
        ['q' => 'How soon can you visit in Kochi and Ernakulam?', 'a' => 'It depends on the day\'s bookings and your area. Call us at +91 97467 00889 with the appliance and location, and we will confirm the earliest visit.'],
        ['q' => 'Do you provide warranty on installation?', 'a' => 'Yes, EssenTechs provides a service warranty on all installations and uninstallations. Our after-service support ensures long-lasting results.'],
    ]),
]) !!}
@endsection

@section('meta_keywords', 'Installation services in Kochi, Uninstallation services in Ernakulam, Appliance setup Kerala, AC installation Kochi, Washing machine uninstallation, Refrigerator installation services, EssenTechs installation experts')

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white animated slideInDown mb-4">Installation & Uninstallation Services</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/services') }}">Services</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Installation & Uninstallation</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">

            <!-- Hero Section -->
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h2 class="display-5 mb-4">Professional Installation & Uninstallation Services in Kochi, Ernakulam & Kerala</h2>
                <p>Looking for reliable appliance installation and uninstallation services in Kochi, Ernakulam, or anywhere in Kerala? <strong>EssenTechs</strong> provides trained technicians who ensure safe, hassle-free, and professional handling of all your appliances. Whether it’s an <strong>AC, washing machine, refrigerator, microwave, or kitchen chimney</strong>, we guarantee expert service from start to finish. </p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg mt-3">Get a Free Quote</a>
            </div>

            <!-- Service Details Section -->
            <div class="row gy-5 gx-lg-5 mb-5">
                <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.2s">
                    <img class="img-fluid rounded" src="{{ asset('img/technician-ac.webp') }}" width="800" height="597"
                         alt="Appliance installation service in Kochi by EssenTechs">
                    <p class="mt-4">We specialize in both residential and commercial appliance installation & uninstallation services across Kerala. From carefully dismantling old appliances to setting up new ones, EssenTechs ensures safe handling, wiring, plumbing adjustments, and testing before delivery. </p>
                </div>
                <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.3s">
                    <h3>Our Installation & Uninstallation Services Cover:</h3>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-primary me-2"></i>Air Conditioner (AC) Installation & Uninstallation</li>
                        <li><i class="fa fa-check text-primary me-2"></i>Washing Machine Setup & Removal</li>
                        <li><i class="fa fa-check text-primary me-2"></i>Refrigerator & Deep Freezer Installation</li>
                        <li><i class="fa fa-check text-primary me-2"></i>Microwave Oven & Kitchen Chimney Setup</li>
                        <li><i class="fa fa-check text-primary me-2"></i>Television (LED/LCD) Wall Mounting & Removal</li>
                        <li><i class="fa fa-check text-primary me-2"></i>Dishwasher & Water Purifier Installation</li>
                        <li><i class="fa fa-check text-primary me-2"></i>Commercial Appliance Setup for Offices & Shops</li>
                    </ul>
                    <a href="{{ url('/contact') }}" class="btn btn-primary mt-3">Book Now</a>
                </div>
            </div>

            <!-- Why Choose Us Section -->
            <div class="row gy-5 gx-lg-5 mb-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">Why Choose EssenTechs for Installation & Uninstallation?</h2>
                    <div class="row g-4">
                        <div class="col-md-4 col-sm-6">
                            <div class="service-item bg-light text-center h-100 p-4 rounded">
                                <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
                                <h3 class="h5">Safe & Secure</h3>
                                <p>We follow strict safety protocols and handle your appliances with professional care during installation or removal.</p>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="service-item bg-light text-center h-100 p-4 rounded">
                                <i class="fas fa-bolt fa-3x text-primary mb-3"></i>
                                <h3 class="h5">Expert Technicians</h3>
                                <p>Our trained team has years of experience in installing and uninstalling a wide range of appliances across Kerala.</p>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="service-item bg-light text-center h-100 p-4 rounded">
                                <i class="fas fa-hand-holding-usd fa-3x text-primary mb-3"></i>
                                <h3 class="h5">Affordable & Transparent Pricing</h3>
                                <p>No hidden costs. We provide upfront pricing for installation and uninstallation services.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Process Section -->
            <div class="row gy-5 gx-lg-5 mb-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">Our Installation & Uninstallation Process</h2>
                    <ol class="list-group list-group-numbered">
                        <li class="list-group-item"><strong>Site Inspection:</strong> Our experts inspect the location for wiring, plumbing, and space requirements.</li>
                        <li class="list-group-item"><strong>Transparent Quote:</strong> We provide a clear estimate with no hidden charges.</li>
                        <li class="list-group-item"><strong>Safe Dismantling:</strong> For uninstallation, we carefully disconnect and pack your appliance for future use.</li>
                        <li class="list-group-item"><strong>Professional Installation:</strong> Our technicians set up the appliance with proper electrical and plumbing connections.</li>
                        <li class="list-group-item"><strong>Testing & Handover:</strong> We run a complete test to ensure smooth functioning before final delivery.</li>
                        <li class="list-group-item"><strong>Follow-Up Support:</strong> EssenTechs provides after-service support for maintenance and troubleshooting.</li>
                    </ol>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="row gy-5 gx-lg-5 mb-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">Frequently Asked Questions</h2>
                    <div class="accordion" id="installationFaq">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                    What appliances do you install and uninstall?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1"
                                data-bs-parent="#installationFaq">
                                <div class="accordion-body">
                                    We provide installation and uninstallation for <strong>ACs, washing machines, refrigerators, microwaves, TVs, chimneys, dishwashers, and water purifiers</strong>. We also handle commercial appliances for offices and shops.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                    How soon can you visit in Kochi and Ernakulam?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2"
                                data-bs-parent="#installationFaq">
                                <div class="accordion-body">
                                    It depends on the day's bookings and your area. Call us at <a href="tel:+919746700889">+91 97467 00889</a> with the appliance and location, and we will confirm the earliest visit.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    Do you provide warranty on installation?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3"
                                data-bs-parent="#installationFaq">
                                <div class="accordion-body">
                                    Yes, EssenTechs provides a <strong>service warranty</strong> on all installations and uninstallations. Our after-service support ensures long-lasting results.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact CTA -->
            <div class="row gy-5 gx-lg-5">
                <div class="col-lg-12 wow fadeInUp text-center" data-wow-delay="0.1s">
                    <h2 class="mb-4">Book Your Installation or Uninstallation Today</h2>
                    <p>EssenTechs is your trusted partner for hassle-free appliance installation and uninstallation in Kochi, Ernakulam, and across Kerala. Contact us now for professional, affordable, and reliable services.</p>
                    <p><strong>Call us:</strong> <a href="tel:+919746700889">+91 97467 00889</a> |
                       <strong>Email:</strong> <a href="mailto:info@essentechs.com">info@essentechs.com</a></p>
                    <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg mt-3">Contact Us</a>
                </div>
            </div>

        </div>
    </div>
    <!-- Service End -->
@include('common.symptom-table', [
    'tableId' => 'installation-table',
    'tableTitle' => 'What Appliance Installation Usually Involves',
    'tableIntro' => 'What a technician typically does for each appliance, and what to keep ready before the visit.',
    'headers' => ['Appliance', 'What the technician does', 'What to keep ready'],
    'caption' => '',
    'bg' => 'bg-light',
    'rows' => [
        ['Split AC', 'Fixes the indoor and outdoor units, connects the copper pipes, wiring and drain pipe, checks for gas leaks and tests the cooling', 'The final spot for both units, a power point near the indoor unit and access to the outside wall'],
        ['Window AC', 'Fits the unit in the window or wall opening, seals the gaps and tests cooling and drainage', 'An opening of the right size and a power point nearby'],
        ['Washing machine', 'Connects the inlet and drain hoses, removes the transit bolts on a new machine, levels it and runs a test wash', 'A water tap with a suitable connector and a drain point'],
        ['Refrigerator', 'Places and levels the fridge with space around it for ventilation, then checks power and cooling', 'A dedicated power point and a stabiliser if your area has voltage drops'],
        ['Water purifier', 'Fixes the unit to the wall, connects the water inlet and drain line, and checks flow and TDS', 'A water inlet and a power point near the chosen spot'],
    ],
])

    <!-- Moving House Tips Start -->
    <section class="py-5 bg-white" aria-labelledby="moving-tips-heading">
        <div class="container py-3">
            <h2 id="moving-tips-heading" class="display-6 fw-bold mb-3">Moving house? Uninstallation tips</h2>
            <ul class="mb-0" style="max-width: 860px;">
                <li class="mb-2"><strong>AC:</strong> the gas should be pumped down into the outdoor unit before the pipes are disconnected, so it is not lost. Ask for the copper pipe ends to be sealed for the move.</li>
                <li class="mb-2"><strong>Washing machine:</strong> refit the transit bolts (or keep the drum steady) before moving, and drain the leftover water from the drain filter.</li>
                <li class="mb-2"><strong>Refrigerator:</strong> empty and defrost it a day before. After the move, keep it standing upright for a few hours before switching it on.</li>
                <li class="mb-2"><strong>Water purifier:</strong> close the inlet valve, drain the storage tank and keep the filters upright.</li>
                <li><strong>Book both visits together:</strong> uninstallation at the old home and installation at the new one, so the appliances are not left unused for long.</li>
            </ul>
        </div>
    </section>
    <!-- Moving House Tips End -->

@endsection
