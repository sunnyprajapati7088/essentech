<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CanonicalTest extends TestCase
{
    use RefreshDatabase;

    public static function mainPages(): array
    {
        return array_map(fn ($p) => [$p], [
            '/', '/about', '/services', '/contact', '/brands', '/offers', '/blog', '/gallery',
            '/ac-service-repair-kochi', '/refrigerator-repair-service-kochi', '/washing-machine-repair-service-kochi',
            '/microwave-oven-repair-kochi', '/water-purifier', '/service/installation-uninstallation', '/service/amc',
        ]);
    }

    /** @dataProvider mainPages */
    public function test_main_page_has_one_clean_self_canonical_and_is_indexable(string $path): void
    {
        $html = $this->get($path . '?utm_source=google&page=2')->assertOk()->getContent();

        preg_match_all('#<link rel="canonical" href="([^"]+)"#', $html, $m);
        $this->assertCount(1, $m[1], 'exactly one canonical');
        $this->assertSame($path === '/' ? 'https://essentechs.com/' : 'https://essentechs.com' . $path, $m[1][0]);

        preg_match_all('#<meta name="robots" content="([^"]+)"#', $html, $r);
        $this->assertCount(1, $r[1]);
        $this->assertStringNotContainsString('noindex', $r[1][0]);
    }

    public function test_utility_pages_are_noindex(): void
    {
        foreach (['/contact/success', '/page-that-does-not-exist'] as $path) {
            $this->assertStringContainsString('<meta name="robots" content="noindex, follow">', $this->get($path)->getContent(), $path);
        }
    }
}
