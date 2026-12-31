@php
    use App\Support\Asset;
    use App\Support\Images;

    /*
     * A full-bleed decorative backdrop.
     *
     * These images sit behind a dark gradient at 25 to 40% opacity, carry no
     * information (alt="", aria-hidden) and exist purely as texture, which is
     * exactly what a CSS background is for. Keeping them out of the DOM as <img>
     * means the headline no longer waits on a 30 KB photo before it counts as
     * painted, and the browser fetches the backdrop at its own low priority.
     *
     * Responsive delivery is preserved with per-breakpoint rules; image-set()
     * picks AVIF where supported and the plain url() above it is the WebP
     * fallback for older engines.
     */
    $class = $class ?? '';
    $opacity = $opacity ?? '0.3';
    // Only worth preloading when the backdrop is above the fold; a CTA band near
    // the footer would just take bandwidth from whatever paints first.
    $preload = $preload ?? false;

    $entry = Images::entry($src);
    $id = 'bd-' . substr(md5($src), 0, 10);

    // candidate width => [css min-width, preload media query]
    $tiers = [
        640 => [null, '(max-width: 639px)'],
        960 => [640, '(min-width: 640px) and (max-width: 1023px)'],
        1280 => [1024, '(min-width: 1024px) and (max-width: 1599px)'],
        1920 => [1600, '(min-width: 1600px)'],
    ];
    $available = $entry['widths'] ?? [];

    // Phone-sized backdrops are only a few KB. Inlining that one tier as a data
    // URI removes the request entirely, so the largest paint on a phone no longer
    // waits on a round trip. Anything bigger stays a normal URL.
    $inlineLimit = 10 * 1024;

    $rules = [];
    $preloads = [];
    $widest = $available ? max($available) : null;

    foreach ($tiers as $width => [$breakpoint, $media]) {
        if (! in_array($width, $available, true)) {
            continue;
        }

        $avifPath = public_path("assets/img/opt/{$entry['slug']}-{$width}.avif");
        $avif = Asset::url("assets/img/opt/{$entry['slug']}-{$width}.avif");
        $webp = Asset::url("assets/img/opt/{$entry['slug']}-{$width}.webp");

        $inlined = false;

        if ($breakpoint === null && is_readable($avifPath) && filesize($avifPath) <= $inlineLimit) {
            $avif = 'data:image/avif;base64,' . base64_encode(file_get_contents($avifPath));
            $inlined = true;
        }

        $declaration = "background-image:url('{$webp}');background-image:image-set(url('{$avif}') type('image/avif'),url('{$webp}') type('image/webp'))";

        $rules[] = $breakpoint
            ? "@media(min-width:{$breakpoint}px){#{$id}{{$declaration}}}"
            : "#{$id}{{$declaration}}";

        if ($inlined) {
            continue;
        }

        // The widest tier also covers everything above it, so let its media
        // query stay open-ended.
        $preloads[] = [
            'href' => $avif,
            'media' => $width === $widest ? preg_replace('/ and \(max-width: \d+px\)/', '', $media) : $media,
        ];
    }
@endphp

@if ($rules && Asset::once($id))
    {{-- A CSS background is only discovered after style resolution, so the matching
         candidate is preloaded per breakpoint, into the early stack ahead of the
         fonts and the inline stylesheet. AVIF only: browsers without it skip the
         preload and pick the WebP from image-set(). --}}
    @if ($preload)
        @push('preload')
            @foreach ($preloads as $candidate)
                <link rel="preload" as="image" type="image/avif" fetchpriority="high" href="{{ $candidate['href'] }}"
                    media="{{ $candidate['media'] }}">
            @endforeach
        @endpush
    @endif

    @push('head')
        <style>{!! implode('', $rules) !!}</style>
    @endpush
@endif

<div id="{{ $id }}" class="absolute inset-0 bg-cover bg-center bg-no-repeat {{ $class }}"
    style="opacity:{{ $opacity }}"></div>
