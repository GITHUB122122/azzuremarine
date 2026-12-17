<?php

namespace App\Support;

/**
 * Versioned URLs for generated images.
 *
 * `php artisan site:images` overwrites files under fixed names, so each URL gets the
 * file's modification time as ?v=. A rebuilt image therefore gets a new URL and is
 * fetched again, while unchanged images can be cached for a year (see deploy/apache).
 */
class ImageUrl
{
    /** @var array<string, string> */
    private static array $urls = [];

    /** @var array<string, array<int>> */
    private static array $widths = [];

    public static function to(string $path): string
    {
        return self::$urls[$path] ??= asset($path).'?v='.(@filemtime(public_path($path)) ?: 0);
    }

    /**
     * srcset from the variants that exist on disk ({base}-{width}.{ext}), so a replacement
     * source of any size never produces links to missing or stale files.
     */
    public static function srcset(string $base, string $ext): string
    {
        return implode(', ', array_map(
            fn (int $w) => self::to("{$base}-{$w}.{$ext}")." {$w}w",
            self::widths($base, $ext),
        ));
    }

    /** URL of the largest existing variant no wider than $max (for an <img> src fallback). */
    public static function fallback(string $base, string $ext, int $max): string
    {
        $widths = self::widths($base, $ext);
        $fit = array_filter($widths, fn (int $w) => $w <= $max);

        return self::to("{$base}-".($fit ? max($fit) : min($widths ?: [0])).".{$ext}");
    }

    /** @return array<int> */
    public static function widths(string $base, string $ext): array
    {
        return self::$widths["{$base}.{$ext}"] ??= (function () use ($base, $ext) {
            $pattern = '/^'.preg_quote(basename($base), '/').'-(\d+)\.'.preg_quote($ext, '/').'$/';
            $widths = [];
            foreach (glob(public_path($base).'-*.'.$ext) ?: [] as $file) {
                if (preg_match($pattern, basename($file), $m)) {
                    $widths[] = (int) $m[1];
                }
            }
            sort($widths);

            return $widths;
        })();
    }
}
