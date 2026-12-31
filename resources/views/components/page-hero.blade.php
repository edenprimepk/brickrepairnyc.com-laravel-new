@php
    $site = config('site');
    $crumbs = $crumbs ?? [];
    // Pass `'image' => false` for text-only pages (legal).
    $image = $image ?? 'image-3.jpg';
    $imageAlt = $imageAlt ?? '';
    $eyebrow = $eyebrow ?? null;
    $subtitle = $subtitle ?? null;
    // Pages that render a form anchor to it; the rest send people to /contact-us.
    $ctaHref = $ctaHref ?? '/contact-us';
@endphp
<section class="relative overflow-hidden border-b border-paper-200 bg-paper-100">
    <div class="pointer-events-none absolute inset-0 bg-bond-dark opacity-[0.045]" aria-hidden="true"></div>

    <div
        class="container relative grid gap-12 pt-8 sm:pt-10 {{ $image ? 'lg:grid-cols-[minmax(0,1fr)_minmax(0,400px)] lg:gap-16 xl:grid-cols-[minmax(0,1fr)_minmax(0,460px)] xl:gap-20' : '' }}">

        <div class="pb-14 sm:pb-16 lg:pb-24">
            @if ($crumbs)
                @include('components.schema', ['data' => \App\Support\Schema::breadcrumbs($crumbs)])
                <nav aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] text-coal-500">
                        <li><a href="/" class="transition hover:text-gold-700">Home</a></li>
                        @foreach ($crumbs as $label => $url)
                            <li aria-hidden="true" class="text-coal-400">/</li>
                            <li>
                                @if ($url)
                                    <a href="{{ $url }}" class="transition hover:text-gold-700">{{ $label }}</a>
                                @else
                                    <span class="font-medium text-coal-900" aria-current="page">{{ $label }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif

            <div class="mt-10 max-w-3xl animate-fade-up lg:mt-14">
                @if ($eyebrow)
                    <p class="eyebrow">{{ $eyebrow }}</p>
                @endif
                <h1 class="mt-5">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-6 max-w-2xl text-base leading-relaxed text-coal-600 sm:text-lg">{!! $subtitle !!}</p>
                @endif

                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="{{ $ctaHref }}" class="btn-primary">
                        Get a free estimate
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                    <a href="{{ $site['phone_href'] }}" class="btn-outline">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                        {{ $site['phone'] }}
                    </a>
                </div>
            </div>
        </div>

        @if ($image)
            {{-- Large screens only: below that the hero is text, and the page's
                 own content carries the imagery. --}}
            <div class="relative hidden self-center pb-16 lg:block" @if (! $imageAlt) aria-hidden="true" @endif>
                <div class="photo aspect-[5/4] !rounded-3xl shadow-lift">
                    @include('components.picture', [
                        'src' => $image,
                        'alt' => $imageAlt,
                        'sizes' => '(max-width: 1199px) 400px, 460px',
                        'maxWidth' => 960,
                        'class' => 'h-full w-full object-cover',
                        'wrapperClass' => 'block h-full w-full',
                        'loading' => 'eager',
                        'fetchpriority' => 'high',
                        'desktopOnly' => true,
                    ])
                </div>
                <div
                    class="absolute -left-8 bottom-24 flex items-center gap-3 rounded-2xl border border-paper-200 bg-white px-5 py-4 shadow-lift">
                    <span class="numeral text-4xl">{{ $site['years'] }}</span>
                    <span class="text-[13px] leading-snug text-coal-600">years on<br>NYC masonry</span>
                </div>
            </div>
        @endif
    </div>
</section>
