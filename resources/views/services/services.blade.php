@extends('layouts.app')

@section('title', 'Appliance Repair Services in Kochi & Ernakulam | EssenTechs')
@section('meta_description', 'AC, washing machine, refrigerator, microwave and RO repair in Kochi, Kakkanad and Ernakulam. Doorstep service by EssenTechs. Call +91 97467 00889.')
@section('meta_keywords', 'appliance repair, AC repair, washing machine repair, refrigerator repair, microwave oven repair, Kochi, Kerala, Ernakulam, EssenTechs')
@section('canonical', url('/services'))

@section('schema')
{!! \App\Support\Schema::script([
    \App\Support\Schema::page('CollectionPage', '/services', 'Appliance repair services in Kochi', [
        'AC repair and service' => '/ac-service-repair-kochi',
        'Washing machine repair' => '/washing-machine-repair-service-kochi',
        'Refrigerator repair' => '/refrigerator-repair-service-kochi',
        'Microwave oven repair' => '/microwave-oven-repair-kochi',
        'RO and water purifier service' => '/water-purifier',
        'Geyser repair' => '/geyser-repair-kochi',
        'Home deep cleaning' => '/home-cleaning-services-kochi',
        'Appliance installation and uninstallation' => '/service/installation-uninstallation',
        'Annual maintenance contract (AMC)' => '/service/amc',
    ]),
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Services' => '/services']),
]) !!}
@endsection

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white animated slideInDown mb-4">Appliance Repair Services in Kochi</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Services</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <!-- Hero Section -->
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h2 class="display-5 mb-4">Comprehensive Appliance Repair Services in Kochi, Kerala</h2>
                <p>EssenTechs provides expert repair services for all your home appliances in Kochi. Our trained technicians offer fast, reliable, and affordable solutions seven days a week. From air conditioners to microwave ovens, we ensure your appliances run efficiently year-round.</p>
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg mt-3" aria-label="Get a Free Quote from EssenTechs">Get a Free Quote</a>
            </div>

            <!-- Service Overview Section -->
            <div class="row g-5 mb-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">Our Appliance Repair Services</h2>
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-3 col-sm-12">
                            <div class="service-item bg-light text-center h-100 p-4 rounded d-flex flex-column">
                                <h3 class="h4 fw-bold mb-3">Air Conditioner (AC) Repair</h3>
                                <p class="text-muted small mb-4 flex-grow-1">Stay cool with our expert AC repair services. We fix cooling issues, inverter PCB boards, and gas leaks for all AC types.</p>
                                <a href="{{ url('/ac-service-repair-kochi') }}" class="btn btn-primary mt-auto" aria-label="Learn more about AC repair services">Learn More</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-sm-12">
                            <div class="service-item bg-light text-center h-100 p-4 rounded d-flex flex-column">
                                <h3 class="h4 fw-bold mb-3">Washing Machine Repair</h3>
                                <p class="text-muted small mb-4 flex-grow-1">Keep your laundry routine on track with our washing machine repair services. We handle water leaks, drum issues, and spin cycles.</p>
                                <a href="{{ url('/washing-machine-repair-service-kochi') }}" class="btn btn-primary mt-auto" aria-label="Learn more about washing machine repair">Learn More</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-sm-12">
                            <div class="service-item bg-light text-center h-100 p-4 rounded d-flex flex-column">
                                <h3 class="h4 fw-bold mb-3">Refrigerator Repair</h3>
                                <p class="text-muted small mb-4 flex-grow-1">Ensure your food stays fresh with our refrigerator repair services. We fix cooling problems, compressor failures, and gas leaks.</p>
                                <a href="{{ url('/refrigerator-repair-service-kochi') }}" class="btn btn-primary mt-auto" aria-label="Learn more about refrigerator repair">Learn More</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3 col-sm-12">
                            <div class="service-item bg-light text-center h-100 p-4 rounded d-flex flex-column">
                                <h3 class="h4 fw-bold mb-3">Microwave Oven Repair</h3>
                                <p class="text-muted small mb-4 flex-grow-1">Get your microwave back in action with our repair services. We fix heating issues, control panel malfunctions, and magnetrons.</p>
                                <a href="{{ url('/microwave-oven-repair-kochi') }}" class="btn btn-primary mt-auto" aria-label="Learn more about microwave oven repair">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-5">@include('common.cleaning-card')</div>

            <p class="text-center mb-5">We also handle <a href="{{ url('/water-purifier') }}">RO and water purifier service</a>, <a href="{{ url('/geyser-repair-kochi') }}">geyser repair</a>, <a href="{{ url('/service/installation-uninstallation') }}">installation and uninstallation</a> and <a href="{{ url('/service/amc') }}">annual maintenance contracts</a>.</p>

            <!-- Benefits Section -->
            <div class="row g-5 mb-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">Why Our Appliance Repair Services Stand Out</h2>
                    <div class="row g-4">
                        <div class="col-md-4 col-sm-6">
                            <div class="service-item bg-light text-center h-100 p-4 rounded">
                                <i class="fas fa-tools fa-3x text-primary mb-3"></i>
                                <h3 class="h5">Trained Technicians</h3>
                                <p>Our team is trained to repair all major appliance brands with precision and expertise.</p>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="service-item bg-light text-center h-100 p-4 rounded">
                                <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                                <h3 class="h5">Rapid Response</h3>
                                <p>Open seven days a week, we respond quickly to restore your appliances to full functionality.</p>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="service-item bg-light text-center h-100 p-4 rounded">
                                <i class="fas fa-wallet fa-3x text-primary mb-3"></i>
                                <h3 class="h5">Transparent Pricing</h3>
                                <p>No hidden fees—our competitive pricing ensures top-quality service at affordable rates.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Repair Process Section -->
            <div class="row g-5 mb-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">Our Appliance Repair Process</h2>
                    <div class="row g-4 align-items-center">

                        <div class="col-md-12 col-sm-12">
                            <ol class="list-group list-group-numbered">
                                <li class="list-group-item"><strong>Inspection & Diagnosis:</strong> We thoroughly inspect your appliance to identify the issue.</li>
                                <li class="list-group-item"><strong>Transparent Quote:</strong> You receive a detailed repair plan with clear pricing.</li>
                                <li class="list-group-item"><strong>Expert Repair:</strong> Our technicians use high-quality parts and advanced tools for lasting repairs.</li>
                                <li class="list-group-item"><strong>Testing & Validation:</strong> We test the appliance post-repair to ensure optimal performance.</li>
                                <li class="list-group-item"><strong>Follow-Up Support:</strong> We provide maintenance tips and support to keep your appliances running smoothly.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonials Section -->
            <div class="row g-5 mb-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">What Our Customers Say</h2>
                    <div class="row g-4">
                        <div class="col-md-6 col-sm-12">
                            <div class="testimonial-item bg-light text-center h-100 p-4 rounded">
                                <p>"EssenTechs repaired my washing machine and refrigerator with great professionalism. Their service is fast and reliable!"</p>
                                <p><strong>Meera T.</strong>, Kochi, Kerala</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="testimonial-item bg-light text-center h-100 p-4 rounded">
                                <p>"I had an issue with my AC and microwave, and EssenTechs fixed both on the same day. Highly recommend their services!"</p>
                                <p><strong>Rajesh S.</strong>, Kochi, Kerala</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Maintenance Tips Section -->
            <div class="row g-5 mb-5 text-center">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">General Appliance Maintenance Tips</h2>
                    <div class="row g-4 text-center">

                        <div class="col-md-6 col-sm-12 text-center">
                            <ul class="list-unstyled">
                                <li><i class="fa fa-check text-primary me-2"></i><strong>Regular Cleaning:</strong> Clean filters, coils, and interiors regularly to maintain efficiency.</li>
                                <li><i class="fa fa-check text-primary me-2"></i><strong>Check Connections:</strong> Inspect electrical cords and components for wear and tear.</li>
                                <li><i class="fa fa-check text-primary me-2"></i><strong>Avoid Overloading:</strong> Follow manufacturer guidelines to prevent strain on appliances.</li>
                                <li><i class="fa fa-check text-primary me-2"></i><strong>Schedule Annual Maintenance:</strong> Book professional services with EssenTechs to keep your appliances in top condition.</li>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Why Choose Us Section -->
            <div class="row g-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s">
                    <h2 class="text-center mb-4">Why Choose EssenTechs?</h2>
                    <p class="text-center">At EssenTechs, we’re dedicated to providing top-notch appliance repair services in Kochi. With state-of-the-art tools, quality parts, and a customer-first approach, we ensure your appliances perform at their best. Our seven-day service and transparent pricing make us the trusted choice for all your repair needs.</p>
                    <div class="text-center">
                        <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg mt-3">Contact Us Today</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->
@endsection
