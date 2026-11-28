<?php

namespace Tests\Feature;

use App\Models\AdLandingPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdLandingPageTest extends TestCase
{
    use RefreshDatabase;

    private function page(array $attrs = []): AdLandingPage
    {
        return AdLandingPage::create($attrs + [
            'title' => 'AC Service Kochi', 'slug' => 'ac-service-kochi', 'status' => 'published', 'hero_title' => 'AC Service in Kochi',
        ]);
    }

    public function test_published_page_is_public_and_noindex_by_default(): void
    {
        $this->page();

        $html = $this->get('/ac-service-kochi')->assertOk()->getContent();
        $this->assertStringContainsString('<meta name="robots" content="noindex, follow">', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://essentechs.com/ac-service-kochi">', $html);
    }

    public function test_robots_stays_editable(): void
    {
        $this->page(['robots' => 'index, follow']);

        $this->assertStringContainsString('<meta name="robots" content="index, follow">', $this->get('/ac-service-kochi')->getContent());
    }

    public function test_empty_robots_falls_back_to_noindex(): void
    {
        $page = $this->page();
        $page->update(['robots' => '']);

        $this->assertSame('noindex, follow', $page->fresh()->robots);
    }

    public function test_draft_is_404_for_visitors_and_visible_to_admin_in_preview(): void
    {
        $draft = $this->page(['status' => 'draft']);

        $this->get('/ac-service-kochi')->assertNotFound();
        $this->get("/admin/landing-pages/{$draft->id}/preview")->assertRedirect();

        $admin = User::factory()->create();
        $this->actingAs($admin)->get("/admin/landing-pages/{$draft->id}/preview")->assertOk()->assertSee('ADMIN PREVIEW MODE');
    }

    public function test_ad_pages_are_not_in_navbar_footer_or_sitemap(): void
    {
        $this->page(['title' => 'Ads AC Kochi Special']);

        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('Active Campaigns', $home);
        $this->assertStringNotContainsString('/ac-service-kochi', $home);
        $this->assertStringNotContainsString('Ads AC Kochi Special', $home);
        $this->assertStringNotContainsString('ac-service-kochi', $this->get('/sitemap.xml')->getContent());
    }

    public function test_menu_links_come_back_when_the_setting_is_on(): void
    {
        config(['seo.show_ad_pages_in_menus' => true]);
        $this->page(['title' => 'Ads AC Kochi Special']);

        $this->assertStringContainsString('Ads AC Kochi Special', $this->get('/')->getContent());
    }
}
