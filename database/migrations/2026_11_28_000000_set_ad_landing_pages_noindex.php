<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ad landing pages compete with the main service pages in Google, so every
 * existing one becomes "noindex, follow" (new ones get it by default from the
 * model). The field stays editable in the admin. Only the robots value changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_landing_pages')) {
            DB::table('ad_landing_pages')->update(['robots' => 'noindex, follow']);
        }
    }

    public function down(): void
    {
        // The previous per-page values are not kept; set them back by hand in the admin if needed.
    }
};
