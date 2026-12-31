@php
    $site = config('site');
    $crumbs = $crumbs ?? [];
    $image = $image ?? 'img-header.jpg';
    $eyebrow = $eyebrow ?? null;
    $subtitle = $subtitle ?? null;
    // Pages that render a form anchor to it; the rest send people to /contact-us.
    $ctaHref = $ctaHref ?? '/contact-us';
@endphp
<section class="relative overflow-hidden bg-ink-950">
    <div class="absolute inset-0" aria-hidden="true">
        @include('components.backdrop', ['src' => $image, 'opacity' => '0.3', 'preload' => true])
        <div class="absolute inset-0 bg-gradient-to-br from-ink-950 via-ink-950/85 to-ink-900/60"></div>
        <div class="absolute inset-0 bg-brick-course opacity-25"></div>
    </div>

    <div class="container relative pb-14 pt-12 sm:pb-16 sm:pt-16">
        @if ($crumbs)
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] text-white/55">
                    <li><a href="/" class="transition hover:text-amber-400">Home</a></li>
                    @foreach ($crumbs as $label => $url)
                        <li aria-hidden="true" class="text-white/25">
                            @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-3 w-3'])
                        </li>
                        <li>
                            @if ($url)
                                <a href="{{ $url }}" class="transition hover:text-amber-400">{{ $label }}</a>
                            @else
                                <span class="text-white/90" aria-current="page">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <div class="mt-7 max-w-3xl">
            @if ($eyebrow)
                <p class="eyebrow-light">
                    <span class="h-px w-6 bg-amber-400"></span>
                    {{ $eyebrow }}
                </p>
            @endif
            <h1 class="mt-4 !text-white">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/70 sm:text-[17px]">{!! $subtitle !!}</p>
            @endif

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ $site['phone_href'] }}" class="btn-primary">
                    @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                    {{ $site['phone'] }}
                </a>
                <a href="{{ $ctaHref }}" class="btn-ghost-light">Get a free estimate</a>
            </div>
        </div>
    </div>
</section>
