<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Rules from the SEO/AEO work plan (Dec 2026) for the service and area pages:
 * a short "quick answer" paragraph right under the H1, FAQ answers in the server HTML,
 * FAQPage markup that matches the visible FAQ word for word and in order,
 * and none of the claims the plan asked to remove.
 */
class AnswerReadyTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return [
            'ac' => ['/ac-service-repair-kochi', 'EssenTechs services and repairs split and window ACs'],
            'washing machine' => ['/washing-machine-repair-service-kochi', 'EssenTechs repairs front-load, top-load and semi-automatic washing machines'],
            'refrigerator' => ['/refrigerator-repair-service-kochi', 'EssenTechs repairs single door, double door, side-by-side and inverter refrigerators'],
            'microwave' => ['/microwave-oven-repair-kochi', 'EssenTechs repairs solo, grill and convection microwave ovens'],
            'water purifier' => ['/water-purifier', 'EssenTechs services RO, UV and UF water purifiers'],
            'geyser' => ['/geyser-repair-kochi', 'EssenTechs repairs electric storage and instant geysers'],
            'home cleaning' => ['/home-cleaning-services-kochi', 'EssenTechs offers house cleaning services in Kochi, Kakkanad and Ernakulam'],
            'kakkanad' => ['/appliance-repair-kakkanad', 'EssenTechs repairs ACs, washing machines, refrigerators, microwave ovens, RO water purifiers and geysers at your home in Kakkanad'],
            'edappally' => ['/appliance-repair-edappally', 'EssenTechs repairs ACs, washing machines, fridges, microwave ovens, RO purifiers and geysers at homes, shops and offices across Edappally'],
            'aluva' => ['/appliance-repair-aluva', 'EssenTechs repairs ACs, washing machines, refrigerators, microwave ovens, RO purifiers and geysers at your home in Aluva'],
            'kalamassery' => ['/appliance-repair-kalamassery', 'EssenTechs repairs ACs, washing machines, fridges, microwave ovens, RO purifiers and geysers in Kalamassery'],
            'vyttila' => ['/appliance-repair-vyttila', 'EssenTechs repairs ACs, washing machines, refrigerators, microwave ovens, RO purifiers and geysers in Vyttila'],
            'tripunithura' => ['/appliance-repair-tripunithura', 'EssenTechs repairs ACs, washing machines, refrigerators, microwave ovens, RO purifiers and geysers at homes across Tripunithura'],
        ];
    }

    private static function text(string $html): string
    {
        return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5)));
    }

    /** @dataProvider pages */
    public function test_quick_answer_is_the_first_paragraph_after_the_h1(string $path, string $quickStart): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        $this->assertSame(1, preg_match_all('#<h1\b#i', $html), 'exactly one H1');
        $this->assertMatchesRegularExpression('#</h1>\s*<p\b[^>]*>#i', $html, 'a paragraph follows the H1 directly');
        preg_match('#</h1>\s*<p\b[^>]*>(.*?)</p>#is', $html, $m);
        $quick = self::text($m[1]);

        $this->assertStringStartsWith($quickStart, $quick);
        $this->assertStringContainsString('+91 97467 00889', $quick, 'the quick answer says how to book');
        $words = str_word_count($quick);
        $this->assertGreaterThanOrEqual(40, $words, "quick answer too short ($words words)");
        $this->assertLessThanOrEqual(75, $words, "quick answer too long ($words words)");
    }

    /** @dataProvider pages */
    public function test_visible_faq_and_faqpage_markup_match_in_order(string $path): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        // Visible FAQ: each accordion question and its answer, in the server HTML.
        preg_match_all('#<button class="accordion-button[^"]*"[^>]*>(.*?)</button>.*?<div class="accordion-body[^"]*">(.*?)</div>#is', $html, $m, PREG_SET_ORDER);
        $visible = array_map(fn ($x) => [self::text($x[1]), self::text($x[2])], $m);
        $this->assertGreaterThanOrEqual(4, count($visible), 'at least 4 FAQs on the page');

        // FAQPage markup: exactly one, same pairs, same order.
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $scripts);
        $faqPages = [];
        $services = 0;
        foreach ($scripts[1] as $json) {
            $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            foreach ($data['@graph'] ?? [$data] as $node) {
                $type = $node['@type'] ?? null;
                if ($type === 'FAQPage') {
                    $faqPages[] = $node;
                }
                if ($type === 'Service') {
                    $services++;
                }
            }
        }
        $this->assertCount(1, $faqPages, 'one FAQPage block');
        $this->assertSame(1, $services, 'one Service block');

        $marked = array_map(fn ($q) => [$q['name'], $q['acceptedAnswer']['text']], $faqPages[0]['mainEntity']);
        $this->assertSame($visible, $marked);

        // Voice and AI answers read the first sentence: keep it short.
        foreach ($visible as [$q, $a]) {
            $first = preg_split('/(?<=[.!?])\s/', $a)[0];
            $this->assertLessThanOrEqual(40, str_word_count($first), "first sentence too long in: $q");
        }
    }

    /** @dataProvider pages */
    public function test_no_unbacked_claims(string $path): void
    {
        $text = self::text(preg_replace('#<script\b.*?</script>#is', '', $this->get($path)->getContent()));

        foreach (['Top-Rated', 'certified', 'genuine-grade', 'eliminate leaks', 'Prompt doorstep', 'prompt doorstep', 'quick and convenient', '24/7', 'Kent & Aquaguard Experts'] as $claim) {
            $this->assertStringNotContainsString($claim, $text, "\"$claim\" on $path");
        }
        if (! str_contains($text, 'Request a Visit')) {
            $this->assertStringNotContainsString('form on this page', $text, "$path has no booking form");
        }
    }

    public function test_address_includes_ernakulam_everywhere_it_is_shown(): void
    {
        $full = 'Office No. KRA/52, Kochi, Ernakulam, Kerala 682021';

        $this->assertStringContainsString($full, $this->get('/contact')->getContent());
        $this->assertStringContainsString('Kochi, Ernakulam, Kerala 682021', self::text($this->get('/')->getContent()), 'footer');
        $this->assertStringContainsString($full, $this->get('/about')->getContent());
        $this->assertStringContainsString($full, file_get_contents(public_path('llms.txt')));
    }

    public function test_llms_txt_has_no_fixed_rating_and_lists_geysers(): void
    {
        $llms = file_get_contents(public_path('llms.txt'));

        $this->assertStringNotContainsString('4.8/5', $llms);
        $this->assertStringContainsString('RO water purifiers and geysers', $llms);
        $this->assertStringContainsString('not an authorised service centre', $llms);
        $this->assertMatchesRegularExpression('/^Last updated: \d{4}-\d{2}-\d{2}$/m', $llms);
    }
}
