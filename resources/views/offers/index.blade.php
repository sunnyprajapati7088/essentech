@extends('layouts.app')
@php
    $offerFaqs = [
        ['q' => 'How do I use an offer?', 'a' => 'Tell us the offer name when you call or WhatsApp +91 97467 00889, or mention it in the contact form. We will confirm whether it applies to your appliance and area before the visit.'],
        ['q' => 'Where can I use these offers?', 'a' => 'Offers are for homes and offices in our service area, within about 30 km of our Kakkanad office, including Kochi, Edappally, Vyttila, Tripunithura, Aluva, Angamaly and Perumbavoor.'],
        ['q' => 'How often do the offers change?', 'a' => 'We update offers through the year, for example before summer for AC servicing and after the monsoon. Open any offer card to see exactly what it includes, and check this page again before you book.'],
    ];
@endphp

@section('title', 'Appliance Service Offers & Discounts in Kochi | EssenTechs')
@section('meta_description', 'Seasonal offers and discounts on AC, fridge, washing machine and microwave repair in Kochi, Kakkanad and Ernakulam from EssenTechs.')
@section('meta_keywords', 'AC service offer Kochi, appliance repair discounts Kochi, fridge repair offers Kakkanad, washing machine service discount Ernakulam')
@section('canonical', url('/offers'))

@section('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "CollectionPage",
      "@@id": "{{ url('/offers') }}#webpage",
      "url": "{{ url('/offers') }}",
      "name": "Appliance Service Offers & Discounts in Kochi",
      "description": "Verified seasonal offers and discount deals on AC, refrigerator, washing machine, and microwave repairs in Kochi.",
      "publisher": {
        "@@type": "HomeAndConstructionBusiness",
        "@@id": "https://essentechs.com/#business",
        "name": "EssenTechs"
      }
    },
    {
      "@@type": "BreadcrumbList",
      "@@id": "{{ url('/offers') }}#breadcrumb",
      "itemListElement": [
        {
          "@@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "{{ url('/') }}"
        },
        {
          "@@type": "ListItem",
          "position": 2,
          "name": "Offers & Deals",
          "item": "{{ url('/offers') }}"
        }
      ]
    }
  ]
}
</script>
{!! \App\Support\Schema::script([\App\Support\Schema::faq('/offers', $offerFaqs)]) !!}
@endsection

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5" style="background: linear-gradient(rgba(0, 16, 100, 0.85), rgba(0, 16, 100, 0.85)), url('{{ asset('img/page-header-bg.webp') }}') center center no-repeat; background-size: cover;">
        <div class="container text-center py-5">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">Verified Seasonal Discounts</span>
            <h1 class="display-4 text-white animated slideInDown mb-3">Appliance Repair Offers & Deals in Kochi</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Offers</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Offers Section Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <span class="text-primary text-uppercase fw-bold">Limited Time Deals</span>
                <h2 class="display-6 mb-4">Current Appliance Service Discounts for Kochi Residents</h2>
                <p class="text-muted">Explore verified discount promotions and package deals for air conditioners, refrigerators, washing machines, and microwave ovens in Kakkanad and Kochi.</p>
            </div>

            <div class="row g-4 mt-3">
                @forelse($offers as $offer)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                        @if($offer->discount)
                        <div class="position-absolute top-0 end-0 bg-warning text-dark fw-bold px-3 py-1 rounded-bottom-start shadow-sm" style="z-index: 10;">
                            {{ $offer->discount }}
                        </div>
                        @endif

                        <div class="position-relative bg-light text-center p-4 border-bottom">
                            @if($offer->image)
                                <img src="{{ asset('storage/' . $offer->image) }}" alt="{{ $offer->image_alt ?? $offer->title }}" class="img-fluid rounded" style="max-height: 180px; object-fit: contain;">
                            @else
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                    <i class="fas fa-tags fa-2x"></i>
                                </div>
                            @endif
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill">{{ $offer->applicable_service ?? 'All Appliances' }}</span>
                                <small class="text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $offer->location ?? 'Kochi' }}</small>
                            </div>

                            <h3 class="h5 card-title mb-3">
                                <a href="{{ route('offers.show', $offer->slug) }}" class="text-dark text-decoration-none hover-primary">{{ $offer->title }}</a>
                            </h3>

                            <p class="card-text text-muted small flex-grow-1">
                                {{ Str::limit(strip_tags($offer->description), 130) }}
                            </p>

                            @if($offer->end_date)
                            <div class="alert alert-light border py-1 px-2 mb-3 rounded text-center small text-muted">
                                <i class="far fa-clock text-warning me-1"></i>Valid until: <strong>{{ $offer->end_date->format('M d, Y') }}</strong>
                            </div>
                            @endif

                            <div class="d-grid mt-auto">
                                <a href="{{ route('offers.show', $offer->slug) }}" class="btn btn-primary rounded-pill py-2">
                                    {{ $offer->cta_text ?? 'View Offer Details' }} <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-light rounded-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h3 class="h5">No active promotions at this exact moment</h3>
                        <p class="text-muted">Check back soon for new seasonal discounts, or call our Kochi team directly for custom package rates.</p>
                        <a href="tel:+919746700889" class="btn btn-primary rounded-pill px-4 mt-2">
                            <i class="fas fa-phone-alt me-2"></i>Call +91 97467 00889
                        </a>
                    </div>
                </div>
                @endforelse
            </div>

            @if($offers->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $offers->links() }}
            </div>
            @endif
        </div>
    </div>
    <!-- Offers Section End -->

    <!-- How Offers Work Start -->
    <section class="py-5 bg-white" aria-labelledby="offers-how-heading">
        <div class="container py-3">
            <h2 id="offers-how-heading" class="display-6 fw-bold mb-3">How our appliance service offers work</h2>
            <p style="max-width: 860px;">Our offers cover common services such as AC servicing and jet cleaning, refrigerator and washing machine checks, and annual maintenance. Each offer card above shows the discount and what it includes; open it to read the full details.</p>
            <ol class="mb-0" style="max-width: 860px;">
                <li class="mb-2">Pick the offer that matches your appliance and the service you need.</li>
                <li class="mb-2">Call or WhatsApp us on +91 97467 00889, or use the <a href="{{ url('/contact') }}" class="text-decoration-underline">contact form</a>, and mention the offer.</li>
                <li class="mb-2">We confirm the details and book a visit at a time that suits you.</li>
                <li>Our technician checks the appliance and explains the work before starting.</li>
            </ol>
        </div>
    </section>
    <!-- How Offers Work End -->

    @include('common.faq-section', [
        'faqId' => 'offers-faq',
        'faqTitle' => 'Questions about our offers',
        'faqIntro' => 'Quick answers about using our appliance repair offers in Kochi.',
        'faqs' => $offerFaqs,
    ])
@endsection
