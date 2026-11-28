<?php

namespace Tests\Feature;

use App\Models\AdLandingPage;
use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    private function blog(array $attrs): Blog
    {
        return Blog::create($attrs + ['created_by' => 1]);
    }

    private function locs(): array
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=utf-8')->getContent();
        preg_match_all('#<loc>([^<]+)</loc>#', $xml, $m);

        return $m[1];
    }

    public function test_sitemap_lists_main_pages_and_published_blogs_only(): void
    {
        $this->blog(['title' => 'Live post', 'slug' => 'live-post', 'content' => 'x', 'status' => 'published']);
        $this->blog(['title' => 'Draft post', 'slug' => 'draft-post', 'content' => 'x', 'status' => 'draft']);
        $this->blog(['title' => 'Copy', 'slug' => 'copied-post', 'content' => 'x', 'status' => 'published', 'canonical_url' => 'https://essentechs.com/blog/live-post']);
        AdLandingPage::create(['title' => 'Ad', 'slug' => 'ads-test-page', 'status' => 'published', 'hero_title' => 'x']);

        $locs = $this->locs();

        foreach (['/', '/about', '/services', '/contact', '/brands', '/offers', '/blog', '/gallery',
            '/ac-service-repair-kochi', '/refrigerator-repair-service-kochi', '/washing-machine-repair-service-kochi',
            '/microwave-oven-repair-kochi', '/water-purifier', '/service/installation-uninstallation', '/service/amc',
            '/blog/live-post'] as $path) {
            $this->assertContains($path === '/' ? 'https://essentechs.com/' : 'https://essentechs.com' . $path, $locs, $path);
        }

        foreach (['/blog/draft-post', '/blog/copied-post', '/ads-test-page', '/test', '/ac', '/microwave-oven',
            '/service/ac-service', '/service/refrigerator-repair', '/service/washing-machine-repair',
            '/service/microwave-oven-repair', '/admin', '/login', '/register'] as $path) {
            $this->assertNotContains('https://essentechs.com' . $path, $locs, $path);
        }

        foreach ($locs as $loc) {
            $this->assertMatchesRegularExpression('#^https://essentechs\.com/([^?]*[^/?])?$#', $loc, 'no trailing slash or query: ' . $loc);
        }
        $this->assertSame(count($locs), count(array_unique($locs)));
    }

    public function test_sitemap_is_rebuilt_when_a_post_is_published(): void
    {
        $this->assertNotContains('https://essentechs.com/blog/new-post', $this->locs());

        $this->blog(['title' => 'New', 'slug' => 'new-post', 'content' => 'x', 'status' => 'published']);

        $this->assertContains('https://essentechs.com/blog/new-post', $this->locs());
    }

    public function test_robots_txt_points_to_the_sitemap(): void
    {
        $this->assertStringContainsString('Sitemap: https://essentechs.com/sitemap.xml', file_get_contents(public_path('robots.txt')));
    }
}
