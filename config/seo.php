<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Canonical site address
    |--------------------------------------------------------------------------
    | Every canonical tag, og:url, JSON-LD url and sitemap <loc> is built from
    | this value, so pages always point at https://essentechs.com even when they
    | are opened through www., the server IP or a local test server.
    */
    'base_url' => env('SEO_BASE_URL', 'https://essentechs.com'),

    /*
    |--------------------------------------------------------------------------
    | Permanent (301) redirects: old/duplicate URL => the one final URL
    |--------------------------------------------------------------------------
    | Also used by App\Http\Middleware\CanonicalUrl so that "/ac/" or
    | "www.essentechs.com/ac" go to the final page in ONE hop (no chains).
    | "/blogs/{slug}" -> "/blog/{slug}" is handled as a prefix.
    */
    'redirects' => [
        '/ac' => '/ac-service-repair-kochi',
        '/service/ac-service' => '/ac-service-repair-kochi',
        '/refrigerator' => '/refrigerator-repair-service-kochi',
        '/service/refrigerator-repair' => '/refrigerator-repair-service-kochi',
        '/washing-machine' => '/washing-machine-repair-service-kochi',
        '/service/washing-machine-repair' => '/washing-machine-repair-service-kochi',
        '/microwave-oven' => '/microwave-oven-repair-kochi',
        '/service/microwave-oven-repair' => '/microwave-oven-repair-kochi',
        '/blogs' => '/blog',
    ],

    /*
    |--------------------------------------------------------------------------
    | Sitemap
    |--------------------------------------------------------------------------
    | The XML is cached and rebuilt automatically when a blog post or offer is
    | added/changed/removed or a page template changes (see App\Support\Sitemap).
    */
    'sitemap' => [
        // Fixed pages, in the order they appear in the sitemap.
        // path => files whose last change is that page's lastmod.
        'pages' => [
            '/' => ['resources/views/welcome.blade.php'],
            '/about' => ['resources/views/about.blade.php'],
            '/services' => ['resources/views/services/services.blade.php'],
            '/contact' => ['resources/views/contact.blade.php'],
            '/brands' => ['resources/views/brands/index.blade.php', 'app/Services'],
            '/offers' => ['resources/views/offers/index.blade.php'],
            '/blog' => ['resources/views/blogs.blade.php'],
            '/gallery' => ['resources/views/gallery.blade.php'],

            // Main service pages (the pages that must rank)
            '/ac-service-repair-kochi' => ['resources/views/services/ac/index.blade.php', 'app/Http/Controllers/AcController.php', 'app/Services'],
            '/refrigerator-repair-service-kochi' => ['resources/views/services/refrigerator/index.blade.php', 'app/Http/Controllers/RefrigeratorController.php', 'app/Services'],
            '/washing-machine-repair-service-kochi' => ['resources/views/services/washing-machine/index.blade.php', 'app/Http/Controllers/WashingMachineController.php', 'app/Services'],
            '/microwave-oven-repair-kochi' => ['resources/views/services/microwave/index.blade.php', 'app/Http/Controllers/MicrowaveOvenController.php', 'app/Services'],
            '/water-purifier' => ['resources/views/services/water-purifier/index.blade.php', 'app/Http/Controllers/WaterPurifierController.php'],
            '/service/installation-uninstallation' => ['resources/views/services/installation-uninstallation.blade.php'],
            '/service/amc' => ['resources/views/services/amc.blade.php'],
        ],

        // Brand sub-pages (/ac/{brand}, /refrigerator/{brand}, ...) are listed
        // when this is true. Paths in seo.noindex_paths are always left out.
        'include_brand_pages' => env('SEO_SITEMAP_BRAND_PAGES', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Ad landing pages in the navbar ("Ads Live") and footer
    |--------------------------------------------------------------------------
    | Off by default: ad pages are for Google Ads visitors and are noindex.
    | Set SHOW_AD_PAGES_IN_MENUS=true in .env (then php artisan config:cache) to show them again.
    */
    'show_ad_pages_in_menus' => (bool) env('SHOW_AD_PAGES_IN_MENUS', false),

    /*
    |--------------------------------------------------------------------------
    | Pages that must not be indexed
    |--------------------------------------------------------------------------
    | Exact paths (no trailing slash). They get "noindex, follow" and are left
    | out of the sitemap. Use it for thin brand pages once they are approved.
    */
    'noindex_paths' => [],

];
