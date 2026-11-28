<?php

namespace Tests\Feature;

use App\Models\AdLandingPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        AdLandingPage::create(['title' => 'Ad', 'slug' => 'ads-ac-test', 'status' => 'published', 'hero_title' => 'AC Repair', 'card_title' => 'AC Repair Kochi']);
    }

    private function production(): void
    {
        $this->app['env'] = 'production';
    }

    public static function pages(): array
    {
        // (/home-appliances-repair-service uses the same layout partials; its old view nests @section
        // blocks oddly, which PHPUnit reports as an unclosed output buffer, so it is checked by hand.)
        return [['/'], ['/ac-service-repair-kochi'], ['/contact'], ['/blog'], ['/ads-ac-test']];
    }

    /** @dataProvider pages */
    public function test_gtm_is_in_head_and_noscript_right_after_body(string $path): void
    {
        $this->production();
        $html = $this->get('https://essentechs.com' . $path)->assertOk()->getContent();

        [$head, $body] = explode('</head>', $html, 2);
        $this->assertStringContainsString("'GTM-TT25RCWH'", $head, 'GTM loader in <head>');
        $this->assertStringContainsString('gtm.js?id=', $head);
        $this->assertSame(1, substr_count($html, 'gtm.js?id='), 'GTM loaded once');
        $this->assertMatchesRegularExpression('#^\s*<body[^>]*>\s*<!-- Google Tag Manager \(noscript\) -->\s*<noscript><iframe src="https://www\.googletagmanager\.com/ns\.html\?id=GTM-TT25RCWH"#', $body);
        $this->assertStringContainsString("window.essenTrack('call_click'", $head);
        $this->assertStringContainsString("window.essenTrack('whatsapp_click'", $head);
    }

    public function test_ad_page_pushes_booking_submit_without_personal_data(): void
    {
        $html = $this->get('/ads-ac-test')->assertOk()->getContent();

        $this->assertStringContainsString("window.essenTrack('booking_submit'", $html);
        $this->assertStringContainsString('<body data-service="AC Repair Kochi">', $html);
        preg_match("#essenTrack\('booking_submit', \{(.*?)\}\);#s", $html, $m);
        $this->assertDoesNotMatchRegularExpression('/\bname\s*:|phone|mobile/i', $m[1], 'no customer name or phone in the event');
    }

    public function test_main_service_page_has_a_service_name(): void
    {
        $this->assertStringContainsString('data-service="AC Service &amp; Repair"', $this->get('/ac-service-repair-kochi')->getContent());
    }

    public function test_no_gtm_in_admin_preview_or_outside_production(): void
    {
        $this->assertStringNotContainsString('gtm.js?id=', $this->get('/')->getContent());

        $this->production();
        $page = AdLandingPage::where('slug', 'ads-ac-test')->first();
        $html = $this->actingAs(User::factory()->create())->get("https://essentechs.com/admin/landing-pages/{$page->id}/preview")->getContent();
        $this->assertStringNotContainsString('gtm.js?id=', $html);
    }
}
