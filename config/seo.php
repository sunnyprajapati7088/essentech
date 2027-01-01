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
    | Business facts (NAP) - used by the JSON-LD and the footer/contact page
    |--------------------------------------------------------------------------
    | Keep these written exactly the same everywhere (and on Google Business Profile).
    */
    'business' => [
        'name' => 'EssenTechs',
        'phone' => '+91 97467 00889',          // shown on the site
        'phone_link' => '+919746700889',       // tel: links
        'alternate_name' => 'Essen Techs', // spelling on Google, Justdial and Instagram; people search for it
        'whatsapp' => '919746700889',
        'email' => 'info@essentechs.com',
        'street' => 'Vazhakkala, Civil Line Kakkanad, Kunneparambu Road, Office No. KRA/52',
        'locality' => 'Kochi',
        'district' => 'Ernakulam',          // shown in the address line (matches Google); schema.org has no district field
        'region' => 'Kerala',
        'postal_code' => '682021',
        'country' => 'India',
        'country_code' => 'IN',

        // Pin of the Google Business Profile listing
        'latitude' => 10.014182,
        'longitude' => 76.326185,

        'logo' => 'img/EssenTechs-logo.jpeg',
        'images' => ['img/technician-ac.jpg', 'img/carousel-1.jpg'],
        'price_range' => '₹₹',

        // Google Business Profile ("Essen Techs", Kakkanad). Resolved from https://share.google/hbOKEqrrOlPtRd8YE
        'google_maps_url' => 'https://maps.google.com/?cid=10422584105156359141',
        'google_review_url' => 'https://search.google.com/local/writereview?placeid=ChIJ4QsLTosNCDsR5TN6vQV1pJA',
        // Read from the Google Business Profile on 1 Jan 2027 (4.8 from 425 reviews). Update both when they change.
        'google_rating' => '4.8',
        'google_reviews' => 'over 400',
        'google_maps_embed' => 'https://maps.google.com/maps?cid=10422584105156359141&output=embed',

        'social' => [
            'facebook' => 'https://www.facebook.com/profile.php?id=61579061198660',
            'instagram' => 'https://www.instagram.com/essentechs/',
            'x' => 'https://x.com/TechsEssen',
            'linkedin' => 'https://www.linkedin.com/in/essentechs-info-57464b37b/',
        ],

        // Service area: within 30 km of Kakkanad
        'service_radius_km' => 30,
        'service_areas' => [
            'Kakkanad', 'Infopark', 'Thrikkakara', 'Edappally', 'Palarivattom', 'Kalamassery', 'Kaloor',
            'Vyttila', 'Tripunithura', 'Aluva', 'Fort Kochi', 'Angamaly', 'Perumbavoor', 'Kochi', 'Ernakulam',
        ],

        // Rows of the /service-areas page. 'pin' = main PIN code of the locality.
        // Links to /appliance-repair-{area}, or to the blog guide while it is published.
        'area_hub' => [
            ['name' => 'Kakkanad', 'pin' => '682030', 'area' => 'kakkanad'],
            ['name' => 'Infopark', 'pin' => '682042', 'area' => 'kakkanad'],
            ['name' => 'Thrikkakara', 'pin' => '682021', 'area' => 'kakkanad'],
            ['name' => 'Edappally', 'pin' => '682024', 'area' => 'edappally'],
            ['name' => 'Palarivattom', 'pin' => '682025', 'guide' => 'appliance-repair-palarivattom'],
            ['name' => 'Kalamassery', 'pin' => '683104', 'area' => 'kalamassery'],
            ['name' => 'Kaloor', 'pin' => '682017', 'guide' => 'appliance-repair-kaloor'],
            ['name' => 'Vyttila', 'pin' => '682019', 'area' => 'vyttila'],
            ['name' => 'Tripunithura', 'pin' => '682301', 'area' => 'tripunithura'],
            ['name' => 'Aluva', 'pin' => '683101', 'area' => 'aluva'],
            ['name' => 'Fort Kochi', 'pin' => '682001', 'guide' => 'appliance-repair-fort-kochi'],
            ['name' => 'Angamaly', 'pin' => '683572'],
            ['name' => 'Perumbavoor', 'pin' => '683542'],
        ],

        // Same hours as the Google Business Profile (confirmed by the owner, Dec 2026).
        // Shown in the footer and on /contact, and used in the JSON-LD. Change both places together.
        'opening_hours' => [
            ['label' => 'Mon-Sat', 'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], 'opens' => '07:00', 'closes' => '18:00'],
            ['label' => 'Sunday', 'days' => ['Sunday'], 'opens' => '08:00', 'closes' => '18:00'],
        ],
    ],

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

        // Pages of the old site that Search Console reports as "Not found (404)" (Dec 2026)
        '/index.html' => '/',
        '/emergency-appliance-repair' => '/services',
        '/blog/ac-maintenance-ac-healthy' => '/blog/ac-service-before-summer-kochi',
        '/blog/washing-machine-repair-vs-replacement-in-kochi' => '/washing-machine-repair-service-kochi',
        '/blog/washing-machine-maintenance-tips' => '/washing-machine-repair-service-kochi',
        '/blog/microwave-problems-repair-kochi' => '/blog/microwave-oven-not-heating-common-causes-and-safety-tips',
        '/blog/9-warning-signs-your-refrigerator-is-about-to-stop-working' => '/blog/refrigerator-not-cooling-common-causes-and-solutions',

        // Other pages of the old site that search engines still list and that returned 404 (checked 26 Dec 2026).
        // Left as 404 on purpose: /resources/ac-repair-in-trivandrum (we do not work there).
        '/blog/ac-repair-in-kochi-your-ultimate-guide-to-staying-cool-with-essentechs' => '/ac-service-repair-kochi',
        '/blog/ac-service-repair-guide' => '/ac-service-repair-kochi',
        '/blog/complete-guide-to-ac-service-and-repair' => '/ac-service-repair-kochi',
        '/blog/samsung-ac-not-cooling' => '/blog/ac-not-cooling-common-causes-and-solutions',
        '/blog/best-fridge-refrigerator-repair-in-kochi-essentechs' => '/refrigerator-repair-service-kochi',
        '/blog/expert-best-fridge-repair-in-kochi--essentechs' => '/refrigerator-repair-service-kochi',
        '/blog/refrigerator-not-cooling-fix' => '/blog/refrigerator-not-cooling-common-causes-and-solutions',
        '/blog/best-washing-machine-repair-service-in-kochi-essentechs' => '/washing-machine-repair-service-kochi',
        '/blog/washing-machine-repair-guide' => '/washing-machine-repair-service-kochi',
        '/blog/washing-machine-repair-in-kochi' => '/washing-machine-repair-service-kochi',
        '/blog/expert-washing-machine-repair-bosch-service-in-kochi-essentechs' => '/washing-machine/bosch',
        '/blog/samsung-washing-machine-service-in-Kochi' => '/washing-machine/samsung',
        '/blog/microwave-oven-repair-guide' => '/microwave-oven-repair-kochi',
        '/blog/professional-microwave-oven-repair-services-in-kochi-essentechs' => '/microwave-oven-repair-kochi',
        '/blog/best-home-appliance-repair-in-kochi-essentechs' => '/services',
        '/blog/expert-home-appliance-repair-services-in-kochi-fast-reliable' => '/services',
        '/blog/quick-reliable-home-appliance-repair-services-near-you' => '/services',
        '/blog/lg-appliance-repair-service' => '/brands',
        '/blog/samsung-appliance-repair-service' => '/brands',
        '/blog/samsung-customer-care-in-ernakulam' => '/brands',
        '/blog/whirlpool-appliance-repair-service' => '/brands',
        '/brands-supported/Lg-ac-Repair-Ernakulam' => '/ac/lg',
        '/brands-supported/expert-home-appliance-repair-services' => '/services',
        '/brands-supported/samsung-appliance-repair-kochi' => '/brands',
        '/brands-supported/samsung-customer-care' => '/brands',
        '/brands-supported/whirlpool-washing-machine-service' => '/washing-machine/whirlpool',
        '/resources/ac-repair-service-ernakulam' => '/ac-service-repair-kochi',
        '/resources/ac-repair-service-in-ernakulam' => '/ac-service-repair-kochi',
        '/resources/affordable-ac-repair-near-me' => '/ac-service-repair-kochi',
        '/resources/washing-machine-repair-in-ernakulam' => '/washing-machine-repair-service-kochi',
        '/resources/essen' => '/about',
    ] + \App\Support\OldUrls::brands(), // /brands/{brand} and /brands/{brand}/{appliance}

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
            '/geyser-repair-kochi' => ['resources/views/services/geyser.blade.php'],
            '/home-cleaning-services-kochi' => ['config/cleaning.php', 'resources/views/services/home-cleaning.blade.php'],

            // Area pages (content in config/areas.php)
            '/service-areas' => ['resources/views/service-areas.blade.php'],
            '/appliance-repair-kakkanad' => ['config/areas.php', 'resources/views/area.blade.php'],
            '/appliance-repair-edappally' => ['config/areas.php', 'resources/views/area.blade.php'],
            '/appliance-repair-aluva' => ['config/areas.php', 'resources/views/area.blade.php'],
            '/appliance-repair-kalamassery' => ['config/areas.php', 'resources/views/area.blade.php'],
            '/appliance-repair-vyttila' => ['config/areas.php', 'resources/views/area.blade.php'],
            '/appliance-repair-tripunithura' => ['config/areas.php', 'resources/views/area.blade.php'],
        ],

        // Brand sub-pages (/ac/{brand}, /refrigerator/{brand}, ...) are listed
        // when this is true. Paths in seo.noindex_paths are always left out.
        'include_brand_pages' => env('SEO_SITEMAP_BRAND_PAGES', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Google Tag Manager / GA4 (resources/views/partials/gtm-*.blade.php)
    |--------------------------------------------------------------------------
    */
    'gtm_id' => env('GTM_ID', 'GTM-TT25RCWH'),
    'ga4_id' => env('GA4_ID', 'G-SYRME1RV2V'),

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
    'noindex_paths' => [
        // Templated brand pages for brands with little or no search demand (SEO check-up, Dec 2026)
        '/ac/akai', '/ac/sansui', '/ac/croma',
    ],

    /*
    |--------------------------------------------------------------------------
    | Starting prices shown on the service pages
    |--------------------------------------------------------------------------
    | Add real "from" prices in rupees, e.g. 'ac' => ['AC general service' => 599].
    | A page shows its price table only when it has at least one price here.
    */
    'prices' => [
        'ac' => [],
        'refrigerator' => [],
        'washing-machine' => [],
        'microwave' => [],
        'water-purifier' => [],
        'geyser' => [],
    ],

];
