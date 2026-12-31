@extends('layouts.app')
@php
    $faqs = [
        ['q' => 'Do you repair both storage and instant geysers?', 'a' => 'Yes. We repair electric storage geysers and electric instant geysers. Share the brand, model and capacity when you book so the technician can come prepared.'],
        ['q' => 'Is it safe to use a geyser that is leaking?', 'a' => 'No. Switch it off at the MCB, close the cold water inlet valve and do not use it until it has been checked. Water near live parts is a shock risk.'],
        ['q' => 'How often should a geyser be serviced in Kochi?', 'a' => 'Once a year suits most homes. If you use hard well or borewell water, descaling every 6 to 12 months protects the heating element.'],
        ['q' => 'Can a rusted geyser tank be repaired?', 'a' => 'Usually not. When the inner tank has corroded through, replacing the geyser is safer than patching it. The technician will confirm this before you decide.'],
        ['q' => 'My geyser is on but the water isn\'t hot. What should I check first?', 'a' => 'Give a storage geyser 20 to 30 minutes to heat after switching it on. Check that the switch and its indicator light are on and the MCB hasn\'t tripped. If the water is still cold, or the MCB trips again, don\'t keep resetting it; switch off and book a repair.'],
        ['q' => 'Do you install or replace geysers?', 'a' => 'Yes. We install and remove electric storage and instant geysers, and check the wiring and earthing at the point. If your old geyser\'s tank has rusted through, the technician will usually advise replacing it rather than repairing it.'],
        ['q' => 'How much does water heater repair cost in Kochi?', 'a' => 'It depends on the fault and the part, such as a heating element, thermostat or valve. The technician checks the water heater first, tells you the cost and starts only after you agree.'],
    ];
    $description = 'Water heater and geyser repair in Kochi, Kakkanad and Ernakulam by EssenTechs: not heating, leaking, tripping the MCB, thermostat faults and descaling.';
@endphp
@section('service_name', 'Geyser Repair')
@section('title', 'Water Heater & Geyser Repair in Kochi | EssenTechs')
@section('meta_description', $description)
@section('canonical', url('/geyser-repair-kochi'))

@section('schema')
{!! \App\Support\Schema::script([
    \App\Support\Schema::service([
        'name' => 'Water Heater & Geyser Repair in Kochi',
        'serviceType' => 'Water Heater Repair',
        'path' => '/geyser-repair-kochi',
        'description' => $description,
    ]),
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Services' => '/services', 'Geyser Repair' => '/geyser-repair-kochi']),
    \App\Support\Schema::faq('/geyser-repair-kochi', $faqs),
]) !!}
@endsection

@section('content')
<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/services') }}" class="text-decoration-none">Services</a></li>
                <li class="breadcrumb-item active" aria-current="page">Geyser Repair</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5 bg-white border-bottom" aria-labelledby="geyser-title">
    <div class="container" style="max-width: 960px;">
        <h1 id="geyser-title" class="display-5 fw-bold text-dark mb-4">Water Heater & Geyser Repair in Kochi</h1>
        <p class="lead text-muted">EssenTechs repairs electric storage and instant geysers (water heaters) at your home in Kochi, Kakkanad and Ernakulam. We fix geysers that don&#39;t heat, leak or trip the MCB, replace elements and thermostats, descale tanks and check wiring and earthing. We tell you the cost and start only after you agree. Call or WhatsApp +91 97467 00889, or use the Request a Visit form on this page.</p>
        <p class="mb-4"><strong>Leaking, burning smell or MCB tripping?</strong> Switch the geyser off at the MCB first, then call us.</p>
        <div class="d-flex flex-wrap gap-3">
            <a href="tel:{{ config('seo.business.phone_link') }}" class="btn btn-primary btn-lg px-4 py-3"><i class="fas fa-phone-alt me-2" aria-hidden="true"></i> Call {{ config('seo.business.phone') }}</a>
            <a href="https://wa.me/{{ config('seo.business.whatsapp') }}?text={{ rawurlencode('Hello EssenTechs, I need geyser repair in Kochi') }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg px-4 py-3"><i class="fab fa-whatsapp me-2" aria-hidden="true"></i> WhatsApp Us</a>
        </div>
    </div>
