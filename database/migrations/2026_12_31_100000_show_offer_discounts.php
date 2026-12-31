<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Google titles promised these discounts but the offer pages never showed them.
 * Amounts confirmed by the owner, 31 Dec 2026. A discount set in the admin is kept.
 */
return new class extends Migration
{
    private const DISCOUNTS = [
        'pre-monsoon-ac-jet-cleaning-kochi-offer' => '₹499 Off',
        'refrigerator-gas-refilling-leak-check-kochi-deal' => '15% Off',
        'washing-machine-descaling-drain-pump-deal-kochi' => '₹300 Off',
        'microwave-oven-radiation-safety-inspection-offer' => '₹200 Off',
    ];

    private const MICROWAVE = 'microwave-oven-radiation-safety-inspection-offer';
    private const OLD_TEXT = 'Book a microwave oven radiation and safety inspection in Kochi for only ₹499.';
    private const NEW_TEXT = 'Get ₹200 off a microwave oven radiation and safety inspection in Kochi.';

    public function up(): void
    {
        foreach (self::DISCOUNTS as $slug => $discount) {
            DB::table('offers')->where('slug', $slug)
                ->where(fn ($q) => $q->whereNull('discount')->orWhere('discount', ''))
                ->update(['discount' => $discount, 'updated_at' => now()]);
        }
        $this->swapText(self::OLD_TEXT, self::NEW_TEXT);
    }

    public function down(): void
    {
        foreach (self::DISCOUNTS as $slug => $discount) {
            DB::table('offers')->where('slug', $slug)->where('discount', $discount)->update(['discount' => null]);
        }
        $this->swapText(self::NEW_TEXT, self::OLD_TEXT);
    }

    private function swapText(string $from, string $to): void
    {
        $text = DB::table('offers')->where('slug', self::MICROWAVE)->value('meta_description');
        if (is_string($text) && str_contains($text, $from)) {
            DB::table('offers')->where('slug', self::MICROWAVE)->update(['meta_description' => str_replace($from, $to, $text)]);
        }
    }
};
