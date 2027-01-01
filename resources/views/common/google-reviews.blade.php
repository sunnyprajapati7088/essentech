{{-- Google rating, real review quotes from config/reviews.php and the running offer. Param: $reviewKey --}}
@php
    $reviews = config('reviews.' . $reviewKey);
    $offer = \App\Models\Offer::active()->where('slug', $reviews['offer'])->whereNotNull('discount')->first();
@endphp
<section class="py-5 bg-light border-bottom" aria-labelledby="reviews-heading">
    <div class="container">
        <div class="text-center mb-4">
            <h2 id="reviews-heading" class="h2 fw-bold mb-2">{{ $reviews['title'] }}</h2>
            <p class="text-muted mb-0">Rated {{ config('seo.business.google_rating') }} out of 5 on Google from {{ config('seo.business.google_reviews') }} reviews. <a href="{{ config('seo.business.google_maps_url') }}" target="_blank" rel="noopener">Read all reviews</a></p>
        </div>
        <div class="row g-3">
            @foreach ($reviews['quotes'] as $review)
                <div class="col-md-4">
                    <figure class="bg-white border rounded-3 p-4 h-100 mb-0">
                        <blockquote class="mb-2">“{{ $review['text'] }}”</blockquote>
                        <figcaption class="small text-muted">{{ $review['name'] }}, Google review</figcaption>
                    </figure>
                </div>
            @endforeach
        </div>
        @if ($offer)
            <p class="text-center mt-4 mb-0"><strong>{{ $offer->discount }}</strong> <a href="{{ url('/offers/' . $offer->slug) }}">{{ $offer->title }}</a>@if ($offer->end_date), until {{ $offer->end_date->format('j F Y') }}@endif</p>
        @endif
    </div>
</section>
