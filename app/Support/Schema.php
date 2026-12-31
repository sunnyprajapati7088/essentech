<?php

namespace App\Support;

use App\Models\Blog;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * JSON-LD (schema.org) built in PHP and printed with json_encode, so quotes or
 * special characters in titles/FAQs can never break the markup.
 *
 * Business facts come from config('seo.business'). No aggregateRating/review
 * markup on purpose: Google does not allow self-serving review markup for
 * local businesses.
 */
class Schema
{
    public static function businessId(): string
    {
        return Seo::base() . '/#business';
    }

    private static function b(string $key, $default = null)
    {
        return config('seo.business.' . $key, $default);
    }

    private static function asset(string $path): string
    {
        return Seo::base() . '/' . ltrim($path, '/');
    }

    public static function address(): array
    {
        return [
            '@type' => 'PostalAddress',
            'streetAddress' => self::b('street'),
            'addressLocality' => self::b('locality'),
            'addressRegion' => self::b('region'),
            'postalCode' => self::b('postal_code'),
            'addressCountry' => self::b('country_code'),
        ];
    }

    public static function areaServed(): array
    {
        $areas = array_map(fn ($name) => ['@type' => 'Place', 'name' => $name . ', Kerala'], (array) self::b('service_areas', []));

        $areas[] = [
            '@type' => 'GeoCircle',
            'geoMidpoint' => ['@type' => 'GeoCoordinates', 'latitude' => self::b('latitude'), 'longitude' => self::b('longitude')],
            'geoRadius' => (string) ((int) self::b('service_radius_km', 30) * 1000),
        ];

        return $areas;
    }

    /** sameAs: social profiles + Google Business Profile. */
    public static function sameAs(): array
    {
        return array_values(array_filter(array_merge(
            array_values((array) self::b('social', [])),
            [self::b('google_maps_url')]
        )));
    }

