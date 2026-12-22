@extends('layouts.app')

@section('title', 'Terms & Conditions | EssenTechs Appliance Repair, Kochi')
@section('meta_description', 'Terms and conditions for AC, refrigerator, washing machine and other appliance repair visits by EssenTechs in Kochi and Ernakulam, Kerala.')
@section('meta_keywords', 'EssenTechs terms, AC repair terms, appliance service conditions, Kochi appliance service')
@section('canonical', url('/terms'))

@section('schema')
{!! \App\Support\Schema::script([
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Terms & Conditions' => '/terms']),
]) !!}
@endsection

@section('content')
    <!-- Terms & Conditions Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h1 class="display-6 fw-bold">Terms & Conditions</h1>
                <p class="text-muted">Welcome to EssenTechs – your trusted partner for professional AC repair and home appliance services across Kochi, Kerala.</p>
            </div>

            <div class="wow fadeInUp" data-wow-delay="0.2s" style="max-width: 900px; margin: 0 auto;">
                <h2 class="h5 fw-bold text-dark mb-2">1. Services Provided</h2>
                <p class="text-muted mb-4">
                    EssenTechs offers a wide range of home appliance services including <strong>AC repair, AC installation,
                    refrigerator repair, washing machine service, microwave oven repair, and regular maintenance contracts</strong>.
                    EssenTechs is an independent service provider, not an authorised service centre for any appliance brand.
                    These Terms & Conditions apply to all customers booking services with us in Kochi, Kakkanad, Ernakulam, and across Kerala.
                </p>

                <h2 class="h5 fw-bold text-dark mb-2">2. Booking & Cancellation Policy</h2>
                <p class="text-muted mb-4">
                    You can book a service through our website, WhatsApp (+91 97467 00889), or by calling us directly. Bookings are subject to technician availability.
                    See our <a href="{{ url('/privacy-policy') }}">Privacy Policy</a> for how we use your details.
                    If you wish to cancel or reschedule, please inform us as early as possible so our team can reassign the technician.
                </p>

                <h2 class="h5 fw-bold text-dark mb-2">3. Pricing & Payment Terms</h2>
                <p class="text-muted mb-4">
                    All service charges are transparent and confirmed after on-site inspection. Any spare part replacement
                    or extra work will be discussed with you before proceeding. Payments must be made upon completion of the service.
                    We accept <strong>Cash, UPI, Bank Transfers, and major Digital Wallets</strong>.
                </p>

                <h2 class="h5 fw-bold text-dark mb-2">4. Warranty & Limitations</h2>
                <p class="text-muted mb-4">
                    EssenTechs provides a service warranty on workmanship and manufacturer warranty on spare parts (where applicable).
                    Warranty does not cover intentional misuse, external physical damage, voltage surge damage, or issues unrelated to the repair provided.
                </p>

                <h2 class="h5 fw-bold text-dark mb-2">5. Liability Disclaimer</h2>
                <p class="text-muted mb-4">
                    While our expert technicians take the utmost care, EssenTechs is not liable for indirect or consequential damages
                    or pre-existing internal fatigue in aging appliances.
                </p>

                <h2 class="h5 fw-bold text-dark mb-2">6. Annual Maintenance Contracts (AMC)</h2>
                <p class="text-muted mb-4">
                    Our AMCs cover periodic servicing of appliances like ACs and refrigerators.
                    Specific terms such as number of visits, inclusions, and exclusions will be provided at the time of signing the AMC.
                </p>

                <h2 class="h5 fw-bold text-dark mb-2">7. Contact Information</h2>
                <p class="text-muted mb-4">
                    For any questions regarding these Terms & Conditions, please contact us at:<br>
                    <strong>EssenTechs</strong><br>
                    {{ \App\Support\Seo::addressLine() }}<br>
                    Phone: <a href="tel:+919746700889" class="text-decoration-none">+91 97467 00889</a> | Email: <a href="mailto:info@essentechs.com" class="text-decoration-none">info@essentechs.com</a>
                </p>
            </div>
        </div>
    </div>
    <!-- Terms & Conditions End -->
@endsection
