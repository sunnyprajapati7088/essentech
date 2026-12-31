<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Menu;
use App\Models\Page;

class PageController extends Controller
{
    public function welcome()
    {

        $menus = Menu::with(['children.page', 'page'])
        ->whereNull('parent_id')   // only top-level menus
        ->where('status', 1)       // only active menus
        ->orderBy('order', 'asc')
        ->take(5)                  // limit first 5 menus
        ->get();

        $areas = $this->areaRows();

        return view('welcome', compact('menus', 'areas'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function area(string $area)
    {
        return view('area', ['slug' => $area, 'area' => config('areas.' . $area)]);
    }

    /** Hub page listing every locality we serve. */
    public function serviceAreas()
    {
        return view('service-areas', ['areas' => $this->areaRows()]);
    }

    /** Every locality we serve, linked to its area page or published guide. */
    private function areaRows()
    {
        $rows = collect(config('seo.business.area_hub'));
        $published = Blog::where('status', 'published')
            ->whereIn('slug', $rows->pluck('guide')->filter())->pluck('slug')->all();

        return $rows->map(fn ($row) => $row + ['url' => match (true) {
            isset($row['area']) => url('/appliance-repair-' . $row['area']),
            in_array($row['guide'] ?? null, $published, true) => url('/blog/' . $row['guide']),
            default => null,
        }]);
    }

    public function geyser()
    {
        return view('services.geyser');
    }

    public function gallery()
    {
        return view('gallery');
    }

    public function contact()
    {
        return view('contact');
    }

    public function terms()
    {
        return view('terms');
    }

    public function brands()
    {
        $applianceBrands = \App\Services\ApplianceCatalogService::getAllBrands();
        return view('brands.index', compact('applianceBrands'));
    }

    public function blog()
    {
        $blogs = Blog::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->get(); // all posts, so that none is left without a link from /blog
        return view('blogs', compact('blogs'));
    }

    public function blogDetails($slug)
    {
        // Find blog by slug
        $blog = Blog::where('slug', $slug)->where('status', 'published')->firstOrFail();

        // Count the view without touching updated_at: that date is the "Updated" date
        // on the page, dateModified in the JSON-LD and lastmod in the sitemap.
        Blog::withoutTimestamps(fn () => $blog->increment('views_count'));

        // Related blogs: fetch 4 latest blogs excluding current one
        $related_blogs = Blog::where('id', '!=', $blog->id)
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('blog-details', compact('blog', 'related_blogs'));
    }

    public function detailsPage($menu_slug, $page_slug)
    {

        // 1. Find Menu
        $menu = Menu::where('slug', $menu_slug)->firstOrFail();

        // 2. Find Page under this Menu
        $page = Page::where('menu_id', $menu->id)
                    ->where('slug', $page_slug)
                    ->with(['sections' => function ($q) {
                        $q->orderBy('pivot_order')->wherePivot('is_active', 1);
                    }, 'sections.pageSections.sectionContents'])
                    ->firstOrFail();

        // 3. Return view
        return view('dynamic-details-page', compact('page', 'menu'));
    }

    public function landingPage()
    {
        return view('landing-page');
    }
}