</section>

<section class="py-5 bg-light" aria-labelledby="geyser-services">
    <div class="container py-3">
        <h2 id="geyser-services" class="h2 fw-bold mb-4">Geyser work we do</h2>
        <div class="row g-4">
            @foreach ([
                ['Heating element replacement', 'For geysers that switch on but give cold or lukewarm water, or trip the breaker because the element has failed.'],
                ['Thermostat and cut-out repair', 'For water that gets too hot, never gets hot enough, or a geyser that does not switch off.'],
                ['Descaling and tank cleaning', 'Removes the scale left by well and borewell water, which causes rumbling, slow heating and burnt elements.'],
                ['Leak, valve and pipe repair', 'Worn washers, loose inlet and outlet joints, and faulty pressure relief valves.'],
                ['Wiring and earthing checks', 'Burnt terminals, hot plugs and earth leakage that trips the MCB or RCCB.'],
                ['Installation and removal', 'Wall mounting, water and power connection for a new geyser, and safe removal of the old one.'],
            ] as [$name, $text])
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <h3 class="h5 fw-bold mb-2">{{ $name }}</h3>
                        <p class="text-muted mb-0">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('common.price-table', ['priceKey' => 'geyser'])
@include('common.symptom-table', [
    'tableId' => 'geyser-symptom-table',
    'tableTitle' => 'Geyser Problems: Likely Cause and What to Do',
    'tableIntro' => 'What the symptom usually means, and what is safe to do before a technician arrives.',
    'rows' => [
        ['Power is on but the water stays cold', 'Burnt heating element or faulty thermostat', 'Wait 20 to 30 minutes for a storage tank to heat; if still cold, book a repair'],
        ['Water is only lukewarm', 'Scale on the element, or the thermostat set too low', 'Raise the setting; if there is no change, book descaling'],
        ['Water dripping from a pipe joint or valve', 'Worn washer, loose joint or faulty relief valve', 'Switch off at the MCB, close the inlet valve and call us'],
        ['Water leaking from the body', 'Inner tank corroded through', 'Stop using it; the geyser usually needs replacing'],
        ['MCB or RCCB trips', 'Earth leakage in the element, or damp or burnt wiring', 'Leave it off, do not keep resetting it, and call a technician'],
        ['Rumbling or popping while heating', 'Scale settled at the bottom of the tank', 'Book descaling'],
    ],
])

<section class="py-5 bg-white border-top" aria-labelledby="geyser-more">
    <div class="container py-3" style="max-width: 960px;">
        <h2 id="geyser-more" class="h2 fw-bold mb-3">Repair or replace?</h2>
        <p>Repair makes sense when the tank is sound and the fault is a part such as the element, thermostat or valve. Replace the geyser when the inner tank leaks or is badly rusted, or when an old unit keeps failing.</p>
        <p class="mb-0">
            Moving house or buying a new unit? See <a href="{{ url('/service/installation-uninstallation') }}">installation and uninstallation</a>. For yearly servicing, see our <a href="{{ url('/service/amc') }}">annual maintenance contracts</a>.
            @if (\App\Models\Blog::where('slug', 'geyser-repair-kochi')->where('status', 'published')->exists())
                For more detail, read our <a href="{{ url('/blog/geyser-repair-kochi') }}">guide to common geyser problems and safety checks</a>.
            @endif
        </p>
    </div>
</section>

@include('common.booking-form', ['service' => 'Geyser Repair', 'formTitle' => 'Book Geyser Repair in Kochi'])
@include('common.faq-section', ['faqId' => 'geyser-faq', 'faqTitle' => 'Geyser Repair Questions', 'faqIntro' => 'Short answers before you book.', 'faqs' => $faqs])
@endsection
