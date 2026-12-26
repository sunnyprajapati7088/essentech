<?php

namespace Tests\Feature;

use App\Support\Seo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OldUrlsTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_old_url_is_one_301_to_a_live_indexable_page(): void
    {
        $redirects = config('seo.redirects');
        foreach ($redirects as $from => $to) {
            $response = $this->get($from . '?utm_source=x');
            $this->assertSame(301, $response->getStatusCode(), $from);
            $this->assertStringEndsWith(rtrim($to, '/') . '?utm_source=x', $response->headers->get('Location'), $from);
            $this->assertArrayNotHasKey($to, $redirects, "{$from} would need two hops");
            $this->assertFalse(Seo::isNoindexPath($to), $to);
        }

        foreach (array_unique($redirects) as $to) {
            if (! str_starts_with($to, '/blog/')) { // blog posts live in the production database
                $this->assertSame(200, $this->get($to)->getStatusCode(), $to);
            }
        }
    }

    public function test_old_brand_urls_go_to_the_closest_page(): void
    {
        $expected = [
            '/brands/blue-star' => '/ac/blue-star',
            '/brands/samsung' => '/brands',
            '/brands/bosch/washing-machine-repair' => '/washing-machine/bosch',
            '/brands/bosch/ac-repair' => '/ac-service-repair-kochi',
            '/brands/bajaj/geyser-repair' => '/geyser-repair-kochi',
            '/brands-supported/samsung-customer-care' => '/brands',
        ];
        foreach ($expected as $from => $to) {
            $this->get('https://www.essentechs.com' . $from)->assertStatus(301)->assertRedirect('https://essentechs.com' . $to);
        }
        $this->get('https://essentechs.com/brands/not-a-brand')->assertNotFound();
        $this->get('https://essentechs.com/resources/ac-repair-in-trivandrum')->assertNotFound();
    }

    public function test_the_other_spelling_of_the_name_is_on_the_site(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertSame(2, substr_count($home, '"alternateName": "Essen Techs"'), 'business and website nodes');
        $this->get('/about')->assertSee('EssenTechs (also written Essen Techs)');
    }
}
