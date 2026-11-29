{{--
    "Problem -> likely cause -> what to do" table for a service page.
    Tables like this are what Google lifts into table answers and AI search quotes.
    Params: $tableId (string), $tableTitle (string), $tableIntro (string), $rows (array of [problem, cause, action])
--}}
<section class="py-5 bg-white" aria-labelledby="{{ $tableId }}">
    <div class="container py-4">
        <div class="text-center mx-auto mb-4" style="max-width: 750px;">
            <h2 id="{{ $tableId }}" class="display-6 fw-bold mb-3">{{ $tableTitle }}</h2>
            <p class="text-muted mb-0">{{ $tableIntro }}</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle bg-white mb-2">
                        <caption class="small text-muted">If you smell burning, see sparks or the MCB trips, switch off at the mains and call a technician.</caption>
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Problem you notice</th>
                                <th scope="col">Most likely cause</th>
                                <th scope="col">What to do</th>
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
