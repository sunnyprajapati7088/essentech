@extends('layouts.app')
@php
    $path = '/appliance-repair-' . $slug;
    $services = [
        ['AC Service & Repair', '/ac-service-repair-kochi', 'fas fa-snowflake', 'Poor cooling, water leakage, gas leaks, jet cleaning and PCB faults.'],
        ['Washing Machine Repair', '/washing-machine-repair-service-kochi', 'fas fa-sync-alt', 'Not spinning, not draining, leaks, noise and error codes.'],
        ['Refrigerator Repair', '/refrigerator-repair-service-kochi', 'fas fa-temperature-low', 'Not cooling, ice build-up, water on the floor and compressor faults.'],
        ['Microwave Oven Repair', '/microwave-oven-repair-kochi', 'fas fa-microchip', 'Not heating, sparking, turntable and touch panel faults.'],
        ['RO & Water Purifier Service', '/water-purifier', 'fas fa-filter', 'Filter and membrane changes, slow flow, leaks and TDS checks.'],
        ['Geyser Repair', '/geyser-repair-kochi', 'fas fa-hot-tub', 'Not heating, leaking, tripping the MCB and scale removal.'],
    ];
@endphp
@section('service_name', 'Appliance Repair in ' . $area['name'])
@section('title', 'Appliance Repair in ' . $area['name'] . ', Kochi | EssenTechs')
@section('meta_description', $area['description'])
@section('canonical', url($path))

@section('schema')
@php
    $serviceNode = \App\Support\Schema::service([
        'name' => 'Home Appliance Repair in ' . $area['name'],
        'serviceType' => 'Home Appliance Repair',
        'path' => $path,
        'description' => $area['description'],
    ]);
    $serviceNode['areaServed'] = ['@type' => 'Place', 'name' => $area['name'] . ', Kochi, Kerala'];
@endphp
{!! \App\Support\Schema::script([
    $serviceNode,
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Services' => '/services', $area['name'] => $path]),
    \App\Support\Schema::faq($path, $area['faqs']),
]) !!}
@endsection

@section('content')
<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/services') }}" class="text-decoration-none">Services</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $area['name'] }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5 bg-white border-bottom" aria-labelledby="area-title">
    <div class="container" style="max-width: 960px;">
        <h1 id="area-title" class="display-5 fw-bold text-dark mb-4">Appliance Repair in {{ $area['name'] }}</h1>
        <p class="lead text-muted mb-4">{{ $area['intro'] }}</p>
        <div class="d-flex flex-wrap gap-3">
            <a href="tel:{{ config('seo.business.phone_link') }}" class="btn btn-primary btn-lg px-4 py-3"><i class="fas fa-phone-alt me-2" aria-hidden="true"></i> Call {{ config('seo.business.phone') }}</a>
            <a href="https://wa.me/{{ config('seo.business.whatsapp') }}?text={{ rawurlencode('Hello EssenTechs, I need an appliance repair in ' . $area['name']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg px-4 py-3"><i class="fab fa-whatsapp me-2" aria-hidden="true"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

<section class="py-5 bg-light" aria-labelledby="area-services">
    <div class="container py-3">
        <h2 id="area-services" class="h2 fw-bold mb-4">What we repair in {{ $area['name'] }}</h2>
        <div class="row g-4">
            @foreach ($services as [$name, $href, $icon, $text])
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <h3 class="h5 fw-bold mb-2"><i class="{{ $icon }} text-primary me-2" aria-hidden="true"></i><a href="{{ url($href) }}" class="text-dark">{{ $name }}</a></h3>
                        <p class="text-muted mb-0">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5 bg-white" aria-labelledby="area-local">
    <div class="container py-3">
        <div class="row gy-5 gx-lg-5">
            <div class="col-lg-7">
                <h2 id="area-local" class="h2 fw-bold mb-3">{{ $area['local_title'] }}</h2>
                @foreach ($area['local'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <div class="col-lg-5">
                <h2 class="h4 fw-bold mb-3">Before you book</h2>
                <ul class="mb-4">
                    @foreach ($area['tips'] as $tip)
                        <li class="mb-2">{{ $tip }}</li>
                    @endforeach
                </ul>
                <h2 class="h4 fw-bold mb-3">Places we cover around {{ $area['name'] }}</h2>
                <p>{{ implode(', ', $area['nearby']) }} and nearby.</p>
                <p class="mb-0">Other areas:
                    @foreach (\Illuminate\Support\Arr::except(config('areas'), $slug) as $otherSlug => $other)<a href="{{ url('/appliance-repair-' . $otherSlug) }}">{{ $other['name'] }}</a>{{ $loop->last ? '.' : ', ' }}@endforeach
                </p>
            </div>
        </div>
    </div>
</section>

@include('common.booking-form', ['service' => 'Appliance Repair in ' . $area['name'], 'formTitle' => 'Book a repair in ' . $area['name']])

@include('common.faq-section', [
    'faqId' => 'area-faq',
    'faqTitle' => 'Questions from ' . $area['name'],
    'faqIntro' => 'Short answers before you call.',
    'faqs' => $area['faqs'],
])
@endsection
