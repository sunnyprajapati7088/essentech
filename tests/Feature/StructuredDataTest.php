<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StructuredDataTest extends TestCase
{
    use RefreshDatabase;

    /** All JSON-LD nodes on a page, keyed by @type. */
    private function nodes(string $path): array
    {
        $html = $this->get($path)->assertOk()->getContent();
        $this->assertStringNotContainsString('aggregateRating', $html, 'no self-serving rating markup');
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        $nodes = [];
        foreach ($m[1] as $json) {
            $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            foreach ($data['@graph'] ?? [$data] as $node) {
                $nodes[$node['@type']][] = $node;
            }
        }

        return $nodes;
    }

    public static function businessPages(): array
    {
        return [['/'], ['/contact']];
    }

    /** @dataProvider businessPages */
    public function test_home_and_contact_have_the_full_local_business(string $path): void
    {
        $b = $this->nodes($path)['HomeAndConstructionBusiness'][0];

        $this->assertSame('https://essentechs.com/#business', $b['@id']);
        $this->assertSame('EssenTechs', $b['name']);
        $this->assertSame('+91 97467 00889', $b['telephone']);
        $this->assertSame('info@essentechs.com', $b['email']);
        $this->assertSame('682030', $b['address']['postalCode']);
        $this->assertSame('Vazhakkala, Civil Line Kakkanad, Kunneparambu Road, Office No. KRA/52', $b['address']['streetAddress']);
        $this->assertArrayHasKey('geo', $b);
        $this->assertArrayHasKey('logo', $b);
        $this->assertArrayHasKey('image', $b);
        $this->assertNotEmpty($b['openingHoursSpecification']);
        $this->assertContains('https://www.instagram.com/essentechs/', $b['sameAs']);
        $this->assertContains('https://maps.google.com/?cid=10422584105156359141', $b['sameAs']);
        $names = array_column($b['areaServed'], 'name');
        foreach (['Kakkanad', 'Infopark', 'Aluva', 'Fort Kochi', 'Perumbavoor'] as $area) {
            $this->assertContains($area . ', Kerala', $names);
        }
    }

    public static function servicePages(): array
    {
        return array_map(fn ($p) => [$p], ['/ac-service-repair-kochi', '/refrigerator-repair-service-kochi',
            '/washing-machine-repair-service-kochi', '/microwave-oven-repair-kochi', '/water-purifier',
            '/service/installation-uninstallation', '/service/amc']);
    }

    /** @dataProvider servicePages */
    public function test_service_pages_have_service_and_breadcrumb(string $path): void
    {
        $nodes = $this->nodes($path);

        $service = $nodes['Service'][0];
        $this->assertSame('https://essentechs.com/#business', $service['provider']['@id']);
        $this->assertSame('https://essentechs.com' . $path, $service['url']);
        $this->assertNotEmpty($service['serviceType']);
        $this->assertNotEmpty($service['areaServed']);

        $crumbs = $nodes['BreadcrumbList'][0]['itemListElement'];
        $this->assertSame('https://essentechs.com' . $path, end($crumbs)['item']);
    }

    public function test_blog_post_uses_its_schema_type(): void
    {
        Blog::create(['title' => 'Fix a noisy fridge', 'slug' => 'noisy-fridge', 'status' => 'published', 'created_by' => 1,
            'category' => 'Refrigerator', 'schema_type' => 'TechArticle', 'published_at' => now()->subDay(),
            'content' => '<p>Text</p>']);

        $a = $this->nodes('/blog/noisy-fridge')['TechArticle'][0];

        $this->assertSame('Fix a noisy fridge', $a['headline']);
        $this->assertNotEmpty($a['image']);
        $this->assertArrayHasKey('datePublished', $a);
        $this->assertArrayHasKey('dateModified', $a);
        $this->assertSame('EssenTechs', $a['publisher']['name']);
        $this->assertArrayHasKey('author', $a);
    }

    public function test_howto_post_gets_steps_from_its_list(): void
    {
        Blog::create(['title' => 'Clean an AC filter', 'slug' => 'clean-ac-filter', 'status' => 'published', 'created_by' => 1,
            'schema_type' => 'HowTo', 'content' => '<ol><li>Switch off the AC</li><li>Open the front panel</li><li>Wash the filter</li></ol>']);

        $h = $this->nodes('/blog/clean-ac-filter')['HowTo'][0];

        $this->assertCount(3, $h['step']);
        $this->assertSame('Switch off the AC', $h['step'][0]['text']);
    }
}
