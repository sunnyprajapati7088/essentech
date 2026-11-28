<?php

namespace App\Http\Controllers;

use App\Support\Sitemap;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * sitemap.xml, built from the routes and the database (see App\Support\Sitemap).
     */
    public function index(): Response
    {
        return response(Sitemap::xml(), 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
