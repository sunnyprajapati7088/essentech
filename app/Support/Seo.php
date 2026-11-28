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
