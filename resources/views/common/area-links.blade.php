{{-- One line linking a service page to the area pages. Pass $service, e.g. "AC service and repair". --}}
<p class="text-center text-muted mt-4 mb-0 area-links">
    We do {{ $service }} at homes in @foreach (config('areas') as $areaSlug => $area){{ $loop->first ? '' : ($loop->last ? ' and ' : ', ') }}<a href="{{ url('/appliance-repair-' . $areaSlug) }}">{{ $area['name'] }}</a>@endforeach. See <a href="{{ url('/service-areas') }}">all service areas</a>.
</p>
