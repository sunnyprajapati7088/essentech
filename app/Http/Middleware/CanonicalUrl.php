<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One URL per page, reached in a single 301:
 *  - www.essentechs.com/...  -> essentechs.com/...
 *  - /some-page/             -> /some-page          (no trailing slash)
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

        $path = $request->getPathInfo();
        $wrongHost = strtolower($request->getHost()) === 'www.essentechs.com';
        $trailingSlash = $path !== '/' && str_ends_with($path, '/');

        if (! $wrongHost && ! $trailingSlash) {
            return $next($request); // normal case; old URLs are handled by their own redirect routes
        }

        $clean = '/' . trim(preg_replace('#/+#', '/', $path), '/');
        $redirects = (array) config('seo.redirects', []);
        if (isset($redirects[$clean])) {
            $clean = $redirects[$clean];
        } elseif (str_starts_with($clean, '/blogs/')) {
            $clean = '/blog/' . substr($clean, strlen('/blogs/'));
        }

        $base = $wrongHost ? 'https://essentechs.com' : $request->getSchemeAndHttpHost() . $request->getBaseUrl();
        $query = $request->getQueryString();

        return redirect()->to($base . $clean . ($query ? '?' . $query : ''), 301);
    }
}
