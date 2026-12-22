<?php

namespace App\Support;

/**
 * Small helpers that keep every public URL in one clean form:
 * https://essentechs.com/path  (no trailing slash, no query string, no www).
 */
class Seo
{
    /** Hosts that are "us": URLs on these hosts are rewritten to the canonical host. */
    private const OWN_HOSTS = ['essentechs.com', 'www.essentechs.com', 'localhost', '127.0.0.1'];

    public static function base(): string
    {
        return rtrim((string) config('seo.base_url', 'https://essentechs.com'), '/');
    }

    /**
     * Absolute canonical URL for a path or URL.
     * Our own URLs lose query string, fragment and trailing slash; other sites' URLs are left alone.
     */
    public static function url(?string $pathOrUrl = null): string
    {
        $value = trim((string) ($pathOrUrl ?? request()->path()));

        if (preg_match('#^https?://#i', $value)) {
            $host = strtolower((string) parse_url($value, PHP_URL_HOST));
            $requestHost = strtolower((string) request()->getHost());
            if (! in_array($host, self::OWN_HOSTS, true) && $host !== $requestHost) {
                return $value; // canonical deliberately points to another site
            }
            $value = (string) parse_url($value, PHP_URL_PATH);
        }

        $path = strtok($value, '?#');
        $path = '/' . trim((string) $path, '/');
        $path = preg_replace('#/+#', '/', $path);

        return $path === '/' ? self::base() . '/' : self::base() . $path;
    }

    /** Path part ("/blog/x") of one of our URLs, normalised. */
    public static function path(string $pathOrUrl): string
    {
        $url = self::url($pathOrUrl);

        return str_starts_with($url, self::base())
            ? (substr($url, strlen(self::base())) ?: '/')
            : $url;
    }

    /**
     * Final form of one of our links: old URLs from config('seo.redirects') are swapped for
     * their target and trailing slashes removed, so links never point at a redirect.
     * Other sites' links, anchors, tel:, mailto: etc. are returned unchanged.
     */
    public static function finalHref(string $href): string
    {
        if (! preg_match('#^(?:https?://(?:www\.)?essentechs\.com)?(/[^?\#]*)?([?\#].*)?$#i', trim($href), $m) || ($m[1] ?? '') === '') {
            return $href;
        }

        $path = '/' . trim(preg_replace('#/+#', '/', $m[1]), '/');
        $redirects = (array) config('seo.redirects', []);
        if (isset($redirects[$path])) {
            $path = $redirects[$path];
        } elseif (str_starts_with($path, '/blogs/')) {
            $path = '/blog/' . substr($path, strlen('/blogs/'));
        }

        $absolute = preg_match('#^https?://#i', trim($href));

        return ($absolute ? self::base() : '') . $path . ($m[2] ?? '');
    }

    /** Rewrite every internal href in an HTML fragment (blog content from the admin) with finalHref(). */
    public static function fixInternalLinks(?string $html): string
    {
        return (string) preg_replace_callback(
            '#(<a\b[^>]*?\bhref\s*=\s*)(["\'])(.*?)\2#is',
            fn ($m) => $m[1] . $m[2] . self::finalHref($m[3]) . $m[2],
            (string) $html
        );
    }

    /**
     * The business address written the same way everywhere:
     * "Vazhakkala, Civil Line Kakkanad, Kunneparambu Road, Office No. KRA/52, Kochi, Ernakulam, Kerala 682030, India".
     */
    public static function addressLine(): string
    {
        $b = (array) config('seo.business');

        return "{$b['street']}, {$b['locality']}, {$b['district']}, {$b['region']} {$b['postal_code']}, {$b['country']}";
    }

    /** Opening hours for display, e.g. ["Mon-Sat" => "7:00 AM - 6:00 PM", ...]. */
    public static function openingHours(): array
    {
        $lines = [];
        foreach ((array) config('seo.business.opening_hours', []) as $h) {
            $lines[$h['label']] = date('g:i A', strtotime($h['opens'])) . ' - ' . date('g:i A', strtotime($h['closes']));
        }

        return $lines;
    }

    /** True when $canonical (empty = self) points at $path itself. */
    public static function isSelfCanonical(?string $canonical, string $path): bool
    {
        return blank($canonical) || self::url($canonical) === self::url($path);
    }

    /** True when the path is listed in config('seo.noindex_paths'). */
    public static function isNoindexPath(string $path): bool
    {
        $wanted = self::path($path);

        foreach ((array) config('seo.noindex_paths', []) as $p) {
            if (self::path($p) === $wanted) {
                return true;
            }
        }

        return false;
    }
}
