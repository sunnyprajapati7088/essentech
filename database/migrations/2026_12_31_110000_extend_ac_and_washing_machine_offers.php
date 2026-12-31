<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** The owner extended these two offers from 7 January to 31 March 2027. A date changed in the admin is kept. */
return new class extends Migration
{
    private const SLUGS = [
        'pre-monsoon-ac-jet-cleaning-kochi-offer',
        'washing-machine-descaling-drain-pump-deal-kochi',
    ];

    public function up(): void
    {
        $this->move('2027-01-07', '2027-03-31');
    }

    public function down(): void
    {
        $this->move('2027-03-31', '2027-01-07');
    }

    private function move(string $from, string $to): void
    {
        DB::table('offers')->whereIn('slug', self::SLUGS)->whereDate('end_date', $from)
            ->update(['end_date' => $to . ' 00:00:00', 'updated_at' => now()]);
    }
};
