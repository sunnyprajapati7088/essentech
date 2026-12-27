<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OfferController as AdminOfferController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\SeoDashboardController;
use App\Http\Controllers\Admin\SrnController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PermanentRedirectController;
use App\Http\Controllers\RefrigeratorController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MicrowaveOvenController;
use App\Http\Controllers\AcController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WashingMachineController;
use App\Http\Controllers\WaterPurifierController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'welcome'])->name('welcome');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/home-appliances-repair-service', [PageController::class, 'landingPage'])->name('landing.page');
Route::get('/services', [ServiceController::class, 'services'])->name('services');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy');

// Main appliance service pages (the one URL per service that should rank).
// The short duplicate URLs (/ac, /microwave-oven, ...) 301 to these; see "Old URLs" below.
Route::get('/ac-service-repair-kochi', [AcController::class, 'index'])->name('ac.recommended');
Route::get('/ac/{brand}', [AcController::class, 'showBrand'])->name('ac.brand');

Route::get('/microwave-oven-repair-kochi', [MicrowaveOvenController::class, 'index'])->name('microwave.recommended');
Route::get('/microwave-oven/{brand}', [MicrowaveOvenController::class, 'showBrand'])->name('microwave.brand');

Route::get('/refrigerator-repair-service-kochi', [RefrigeratorController::class, 'index'])->name('refrigerator.recommended');
Route::get('/refrigerator/{brand}', [RefrigeratorController::class, 'showBrand'])->name('refrigerator.brand');

Route::get('/washing-machine-repair-service-kochi', [WashingMachineController::class, 'index'])->name('washingMachine.recommended');
Route::get('/washing-machine/{brand}', [WashingMachineController::class, 'showBrand'])->name('washingMachine.brand');

// Old / duplicate URLs -> 301 to the one final URL (list in config/seo.php, query string is kept).
// The old route names are kept so any route('...') call left somewhere still works.
$oldRouteNames = [
    '/ac' => 'ac.index', '/service/ac-service' => 'acServices',
    '/refrigerator' => 'refrigerator.index', '/service/refrigerator-repair' => 'refrigerator',
    '/washing-machine' => 'washingMachine.index', '/service/washing-machine-repair' => 'washingMachine',
    '/microwave-oven' => 'microwave.index', '/service/microwave-oven-repair' => 'microWaveOpen',
    '/blogs' => 'blogs',
];
foreach (config('seo.redirects', []) as $from => $to) {
    $route = Route::get($from, PermanentRedirectController::class)->defaults('to', $to);
    if (isset($oldRouteNames[$from])) {
        $route->name($oldRouteNames[$from]);
    }
}
Route::get('/blogs/{slug}', PermanentRedirectController::class)->defaults('to', '/blog/{slug}')->name('blogs.details');

Route::get('/geyser-repair-kochi', [PageController::class, 'geyser'])->name('geyser');

Route::view('/home-cleaning-services-kochi', 'services.home-cleaning')->name('home-cleaning');

Route::get('/service-areas', [PageController::class, 'serviceAreas'])->name('service-areas');

// Area pages (/appliance-repair-kakkanad, ...); content in config/areas.php
Route::get('/appliance-repair-{area}', [PageController::class, 'area'])
    ->whereIn('area', array_keys(config('areas')))->name('area');

Route::get('/water-purifier', [WaterPurifierController::class, 'index'])->name('waterPurifier.index');

// Dedicated Brands Showcase Hub
Route::get('/brands', [PageController::class, 'brands'])->name('brands.index');

// Public Offers & Deals Hub
Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
Route::get('/offers/{slug}', [OfferController::class, 'show'])->name('offers.show');

// Dynamic XML Sitemap & Robots.txt
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');
Route::get('/robots.txt', function () {
    return response(file_get_contents(public_path('robots.txt')), 200, ['Content-Type' => 'text/plain']);
})->name('robots.txt');

// Service pages under /service/ (the old AC, fridge, washing machine and microwave ones redirect, see above)
Route::get('/service/installation-uninstallation', [ServiceController::class, 'installationUninstallation'])->name('installationUninstallation');
Route::get('/service/amc', [ServiceController::class, 'amc'])->name('amc');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');

// Blog Routes (/blogs and /blogs/{slug} redirect here, see above)
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogDetails'])->name('blog.details');
Route::get('/contact/success', function () {
    return view('success');
})->name('contact.success');

Auth::routes(['register' => false]); // admin accounts are not self-service

// Admin routes
Route::prefix('admin')->group(function () {
    // Login / Logout
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('admin.logout');

    // Dashboard (protected)
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');
        Route::get('/home', [HomeController::class, 'index'])->name('admin.home');

        Route::get('/forms', [HomeController::class, 'forms'])->name('admin.forms');
        Route::get('/tables', [HomeController::class, 'tables'])->name('admin.tables');
        Route::resource('contacts', \App\Http\Controllers\Admin\ContactController::class)->only(['index', 'show', 'destroy'])->names('admin.contacts');
        Route::get('contacts/export/csv', [\App\Http\Controllers\Admin\ContactController::class, 'exportCsv'])
            ->name('admin.contacts.export.csv');

        // Dynamic content routes
        Route::resource('menus', MenuController::class)->names('admin.menus');
        Route::resource('pages', AdminPageController::class)->names('admin.pages');
        Route::resource('sections', SectionController::class)->names('admin.sections');
        Route::resource('page-sections', PageSectionController::class)->names('admin.page-sections');
    });
});

// Protected Admin Management Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // SEO Dashboard
    Route::get('/seo-dashboard', [SeoDashboardController::class, 'index'])->name('seo.dashboard');

    // Blogs CRUD
    Route::resource('blogs', BlogController::class)->names('blogs');

    // Offers & Deals CRUD
    Route::resource('offers', AdminOfferController::class)->names('offers');

    // SRN Management
    Route::resource('srns', SrnController::class)->names('srns');

    // Ad Landing Pages
    Route::resource('landing-pages', \App\Http\Controllers\Admin\AdLandingPageController::class)->names('landing-pages');
    Route::post('landing-pages/{landing_page}/duplicate', [\App\Http\Controllers\Admin\AdLandingPageController::class, 'duplicate'])->name('landing-pages.duplicate');
    Route::get('landing-pages/{id}/preview', [\App\Http\Controllers\AdLandingPageController::class, 'preview'])->name('landing-pages.preview');
});

// Ad Landing Page Lead Submission (AJAX + DB save + WhatsApp)
Route::post('/lp/lead/submit', [\App\Http\Controllers\AdLandingPageController::class, 'submitLead'])->name('landing.lead.submit');

Route::get('/{menu_slug}/{page_slug}', [PageController::class, 'detailsPage'])->name('pages.show');

// Ad landing pages by slug (e.g. /ads-washing-machine-repair). Only PUBLISHED pages are public:
// drafts return 404; admins see drafts at /admin/landing-pages/{id}/preview (login required).
Route::get('/{slug}', [\App\Http\Controllers\AdLandingPageController::class, 'show'])
    ->name('landing.direct')->where('slug', '[a-zA-Z0-9\-_]+');
