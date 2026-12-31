<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeCleaningTest extends TestCase
{
    use RefreshDatabase;

    private const PATH = '/home-cleaning-services-kochi';

    public function test_page_shows_every_package_and_is_linked_and_in_the_sitemap(): void
    {
        $page = $this->get(self::PATH)->assertOk()->assertSee('"serviceType": "House Cleaning"', false);
        foreach (config('cleaning.packages') as $package) {
            $page->assertSee($package['name']);
        }
        foreach (['/', '/services'] as $path) {
            $this->get($path)->assertSee('View Cleaning Packages')->assertSee(self::PATH . '"', false);
        }
        $this->assertStringContainsString('<loc>https://essentechs.com' . self::PATH . '</loc>', $this->get('/sitemap.xml')->getContent());
        $html = $page->getContent();
        preg_match_all('#/img/(cleaning/[\w-]+\.webp|og-home-cleaning\.jpg)#', $html, $images);
        $this->assertCount(5, array_unique($images[1]), 'main picture, one per package, share image');
        foreach ($images[1] as $image) {
            $this->assertFileExists(public_path('img/' . $image));
        }
        preg_match('#<title>(.*?)</title>#', $html, $title);
        preg_match('#<meta name="description" content="(.*?)"#', $html, $description);
        $this->assertLessThanOrEqual(60, mb_strlen(html_entity_decode($title[1])));
        $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($description[1])));
    }

    public function test_prices_on_the_page_come_from_the_config(): void
    {
        $page = $this->get(self::PATH);
        foreach (config('cleaning.packages') as $package) {
            foreach (array_filter($package['prices']) as $price) {
                $page->assertSee('<td>₹' . number_format($price) . '</td>', false);
            }
        }
        foreach (array_filter(array_column(config('cleaning.addons'), 'price')) as $price) {
            $page->assertSee('From ₹' . number_format($price));
        }
        config(['cleaning.packages.full-home.prices.2 BHK' => 1234]);
        $this->get(self::PATH)->assertSee('From ₹1,234')->assertSee('₹1,234 for 2 BHK')->assertSee('House cleaning price list for flats in Kochi');
    }

    public function test_no_rupee_amount_is_shown_without_prices(): void
    {
        foreach (config('cleaning.packages') as $key => $package) {
            config(["cleaning.packages.$key.prices" => array_map(fn () => null, $package['prices'])]);
        }
        config(['cleaning.addons' => array_map(fn ($addon) => ['price' => null] + $addon, config('cleaning.addons'))]);
        $html = $this->get(self::PATH)->assertSee('Price on call or WhatsApp')->getContent();
        $this->assertDoesNotMatchRegularExpression('/₹\s*\d/u', $html);
    }

    public function test_booking_form_is_saved_as_home_cleaning(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->get(self::PATH)->assertSee('Home size (BHK), package and your area')->assertSee('name="subject" value="Home Cleaning"', false);
        $this->get('/geyser-repair-kochi')->assertSee('Brand, problem and your area');
    }

    public function test_repair_popup_is_not_on_the_cleaning_page(): void
    {
        $this->get(self::PATH)->assertDontSee('id="popupServiceModal"', false);
        $this->get('/geyser-repair-kochi')->assertSee('id="popupServiceModal"', false);
    }
}
