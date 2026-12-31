@extends('layouts.app')
@php
    $c = config('cleaning');
    $path = $c['path'];
    $priced = collect($c['packages'])->contains(fn ($p) => array_filter($p['prices']));
    // "Full Home Deep Clean from ₹x for 1 BHK, ₹y for 2 BHK ..." from the prices in config/cleaning.php
    $priceText = collect($c['packages'])->filter(fn ($p) => array_filter($p['prices']))
        ->map(fn ($p) => $p['name'] . ' starts at ' . collect($p['prices'])->filter()->map(fn ($v, $size) => '₹' . number_format($v) . ' for ' . $size)->join(', ', ' and '))->join('. ');
    $lowest = collect($c['packages'])->flatMap(fn ($p) => array_filter($p['prices']))->min();
    $faqs = [
        ['q' => 'What does a home deep cleaning include?', 'a' => 'A full home deep clean covers the kitchen, bathrooms, every room, windows, fans, doors, balcony and floors. We degrease the kitchen, scrub bathroom tiles and grout, remove dust and cobwebs, and scrub and mop the floors. The table on this page shows what each package covers.'],
        ['q' => 'How much does home cleaning cost in Kochi?', 'a' => ($priceText ? 'For flats, the ' . $priceText . '. ' : '') . 'The price depends on the size of your home, the package, how furnished it is and its condition. Send us your BHK size and a few photos on WhatsApp at +91 97467 00889 and we will tell you the price before we start.'],
        ['q' => 'What is the difference between regular cleaning and deep cleaning?', 'a' => 'Regular cleaning is the daily sweep and mop, while deep cleaning removes grease, scale and dust that build up over months. It reaches tile grout, window tracks, fans, tap scale and the grease on kitchen surfaces.'],
        ['q' => 'Can I book only kitchen cleaning and bathroom cleaning?', 'a' => 'Yes. Choose the Kitchen & Bathroom Clean if the rest of your home is already in good shape. You can add sofa, mattress or carpet shampooing to it.'],
        ['q' => 'Should I book move-out cleaning before or after shifting my furniture?', 'a' => 'After the furniture has gone, and before you hand over the keys. If you are moving in, book it before your furniture arrives. An empty home lets us reach corners, cupboards and floors properly.'],
        ['q' => 'How should I prepare before the cleaning team arrives?', 'a' => 'Lock away cash, jewellery and documents, and clear loose items from the kitchen slab and floors. Please make sure water and electricity are available, and tell us about delicate surfaces such as marble or polished wood.'],
        ['q' => 'Which areas do you cover for home cleaning?', 'a' => 'We cover homes within about 30 km of Kakkanad, including Infopark, Edappally, Palarivattom, Kaloor, Vyttila, Kalamassery, Tripunithura and Aluva. Message us your location to confirm a visit.'],
    ];
    $description = 'Home deep cleaning in Kochi, Kakkanad and Ernakulam' . ($lowest ? ' from ₹' . number_format($lowest) : '') . ': full home, kitchen and bathroom, or move-out cleaning. See the price list by BHK.';
    $wa = fn (string $text) => 'https://wa.me/' . config('seo.business.whatsapp') . '?text=' . rawurlencode($text);
@endphp
@section('service_name', 'Home Cleaning')
@section('title', 'Home Deep Cleaning Services in Kochi | EssenTechs')
@section('meta_description', $description)
@section('og_image', asset('img/og-home-cleaning.jpg') . '?v=' . filemtime(public_path('img/og-home-cleaning.jpg')))
@section('canonical', url($path))

@section('schema')
{!! \App\Support\Schema::script([
    \App\Support\Schema::service([
        'name' => 'Home Deep Cleaning in Kochi',
        'serviceType' => 'House Cleaning',
        'path' => $path,
        'description' => $description,
    ]),
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Services' => '/services', 'Home Cleaning' => $path]),
    \App\Support\Schema::faq($path, $faqs),
]) !!}
@endsection

@section('style')
<style>
    .hc-pack { border: 1px solid #e3e6ea; border-radius: 1rem; }
    .hc-pack.is-main { border: 2px solid var(--primary); }
    .hc-pack li { padding: .3rem 0 .3rem 1.6rem; position: relative; }
    .hc-pack li::before { content: "\2713"; position: absolute; left: 0; color: var(--primary); font-weight: 700; }
    .hc-pic { width: 100%; height: auto; border-radius: .75rem; }
    .hc-sizes .btn { min-height: 44px; }
    .hc-table th[scope="row"] { font-weight: 500; min-width: 210px; }
</style>
@endsection

@section('content')
<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/services') }}" class="text-decoration-none">Services</a></li>
                <li class="breadcrumb-item active" aria-current="page">Home Cleaning</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-5 bg-white border-bottom" aria-labelledby="hc-title">
    <div class="container">
        <div class="row gy-5 gx-lg-5 align-items-center">
            <div class="col-lg-7">
                <h1 id="hc-title" class="display-5 fw-bold text-dark mb-4">Home Deep Cleaning Services in Kochi</h1>
                <p class="lead text-muted">EssenTechs offers house cleaning services in Kochi, Kakkanad and Ernakulam, for flats and villas. Choose a full home deep clean, a kitchen and bathroom clean, or a move-in or move-out clean, for 1 BHK homes up to villas. We tell you the price before we start. Call or WhatsApp +91 97467 00889, or use the Request a Visit form on this page.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ $wa('Hello EssenTechs, I need home cleaning in Kochi. My home size and area: ') }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg px-4 py-3"><i class="fab fa-whatsapp me-2" aria-hidden="true"></i> Get price on WhatsApp</a>
                    <a href="tel:{{ config('seo.business.phone_link') }}" class="btn btn-primary btn-lg px-4 py-3"><i class="fas fa-phone-alt me-2" aria-hidden="true"></i> Call {{ config('seo.business.phone') }}</a>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="{{ asset('img/cleaning/hero.webp') }}?v={{ filemtime(public_path('img/cleaning/hero.webp')) }}" alt="Man and woman home cleaning team in Kochi mopping a living room and wiping a glass door" width="1152" height="864" class="img-fluid rounded-4" fetchpriority="high">
            </div>
        </div>
    </div>
