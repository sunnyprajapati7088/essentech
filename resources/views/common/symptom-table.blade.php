{{--
    "Problem -> likely cause -> what to do" table for a service page.
    Tables like this are what Google lifts into table answers and AI search quotes.
    Params: $tableId (string), $tableTitle (string), $tableIntro (string), $rows (array of 3-item rows)
    Optional: $headers (3 column headings), $caption (note under the table; '' for none), $bg (section background class)
--}}
@php
    $headers = $headers ?? ['Problem you notice', 'Most likely cause', 'What to do'];
    $caption = $caption ?? 'If you smell burning, see sparks or the MCB trips, switch off at the mains and call a technician.';
@endphp
<section class="py-5 {{ $bg ?? 'bg-white' }}" aria-labelledby="{{ $tableId }}">
    <div class="container py-4">
        <div class="text-center mx-auto mb-4" style="max-width: 750px;">
            <h2 id="{{ $tableId }}" class="display-6 fw-bold mb-3">{{ $tableTitle }}</h2>
            <p class="text-muted mb-0">{{ $tableIntro }}</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle bg-white mb-2">
                        @if ($caption !== '')
                            <caption class="small text-muted">{{ $caption }}</caption>
                        @endif
                        <thead class="table-light">
                            <tr>
                                @foreach ($headers as $header)
                                    <th scope="col">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as [$problem, $cause, $action])
                                <tr>
                                    <th scope="row" class="fw-semibold">{{ $problem }}</th>
                                    <td>{{ $cause }}</td>
                                    <td>{{ $action }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
