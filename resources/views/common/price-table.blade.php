{{-- Starting prices from config('seo.prices'). Shows nothing until real prices are added there. Param: $priceKey --}}
@php $prices = (array) config('seo.prices.' . $priceKey, []); @endphp
@if ($prices)
<section class="py-5 bg-light" aria-labelledby="price-heading">
    <div class="container py-3" style="max-width: 800px;">
        <h2 id="price-heading" class="h2 fw-bold mb-3">Starting prices</h2>
        <table class="table table-bordered bg-white">
            <thead class="table-light"><tr><th scope="col">Service</th><th scope="col">Price from</th></tr></thead>
            <tbody>
                @foreach ($prices as $item => $price)
                    <tr><th scope="row" class="fw-semibold">{{ $item }}</th><td>₹{{ number_format($price) }}</td></tr>
                @endforeach
            </tbody>
        </table>
        <p class="small text-muted mb-0">Parts are extra. The technician confirms the final price before starting work.</p>
    </div>
</section>
@endif