</section>

<section id="packages" class="py-5 bg-light" aria-labelledby="hc-packages">
    <div class="container py-3">
        <div class="text-center mx-auto mb-4" style="max-width: 720px;">
            <h2 id="hc-packages" class="h2 fw-bold mb-3">Home cleaning packages</h2>
            <p class="text-muted mb-3">Pick your home size, then choose a package.</p>
            <div class="hc-sizes d-flex flex-wrap justify-content-center gap-2" role="group" aria-label="Home size">
                @foreach ($c['sizes'] as $size)
                    <button type="button" class="btn {{ $size === '2 BHK' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3" data-hc-size="{{ $size }}" aria-pressed="{{ $size === '2 BHK' ? 'true' : 'false' }}">{{ $size }}</button>
                @endforeach
            </div>
        </div>
        <div class="row g-4">
            @foreach ($c['packages'] as $key => $p)
                <div class="col-lg-4">
                    <div class="hc-pack bg-white h-100 p-4 d-flex flex-column {{ ($p['featured'] ?? false) ? 'is-main' : '' }}">
                        <img src="{{ asset('img/cleaning/' . $key . '.webp') }}?v={{ filemtime(public_path('img/cleaning/' . $key . '.webp')) }}" alt="{{ $p['alt'] }}" width="800" height="600" class="hc-pic mb-3" loading="lazy" decoding="async">
                        <h3 class="h4 fw-bold mb-2">{{ $p['name'] }}</h3>
                        <p class="text-muted mb-3">{{ $p['for'] }}</p>
                        <ul class="list-unstyled mb-4 flex-grow-1">
                            @foreach ($p['includes'] as $item)<li>{{ $item }}</li>@endforeach
                        </ul>
                        <p class="fw-bold mb-3" data-hc-price data-prices='@json(array_map(fn ($v) => $v ? 'From ₹' . number_format($v) : null, $p['prices']))'>
                            <span data-hc-label>2 BHK</span>: <span data-hc-value>{{ $p['prices']['2 BHK'] ? 'From ₹' . number_format($p['prices']['2 BHK']) : 'Price on call or WhatsApp' }}</span>
                        </p>
                        <a href="{{ $wa("Hello EssenTechs, I want the {$p['name']} for a 2 BHK home. My area: ") }}" data-hc-wa="{{ $p['name'] }}" target="_blank" rel="noopener noreferrer" class="btn {{ ($p['featured'] ?? false) ? 'btn-primary' : 'btn-outline-primary' }} py-3"><i class="fab fa-whatsapp me-2" aria-hidden="true"></i>Ask for this package</a>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="text-center text-muted small mt-4 mb-0">@if ($priced)Starting prices are for deep cleaning flats in Kakkanad and Kochi. Full Home is for a furnished flat and Move-in / Move-out for an empty one. Villas and independent houses cost more. @endif We confirm the price for your home before the work starts.</p>
    </div>
</section>

