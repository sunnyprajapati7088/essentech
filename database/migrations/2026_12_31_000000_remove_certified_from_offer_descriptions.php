<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** The Google descriptions of two offers said "certified", a claim the site does not make elsewhere. */
return new class extends Migration
{
    private const WORDING = [
        'refrigerator-gas-refilling-leak-check-kochi-deal' => ['Certified doorstep fridge care.', 'Doorstep fridge care.'],
        'microwave-oven-radiation-safety-inspection-offer' => ['Book a certified microwave oven', 'Book a microwave oven'],
    ];

    public function up(): void
    {
        foreach (self::WORDING as $slug => [$old, $new]) {
            $this->swap($slug, $old, $new);
        }
    }

    public function down(): void
    {
        foreach (self::WORDING as $slug => [$old, $new]) {
            $this->swap($slug, $new, $old);
        }
    }

    private function swap(string $slug, string $from, string $to): void
    {
        $text = DB::table('offers')->where('slug', $slug)->value('meta_description');
        if (is_string($text) && str_contains($text, $from)) {
            DB::table('offers')->where('slug', $slug)->update(['meta_description' => str_replace($from, $to, $text)]);
        }
    }
};
