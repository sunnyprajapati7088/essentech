<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalSignalsTest extends TestCase
{
    use RefreshDatabase;

    private const ADDRESS = 'Vazhakkala, Civil Line Kakkanad, Kunneparambu Road, Office No. KRA/52, Kochi, Ernakulam, Kerala 682021, India';

    public function test_footer_links_to_google_business_profile(): void
    {
        $html = $this->get('/about')->assertOk()->getContent();

        $this->assertStringContainsString('href="https://maps.google.com/?cid=10422584105156359141"', $html);
        $this->assertStringContainsString('Find us on Google', $html);
        $this->assertStringContainsString('href="https://search.google.com/local/writereview?placeid=ChIJ4QsLTosNCDsR5TN6vQV1pJA"', $html);
        $this->assertStringContainsString('Write a review', $html);
    }

    public function test_contact_page_has_nap_google_links_and_map(): void
    {
        $html = $this->get('/contact')->assertOk()->getContent();

        $this->assertStringContainsString(self::ADDRESS, $html);
        $this->assertStringContainsString('+91 97467 00889', $html);
        $this->assertStringContainsString('info@essentechs.com', $html);
        $this->assertStringContainsString('Find us on Google', $html);
        $this->assertStringContainsString('Write a review', $html);
        $this->assertStringContainsString('src="https://maps.google.com/maps?cid=10422584105156359141&amp;output=embed"', $html);
    }

    public static function pages(): array
    {
        return array_map(fn ($p) => [$p], ['/', '/about', '/contact', '/terms', '/service/amc', '/service/installation-uninstallation',
            '/ac-service-repair-kochi', '/refrigerator-repair-service-kochi', '/washing-machine-repair-service-kochi',
            '/microwave-oven-repair-kochi', '/water-purifier', '/ac/daikin']);
    }

    /** @dataProvider pages */
    public function test_name_and_phone_are_written_one_way_in_page_text(string $path): void
    {
        $html = $this->get($path)->assertOk()->getContent();
        $body = preg_replace('#<head>.*?</head>#s', '', $html); // <title> wording waits for the owner's approval (task 7)
        $text = strip_tags(preg_replace('#<(script|style)\b.*?</\1>#s', '', $body));

        // The one allowed mention: /about says how else the name is written (people search for it).
        $text = str_replace('EssenTechs (also written Essen Techs)', 'EssenTechs', $text);
        $this->assertDoesNotMatchRegularExpression('/\bEssentechs\b|\bEssen Techs\b/', $text);
        $this->assertDoesNotMatchRegularExpression('/\+91 ?9746700889|\+91-9746700889/', $text);
        $this->assertStringNotContainsString('682030', $html);
    }

    public function test_service_pages_and_footer_link_to_every_area_page(): void
    {
        foreach (['/ac-service-repair-kochi', '/refrigerator-repair-service-kochi', '/washing-machine-repair-service-kochi'] as $path) {
            $html = $this->get($path)->assertOk()->assertDontSee('Repairs in Kakkanad')->getContent();
            preg_match('#<p class="[^"]*area-links">(.*?)</p>#s', $html, $line);
            foreach (config('areas') as $slug => $area) {
                $this->assertStringContainsString('/appliance-repair-' . $slug . '">' . $area['name'] . '</a>', $line[1] ?? '', $path);
                $this->assertStringContainsString('>Appliance Repair in ' . $area['name'] . '</a>', $html, $path);
            }
        }
    }

    public function test_home_page_links_every_locality_we_serve(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        preg_match('#<ul class="area-pills.*?</ul>#s', $html, $list);
        $rows = config('seo.business.area_hub');
        $this->assertSame(count($rows), substr_count($list[0] ?? '', '<li>'));
        foreach ($rows as $row) {
            // Guides are not published in this test, so those boxes fall back to the hub page.
            $path = isset($row['area']) ? '/appliance-repair-' . $row['area'] : '/service-areas';
            $this->assertStringContainsString($path . '">Appliance Repair in ' . $row['name'] . '</a>', $list[0]);
        }
    }

    public function test_service_pages_show_rating_reviews_and_only_a_running_offer(): void
    {
        $pages = [
            'ac' => '/ac-service-repair-kochi',
            'refrigerator' => '/refrigerator-repair-service-kochi',
            'washing-machine' => '/washing-machine-repair-service-kochi',
        ];
        foreach ($pages as $key => $path) {
            $offer = \App\Models\Offer::updateOrCreate(['slug' => config("reviews.$key.offer")], [
                'title' => 'Test offer', 'description' => 'x', 'discount' => '₹123 Off', 'status' => 'active',
                'start_date' => now()->subDay(), 'end_date' => now()->addDay(),
            ]);
            $this->get($path)->assertOk()
                ->assertSee('4.8 on Google, over 400 reviews')
                ->assertSee(config("reviews.$key.quotes.0.name") . ', Google review')
                ->assertSee('₹123 Off')
                ->assertDontSee('aggregateRating', false);

            $offer->update(['end_date' => now()->subDay()]);
            $this->get($path)->assertOk()->assertDontSee('₹123 Off');
        }
    }
}
