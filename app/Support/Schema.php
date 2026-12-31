<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * schema.org structured data (JSON-LD) for the front end.
 *
 * Everything is built from config/site.php and the page being rendered, so the
 * markup follows the content: add a service or an FAQ there and the schema
 * updates with it. Views print a node with the `components.schema` partial.
 *
 * URLs always use the production address in config('site.url'), never the
 * host of the current request.
 */
class Schema
{
    public static function base(): string
    {
        return rtrim(config('site.url'), '/');
    }

    /** Absolute production URL for a path or for a URL on any host. */
    public static function url(?string $path = null): string
    {
        $path = parse_url($path ?? request()->getPathInfo(), PHP_URL_PATH) ?: '/';

        return static::base() . '/' . ltrim($path, '/');
    }

    public static function businessId(): string
    {
        return static::base() . '/#business';
    }

    public static function websiteId(): string
    {
        return static::base() . '/#website';
    }

    /** JSON for a <script type="application/ld+json"> block. */
    public static function json(array $data): string
    {
        // JSON_HEX_TAG keeps a "</script>" inside post titles from closing the block.
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }

    /** On every page: the business and the website it publishes. */
    public static function site(): array
    {
        $site = config('site');
        $base = static::base();

        $business = [
            '@type' => 'HomeAndConstructionBusiness',
            '@id' => static::businessId(),
            'name' => $site['name'],
            'url' => $base . '/',
            'logo' => $base . '/assets/img/img-logo-dark.png',
            'image' => $base . '/assets/img/image-1.jpg',
            'telephone' => $site['phone_e164'],
            'email' => $site['email'],
            'description' => 'Trust Falcon Brickworks NYC for top-notch brick repair and replacement services in New York City. Contact us today for a free estimate!',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site['address']['street'],
                'addressLocality' => 'New York',
                'addressRegion' => $site['address']['region'],
                'postalCode' => $site['address']['postal_code'],
                'addressCountry' => 'US',
            ],
            'areaServed' => static::areaServed(),
            'makesOffer' => [],
            'openingHours' => 'Mo-Sa 06:00-23:30',
            'priceRange' => '$$$$',
        ];

        foreach ($site['services'] as $service) {
            $business['makesOffer'][] = [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $service['title'],
                    'url' => $base . '/' . $service['slug'],
                ],
            ];
        }

        $website = [
            '@type' => 'WebSite',
            '@id' => static::websiteId(),
            'url' => $base . '/',
            'name' => $site['name'],
            'description' => $site['tagline'],
            'inLanguage' => 'en-US',
            'publisher' => ['@id' => static::businessId()],
        ];

        return ['@context' => 'https://schema.org', '@graph' => [$business, $website]];
    }

    /**
     * Breadcrumb trail in the shape the page hero takes: label => url, with a
     * null url for the current page. "Home" is added in front. A crumb in the
     * middle with no page of its own (Resources) is left out.
     */
    public static function breadcrumbs(array $crumbs): array
    {
        $trail = [['Home', static::base() . '/']];
        $labels = array_keys($crumbs);
        $last = end($labels);

        foreach ($crumbs as $label => $url) {
            if ($url) {
                $trail[] = [$label, static::url($url)];
            } elseif ($label === $last) {
                $trail[] = [$label, static::url()];
            }
        }

        $items = [];

        foreach ($trail as $index => [$label, $url]) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => (string) $label,
                'item' => $url,
            ];
        }

        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    /** Questions and answers that are visible on the page. */
    public static function faq(?array $faqs = null): array
    {
        $questions = [];

        foreach ($faqs ?? config('site.faqs', []) as $faq) {
            $questions[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
            ];
        }

        return ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $questions];
    }

    /** One entry of config('site.services'), for its detail page. */
    public static function service(array $service): array
    {
        $url = static::base() . '/' . $service['slug'];

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            '@id' => $url . '#service',
            'name' => $service['title'],
            'serviceType' => $service['title'],
            'description' => $service['meta_description'] ?? $service['summary'],
            'url' => $url,
            'image' => static::base() . '/assets/img/' . ltrim($service['image'], '/'),
            'provider' => ['@id' => static::businessId()],
            'areaServed' => static::areaServed(),
        ];
    }

    /** A plain page: WebPage, AboutPage, ContactPage… */
    public static function page(string $type, string $name, string $description): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => $type,
            '@id' => static::url() . '#webpage',
            'url' => static::url(),
            'name' => $name,
            'description' => $description,
            'inLanguage' => 'en-US',
            'isPartOf' => ['@id' => static::websiteId()],
            'about' => ['@id' => static::businessId()],
        ];
    }

    /** The services index: the page plus the catalogue as a list. */
    public static function serviceList(string $name, string $description): array
    {
        $items = [];

        foreach (array_values(config('site.services', [])) as $index => $service) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $service['title'],
                'url' => static::base() . '/' . $service['slug'],
            ];
        }

        return static::page('CollectionPage', $name, $description) + [
            'mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items],
        ];
    }

    /** The blog index with its posts. */
    public static function blog($posts, string $name, string $description): array
    {
        $entries = [];

        foreach ($posts as $post) {
            $entries[] = [
                '@type' => 'BlogPosting',
                'headline' => (string) $post->title,
                'url' => static::base() . '/blog/' . $post->slug,
                'datePublished' => static::date($post->created_at),
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Blog',
            '@id' => static::base() . '/blog#blog',
            'url' => static::base() . '/blog',
            'name' => $name,
            'description' => $description,
            'inLanguage' => 'en-US',
            'publisher' => ['@id' => static::businessId()],
            'blogPost' => $entries,
        ];
    }

    /** A single blog post. */
    public static function blogPosting($post): array
    {
        $url = static::base() . '/blog/' . $post->slug;
        $text = trim(html_entity_decode(strip_tags((string) $post->body), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            '@id' => $url . '#article',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
            'url' => $url,
            'headline' => Str::limit((string) $post->title, 110, ''),
            'description' => Str::limit(preg_replace('/\s+/u', ' ', $text), 160),
            'datePublished' => static::date($post->created_at),
            'dateModified' => static::date($post->updated_at ?: $post->created_at),
            'inLanguage' => 'en-US',
            'author' => ['@type' => 'Organization', '@id' => static::businessId(), 'name' => config('site.name')],
            'publisher' => ['@id' => static::businessId()],
            'isPartOf' => ['@id' => static::base() . '/blog#blog'],
        ];

        if (! empty($post->image)) {
            $data['image'] = static::base() . '/' . ltrim($post->image, '/');
        }

        return $data;
    }

    protected static function areaServed(): array
    {
        return array_map(
            fn ($borough) => ['@type' => 'Place', 'name' => $borough],
            config('site.boroughs', [])
        );
    }

    protected static function date($value): ?string
    {
        $time = strtotime((string) $value);

        return $time ? date('c', $time) : null;
    }
}
