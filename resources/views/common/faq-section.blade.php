{{--
    FAQ accordion (same look as the service pages). Pair it with \App\Support\Schema::faq() in the page's schema
    section, using the same $faqs, so the visible answers and the FAQPage markup always match.
    Params: $faqId (string), $faqTitle (string), $faqIntro (string), $faqs (array of ['q' => ..., 'a' => ...])
--}}
<section class="py-5 bg-light" aria-labelledby="{{ $faqId }}-heading">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 750px;">
            <h2 id="{{ $faqId }}-heading" class="display-6 fw-bold mb-3">{{ $faqTitle }}</h2>
            <p class="text-muted">{{ $faqIntro }}</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion" id="{{ $faqId }}Accordion">
                    @foreach ($faqs as $index => $faq)
                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                            <h3 class="accordion-header" id="{{ $faqId }}Heading{{ $index }}">
                                <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $faqId }}Collapse{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="{{ $faqId }}Collapse{{ $index }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="{{ $faqId }}Collapse{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="{{ $faqId }}Heading{{ $index }}" data-bs-parent="#{{ $faqId }}Accordion">
                                <div class="accordion-body text-muted">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
