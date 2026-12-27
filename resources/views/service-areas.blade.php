@extends('layouts.app')
@section('title', 'Areas We Serve in Kochi & Ernakulam | EssenTechs')
@section('meta_description', 'Kochi and Ernakulam areas where EssenTechs repairs ACs, washing machines, fridges, microwaves, RO purifiers and geysers at home, with PIN codes.')
@section('canonical', url('/service-areas'))

@section('schema')
{!! \App\Support\Schema::script([
    \App\Support\Schema::page('CollectionPage', '/service-areas', 'Areas EssenTechs serves', collect(config('areas'))->mapWithKeys(fn ($a, $slug) => ['Appliance repair in ' . $a['name'] => '/appliance-repair-' . $slug])->all()),
    \App\Support\Schema::businessRef(),
    \App\Support\Schema::breadcrumb(['Home' => '/', 'Service Areas' => '/service-areas']),
]) !!}
@endsection

@section('content')
<section class="py-5 bg-white" aria-labelledby="areas-title">
    <div class="container" style="max-width: 960px;">
        <h1 id="areas-title" class="display-5 fw-bold text-dark mb-4">Areas We Serve in Kochi & Ernakulam</h1>
        <p class="lead text-muted mb-4">EssenTechs repairs home appliances at your door within about {{ config('seo.business.service_radius_km') }} km of our Kakkanad office. The main areas are listed below. If yours isn't here, call or WhatsApp {{ config('seo.business.phone') }} with your location and we will confirm.</p>
        <div class="d-flex flex-wrap gap-3 mb-5">
            <a href="tel:{{ config('seo.business.phone_link') }}" class="btn btn-primary btn-lg px-4 py-3"><i class="fas fa-phone-alt me-2" aria-hidden="true"></i> Call {{ config('seo.business.phone') }}</a>
            <a href="https://wa.me/{{ config('seo.business.whatsapp') }}?text={{ rawurlencode('Hello EssenTechs, do you cover my area?') }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-lg px-4 py-3"><i class="fab fa-whatsapp me-2" aria-hidden="true"></i> WhatsApp Us</a>
        </div>
        <h2 class="h3 fw-bold mb-3">Areas and PIN codes</h2>
        <div class="table-responsive mb-5">
            <table class="table align-middle">
                <thead><tr><th scope="col">Area</th><th scope="col">Main PIN code</th><th scope="col">Local page</th></tr></thead>
                <tbody>
                    @foreach ($areas as $area)
                        <tr>
                            <th scope="row">{{ $area['name'] }}</th>
                            <td>{{ $area['pin'] }}</td>
                            <td>@if ($area['url'])<a href="{{ $area['url'] }}">Appliance repair in {{ isset($area['area']) ? config('areas.' . $area['area'] . '.name') : $area['name'] }}</a>@else<a href="{{ url('/contact') }}">Book a visit</a>@endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <h2 class="h3 fw-bold mb-3">What we repair in these areas</h2>
        <ul class="mb-0">
            <li><a href="{{ url('/ac-service-repair-kochi') }}">AC service and repair</a></li>
            <li><a href="{{ url('/washing-machine-repair-service-kochi') }}">Washing machine repair</a></li>
            <li><a href="{{ url('/refrigerator-repair-service-kochi') }}">Refrigerator repair</a></li>
            <li><a href="{{ url('/microwave-oven-repair-kochi') }}">Microwave oven repair</a></li>
            <li><a href="{{ url('/water-purifier') }}">RO and water purifier service</a></li>
            <li><a href="{{ url('/geyser-repair-kochi') }}">Geyser repair</a></li>
            <li><a href="{{ url('/home-cleaning-services-kochi') }}">Home deep cleaning</a></li>
        </ul>
    </div>
</section>
@endsection
