@extends('layouts.app')
@php
    $contactFaqs = [
        ['q' => 'What should I tell you when I book a repair?', 'a' => 'Tell us the appliance, its brand and model if you know it, the problem or error code you see, when it started, and your area with a nearby landmark. This helps the technician bring the right tools and parts.'],
        ['q' => 'Can I send a photo or video of the problem?', 'a' => 'Yes. Send it on WhatsApp to +91 97467 00889. A short video of the noise, error code or leak often helps us understand the fault before the visit.'],
        ['q' => 'Do you repair appliances in offices and shops?', 'a' => 'Yes. Along with homes and flats, we service ACs, refrigerators, water purifiers and other appliances in offices, shops and small businesses across Kochi and Ernakulam.'],
    ];
@endphp
@section('title', 'Contact Us | EssenTechs Home Appliance Repair in Kochi')
@section('meta_description', 'Contact EssenTechs for fast, reliable doorstep repair of ACs, washing machines, refrigerators, and microwave ovens in Kochi and Ernakulam. Call +91 97467 00889.')
@section('meta_keywords', 'contact EssenTechs, appliance repair contact, AC mechanic Kochi, Ernakulam appliance service')
@section('canonical', url('/contact'))
@section('schema')
{{-- LocalBusiness (HomeAndConstructionBusiness) + breadcrumb, built in App\Support\Schema --}}
{!! \App\Support\Schema::script([
    \App\Support\Schema::page('ContactPage', '/contact', 'Contact EssenTechs'),
    \App\Support\Schema::business(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Contact' => '/contact']),
    \App\Support\Schema::faq('/contact', $contactFaqs),
]) !!}
@endsection


@section('content')
    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row gy-5 gx-lg-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <h1 class="display-6 mb-3">Contact EssenTechs for Appliance Repair in Kochi</h1>
                    <p class="mb-4 text-muted">At EssenTechs, we’re dedicated to keeping your home and business running smoothly.
                        Whether you're a homeowner, office, school, or any organization — we’ve got you covered with
                        fast, reliable, and affordable appliance repair services. </p>
                    <form id="contactForm" action="{{ route('contact.store') }}" method="POST" toolname="book_appliance_repair" tooldescription="Submit service request for home appliance repair in Kochi">
                        @csrf
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" value="{{ old('name') }}" required>
                                @if ($errors->has('name'))
                                    <div class="text-danger small">{{ $errors->first('name') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                                @if ($errors->has('email'))
                                    <div class="text-danger small">{{ $errors->first('email') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="mobile" class="form-label">Mobile Number</label>
                                <input type="tel" name="mobile" id="mobile" class="form-control" placeholder="Enter mobile number" value="{{ old('mobile') }}" required>
                                @if ($errors->has('mobile'))
                                    <div class="text-danger small">{{ $errors->first('mobile') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" name="subject" id="subject" class="form-control" placeholder="Enter subject" value="{{ old('subject') }}" required>
                                @if ($errors->has('subject'))
                                    <div class="text-danger small">{{ $errors->first('subject') }}</div>
                                @endif
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea name="message" id="message" class="form-control" placeholder="Write your message" style="height: 120px;" required>{{ old('message') }}</textarea>
                                @if ($errors->has('message'))
                                    <div class="text-danger small">{{ $errors->first('message') }}</div>
                                @endif
                            </div>

                            @include('common.preferred-time', ['idPrefix' => 'contact', 'col' => 'col-md-6'])

                            <input type="hidden" name="page" value="Contact Page">

                            <div class="col-12">
                                <button id="submitBtn" class="btn btn-primary py-3 px-5" type="submit" aria-label="Send message to EssenTechs">
                                    Send Message
                                </button>
                                <button id="loadingBtn" class="btn btn-primary py-3 px-5 d-none" type="button" disabled>
                                    <span class="spinner-border spinner-border-sm me-2"></span> Sending...
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    {{-- Name, address and phone: written exactly as on Google Business Profile and in the footer (config/seo.php) --}}
                    <div class="mb-4">
                        <h2 class="h5 mb-3">{{ config('seo.business.name') }}</h2>
                        <p class="mb-2">
                            <i class="fa fa-map-marker-alt text-primary me-2" aria-hidden="true"></i>{{ \App\Support\Seo::addressLine() }}
                        </p>
                        <p class="mb-2">
                            <i class="fa fa-phone-alt text-primary me-2" aria-hidden="true"></i><a href="tel:{{ config('seo.business.phone_link') }}" class="text-decoration-none">{{ config('seo.business.phone') }}</a>
                            <span class="mx-2 text-muted">|</span>
                            <i class="fa fa-envelope text-primary me-2" aria-hidden="true"></i><a href="mailto:{{ config('seo.business.email') }}" class="text-decoration-none">{{ config('seo.business.email') }}</a>
                        </p>
                        <p class="mb-2">
                            <i class="fa fa-clock text-primary me-2" aria-hidden="true"></i><strong>Opening hours:</strong>
                            @foreach (\App\Support\Seo::openingHours() as $days => $hours){{ $loop->first ? '' : ' | ' }}{{ $days }} {{ $hours }}@endforeach

                        </p>
                        <p class="mb-0 mt-3">
                            <a href="{{ config('seo.business.google_maps_url') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 me-2 mb-2" target="_blank" rel="noopener">
                                <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i> Find us on Google
                            </a>
                            <a href="{{ config('seo.business.google_review_url') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 mb-2" target="_blank" rel="noopener">
                                <i class="fas fa-star me-1" aria-hidden="true"></i> Write a review
                            </a>
                        </p>
                    </div>
                    <div class="position-relative overflow-hidden rounded-3 shadow-sm">
                        <iframe
                            src="{{ config('seo.business.google_maps_embed') }}"
                            width="600" height="380" style="border:0; width:100%;" allowfullscreen="" loading="lazy"
                            title="EssenTechs office location on Google Maps"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const form = document.querySelector("form");
        const submitBtn = document.getElementById("submitBtn");
        const loadingBtn = document.getElementById("loadingBtn");

        form.addEventListener("submit", function () {
            // Hide normal button, show loader button
            submitBtn.classList.add("d-none");
            loadingBtn.classList.remove("d-none");
        });
    });
    </script>
    <!-- Contact End -->

    <!-- Booking Help Start -->
    <section class="py-5 bg-light" aria-labelledby="contact-booking-heading">
        <div class="container py-3">
            <div class="row gy-5 gx-lg-5">
                <div class="col-lg-6">
                    <h2 id="contact-booking-heading" class="h3 fw-bold mb-3">What to tell us when you book</h2>
                    <ul class="mb-0">
                        <li class="mb-2">The appliance: AC, washing machine, refrigerator, microwave oven or water purifier</li>
                        <li class="mb-2">The brand and model, if you know it (it is on a sticker on the side or back)</li>
                        <li class="mb-2">The problem you see and any error code on the display</li>
                        <li class="mb-2">When it started and whether anything changed, such as a power cut</li>
                        <li>Your area, a nearby landmark and a convenient time for the visit</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <h2 class="h3 fw-bold mb-3">Areas we cover from Kakkanad</h2>
                    <p>We visit homes and offices within about 30 km of our Kakkanad office: Kakkanad, Infopark, Thrikkakara, Edappally, Palarivattom, Kalamassery, Kaloor, Vyttila, Tripunithura, Aluva, Fort Kochi, Angamaly, Perumbavoor and nearby areas.</p>
                    <p>Local pages:
                        @foreach (config('areas') as $areaSlug => $a)<a href="{{ url('/appliance-repair-' . $areaSlug) }}">{{ $a['name'] }}</a>{{ $loop->last ? '.' : ', ' }}@endforeach
                    </p>
                    <p class="mb-0">See what we repair on our <a href="{{ url('/services') }}" class="text-decoration-underline">services page</a>.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Booking Help End -->

    @include('common.faq-section', [
        'faqId' => 'contact-faq',
        'faqTitle' => 'Questions about booking',
        'faqIntro' => 'Quick answers before you call or send a message.',
        'faqs' => $contactFaqs,
    ])
@endsection
