<?php

namespace App\Support;

/**
 * Brand URLs of the previous site (/brands/lg, /brands/lg/ac-repair, ...) mapped to
 * today's pages. Used by config('seo.redirects'), so it must not need a booted app:
 * the brand lists are plain arrays (OldUrlsTest checks that every target exists).
 */
class OldUrls
{
    private const BRANDS = [
        'bajaj', 'blue-star', 'bosch', 'carrier', 'daikin', 'godrej', 'haier', 'hitachi', 'ifb', 'lg',
        'lloyd', 'onida', 'panasonic', 'samsung', 'sharp', 'siemens', 'toshiba', 'videocon', 'voltas', 'whirlpool',
    ];

    /** Old appliance slug => [prefix of the brand pages, page for all other brands, brands that have a page]. */
    private const APPLIANCES = [
        'ac-repair' => ['/ac', '/ac-service-repair-kochi', [
            'blue-star', 'carrier', 'daikin', 'godrej', 'haier', 'hitachi', 'ifb', 'lg', 'lloyd', 'onida',
            'panasonic', 'samsung', 'sharp', 'toshiba', 'voltas', 'whirlpool',
        ]],
        'refrigerator-repair' => ['/refrigerator', '/refrigerator-repair-service-kochi', [
            'bosch', 'godrej', 'haier', 'hitachi', 'ifb', 'lg', 'onida', 'panasonic', 'samsung', 'siemens',
            'videocon', 'voltas', 'whirlpool',
        ]],
        'washing-machine-repair' => ['/washing-machine', '/washing-machine-repair-service-kochi', [
            'bosch', 'godrej', 'haier', 'ifb', 'lg', 'lloyd', 'onida', 'panasonic', 'samsung', 'siemens',
            'toshiba', 'videocon', 'voltas', 'whirlpool',
        ]],
        'microwave-repair' => ['/microwave-oven', '/microwave-oven-repair-kochi', [
            'bosch', 'godrej', 'haier', 'ifb', 'lg', 'onida', 'panasonic', 'samsung', 'siemens', 'videocon', 'whirlpool',
        ]],
        'geyser-repair' => [null, '/geyser-repair-kochi', []],
        'water-purifier-repair' => [null, '/water-purifier', []],
        'dishwasher-repair' => [null, '/services', []],
        'deep-freezer-repair' => [null, '/services', []],
    ];

    /** Brands we only have an AC page for: their old brand page goes straight there. */
    private const AC_ONLY = ['blue-star', 'carrier', 'daikin', 'sharp'];

    /** @return array<string, string> old path => final path */
    public static function brands(): array
    {
        $map = [];
        foreach (self::BRANDS as $brand) {
            $map["/brands/{$brand}"] = in_array($brand, self::AC_ONLY, true) ? "/ac/{$brand}" : '/brands';
            foreach (self::APPLIANCES as $old => [$prefix, $hub, $withPage]) {
                $map["/brands/{$brand}/{$old}"] = in_array($brand, $withPage, true) ? "{$prefix}/{$brand}" : $hub;
            }
        }

        return $map;
    }
}
