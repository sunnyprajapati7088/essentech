<?php

namespace App\Support;

use App\Models\Blog;
use App\Models\Offer;
use App\Services\ApplianceCatalogService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;

/**
 * Builds sitemap.xml from the routes, the brand catalogue and the database.
 *
 * Only published, indexable, self-canonical URLs are listed. Ad landing pages,
 * drafts, redirects, /test, /admin, /login and /register are never included.
 *
 * The XML is cached under a key made from a "fingerprint" of everything it
 * depends on (blog/offer timestamps and counts, template file times), so it is
 * rebuilt by itself as soon as content changes and costs a few cheap queries
 * otherwise.
 */
class Sitemap
{
    /** Brand sub-pages: url prefix => [catalogue method, brand template]. */
    private const BRAND_SECTIONS = [
        '/ac' => ['getAcBrands', 'resources/views/services/ac/brand.blade.php'],
        '/refrigerator' => ['getRefrigeratorBrands', 'resources/views/services/refrigerator/brand.blade.php'],
        '/washing-machine' => ['getWashingMachineBrands', 'resources/views/services/washing-machine/brand.blade.php'],
        '/microwave-oven' => ['getMicrowaveBrands', 'resources/views/services/microwave/brand.blade.php'],
    ];

    public static function xml(): string
    {
        return Cache::remember('sitemap.xml.' . self::fingerprint(), now()->addDay(), fn () => self::render(self::urls()));
    }

    /**
     * @return array<int, array{loc: string, lastmod: string}>
     */
    public static function urls(): array
    {
        $urls = [];
        $latestBlog = self::latestBlog();
        $latestOffer = self::latestOffer();

        foreach ((array) config('seo.sitemap.pages', []) as $path => $files) {
            $times = [self::mtime($files)];
            if ($path === '/blog') {
                $times[] = $latestBlog;
            }
            if ($path === '/offers') {
                $times[] = $latestOffer;
            }
            self::add($urls, $path, max($times));
        }

        if (config('seo.sitemap.include_brand_pages', true)) {
            $catalogTime = self::mtime(['app/Services']);
            foreach (self::BRAND_SECTIONS as $prefix => [$method, $view]) {
                $lastmod = max($catalogTime, self::mtime([$view]));
                foreach (ApplianceCatalogService::$method() as $key => $brand) {
                    self::add($urls, $prefix . '/' . ($brand['slug'] ?? $key), $lastmod);
                }
            }
        }

        foreach (self::blogs() as $blog) {
            $path = '/blog/' . $blog->slug;
            if (! Seo::isSelfCanonical($blog->canonical_url, $path)) {
                continue; // canonical points to another URL: not ours to list
            }
            self::add($urls, $path, ($blog->updated_at ?? $blog->published_at ?? $blog->created_at)?->getTimestamp() ?: 0);
        }

        return array_values($urls);
    }

    /** Add a URL unless it is set to noindex; keeps the first entry for duplicates. */
    private static function add(array &$urls, string $path, int $timestamp): void
    {
        $loc = Seo::url($path);
        if (isset($urls[$loc]) || Seo::isNoindexPath($path)) {
            return;
        }

        $urls[$loc] = [
            'loc' => $loc,
            'lastmod' => CarbonImmutable::createFromTimestamp($timestamp ?: time(), config('app.timezone'))->toAtomString(),
        ];
    }

    private static function render(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            $xml .= "  </url>\n";
        }

        return $xml . "</urlset>\n";
    }

    /** Everything the sitemap depends on, in one short string. */
    private static function fingerprint(): string
    {
        $parts = [
            self::mtime(self::trackedPaths()),
            is_file(self::gitDatesFile()) ? filemtime(self::gitDatesFile()) : 0,
            self::latestBlog(),
            self::safe(fn () => Blog::where('status', 'published')->count()),
            self::latestOffer(),
            json_encode([config('seo.base_url'), config('seo.noindex_paths'), config('seo.sitemap')]),
        ];

        return md5(implode('|', $parts));
    }

    private static function blogs()
    {
        return self::safe(fn () => Blog::where('status', 'published')
            ->orderByDesc('published_at')
            ->get(['id', 'slug', 'canonical_url', 'published_at', 'created_at', 'updated_at']), collect());
    }

    private static function latestBlog(): int
    {
        return (int) self::safe(fn () => optional(Blog::withTrashed()->max('updated_at'), fn ($v) => strtotime($v)), 0);
    }

    private static function latestOffer(): int
    {
        return (int) self::safe(fn () => optional(Offer::max('updated_at'), fn ($v) => strtotime($v)), 0);
    }

    /**
     * Save the last git commit time of every file/folder the sitemap uses
     * (run by "php artisan seo:lastmod" on deploy). Returns how many were found.
     */
    public static function writeGitDates(): int
    {
        $paths = self::trackedPaths();
        $dates = [];
        foreach ($paths as $rel) {
            $out = @shell_exec('git -C ' . escapeshellarg(base_path()) . ' log -1 --format=%ct -- ' . escapeshellarg($rel) . ' 2>' . (PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null'));
            if (is_string($out) && ctype_digit(trim($out))) {
                $dates[$rel] = (int) trim($out);
            }
        }

        @file_put_contents(self::gitDatesFile(), json_encode($dates, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return count($dates);
    }

    private static function gitDatesFile(): string
    {
        return storage_path('app/seo-lastmod.json');
    }

    /** @return array<int, string> */
    private static function trackedPaths(): array
    {
        $files = [];
        foreach ((array) config('seo.sitemap.pages', []) as $list) {
            $files = array_merge($files, (array) $list);
        }
        foreach (self::BRAND_SECTIONS as [, $view]) {
            $files[] = $view;
        }
        $files[] = 'app/Services';

        return array_values(array_unique($files));
    }

    /**
     * Newest change time of the given files/folders (paths relative to the project root).
     * Uses the git commit dates saved on deploy; falls back to the file's own time.
     */
    private static function mtime(array $paths): int
    {
        static $git = null;
        if ($git === null) {
            $git = is_file(self::gitDatesFile()) ? (array) json_decode((string) file_get_contents(self::gitDatesFile()), true) : [];
        }

        $latest = 0;
        foreach ($paths as $rel) {
            if (isset($git[$rel])) {
                $latest = max($latest, (int) $git[$rel]);
                continue;
            }
            $abs = base_path($rel);
            if (is_dir($abs)) {
                $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($abs, \FilesystemIterator::SKIP_DOTS));
                foreach ($iter as $file) {
                    $latest = max($latest, (int) $file->getMTime());
                }
            } elseif (is_file($abs)) {
                $latest = max($latest, (int) filemtime($abs));
            }
        }

        return $latest;
    }

    /** Run a DB call; if the table is missing (fresh install) return the fallback instead of failing. */
    private static function safe(callable $fn, $fallback = null)
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            report($e);

            return $fallback;
        }
    }
}
