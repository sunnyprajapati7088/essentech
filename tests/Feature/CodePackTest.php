<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Fixes from the December 2026 developer code pack and competitor gap report. */
class CodePackTest extends TestCase
{
    use RefreshDatabase;

    private function blog(string $slug): Blog
    {
        return Blog::create(['title' => $slug, 'slug' => $slug, 'content' => '<p>x</p>', 'status' => 'published', 'category' => 'ac', 'created_by' => 1]);
    }

    public function test_old_404_urls_redirect_in_one_hop(): void
    {
        $old = [
            '/index.html' => '/',
            '/emergency-appliance-repair' => '/services',
            '/brands/lg' => '/brands',
            '/blog/ac-maintenance-ac-healthy' => '/blog/ac-service-before-summer-kochi',
            '/blog/washing-machine-maintenance-tips' => '/washing-machine-repair-service-kochi',
            '/blog/microwave-problems-repair-kochi' => '/blog/microwave-oven-not-heating-common-causes-and-safety-tips',
        ];
        foreach ($old as $from => $to) {
            $this->get($from)->assertStatus(301);
            $this->assertSame($to, parse_url($this->get($from)->headers->get('Location'), PHP_URL_PATH) ?: '/');
            $this->get('https://www.essentechs.com' . $from)->assertStatus(301)->assertRedirect('https://essentechs.com' . $to);
        }
    }

    public function test_page_type_schema(): void
    {
        foreach (['/services' => 'CollectionPage', '/about' => 'AboutPage', '/contact' => 'ContactPage'] as $path => $type) {
            $this->get($path)->assertOk()->assertSee('"@type": "' . $type . '"', false);
        }
    }

    public function test_service_areas_hub_links_only_to_pages_that_exist(): void
    {
        $this->get('/service-areas')->assertOk()->assertSee('/appliance-repair-aluva"', false)->assertDontSee('/blog/appliance-repair-kaloor');
        $this->blog('appliance-repair-kaloor');
        $this->get('/service-areas')->assertSee('/blog/appliance-repair-kaloor"', false);
        $this->assertStringContainsString('<loc>https://essentechs.com/service-areas</loc>', $this->get('/sitemap.xml')->getContent());
    }

    public function test_blog_page_links_every_published_post(): void
    {
        foreach (range(1, 12) as $i) {
            $this->blog("post-{$i}-x");
        }
        $page = $this->get('/blog');
        foreach (range(1, 12) as $i) {
            $page->assertSee("/blog/post-{$i}-x", false);
        }
    }

    public function test_preferred_visit_time_is_saved_with_the_message(): void
    {
        Mail::fake();
        $form = ['name' => 'A', 'email' => 'a@example.com', 'mobile' => '9000000000', 'message' => 'LG AC'];
        $day = now('Asia/Kolkata')->addDay()->toDateString();

        $this->post('/contact/store', $form + ['preferred_date' => $day, 'preferred_time' => 'Morning'])->assertRedirect('/contact/success');
        $this->assertSame("LG AC\n\nPreferred visit: {$day}, Morning", Contact::first()->message);

        $this->post('/contact/store', $form + ['preferred_date' => '', 'preferred_time' => ''])->assertRedirect('/contact/success');
        $this->assertSame('LG AC', Contact::latest('id')->first()->message);

        $this->post('/contact/store', $form + ['preferred_date' => '2020-01-01'])->assertSessionHasErrors('preferred_date');
    }

    public function test_unproven_claims_are_gone(): void
    {
        $this->get('/privacy-policy')->assertOk();
        foreach (['/', '/about', '/home-appliances-repair-service', '/washing-machine-repair-service-kochi', '/refrigerator-repair-service-kochi', '/microwave-oven-repair-kochi', '/water-purifier'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('/100%\s+genuine|\b5500\b|98%|427\+|same-day|gas guaranteed/i', $html, $path);
        }
    }
}
