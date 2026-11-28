<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Run on deploy: records when each page template last changed in git, so the
// sitemap's <lastmod> shows real edit dates instead of the checkout time.
Artisan::command('seo:lastmod', function () {
    $count = \App\Support\Sitemap::writeGitDates();
    $this->info($count ? "Saved git dates for {$count} sitemap files." : 'git not available: the sitemap will use file times.');
})->purpose('Store git commit dates of the sitemap page templates');