    /** The full LocalBusiness node (home page and /contact). */
    public static function business(): array
    {
        return [
            '@type' => 'HomeAndConstructionBusiness',
            '@id' => self::businessId(),
            'name' => self::b('name'),
            'alternateName' => self::b('alternate_name'),
            'url' => Seo::base() . '/',
            'logo' => ['@type' => 'ImageObject', 'url' => self::asset(self::b('logo'))],
            'image' => array_map(fn ($img) => self::asset($img), (array) self::b('images', [])),
            'telephone' => self::b('phone'),
            'email' => self::b('email'),
            'priceRange' => self::b('price_range'),
            'address' => self::address(),
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => self::b('latitude'), 'longitude' => self::b('longitude')],
            'hasMap' => self::b('google_maps_url'),
            'areaServed' => self::areaServed(),
            'sameAs' => self::sameAs(),
            'openingHoursSpecification' => array_map(fn ($h) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $h['days'],
                'opens' => $h['opens'],
                'closes' => $h['closes'],
            ], (array) self::b('opening_hours', [])),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => self::b('phone'),
                'email' => self::b('email'),
                'contactType' => 'customer service',
                'areaServed' => self::b('country_code'),
                'availableLanguage' => ['English', 'Malayalam', 'Hindi'],
            ],
        ];
    }

    /**
     * Short form of the business used as provider/publisher on other pages:
     * same @id (Google merges it with the full node), plus the basics.
     */
    public static function businessRef(): array
    {
        return [
            '@type' => 'HomeAndConstructionBusiness',
            '@id' => self::businessId(),
            'name' => self::b('name'),
            'alternateName' => self::b('alternate_name'),
            'url' => Seo::base() . '/',
            'logo' => ['@type' => 'ImageObject', 'url' => self::asset(self::b('logo'))],
            'image' => self::asset(((array) self::b('images', []))[0] ?? self::b('logo')),
            'telephone' => self::b('phone'),
            'priceRange' => self::b('price_range'),
            'address' => self::address(),
        ];
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => Seo::base() . '/#website',
            'name' => self::b('name'),
            'alternateName' => self::b('alternate_name'),
            'url' => Seo::base() . '/',
            'inLanguage' => 'en-IN',
            'publisher' => ['@id' => self::businessId()],
        ];
    }

    /**
     * Page node (CollectionPage, AboutPage, ContactPage) that points at the business by @id.
     *
     * @param  array<string, string>  $items  name => path, listed as the page's ItemList
     */
    public static function page(string $type, string $path, string $name, array $items = []): array
    {
        $list = [];
        foreach ($items as $itemName => $itemPath) {
            $list[] = ['@type' => 'ListItem', 'position' => count($list) + 1, 'name' => $itemName, 'url' => Seo::url($itemPath)];
        }

        return [
            '@type' => $type,
            '@id' => Seo::url($path) . '#webpage',
            'url' => Seo::url($path),
            'name' => $name,
            'isPartOf' => ['@id' => Seo::base() . '/#website'],
            'about' => ['@id' => self::businessId()],
            'mainEntity' => $list ? ['@type' => 'ItemList', 'itemListElement' => $list] : ['@id' => self::businessId()],
        ];
    }

    /**
     * Service node for a service page.
     *
     * @param  array{name: string, serviceType: string, path: string, description?: string}  $s
     */
    public static function service(array $s): array
    {
        $url = Seo::url($s['path']);

        return array_filter([
            '@type' => 'Service',
            '@id' => $url . '#service',
            'name' => $s['name'],
            'serviceType' => $s['serviceType'],
            'url' => $url,
            'description' => $s['description'] ?? null,
            'provider' => ['@id' => self::businessId()],
            'areaServed' => self::areaServed(),
            'availableChannel' => [
                '@type' => 'ServiceChannel',
                'servicePhone' => ['@type' => 'ContactPoint', 'telephone' => self::b('phone'), 'contactType' => 'customer service'],
                'serviceUrl' => $url,
            ],
        ]);
    }

    /**
     * BreadcrumbList; the last item is the current page.
     *
     * @param  array<string, string>  $items  name => path
     */
    public static function breadcrumb(array $items): array
    {
        $list = [];
        $pos = 1;
        foreach ($items as $name => $path) {
            $list[] = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $name, 'item' => Seo::url($path)];
        }

        return [
            '@type' => 'BreadcrumbList',
            '@id' => end($list)['item'] . '#breadcrumb',
            'itemListElement' => $list,
        ];
    }

    /** @param  array<int, array{q: string, a: string}>  $faqs */
    public static function faq(string $path, array $faqs): ?array
    {
        if (! $faqs) {
            return null;
        }

        return [
            '@type' => 'FAQPage',
            '@id' => Seo::url($path) . '#faq',
            'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $faqs),
        ];
    }

    /**
     * Question/answer pairs from a blog post's own "Frequently Asked Questions" section:
     * each <h3> question under that <h2>, with the paragraph(s) that follow it as the answer.
     * Only text that is visible on the page is used, as Google requires.
     *
     * @return array<int, array{q: string, a: string}>
     */
    public static function faqsFromHtml(string $html): array
    {
        if (! preg_match('#<h2\b[^>]*>\s*(?:Frequently Asked Questions|FAQs?)\b.*?</h2>(.*?)(?=<h2\b|$)#is', $html, $section)) {
            return [];
        }
        preg_match_all('#<h3\b[^>]*>(.*?)</h3>(.*?)(?=<h3\b|$)#is', $section[1], $pairs, PREG_SET_ORDER);
        $faqs = [];
        foreach ($pairs as [, $question, $answer]) {
            $q = trim(html_entity_decode(strip_tags($question), ENT_QUOTES | ENT_HTML5));
            $a = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($answer), ENT_QUOTES | ENT_HTML5)));
            if ($q !== '' && $a !== '') {
                $faqs[] = ['q' => $q, 'a' => $a];
            }
        }

        return $faqs;
    }

    /** Blog post, using its schema_type (Article, BlogPosting, TechArticle or HowTo). */
    public static function article(Blog $blog): array
    {
        $type = in_array($blog->schema_type, ['Article', 'BlogPosting', 'TechArticle', 'HowTo'], true) ? $blog->schema_type : 'Article';
        $url = $blog->effective_canonical_url;
        $steps = $type === 'HowTo' ? self::howToSteps((string) $blog->content) : [];
        if ($type === 'HowTo' && count($steps) < 2) {
            $type = 'TechArticle'; // a HowTo needs real steps; without them it is a technical article
        }

        $published = $blog->published_at ?? $blog->created_at;
        $node = [
            '@type' => $type,
            '@id' => $url . '#article',
            ($type === 'HowTo' ? 'name' : 'headline') => Str::limit($blog->title, 110, ''),
            'description' => strip_tags($blog->effective_meta_description),
            'url' => $url,
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'image' => [self::blogImage($blog)],
            'datePublished' => $published?->toIso8601String(),
            'dateModified' => ($blog->updated_at ?? $published)?->toIso8601String(),
            'author' => self::author($blog),
            'publisher' => [
                '@type' => 'Organization',
                'name' => self::b('name'),
                'url' => Seo::base() . '/',
                'logo' => ['@type' => 'ImageObject', 'url' => self::asset(self::b('logo'))],
            ],
            'inLanguage' => 'en-IN',
        ];

        if ($type === 'HowTo') {
            $node['headline'] = Str::limit($blog->title, 110, '');
            $node['step'] = $steps;
        }
        if ($blog->category) {
            $node['articleSection'] = $blog->category;
        }
        // Voice assistants: the title and the opening "quick answer" paragraph are the parts to read aloud.
        $node['speakable'] = [
            '@type' => 'SpeakableSpecification',
            'cssSelector' => ['h1', '.blog-post-content > p:first-of-type'],
        ];

        return array_filter($node, fn ($v) => $v !== null && $v !== '');
    }

    /** A named technician is a Person; "EssenTechs ... Team" (or no name) is the company. */
    private static function author(Blog $blog): array
    {
        $name = $blog->author_name ?: self::b('name') . ' Technical Team';
        $isTeam = (bool) preg_match('/essen\s?techs|\bteam\b/i', $name);

        return [
            '@type' => $isTeam ? 'Organization' : 'Person',
            'name' => $name,
            'url' => Seo::base() . '/about',
        ] + ($isTeam ? [] : ['worksFor' => ['@id' => self::businessId()]]);
    }

    /** Featured image, or a matching photo from the site for posts without one. */
    public static function blogImage(Blog $blog): string
    {
        if ($blog->featured_image) {
            return Str::startsWith($blog->featured_image, ['http://', 'https://'])
                ? $blog->featured_image
                : self::asset('storage/' . ltrim($blog->featured_image, '/'));
        }

        return self::asset(self::blogPhoto($blog));
    }

    /** Home cleaning posts have no category of their own, so go by the slug ("2-bhk-deep-cleaning-..."). */
    private static function isHomeCleaning(Blog $blog): bool
    {
        return (bool) preg_match('/\b(home|house|bhk)\b.*\bcleaning\b/', (string) $blog->slug);
    }

    /** Photo in public/ that matches the post's appliance, for posts without a featured image. */
    public static function blogPhoto(Blog $blog): string
    {
        $category = strtolower((string) $blog->category);

        return match (true) {
            str_contains($category, 'fridge'), str_contains($category, 'refrigerator') => 'img/technician-refrigerator.webp',
            str_contains($category, 'microwave') => 'img/technician-microwave.webp',
            str_contains($category, 'washing') => 'img/technician-washing-machine.webp',
            (bool) preg_match('/\b(ac|air\s*condition\w*)\b/', $category) => 'img/technician-ac.webp',
            self::isHomeCleaning($blog) => 'img/cleaning/full-home.webp',
            default => 'img/carousel-1.webp',
        };
    }

    /** WhatsApp/Facebook share image: the post's own image, else a 1200x630 photo for its appliance. */
    public static function blogShareImage(Blog $blog): string
    {
        if ($blog->featured_image) {
            return self::blogImage($blog);
        }
        $category = strtolower((string) $blog->category);

        return self::asset(match (true) {
            str_contains($category, 'fridge'), str_contains($category, 'refrigerator') => 'img/og-refrigerator.jpg',
            str_contains($category, 'microwave') => 'img/og-microwave.jpg',
            str_contains($category, 'washing') => 'img/og-washing-machine.jpg',
            (bool) preg_match('/\b(ac|air\s*condition\w*)\b/', $category) => 'img/og-ac.jpg',
            self::isHomeCleaning($blog) => 'img/og-home-cleaning.jpg',
            default => 'img/og-default.jpg',
        });
    }

    /** HowTo steps from the post: items of the first numbered list, or else its H2/H3 headings. */
    private static function howToSteps(string $html): array
    {
        $texts = [];
        if (preg_match('#<ol\b[^>]*>(.*?)</ol>#is', $html, $ol) && preg_match_all('#<li\b[^>]*>(.*?)</li>#is', $ol[1], $li)) {
            $texts = $li[1];
        } elseif (preg_match_all('#<h[23]\b[^>]*>(.*?)</h[23]>#is', $html, $h)) {
            $texts = $h[1];
        }

        $steps = [];
        foreach ($texts as $i => $t) {
            $t = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($t), ENT_QUOTES | ENT_HTML5)));
            if ($t !== '') {
                $steps[] = ['@type' => 'HowToStep', 'position' => $i + 1, 'name' => Str::limit($t, 110), 'text' => $t];
            }
        }

        return $steps;
    }

    /** <script type="application/ld+json"> with an @graph of the given nodes (nulls skipped). */
    public static function script(array $nodes): HtmlString
    {
        $json = json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_values(array_filter($nodes))],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG
        );

        return new HtmlString('<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>');
    }
}
