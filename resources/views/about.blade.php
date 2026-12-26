@extends('layouts.app')

@section('title', 'About Us | EssenTechs Appliance Repair in Kochi, Kerala')
@section('meta_description', 'Meet EssenTechs, the home appliance repair team based in Kakkanad, Kochi. Doorstep repair for ACs, washing machines, refrigerators and microwave ovens.')
@section('meta_keywords', 'about EssenTechs, appliance repair Kochi, trusted appliance mechanic Kerala, Ernakulam home service')
@section('canonical', url('/about'))

@section('schema')
{!! \App\Support\Schema::script([
    \App\Support\Schema::page('AboutPage', '/about', 'About EssenTechs'),
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'About' => '/about']),
]) !!}
@endsection

@section('content')
<!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row gy-5 gx-lg-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <h1 class="display-6 mb-5">About EssenTechs: Home Appliance Repair in Kochi</h1>
                        <div class="row g-4 mb-4">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <img class="flex-shrink-0 me-3" src="{{ asset('img/icon/icon-07-primary@2x.png') }}" alt="Expert Technician Icon" width="50" height="50">
                                    <h2 class="h5 mb-0 fw-bold">Expert Technician</h2>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <img class="flex-shrink-0 me-3" src="{{ asset('img/icon/icon-09-primary@2x.png') }}" alt="Best Quality Services Icon" width="50" height="50">
                                    <h2 class="h5 mb-0 fw-bold">Best Quality Services</h2>
                                </div>
                            </div>
                        </div>
                        <p class="mb-4">
  At EssenTechs, honesty is at the heart of everything we do. We provide reliable and transparent appliance repair services across Kerala, covering Washing Machines, Refrigerators, Microwave Ovens, and Air Conditioners.
</p>
<p class="mb-4">
  Our expert technicians are committed to delivering fast, affordable, and high-quality repairs — ensuring you get honest service you can trust. Whether you're a homeowner or running a business, we’re here to bring comfort back to your life with doorstep service and dependable support.
</p>
<ul class="mb-4" style="list-style-type: none; padding-left: 0;">
  <li>✅ Honest & Transparent Service</li>
  <li>✅ Expert Technicians</li>
  <li>✅ Doorstep Service, Seven Days a Week</li>
  <li>✅ Budget-Friendly Rates</li>
  <li>✅ Cost Explained Before Work Starts</li>
