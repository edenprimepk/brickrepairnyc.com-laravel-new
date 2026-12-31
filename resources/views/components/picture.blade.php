@php
    use App\Support\Images;

    $alt = $alt ?? '';
    $sizes = $sizes ?? '100vw';
    $class = $class ?? '';
    $wrapperClass = $wrapperClass ?? '';
    $loading = $loading ?? 'lazy';
    // Below-the-fold images must not compete with the LCP resource for the first
    // bytes on a slow connection.
    $fetchpriority = $fetchpriority ?? ($loading === 'lazy' ? 'low' : null);
    $maxWidth = $maxWidth ?? null;
    // For imagery that only exists in the large-screen layout (the hero photo).
    // An eager <img> is fetched even inside display:none, so below the breakpoint
    // the first <source> hands the browser a 43-byte placeholder instead.
    $desktopOnly = $desktopOnly ?? false;
    $desktopQuery = '(min-width: 1024px)';

    [$intrinsicWidth, $intrinsicHeight] = Images::dimensions($src);
    $avif = Images::srcset($src, 'avif', $maxWidth);
    $webp = Images::srcset($src, 'webp', $maxWidth);
@endphp
@if ($fetchpriority === 'high' && $avif)
    {{-- Pushed into <head> so the preload scanner sees the LCP candidate in the
         first bytes of the document, ahead of the inline stylesheet. --}}
    @push('preload')
        <link rel="preload" as="image" type="image/avif" fetchpriority="high" imagesrcset="{{ $avif }}"
            imagesizes="{{ $sizes }}" @if ($desktopOnly) media="{{ $desktopQuery }}" @endif>
    @endpush
@endif
<picture @if ($wrapperClass) class="{{ $wrapperClass }}" @endif>
    @if ($desktopOnly)
        <source media="(max-width: 1023px)"
            srcset="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
    @endif
    @if ($avif)
        <source type="image/avif" srcset="{{ $avif }}" sizes="{{ $sizes }}">
    @endif
    @if ($webp)
        <source type="image/webp" srcset="{{ $webp }}" sizes="{{ $sizes }}">
    @endif
    <img src="{{ Images::fallback($src) }}" alt="{{ $alt }}" class="{{ $class }}"
        @if ($intrinsicWidth) width="{{ $intrinsicWidth }}" height="{{ $intrinsicHeight }}" @endif
        loading="{{ $loading }}" decoding="{{ $loading === 'eager' ? 'sync' : 'async' }}"
        @if ($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif>
</picture>
