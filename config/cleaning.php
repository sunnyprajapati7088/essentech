<?php

/*
| Home cleaning page (/home-cleaning-services-kochi).
|
| PRICES: "from" prices in rupees for flats, set by the owner on 27 Dec 2026.
| Full Home = furnished flat, Move-in / Move-out = empty flat.
| While a price is null the page says "Price on call or WhatsApp" and shows no number.
| The rupee amounts shown on the page come only from this file.
*/
return [
    'path' => '/home-cleaning-services-kochi',

    'sizes' => ['1 BHK', '2 BHK', '3 BHK', '4 BHK or villa'],

    'packages' => [
        'kitchen-bathroom' => [
            'name' => 'Kitchen & Bathroom Clean',
            'alt' => 'EssenTechs cleaner scrubbing a sink during kitchen cleaning in Kochi',
            'for' => 'Kitchen cleaning and bathroom cleaning for homes that are tidy, but have a greasy kitchen or stained bathrooms.',
            'includes' => ['Kitchen degreasing: slab, tiles, sink, hob', 'Cabinet and chimney exteriors', 'Bathroom tiles, floor and grout scrubbing', 'Hard-water marks on taps and glass', 'Toilet, basin and mirror cleaning'],
            'prices' => ['1 BHK' => null, '2 BHK' => null, '3 BHK' => null, '4 BHK or villa' => null],
        ],
        'full-home' => [
            'name' => 'Full Home Deep Clean',
            'alt' => 'Cleaner in an Essen Techs T-shirt vacuuming a bedroom',
            'featured' => true,
            'for' => 'For a home you live in: before Onam or a function, or after the monsoon.',
            'includes' => ['Everything in Kitchen & Bathroom', 'All rooms: dusting and cobweb removal', 'Fans, lights and switchboard exteriors', 'Windows, grilles, doors and balcony', 'Furniture and wardrobe exteriors', 'Floor scrubbing and mopping'],
            'prices' => ['1 BHK' => 4400, '2 BHK' => 6400, '3 BHK' => 8400, '4 BHK or villa' => null],
        ],
        'move' => [
            'name' => 'Move-in / Move-out Clean',
            'alt' => 'EssenTechs cleaner washing a balcony door for move-out cleaning in Kochi',
            'for' => 'For an empty flat or house: before you shift in, or before you hand over the keys.',
            'includes' => ['Everything in Full Home Deep Clean', 'Inside empty cupboards and wardrobes', 'Inside kitchen cabinets and drawers', 'Dust and light marks left by the last stay', 'Best done before furniture arrives'],
            'prices' => ['1 BHK' => 3400, '2 BHK' => 5400, '3 BHK' => 7400, '4 BHK or villa' => null],
        ],
    ],

    // Rows of the comparison table: task => packages that include it.
    'checklist' => [
        'Kitchen slab, tiles, sink and hob degreased' => ['kitchen-bathroom', 'full-home', 'move'],
        'Bathroom tiles, grout, toilet and basin scrubbed' => ['kitchen-bathroom', 'full-home', 'move'],
        'Hard-water marks treated on taps and glass' => ['kitchen-bathroom', 'full-home', 'move'],
        'Dusting and cobweb removal in every room' => ['full-home', 'move'],
        'Fans, lights and switchboard exteriors wiped' => ['full-home', 'move'],
        'Windows, grilles, doors and balcony cleaned' => ['full-home', 'move'],
        'All floors scrubbed and mopped' => ['full-home', 'move'],
        'Inside empty cupboards, wardrobes and cabinets' => ['move'],
    ],

    // Extra jobs. 'price' => real rupee amount or null.
    'addons' => [
        ['name' => 'Sofa shampooing', 'icon' => 'fas fa-couch', 'text' => 'Sofa cleaning for a 5-seater fabric set. Other sizes on request.', 'price' => 2400],
        ['name' => 'Mattress shampooing', 'icon' => 'fas fa-bed', 'text' => 'Per mattress. King size costs more.', 'price' => 1000],
        ['name' => 'Carpet shampooing', 'icon' => 'fas fa-border-all', 'text' => 'Carpets below 500 sq ft. Larger ones on request.', 'price' => 2600],
        ['name' => 'Fridge and microwave interior', 'icon' => 'fas fa-temperature-low', 'text' => 'Shelves, trays and door seals wiped clean.', 'price' => null],
        ['name' => 'AC jet cleaning', 'icon' => 'fas fa-snowflake', 'text' => 'Done by our AC technicians on the same booking.', 'price' => null, 'url' => '/ac-service-repair-kochi'],
    ],
];
