@extends('layouts.app')
@section('title', 'Privacy Policy | EssenTechs Appliance Repair, Kochi')
@section('meta_description', 'What details EssenTechs collects when you book an appliance repair in Kochi, how we use them, and how to ask us to correct or delete them.')
@section('canonical', url('/privacy-policy'))

@section('schema')
{!! \App\Support\Schema::script([
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Privacy Policy' => '/privacy-policy']),
]) !!}
@endsection

@section('content')
<div class="container-xxl py-5">
    <div class="container" style="max-width: 900px;">
        <h1 class="display-6 fw-bold mb-4">Privacy Policy</h1>
        <p class="text-muted">This page explains what EssenTechs does with the details you give us on essentechs.com. Last updated: 22 December 2026.</p>

        <h2 class="h5 fw-bold mt-4">1. Details you give us</h2>
        <p>Our booking and contact forms ask for your name, mobile number, the appliance and its problem, and your area. Some forms also ask for your email address and a preferred visit time. If you call or WhatsApp us, we receive your number and what you tell us.</p>

        <h2 class="h5 fw-bold mt-4">2. How we use them</h2>
        <p>We use these details to call you back, arrange the visit, repair the appliance and answer questions about the job.</p>

        <h2 class="h5 fw-bold mt-4">3. Where they are kept</h2>
        <p>Form entries are saved in our website database, which needs a staff login to open, and may be sent to our own email inbox. Some forms open WhatsApp so that you can send us the same details there. WhatsApp handles those messages under its own privacy policy.</p>

        <h2 class="h5 fw-bold mt-4">4. Cookies and analytics</h2>
        <p>The site sets cookies it needs to work, such as the one that protects the forms. It also uses Google Tag Manager and Google Analytics to count visits and see which pages lead to calls and bookings. Google may set its own cookies for this. The map on our contact page is provided by Google Maps. You can block or delete cookies in your browser settings.</p>

        <h2 class="h5 fw-bold mt-4">5. See, correct or delete your details</h2>
        <p>Email <a href="mailto:{{ config('seo.business.email') }}">{{ config('seo.business.email') }}</a> or call <a href="tel:{{ config('seo.business.phone_link') }}">{{ config('seo.business.phone') }}</a> and tell us the mobile number you used. We may ask you to confirm that the number is yours.</p>

        <h2 class="h5 fw-bold mt-4">6. Contact</h2>
        <p>EssenTechs, {{ \App\Support\Seo::addressLine() }}</p>
    </div>
</div>
@endsection