</ul>
<p class="mb-4">📞 <strong>Book Now — Help is Just a Call Away!</strong></p>

                        <div class="border-top mt-4 pt-4">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-center">
                                        <div class="btn-lg-square bg-primary rounded-circle me-3">
                                            <i class="fa fa-phone-alt text-white" aria-hidden="true"></i>
                                        </div>
                                        <div class="h5 mb-0"><a href="tel:+919746700889" class="text-dark text-decoration-none fw-bold">+91 97467 00889</a></div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-center">
                                        <div class="btn-lg-square bg-primary rounded-circle me-3">
                                            <i class="fa fa-envelope text-white" aria-hidden="true"></i>
                                        </div>
                                        <div class="h5 mb-0"><a href="mailto:info@essentechs.com" class="text-dark text-decoration-none fw-bold">info@essentechs.com</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6 text-end">
                            <img class="img-fluid w-85 wow zoomIn" data-wow-delay="0.1s" src="{{ asset('img/AC-repair.jpeg') }}"
                                alt="Air conditioner servicing in Kochi" width="300" height="225" style="margin-top: 0%;">
                        </div>
                        <div class="col-6 text-start">
                            <img class="img-fluid w-85 wow zoomIn" data-wow-delay="0.3s" src="{{ asset('img/AcRepair-old.jpeg') }}" alt="AC repair technician at work" width="300" height="225">
                        </div>
                        <div class="col-6 text-end">
                            <img class="img-fluid w-70 wow zoomIn" data-wow-delay="0.5s" src="{{ asset('img/Gall-01.jpeg') }}" alt="Appliance repair testing" width="300" height="225">
                        </div>
                        <div class="col-6 text-start">
                            <img class="img-fluid w-52 wow zoomIn" data-wow-delay="0.7s" src="{{ asset('img/Fridges-washing.jpeg') }}" alt="Fridge and washing machine overhaul" width="300" height="225">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- What We Repair Start -->
    <section class="py-5 bg-light" aria-labelledby="about-services-heading">
        <div class="container py-3">
            <h2 id="about-services-heading" class="display-6 fw-bold mb-3">What EssenTechs repairs</h2>
            <p class="mb-4" style="max-width: 820px;">EssenTechs (also written {{ config('seo.business.alternate_name') }}) is a home appliance repair and service company based in Kakkanad, Kochi. Our technicians visit homes, flats, offices and shops across Kochi and Ernakulam to repair, service and install everyday appliances.</p>
            <div class="row g-3">
                @foreach ([
                    ['/ac-service-repair-kochi', 'AC service and repair', 'Split, inverter and window ACs: cooling problems, water leakage, gas checks, jet cleaning and PCB faults.'],
                    ['/washing-machine-repair-service-kochi', 'Washing machine repair', 'Front load, top load and semi-automatic machines: drum not spinning, drainage, leaks, noise and error codes.'],
                    ['/refrigerator-repair-service-kochi', 'Refrigerator repair', 'Single door, double door and side-by-side fridges: cooling problems, frost, water leaks and compressor faults.'],
                    ['/microwave-oven-repair-kochi', 'Microwave oven repair', 'Solo, grill and convection ovens: no heating, sparking, turntable and touch panel problems.'],
                    ['/water-purifier', 'RO and water purifier service', 'Filter and membrane changes, booster pump and UV lamp faults, and TDS checks.'],
                    ['/service/installation-uninstallation', 'Installation and uninstallation', 'Fitting, removing and moving ACs, washing machines and other appliances.'],
                    ['/service/amc', 'Annual Maintenance Contracts', 'Planned yearly servicing for homes and offices with several appliances.'],
                ] as [$link, $name, $text])
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ url($link) }}" class="d-block h-100 p-3 bg-white border rounded-3 text-decoration-none">
                            <span class="d-block fw-bold text-dark mb-1">{{ $name }}</span>
                            <span class="d-block small text-muted">{{ $text }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- What We Repair End -->

    <!-- How It Works Start -->
    <section class="py-5 bg-white" aria-labelledby="about-process-heading">
        <div class="container py-3">
            <h2 id="about-process-heading" class="display-6 fw-bold mb-4">How a doorstep repair works</h2>
            <ol class="row g-4 list-unstyled mb-0">
                @foreach ([
                    ['Book', 'Call or WhatsApp +91 97467 00889, or use the contact form. Tell us the appliance, brand, problem and your area.'],
                    ['Visit and check', 'A technician comes to your home or office and checks the appliance to find the actual fault.'],
                    ['Explain', 'The technician explains what is wrong and what needs to be done before starting the work.'],
                    ['Repair and test', 'The appliance is repaired and tested in front of you, with tips to avoid the same problem again.'],
                ] as $i => [$title, $text])
                    <li class="col-md-6 col-lg-3">
                        <div class="h-100 p-3 border rounded-3">
                            <span class="d-inline-block fw-bold text-primary mb-2">Step {{ $i + 1 }}</span>
                            <h3 class="h5 fw-bold">{{ $title }}</h3>
                            <p class="small text-muted mb-0">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
    <!-- How It Works End -->

    <!-- Where We Work Start -->
    <section class="py-5 bg-light" aria-labelledby="about-area-heading">
        <div class="container py-3">
            <div class="row gy-5 gx-lg-5">
                <div class="col-lg-6">
                    <h2 id="about-area-heading" class="display-6 fw-bold mb-3">Where we work</h2>
                    <p>Our office is at Vazhakkala, Civil Line Kakkanad, Kunneparambu Road, Office No. KRA/52, Kochi, Ernakulam, Kerala 682021. From here we cover homes and offices within about 30 km, including:</p>
                    <p class="mb-0">Kakkanad, Infopark, Thrikkakara, Edappally, Palarivattom, Kalamassery, Kaloor, Vyttila, Kadavanthra, Tripunithura, Maradu, Aluva, Fort Kochi, Mattancherry, Nedumbassery, Angamaly, Kalady, Perumbavoor, Kolenchery and nearby areas.</p>
                </div>
                <div class="col-lg-6">
                    <h2 class="display-6 fw-bold mb-3">Why regular servicing matters in Kerala</h2>
                    <ul class="mb-0">
                        <li class="mb-2"><strong>Humidity and the monsoon</strong> keep AC coils, drain trays and fridge seals damp, which leads to mould, smells and water leaks.</li>
                        <li class="mb-2"><strong>Salt air near the coast</strong> (Fort Kochi, Vypin, Thevara and the backwaters) slowly corrodes the outdoor units of ACs.</li>
                        <li class="mb-2"><strong>Voltage drops during storms</strong> stress compressors and electronic boards in ACs, fridges and washing machines.</li>
                        <li><strong>Hard water</strong> in some areas wears RO membranes and leaves scale in washing machines.</li>
                    </ul>
                </div>
            </div>
            <p class="mt-4 mb-0">See the <a href="{{ url('/brands') }}" class="text-decoration-underline">brands we repair</a>, our current <a href="{{ url('/offers') }}" class="text-decoration-underline">offers</a>, or <a href="{{ url('/contact') }}" class="text-decoration-underline">contact us</a> to book a visit.</p>
        </div>
    </section>
    <!-- Where We Work End -->

@endsection
