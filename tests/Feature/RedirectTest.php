<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectTest extends TestCase
{
    use RefreshDatabase;

    public static function oldUrls(): array
    {
        return [
            ['/ac', '/ac-service-repair-kochi'],
            ['/service/ac-service', '/ac-service-repair-kochi'],
            ['/service/refrigerator-repair', '/refrigerator-repair-service-kochi'],
            ['/refrigerator', '/refrigerator-repair-service-kochi'],
            ['/service/washing-machine-repair', '/washing-machine-repair-service-kochi'],
            ['/washing-machine', '/washing-machine-repair-service-kochi'],
            ['/microwave-oven', '/microwave-oven-repair-kochi'],
            ['/service/microwave-oven-repair', '/microwave-oven-repair-kochi'],
            ['/blogs', '/blog'],
            ['/blogs/some-post', '/blog/some-post'],
        ];
    }

    /**
     * Laravel's test client drops trailing slashes, so the trailing-slash rule
     * is checked on the middleware itself.
     */
    public static function trailingSlashUrls(): array
    {
        return [
            ['http://essentechs.com/ac/', 'http://essentechs.com/ac-service-repair-kochi'],
            ['http://essentechs.com/microwave-oven/', 'http://essentechs.com/microwave-oven-repair-kochi'],
            ['http://essentechs.com/blogs/some-post/', 'http://essentechs.com/blog/some-post'],
            ['http://essentechs.com/ads-washing-machine-repair/', 'http://essentechs.com/ads-washing-machine-repair'],
            ['http://essentechs.com/ac/hitachi/?utm_source=x', 'http://essentechs.com/ac/hitachi?utm_source=x'],
            ['http://www.essentechs.com/', 'https://essentechs.com/'],
            ['http://www.essentechs.com/contact', 'https://essentechs.com/contact'],
        ];
    }

    /** @dataProvider trailingSlashUrls */
    public function test_trailing_slash_and_www_go_to_the_final_url_in_one_hop(string $from, string $to): void
    {
        $response = (new \App\Http\Middleware\CanonicalUrl)->handle(
            \Illuminate\Http\Request::create($from),
            fn () => response('page')
        );

        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame($to, $response->headers->get('Location'));
    }

    public function test_old_links_inside_blog_content_are_rewritten(): void
    {
        $html = '<a href="/microwave-oven/">x</a> <a href=\'https://www.essentechs.com/ac\'>y</a> <a href="tel:+919746700889">z</a> <a href="https://example.com/ac/">w</a>';

        $this->assertSame(
            '<a href="/microwave-oven-repair-kochi">x</a> <a href=\'https://essentechs.com/ac-service-repair-kochi\'>y</a> <a href="tel:+919746700889">z</a> <a href="https://example.com/ac/">w</a>',
            \App\Support\Seo::fixInternalLinks($html)
        );
    }

    public function test_post_requests_are_never_redirected(): void
    {
        $response = (new \App\Http\Middleware\CanonicalUrl)->handle(
            \Illuminate\Http\Request::create('http://essentechs.com/lp/lead/submit/', 'POST'),
            fn () => response('ok')
        );

        $this->assertSame(200, $response->getStatusCode());
    }

    /** @dataProvider oldUrls */
    public function test_old_url_redirects_301_in_one_hop(string $from, string $to): void
    {
        $this->get($from)->assertStatus(301)->assertRedirect($to);
    }

    public function test_query_string_is_kept(): void
    {
        $this->get('/ac?utm_source=google&gclid=abc')->assertStatus(301)
            ->assertRedirect('/ac-service-repair-kochi?gclid=abc&utm_source=google');
    }

    public function test_www_goes_to_the_bare_domain(): void
    {
        $this->get('http://www.essentechs.com/microwave-oven/?x=1')->assertStatus(301)
            ->assertRedirect('https://essentechs.com/microwave-oven-repair-kochi?x=1');
    }

    public function test_index_php_addresses_go_to_the_clean_url(): void
    {
        // Behind nginx, PHP reports /index.php as the script, so Laravel moves it into the base URL.
        $server = ['SCRIPT_NAME' => '/index.php', 'SCRIPT_FILENAME' => '/var/www/essentechs/public/index.php'];
        $run = fn (string $url, array $server, string $method = 'GET') => (new \App\Http\Middleware\CanonicalUrl)->handle(
            \Illuminate\Http\Request::create($url, $method, [], [], [], $server),
            fn () => response('page')
        );

        foreach ([
            '/index.php' => '/',
            '/index.php/' => '/',
            '/index.php/services' => '/services',
            '/index.php/services/?utm_source=x' => '/services?utm_source=x',
            '/index.php/ac' => '/ac-service-repair-kochi',
        ] as $from => $to) {
            foreach ([$server, []] as $env) {
                $response = $run('https://essentechs.com' . $from, $env);
                $this->assertSame(301, $response->getStatusCode(), $from);
                $this->assertSame('https://essentechs.com' . $to, $response->headers->get('Location'), $from);
            }
        }

        foreach (['/', '/services', '/blog/index.php-guide'] as $clean) {
            $this->assertSame(200, $run('https://essentechs.com' . $clean, $server)->getStatusCode(), $clean);
        }
        $this->assertSame(200, $run('https://essentechs.com/index.php/lp/lead/submit', $server, 'POST')->getStatusCode());
    }

    public function test_pages_that_stay_are_not_redirected(): void
    {
        foreach (['/service/amc', '/service/installation-uninstallation', '/ac-service-repair-kochi', '/microwave-oven-repair-kochi'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
