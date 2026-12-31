<?php

namespace App\Support;

/**
 * Reads the manifest written by scripts/optimize-images.mjs and builds the
 * srcsets for components/picture.blade.php.
 *
 * Every path is relative to public/assets/img, e.g. "services/brick parapet.webp".
 * If an image is missing from the manifest the caller falls back to the original
 * file, so views keep working before the optimiser has been run.
 */
class Images
{
    /** @var array<string, array>|null */
    protected static $manifest = null;

    public static function manifest(): array
    {
        if (static::$manifest === null) {
            $path = public_path('assets/img/opt/manifest.json');
            $raw = is_readable($path) ? file_get_contents($path) : false;
            static::$manifest = $raw ? (json_decode($raw, true) ?: []) : [];
        }

        return static::$manifest;
    }

    public static function entry(string $src): ?array
    {
        return static::manifest()[ltrim($src, '/')] ?? null;
    }

    /**
     * "…/opt/image-1-640.avif 640w, …/opt/image-1-960.avif 960w"
     */
    public static function srcset(string $src, string $format, ?int $maxWidth = null): string
    {
        $entry = static::entry($src);

        if (! $entry) {
            return '';
        }

        $set = [];
        $widths = static::widthsUpTo($entry['widths'], $maxWidth);

        foreach ($widths as $width) {
            $set[] = Asset::url("assets/img/opt/{$entry['slug']}-{$width}.{$format}") . " {$width}w";
        }

        return implode(', ', $set);
    }

    /**
     * Keeps every candidate below the cap plus the first one above it, so the
     * browser still has a retina-sized option without listing 1920px files for
     * a 380px card.
     */
    protected static function widthsUpTo(array $widths, ?int $maxWidth): array
    {
        if (! $maxWidth) {
            return $widths;
        }

        $kept = [];

        foreach ($widths as $width) {
            $kept[] = $width;

            if ($width >= $maxWidth) {
                break;
            }
        }

        return $kept;
    }

    /**
     * The <img src> browsers without <picture> support (and crawlers) get:
     * a mid-sized WebP, or the original file when the image is not optimised.
     */
    public static function fallback(string $src): string
    {
        $entry = static::entry($src);

        if (! $entry) {
            return Asset::url('assets/img/' . ltrim($src, '/'));
        }

        $widths = $entry['widths'];
        $preferred = 960;

        foreach ($widths as $width) {
            if ($width >= $preferred) {
                return Asset::url("assets/img/opt/{$entry['slug']}-{$width}.webp");
            }
        }

        $largest = end($widths);

        return Asset::url("assets/img/opt/{$entry['slug']}-{$largest}.webp");
    }

    /**
     * Intrinsic dimensions so the browser can reserve space (no layout shift).
     */
    public static function dimensions(string $src): array
    {
        $entry = static::entry($src);

        return $entry ? [$entry['width'], $entry['height']] : [null, null];
    }
}
