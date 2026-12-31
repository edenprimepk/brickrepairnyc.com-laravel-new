<?php

namespace App\Support;

/**
 * Root-relative URLs for the site's own static files.
 *
 * asset() bakes the current scheme + host into every reference, which makes the
 * markup depend on how the request arrived (http vs https, apex vs www, behind a
 * proxy or CDN) and adds ~30 bytes to each of the several hundred srcset entries
 * on a page. Everything here is served from the same origin, so a root-relative
 * path is both smaller and more portable.
 */
class Asset
{
    /** @var string|null */
    protected static $base = null;

    /** @var array<string, true> */
    protected static $emitted = [];

    public static function url(string $path): string
    {
        if (static::$base === null) {
            static::$base = rtrim((string) parse_url(asset('/'), PHP_URL_PATH), '/');
        }

        return static::$base . '/' . ltrim($path, '/');
    }

    /**
     * True the first time a key is seen during this request. Lets a partial that
     * is included more than once (the hero and the CTA band share a backdrop)
     * emit its <style> block only once.
     */
    public static function once(string $key): bool
    {
        if (isset(static::$emitted[$key])) {
            return false;
        }

        static::$emitted[$key] = true;

        return true;
    }

    /**
     * Cache-busted URL for files served with a long, immutable max-age.
     */
    public static function versioned(string $path): string
    {
        $version = @filemtime(public_path($path)) ?: 1;

        return static::url($path) . '?v=' . $version;
    }
}
