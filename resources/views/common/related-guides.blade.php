{{--
    "Helpful guides" block: links a service page to its published blog posts (internal links both ways).
    Params: $guideKeywords (array of lowercase words matched against the post category), $guideTitle (string)
--}}
@php
    $guides = \App\Models\Blog::query()
        ->where(\App\Models\Blog::STATUS, 'published')
        ->orderByDesc(\App\Models\Blog::PUBLISHED_AT)
        ->get(['title', 'slug', 'category', 'short_description'])
        ->filter(function ($post) use ($guideKeywords) {
            $category = str_replace('-', ' ', strtolower((string) $post->category));
            foreach ($guideKeywords as $word) {
                if (preg_match('/\b' . preg_quote($word, '/') . '\b/', $category)) {
                    return true;
                }
            }
            return false;
        })
        ->take(4);
@endphp
@if ($guides->isNotEmpty())
<section class="py-5 bg-white border-top" aria-labelledby="related-guides-heading">
    <div class="container py-3">
        <h2 id="related-guides-heading" class="h3 fw-bold mb-4">{{ $guideTitle }}</h2>
        <div class="row g-3">
            @foreach ($guides as $post)
                <div class="col-md-6">
                    <a href="{{ url('/blog/' . $post->slug) }}" class="d-block h-100 p-3 border rounded-3 text-decoration-none bg-light">
                        <span class="d-block fw-semibold text-dark mb-1">{{ $post->title }}</span>
                        @if ($post->short_description)
                            <span class="d-block small text-muted">{{ \Illuminate\Support\Str::limit($post->short_description, 140) }}</span>
                        @endif
                    </a>
                </div>
            @endforeach
        </div>
        <p class="mt-3 mb-0"><a href="{{ url('/blog') }}" class="fw-semibold">See all repair guides</a></p>
    </div>
</section>
@endif