<section class="py-5 bg-white border-bottom" aria-labelledby="hc-steps">
    <div class="container py-3">
        <h2 id="hc-steps" class="h2 fw-bold mb-4 text-center">How booking works</h2>
        <ol class="row g-4 list-unstyled mb-0">
            @foreach ([
                ['Tell us your home size', 'Send the BHK, your area and a few photos.'],
                ['Get your price', 'We confirm the package, price and day.'],
                ['We clean', 'The team works through the rooms on your package list.'],
                ['You check', 'Walk through the rooms with us before we leave.'],
            ] as $i => [$step, $text])
                <li class="col-lg-3 col-sm-6">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold mb-3" style="width: 44px; height: 44px;">{{ $i + 1 }}</span>
                    <h3 class="h5 fw-bold mb-2">{{ $step }}</h3>
                    <p class="text-muted mb-0">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section class="py-5 bg-white" aria-labelledby="hc-compare">
    <div class="container py-3" style="max-width: 1000px;">
        <h2 id="hc-compare" class="h2 fw-bold mb-3">What each package includes</h2>
        <div class="table-responsive" tabindex="0" role="region" aria-labelledby="hc-compare">
            <table class="table table-bordered align-middle hc-table mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Task</th>@foreach ($c['packages'] as $p)<th scope="col" class="text-center">{{ $p['name'] }}</th>@endforeach</tr>
                </thead>
                <tbody>
                    @foreach ($c['checklist'] as $task => $in)
                        <tr>
                            <th scope="row">{{ $task }}</th>
                            @foreach ($c['packages'] as $key => $p)
                                <td class="text-center">{{ in_array($key, $in, true) ? 'Yes' : 'No' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($priced)
            <h3 class="h4 fw-bold mt-5 mb-3">House cleaning price list for flats in Kochi</h3>
            <div class="table-responsive">
                <table class="table table-bordered hc-table mb-0">
                    <thead class="table-light"><tr><th scope="col">Package</th>@foreach ($c['sizes'] as $size)<th scope="col">{{ $size }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($c['packages'] as $p)
                            <tr><th scope="row">{{ $p['name'] }}</th>@foreach ($c['sizes'] as $size)<td>{{ $p['prices'][$size] ? '₹' . number_format($p['prices'][$size]) : 'Ask us' }}</td>@endforeach</tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>

<section class="py-5 bg-light" aria-labelledby="hc-addons">
    <div class="container py-3">
        <h2 id="hc-addons" class="h2 fw-bold mb-2">Add to any package</h2>
        <p class="text-muted mb-4">These jobs need different machines or more time, so they are priced separately.</p>
        <div class="row g-3">
            @foreach ($c['addons'] as $a)
                <div class="col-lg-4 col-md-6">
                    <div class="bg-white rounded-4 p-4 h-100 d-flex gap-3">
                        <i class="{{ $a['icon'] }} fa-lg text-primary mt-2" aria-hidden="true"></i>
                        <div>
                            <h3 class="h6 fw-bold mb-1">@isset($a['url'])<a href="{{ url($a['url']) }}">{{ $a['name'] }}</a>@else{{ $a['name'] }}@endisset</h3>
                            <p class="text-muted small mb-0">{{ $a['text'] }}@if ($a['price']) <strong>From ₹{{ number_format($a['price']) }}</strong>@endif</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5 bg-white" aria-labelledby="hc-when">
    <div class="container py-3" style="max-width: 960px;">
        <h2 id="hc-when" class="h2 fw-bold mb-3">When to book a deep clean in Kochi</h2>
        <ul class="mb-4">
            <li class="mb-2"><strong>After the monsoon:</strong> damp walls and closed windows leave musty smells and mould marks, mostly in bathrooms and behind furniture.</li>
            <li class="mb-2"><strong>Before Onam, Christmas or a family function:</strong> book early, because these are busy weeks.</li>
            <li class="mb-2"><strong>When a tenant moves:</strong> flats around Kakkanad and Infopark change hands often, and an empty flat is the easiest to clean well.</li>
            <li><strong>When taps and glass turn white:</strong> borewell and tanker water leaves scale that a normal wipe does not remove.</li>
        </ul>
        <p class="mb-0">We cover homes within about 30 km of Kakkanad. See all our <a href="{{ url('/service-areas') }}">service areas</a>. Is an appliance also giving trouble? We repair <a href="{{ url('/washing-machine-repair-service-kochi') }}">washing machines</a>, <a href="{{ url('/refrigerator-repair-service-kochi') }}">fridges</a> and <a href="{{ url('/ac-service-repair-kochi') }}">ACs</a> too.</p>
    </div>
</section>

@include('common.booking-form', ['service' => 'Home Cleaning', 'formTitle' => 'Book Home Cleaning in Kochi', 'messageLabel' => 'Home size (BHK), package and your area'])
@include('common.faq-section', ['faqId' => 'cleaning-faq', 'faqTitle' => 'Home Cleaning Questions', 'faqIntro' => 'Short answers before you book.', 'faqs' => $faqs])
@endsection

@section('script')
<script>
(function () {
    var phone = @json(config('seo.business.whatsapp'));
    var buttons = document.querySelectorAll('[data-hc-size]');
    function choose(size) {
        buttons.forEach(function (b) {
            var on = b.dataset.hcSize === size;
            b.setAttribute('aria-pressed', on);
            b.classList.toggle('btn-primary', on);
            b.classList.toggle('btn-outline-primary', !on);
        });
        document.querySelectorAll('[data-hc-price]').forEach(function (p) {
            p.querySelector('[data-hc-label]').textContent = size;
            p.querySelector('[data-hc-value]').textContent = JSON.parse(p.dataset.prices)[size] || 'Price on call or WhatsApp';
        });
        document.querySelectorAll('[data-hc-wa]').forEach(function (a) {
            a.href = 'https://wa.me/' + phone + '?text=' + encodeURIComponent('Hello EssenTechs, I want the ' + a.dataset.hcWa + ' for a ' + size + ' home. My area: ');
        });
    }
    buttons.forEach(function (b) { b.addEventListener('click', function () { choose(b.dataset.hcSize); }); });
})();
</script>
@endsection
