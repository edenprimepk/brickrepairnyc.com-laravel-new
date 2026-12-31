<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Throwable;

/**
 * /sitemap.xml, built on every request. Nothing in it is typed by hand:
 *
 *  - pages come from the route list: every GET route in the `frontend.` group
 *    of routes/web.php, plus the blog index. Add a page route there and it is
 *    in the sitemap on the next request;
 *  - blog posts come from the database, so a post appears as soon as it is
 *    published and drops out when it is deleted.
 *
 * The only list kept here is EXCLUDED, for pages that must stay out.
 */
class SitemapController extends Controller
{
    /** Route names left out: pages marked noindex. Remove a name to list the page. */
    protected const EXCLUDED = [
        'frontend.case-studies', // "coming soon" holding page
    ];

    /** [changefreq, priority] by route name; `*` matches any ending. First match wins. */
    protected const WEIGHTS = [
        'frontend.home' => ['weekly', '1.0'],
        'frontend.our-services' => ['monthly', '0.9'],
        'frontend.services.*' => ['monthly', '0.8'],
        'frontend.contact-us' => ['monthly', '0.8'],
        'blog.index' => ['weekly', '0.7'],
        'frontend.privacy-policy' => ['yearly', '0.3'],
        'frontend.terms-of-use' => ['yearly', '0.3'],
        '*' => ['monthly', '0.7'],
    ];

    public function index()
    {
        $base = rtrim(config('site.url'), '/');
        $contentChanged = @filemtime(config_path('site.php')) ?: null;
        $posts = $this->posts();
        $newestPost = $posts->map(fn ($post) => $this->postChanged($post))->max();
        $urls = [];

        foreach ($this->pages() as $name => $uri) {
            [$frequency, $priority] = $this->weight($name);

            // Besides its own template, the home and service pages change with
            // config/site.php and the blog index changes with every new post.
            $drivenBy = $name === 'blog.index'
                ? $newestPost
                : (Str::is(['frontend.home', 'frontend.our-services', 'frontend.services.*'], $name) ? $contentChanged : null);

            $urls[] = [
                'loc' => $base . '/' . $uri,
                'lastmod' => max($this->viewChanged($uri), $drivenBy),
                'changefreq' => $frequency,
                'priority' => $priority,
            ];
        }

        foreach ($posts as $post) {
            $urls[] = [
                'loc' => $base . '/blog/' . $post->slug,
                'lastmod' => $this->postChanged($post),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            if ($url['lastmod']) {
                $xml .= '    <lastmod>' . gmdate('Y-m-d', $url['lastmod']) . "</lastmod>\n";
            }
            $xml .= "    <changefreq>{$url['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$url['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        // No long cache: a new page or post should show on the next fetch.
        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=300');
    }

    /**
     * Public pages as route name => path ('' for the home page), read from the
     * router. Routes with a {parameter} are skipped: those are single posts,
     * which come from the database instead.
     */
    protected function pages(): array
    {
        $pages = [];

        foreach (Route::getRoutes() as $route) {
            $name = (string) $route->getName();

            if (! in_array('GET', $route->methods(), true)
                || ! (Str::startsWith($name, 'frontend.') || $name === 'blog.index')
                || in_array($name, static::EXCLUDED, true)
                || Str::contains($route->uri(), '{')) {
                continue;
            }

            $pages[$name] = trim($route->uri(), '/');
        }

        return $pages;
    }

    protected function weight(string $name): array
    {
        foreach (static::WEIGHTS as $pattern => $weight) {
            if (Str::is($pattern, $name)) {
                return $weight;
            }
        }

        return ['monthly', '0.7'];
    }

    /**
     * Published posts, newest first. If the blog database cannot be reached the
     * sitemap is still served with the pages rather than failing outright.
     */
    protected function posts()
    {
        try {
            return Blog::query()
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->orderBy('created_at', 'desc')
                ->get(['slug', 'created_at', 'updated_at']);
        } catch (Throwable $e) {
            Log::warning('sitemap.xml: blog posts unavailable, serving pages only. ' . $e->getMessage());

            return collect();
        }
    }

    protected function postChanged($post): ?int
    {
        return strtotime((string) ($post->updated_at ?: $post->created_at)) ?: null;
    }

    /** When the page's Blade template last changed, if one is named after its path. */
    protected function viewChanged(string $uri): ?int
    {
        $name = $uri === '' ? 'index' : $uri;

        foreach (["{$name}.blade.php", "ourServices/{$name}.blade.php"] as $file) {
            if ($time = @filemtime(resource_path('views/' . $file))) {
                return $time;
            }
        }

        return null;
    }
}
