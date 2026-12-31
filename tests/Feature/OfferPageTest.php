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

    public function test_blog_photos_are_small_files_that_exist(): void
    {
        foreach (['Fridge', 'Microwave', 'Washing Machine', 'AC', 'Other'] as $category) {
            $photo = public_path(Schema::blogPhoto(new \App\Models\Blog(['category' => $category])));
            $this->assertFileExists($photo);
            $this->assertLessThan(150 * 1024, filesize($photo), $photo);
        }
    }
}
