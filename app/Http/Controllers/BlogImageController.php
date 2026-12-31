<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * /uploads/{path}: images that blog posts reference.
 *
 * Posts are written in the admin panel, which keeps its uploads on its own
 * host (config('site.blog_uploads')). The first request for an image fetches
 * it from there and keeps a copy in storage/app/blog-images; every request
 * after that is answered from the copy, with a long cache lifetime and
 * 304 Not Modified support, so neither visitors nor this server wait on the
 * other host again.
 */
class BlogImageController extends Controller
{
    protected const TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'avif' => 'image/avif',
    ];

    /** A stored copy is checked against the source again after this long. */
    protected const FRESH_FOR = 30 * 24 * 3600;

    /** Nothing a blog post embeds should be bigger than this. */
    protected const MAX_BYTES = 15 * 1024 * 1024;

    public function show(Request $request, string $path)
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        // Image files only, and no way to walk out of the uploads folder.
        if (! isset(static::TYPES[$extension])
            || ! preg_match('#^[\w\-. /()]+$#u', $path)
            || strpos($path, '..') !== false) {
            abort(404);
        }

        $file = storage_path('app/blog-images/' . sha1($path) . '.' . $extension);
        $stored = is_file($file);

        if (! $stored || filemtime($file) < time() - static::FRESH_FOR) {
            $bytes = $this->download($path);

            if ($bytes !== null) {
                $stored = $this->store($file, $bytes);

                if (! $stored) {
                    // Storage is not writable: still show the image.
                    return response($bytes, 200, $this->headers($extension));
                }
            } elseif ($stored) {
                // The source is unreachable: keep the copy and try again in an hour.
                @touch($file, time() - static::FRESH_FOR + 3600);
            } else {
                abort(404);
            }
        }

        $response = response()->file($file, $this->headers($extension));
        $response->setEtag(md5($path . '|' . filemtime($file) . '|' . filesize($file)));
        $response->isNotModified($request);

        return $response;
    }

    protected function headers(string $extension): array
    {
        return [
            'Content-Type' => static::TYPES[$extension],
            'Cache-Control' => 'public, max-age=31536000',
            'X-Content-Type-Options' => 'nosniff',
        ];
    }

    protected function download(string $path): ?string
    {
        $base = rtrim((string) config('site.blog_uploads'), '/');

        if ($base === '') {
            return null;
        }

        $url = $base . '/' . implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));

        try {
            $response = Http::timeout(10)->get($url);
        } catch (Throwable $e) {
            Log::warning('Blog image could not be fetched: ' . $url . ' (' . $e->getMessage() . ')');

            return null;
        }

        $body = $response->body();

        // A missing upload comes back as an HTML error page: never store that.
        if (! $response->successful()
            || strpos((string) $response->header('Content-Type'), 'image/') !== 0
            || $body === ''
            || strlen($body) > static::MAX_BYTES) {
            return null;
        }

        return $body;
    }

    protected function store(string $file, string $bytes): bool
    {
        $directory = dirname($file);

        if (! is_dir($directory) && ! @mkdir($directory, 0755, true) && ! is_dir($directory)) {
            return false;
        }

        // Write beside the target and rename, so a half-written file is never served.
        $temporary = $file . '.' . uniqid('', true) . '.tmp';

        if (@file_put_contents($temporary, $bytes) === false) {
            return false;
        }

        if (! @rename($temporary, $file)) {
            @unlink($temporary);

            return false;
        }

        return true;
    }
}
