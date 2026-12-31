<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Fixes from the December 2026 SEO check-up, plus the admin lock. */
class SeoCheckupTest extends TestCase
{
    use RefreshDatabase;

    private function blog(array $attrs = []): Blog
    {
        return Blog::create($attrs + ['title' => 'Post', 'slug' => 'post', 'content' => '<p>x</p>', 'status' => 'published', 'category' => 'ac', 'created_by' => 1]);
    }

    public function test_viewing_a_post_counts_the_view_but_keeps_its_updated_date(): void
    {
        $blog = $this->blog();
        $before = $blog->fresh()->updated_at;
        $this->travel(5)->days();

        $this->get('/blog/post')->assertOk()->assertDontSee('Updated <time', false);

        $this->assertEquals(1, $blog->fresh()->views_count);
        $this->assertTrue($before->equalTo($blog->fresh()->updated_at));
    }

    public function test_post_without_featured_image_shows_a_matching_photo(): void
    {
        $this->blog();
        $this->get('/blog/post')->assertSee('img/technician-ac.webp"', false);
    }

    public function test_named_author_is_a_person(): void
    {
        $this->blog(['author_name' => 'Test Technician']);
        $this->get('/blog/post')->assertSee('"@type": "Person"', false);
    }

    public function test_every_area_and_the_geyser_page_are_live_indexable_and_in_the_sitemap(): void
    {
        $sitemap = $this->get('/sitemap.xml')->getContent();
        $paths = array_map(fn ($a) => '/appliance-repair-' . $a, array_keys(config('areas')));

        foreach ([...$paths, '/geyser-repair-kochi'] as $path) {
            $this->get($path)->assertOk()->assertSee('content="index, follow', false)->assertSee('"FAQPage"', false)->assertSee('name="mobile"', false);
            $this->assertStringContainsString("<loc>https://essentechs.com{$path}</loc>", $sitemap);
        }
        $this->get('/appliance-repair-nowhere')->assertNotFound();
    }

    public function test_opening_hours_are_shown(): void
    {
        $this->get('/contact')->assertSee('Mon-Sat 7:00 AM - 6:00 PM')->assertSee('Sunday 8:00 AM - 6:00 PM');
        $this->get('/about')->assertSee('Mon-Sat: 7:00 AM - 6:00 PM');
    }

    public function test_price_table_shows_only_when_prices_are_set(): void
    {
        $this->get('/ac-service-repair-kochi')->assertDontSee('Starting prices');
        config(['seo.prices.ac' => ['Test service' => 1234]]);
        $this->get('/ac-service-repair-kochi')->assertSee('₹1,234');
    }

    public function test_low_demand_brand_pages_are_noindex_and_not_in_the_sitemap(): void
    {
        $this->get('/ac/akai')->assertOk()->assertSee('content="noindex, follow"', false);
        $this->assertStringNotContainsString('/ac/akai<', $this->get('/sitemap.xml')->getContent());
    }

    public function test_admin_pages_need_a_login_and_registration_is_closed(): void
    {
        foreach (['contacts', 'contacts/export/csv', 'menus', 'pages', 'sections', 'page-sections', 'forms', 'tables', 'blogs'] as $page) {
            $this->get('/admin/' . $page)->assertRedirect('/login');
        }
        $this->delete('/admin/contacts/1')->assertRedirect('/login');
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertStatus(405);
        $this->get('/admin/register')->assertNotFound();
        $this->post('/admin/register')->assertStatus(405);
        $this->get('/login')->assertOk();
    }
}
