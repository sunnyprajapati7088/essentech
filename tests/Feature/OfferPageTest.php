<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Support\Schema;
use App\Support\Seo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Mistakes found in the December 2026 SEO QA check. */
class OfferPageTest extends TestCase
{
    use RefreshDatabase;

    private function offer(array $attrs = []): Offer
    {
        return Offer::create($attrs + ['title' => 'Test offer', 'slug' => 'test-offer', 'description' => 'x', 'status' => 'active', 'location' => 'Kochi', 'start_date' => now()->subDay(), 'end_date' => now()->addMonth()]);
    }

    public function test_offer_page_shows_the_real_opening_hours(): void
    {
        $this->offer();
        $page = $this->get('/offers/test-offer')->assertOk()->assertDontSee('9 PM');
        foreach (Seo::openingHours() as $days => $hours) {
            $page->assertSee("$days $hours");
        }
    }

    public function test_migration_removes_certified_and_keeps_the_rest(): void
    {
        $fridge = $this->offer(['slug' => 'refrigerator-gas-refilling-leak-check-kochi-deal', 'meta_description' => 'Save 15% on gas refilling. Certified doorstep fridge care.']);
        $oven = $this->offer(['slug' => 'microwave-oven-radiation-safety-inspection-offer', 'meta_description' => 'Book a certified microwave oven radiation and safety inspection.']);
        $other = $this->offer(['meta_description' => 'Certified doorstep fridge care.']);

        (require database_path('migrations/2026_12_31_000000_remove_certified_from_offer_descriptions.php'))->up();

        $this->assertSame('Save 15% on gas refilling. Doorstep fridge care.', $fridge->fresh()->meta_description);
        $this->assertSame('Book a microwave oven radiation and safety inspection.', $oven->fresh()->meta_description);
        $this->assertSame('Certified doorstep fridge care.', $other->fresh()->meta_description);
    }

    public function test_discounts_in_google_titles_are_shown_on_the_pages(): void
    {
        $offers = [
            'pre-monsoon-ac-jet-cleaning-kochi-offer' => '₹499 Off',
            'refrigerator-gas-refilling-leak-check-kochi-deal' => '15% Off',
            'washing-machine-descaling-drain-pump-deal-kochi' => '₹300 Off',
            'microwave-oven-radiation-safety-inspection-offer' => '₹200 Off',
        ];
        foreach ($offers as $slug => $discount) {
            $this->offer(['slug' => $slug, 'title' => $slug, 'meta_description' => 'Book a microwave oven radiation and safety inspection in Kochi for only ₹499. Doorstep testing.']);
        }
        $edited = $this->offer(['slug' => 'edited', 'discount' => '10% Off']);

        (require database_path('migrations/2026_12_31_100000_show_offer_discounts.php'))->up();

        $list = $this->get('/offers')->assertOk();
        foreach ($offers as $slug => $discount) {
            $list->assertSee($discount);
            $this->get("/offers/$slug")->assertOk()->assertSee($discount)->assertDontSee('Discounted Service');
        }
        $this->get('/offers/microwave-oven-radiation-safety-inspection-offer')->assertDontSee('only ₹499')
            ->assertSee('Get ₹200 off a microwave oven radiation and safety inspection in Kochi. Doorstep testing.');
        $this->assertSame('10% Off', $edited->fresh()->discount);
    }

    public function test_ac_and_washing_machine_offers_run_to_31_march(): void
    {
        $extended = ['pre-monsoon-ac-jet-cleaning-kochi-offer', 'washing-machine-descaling-drain-pump-deal-kochi'];
        foreach ($extended as $slug) {
            $this->offer(['slug' => $slug, 'end_date' => '2027-01-07']);
        }
        $other = $this->offer(['slug' => 'other', 'end_date' => '2027-01-07']);

        (require database_path('migrations/2026_12_31_110000_extend_ac_and_washing_machine_offers.php'))->up();

        foreach ($extended as $slug) {
            $this->get("/offers/$slug")->assertOk()->assertSee('March 31, 2027')->assertSee('"priceValidUntil": "2027-03-31"', false);
        }
        $this->assertSame('2027-01-07', $other->fresh()->end_date->format('Y-m-d'));
    }

    public function test_offer_is_valid_through_its_whole_last_day(): void
    {
        $offer = $this->offer(['start_date' => '2026-12-01', 'end_date' => '2027-03-31']);

        $this->travelTo('2027-03-31 18:00:00');
        $this->get('/offers')->assertOk()->assertSee('/offers/test-offer');
        $this->assertSame('active', $offer->fresh()->status);

        $this->travelTo('2027-04-01 00:01:00');
        $this->get('/offers')->assertOk()->assertDontSee('/offers/test-offer');
        $this->assertSame('expired', $offer->fresh()->status);
    }

    public function test_blog_photos_are_small_files_that_exist(): void
    {
        foreach (['Fridge', 'Microwave', 'Washing Machine', 'AC', 'Other'] as $category) {
            $photo = public_path(Schema::blogPhoto(new \App\Models\Blog(['category' => $category])));
            $this->assertFileExists($photo);
            $this->assertLessThan(150 * 1024, filesize($photo), $photo);
        }
    }
}
