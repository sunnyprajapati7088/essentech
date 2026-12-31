{{-- Every locality we serve as a link box. Expects $areas from PageController::areaRows(). --}}
<style>
    .area-pills a { display: inline-flex; align-items: center; min-height: 44px; padding: .5rem 1rem; border: 1px solid #cfe0f5; border-radius: 10px; background: #f0f5fc; color: #0b2a5b; }
    .area-pills a:hover, .area-pills a:focus-visible { background: #0b2a5b; border-color: #0b2a5b; color: #fff; }
</style>
<section class="container py-5 text-center" aria-labelledby="home-areas-title">
    <h2 id="home-areas-title" class="mb-3">Areas We Serve in Kochi &amp; Ernakulam</h2>
    <p class="text-muted mb-4">We come to your home for AC, washing machine, fridge, microwave, water purifier and geyser repair. Choose your area.</p>
    <ul class="area-pills list-unstyled d-flex flex-wrap justify-content-center gap-2 mb-4">
        @foreach ($areas as $area)
            <li><a href="{{ $area['url'] ?? url('/service-areas') }}">Appliance Repair in {{ $area['name'] }}</a></li>
        @endforeach
    </ul>
    <a href="{{ url('/service-areas') }}" class="fw-semibold">See all areas and PIN codes</a>
</section>
