@php
    use App\Support\Asset;

    $site = config('site');
@endphp
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#120F0C">
<link rel="canonical" href="{{ Str::before(url()->full(), '?') }}">
<link rel="icon" href="{{ Asset::url('assets/img/favicon.jpg') }}" type="image/jpg">

{{-- Fonts are self-hosted and bundled into app.css: no third-party round trip. --}}

{{-- Page-specific LCP preload goes here, ahead of the inline stylesheet, so the
     preload scanner finds it in the first bytes of <head> rather than after 69 KB
     of CSS. --}}
@yield('preload')
@stack('preload')

{{-- Preloaded so both faces are in place for the first paint: without this the
     browser fetches them only after style resolution, which pushes FCP out by
     ~600 ms and swaps the text in late enough to shift the layout. --}}
<link rel="preload" as="font" type="font/woff2" href="{{ Asset::url('assets/fonts/archivo-variable.woff2') }}"
    crossorigin>
<link rel="preload" as="font" type="font/woff2" href="{{ Asset::url('assets/fonts/inter-variable.woff2') }}" crossorigin>

{{-- The whole stylesheet gzips to ~11 KB, so inlining it removes the only
     render-blocking request on the critical path. --}}
@php
    $cssFile = public_path('assets/css/app.css');
    $inlineCss = is_readable($cssFile) ? file_get_contents($cssFile) : null;
@endphp
@if ($inlineCss)
    <style>{!! $inlineCss !!}</style>
@else
    <link href="{{ Asset::versioned('assets/css/app.css') }}" rel="stylesheet">
@endif

<!-- Google Tag Manager (loaded off the critical path) -->
<script>
    (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });

        var loaded = false;

        function loadGtm() {
            if (loaded) return;
            loaded = true;
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        }

        // Whichever comes first: the page has finished loading, the browser goes
        // idle, or the visitor touches the page. Keeps GTM out of the critical
        // path without losing the pageview.
        ['pointerdown', 'keydown', 'touchstart', 'scroll'].forEach(function(evt) {
            w.addEventListener(evt, loadGtm, { once: true, passive: true });
        });
        w.addEventListener('load', function() {
            // Wait until well past the largest paint before spending 115 KB and
            // main-thread time on the tag manager.
            w.setTimeout(function() {
                if (w.requestIdleCallback) {
                    w.requestIdleCallback(loadGtm, { timeout: 4000 });
                } else {
                    loadGtm();
                }
            }, 3000);
        });
    })(window, document, 'script', 'dataLayer', 'GTM-PT9RGLM5');
</script>
<!-- End Google Tag Manager -->

@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'HomeAndConstructionBusiness',
        'name' => $site['name'],
        'url' => $site['url'] . '/',
        'logo' => $site['url'] . '/assets/img/img-logo.png',
        'image' => $site['url'] . '/assets/img/image-1.jpg',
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
        'areaServed' => [],
        'makesOffer' => [],
        'openingHours' => 'Mo-Sa 06:00-23:30',
        'priceRange' => '$$$$',
    ];

    foreach ($site['boroughs'] as $borough) {
        $schema['areaServed'][] = ['@type' => 'Place', 'name' => $borough];
    }

    foreach ($site['services'] as $offered) {
        $schema['makesOffer'][] = [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => $offered['title'],
                'url' => $site['url'] . '/' . $offered['slug'],
            ],
        ];
    }

    $schemaJson = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $schemaJson !!}
</script>
@stack('head')
