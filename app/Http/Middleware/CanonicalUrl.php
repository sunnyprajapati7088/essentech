<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One URL per page, reached in a single 301:
 *  - www.essentechs.com/...  -> essentechs.com/...
 *  - /some-page/             -> /some-page          (no trailing slash)
 *  - /index.php/some-page    -> /some-page          (no duplicate copy of the site)
 *  - and if the clean path is an old URL from config('seo.redirects'),
 *    straight to its final URL (so "/ac/" does not hop via "/ac").
 * The query string (utm_*, gclid, ...) is kept. Only GET/HEAD requests are redirected.
 */
class CanonicalUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        // Behind nginx the "/index.php" part is in the base URL, elsewhere it can be in the path.
        $indexPhp = '#^/index\.php(?=/|$)#i';
        $baseUrl = preg_replace($indexPhp, '', $request->getBaseUrl());
        $path = preg_replace($indexPhp, '', $request->getPathInfo()) ?: '/';
        $viaIndexPhp = $baseUrl !== $request->getBaseUrl() || $path !== $request->getPathInfo();
        $wrongHost = strtolower($request->getHost()) === 'www.essentechs.com';
        $trailingSlash = $path !== '/' && str_ends_with($path, '/');

        if (! $wrongHost && ! $trailingSlash && ! $viaIndexPhp) {
            return $next($request); // normal case; old URLs are handled by their own redirect routes
        }

        $clean = '/' . trim(preg_replace('#/+#', '/', $path), '/');
        $redirects = (array) config('seo.redirects', []);
        if (isset($redirects[$clean])) {
            $clean = $redirects[$clean];
        } elseif (str_starts_with($clean, '/blogs/')) {
            $clean = '/blog/' . substr($clean, strlen('/blogs/'));
        }

        $base = $wrongHost ? 'https://essentechs.com' : $request->getSchemeAndHttpHost() . $baseUrl;
        $query = $request->getQueryString();

        return redirect()->to($base . $clean . ($query ? '?' . $query : ''), 301);
    }
}
