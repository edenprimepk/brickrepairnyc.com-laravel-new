@extends('components.master-layout')

@section('meta-tags')
    <title>Expert Brick Solutions in NYC | Falcon Brickworks NYC</title>
    <meta name="description"
        content="Trust Falcon Brickworks NYC for top-notch brick repair and replacement services in New York City. Contact us today for a free estimate!">

@endsection

@section('og-tags')
    <!-- Open Graph -->
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Expert Brick Solutions in NYC | Falcon Brickworks NYC" />
    <meta property="og:description"
        content="Trust Falcon Brickworks NYC for top-notch brick repair and replacement services in New York City. Contact us today for a free estimate!" />
    <meta property="og:url" content="https://www.brickrepairnyc.com/" />
    <meta property="og:site_name" content="Falcon Brickworks NYC" />
    <meta property="og:image" content="https://www.brickrepairnyc.com/assets/img/image-1.jpg" />
    <meta property="og:image:alt" content="Expert brick repair services in NYC" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Expert Brick Solutions in NYC | Falcon Brickworks NYC" />
    <meta name="twitter:description"
        content="Trust Falcon Brickworks NYC for top-notch brick repair and replacement services in New York City. Contact us today for a free estimate!" />
    <meta name="twitter:image" content="https://www.brickrepairnyc.com/assets/img/image-1.jpg" />
    <meta name="twitter:image:alt" content="Expert brick repair services in NYC" />
@endsection

@php

    $site = config('site');

@endphp
@section('content')
    {{-- ============================ HERO ============================ --}}
    <section class="relative overflow-hidden bg-ink-950">
        <div class="absolute inset-0" aria-hidden="true">
            @include('components.backdrop', ['src' => 'image-1.jpg', 'opacity' => '0.4', 'preload' => true])
            <div class="absolute inset-0 bg-gradient-to-br from-ink-950 via-ink-950/92 to-ink-900/70"></div>
            <div class="absolute inset-0 bg-brick-course opacity-30"></div>
        </div>

        <div
            class="container relative grid items-center gap-12 py-14 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,460px)] lg:gap-16 lg:py-20">

            <div class="min-w-0 animate-fade-up">
                <p class="eyebrow-light">
                    <span class="h-px w-6 bg-amber-400"></span>
                    Licensed &middot; Bonded &middot; Insured &middot; NYC DOB registered
                </p>

                <h1 class="mt-5 !text-white text-shadow-hero">
                    Brick restoration by
                    <span class="relative whitespace-nowrap text-amber-400">
                        New York's
                        <svg class="absolute -bottom-1 left-0 h-2.5 w-full text-clay-600" viewBox="0 0 200 10"
                            preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0 7 Q50 1 100 6 T200 4" stroke="currentColor" stroke-width="3" fill="none"
                                stroke-linecap="round" />
                        </svg>
                    </span>
                    finest masonry crew.
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-white/75 sm:text-[17px]">
                    For thirty years we have repointed, rebuilt and restored brick all over New York City, from
                    Bronx walk-ups to Brooklyn brownstones. Free estimate, a fixed price in writing, and a crew that
                    cleans up before it leaves.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ $site['phone_href'] }}" class="btn-primary">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                        Call {{ $site['phone'] }}
                    </a>
                    <a href="#services" class="btn-ghost-light">
                        See our services
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>

                <ul class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-white/10 pt-7">
                    @foreach ($site['credentials'] as $credential)
                        <li class="flex items-center gap-2 text-sm text-white/65" title="{{ $credential['name'] }}">
                            @include('components.icon', [
                                'name' => 'check',
                                'class' => 'h-4 w-4 text-amber-400',
                            ])
                            {{ $credential['abbr'] }}
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Quote card --}}
            <div
                class="min-w-0 animate-fade-up anim-delay-2 rounded-2xl border border-white/15 bg-ink-800/95 p-6 shadow-lift sm:p-8 lg:border-white/12 lg:bg-ink-900/70 lg:backdrop-blur-md">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-500 text-ink-950">
                        @include('components.icon', ['name' => 'sparkle', 'class' => 'h-5 w-5'])
                    </span>
                    <div>
                        <h2 class="font-display text-xl font-bold !text-white">Get a free estimate</h2>
                        <p class="text-sm text-white/55">We reply the same working day.</p>
                    </div>
                </div>

                <div class="mt-6">
                    @include('components.contact-form', [
                        'variant' => 'dark',
                        'source' => 'contact_home',
                        'submitLabel' => 'Send my request',
                    ])
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ STATS ============================ --}}
    @include('components.trust-bar')

    {{-- ============================ SERVICES ============================ --}}
    <section id="services" class="section">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'Our range of services',
                'title' => 'The repairs a New York facade usually needs',
                'body' =>
                    'Brick lasts for generations, but not on its own. These are the ten repairs our crews run most weeks, on buildings all over the city.',
            ])

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (array_values($site['services']) as $index => $service)
                    @include('components.service-card', ['service' => $service, 'index' => $index])
                @endforeach

                {{-- Closing tile --}}
                <div data-reveal data-reveal-delay="1"
                    class="flex flex-col gap-6 rounded-xl border border-dashed border-clay-500/40 bg-clay-100/50 p-7 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between sm:p-9">
                    <div class="max-w-xl">
                        <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-clay-600 text-white">
                            @include('components.icon', ['name' => 'building', 'class' => 'h-5 w-5'])
                        </span>
                        <h3 class="mt-5 text-lg">Something else on the wall?</h3>
                        <p class="mt-3 text-[15px] leading-relaxed text-ink-600">
                            Lintels, waterproofing, sidewalk sheds, a violation from a facade inspection. If it is
                            masonry, tell us what you are looking at and we will say straight away whether it is our
                            kind of job.
                        </p>
                    </div>
                    <a href="/contact-us" class="btn-clay shrink-0">
                        Ask a mason
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ PROCESS ============================ --}}
    <section class="border-y border-stoneish-200 bg-white">
        <div class="container section">
            <div class="grid gap-14 lg:grid-cols-[minmax(0,380px)_1fr] lg:gap-20">
                <div>
                    @include('components.section-heading', [
                        'eyebrow' => 'How we work',
                        'title' => 'How a job runs, start to finish',
                        'body' =>
                            'Most people call us back because they always knew what was happening next. That counts for as much as the trowel work.',
                        'align' => 'left',
                    ])
                    <a href="#custom-form" class="btn-outline mt-8">
                        Book a free inspection
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>

                <ol class="relative space-y-8 border-l border-stoneish-200 pl-8 sm:pl-10">
                    @foreach ($site['process'] as $index => $step)
                        <li data-reveal data-reveal-delay="{{ $index + 1 }}" class="relative">
                            <span
                                class="absolute -left-[3.05rem] top-0 flex h-9 w-9 items-center justify-center rounded-full border border-stoneish-200 bg-stoneish-50 font-display text-sm font-bold text-clay-600 sm:-left-[3.55rem]">
                                {{ $index + 1 }}
                            </span>
                            <h3 class="text-lg">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-[15px] leading-relaxed text-ink-600">{{ $step['body'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ============================ WORK GALLERY ============================ --}}
    <section id="work" class="section">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'Our works',
                'title' => 'Recent jobs around the city',
                'body' =>
                    'Facades, walls, stoops and chimneys we have brought back. Tap a photo to see it full size.',
            ])

            <div class="mt-14 grid auto-rows-[180px] grid-cols-2 gap-4 sm:auto-rows-[240px] lg:grid-cols-3">
                @foreach ($site['gallery'] as $index => $shot)
                    <button type="button" data-reveal data-reveal-delay="{{ ($index % 4) + 1 }}"
                        data-lightbox-trigger="{{ asset('assets/img/' . $shot['image']) }}"
                        data-lightbox-caption="{{ $shot['caption'] }}"
                        class="group relative overflow-hidden rounded-xl bg-stoneish-200 {{ $index === 0 ? 'lg:col-span-2 lg:row-span-2' : '' }}">
                        {{-- Decorative: the caption below is the accessible name of the button. --}}
                        @include('components.picture', [
                            'src' => $shot['image'],
                            'alt' => '',
                            'sizes' => '(max-width: 1023px) calc(50vw - 1.5rem), 380px',
                            'maxWidth' => 960,
                            'class' =>
                                'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105',
                            'wrapperClass' => 'block h-full w-full',
                        ])
                        <span
                            class="absolute inset-0 bg-gradient-to-t from-ink-950/80 via-ink-950/10 to-transparent opacity-70 transition group-hover:opacity-95"></span>
                        <span class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-2 p-4 text-left">
                            <span class="font-display text-sm font-bold text-white">{{ $shot['caption'] }}</span>
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur transition group-hover:bg-amber-500 group-hover:text-ink-950">
                                @include('components.icon', [
                                    'name' => 'arrow-up-right',
                                    'class' => 'h-4 w-4',
                                ])
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================ ABOUT / CERTIFICATIONS ============================ --}}
    <section id="about" class="bg-ink-950">
        <div class="container grid items-stretch gap-0 lg:grid-cols-2">
            <div class="relative min-h-[320px] lg:min-h-[560px]">
                @include('components.picture', [
                    'src' => 'who-we-are.jpg',
                    'alt' => 'Falcon Brickworks NYC masons at work',
                    'sizes' => '(max-width: 1023px) 100vw, 600px',
                    'maxWidth' => 1280,
                    'class' => 'h-full w-full rounded-xl object-cover lg:rounded-r-none',
                    'wrapperClass' => 'absolute inset-0 block',
                ])
                <div class="absolute inset-0 rounded-xl bg-gradient-to-t from-ink-950/70 to-transparent lg:rounded-r-none">
                </div>
                <div
                    class="absolute bottom-6 left-6 rounded-xl border border-white/15 bg-ink-950/80 px-5 py-4 backdrop-blur">
                    <p class="font-display text-3xl font-extrabold text-amber-400">{{ $site['years'] }}</p>
                    <p class="text-sm text-white/70">years on New York masonry</p>
                </div>
            </div>

            <div class="flex flex-col justify-center py-14 lg:py-20 lg:pl-16">
                @include('components.section-heading', [
                    'eyebrow' => 'Registrations',
                    'title' => 'Registered, licensed and insured',
                    'body' =>
                        'These are the registrations we hold. They are what lets us pull permits, work on a city sidewalk and put a crew on your building legally.',
                    'align' => 'left',
                    'tone' => 'light',
                ])

                <ul class="mt-9 space-y-4">
                    @foreach ($site['credentials'] as $index => $credential)
                        <li data-reveal data-reveal-delay="{{ $index + 1 }}"
                            class="flex items-start gap-4 rounded-xl border border-white/10 bg-white/[0.04] p-4">
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-500/15 text-amber-400">
                                @include('components.icon', ['name' => 'shield', 'class' => 'h-5 w-5'])
                            </span>
                            <div>
                                <p class="font-display font-bold text-white">{{ $credential['abbr'] }}</p>
                                @if ($credential['name'] !== $credential['abbr'])
                                    <p class="mt-0.5 text-sm text-white/60">{{ $credential['name'] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ============================ WHY CHOOSE US ============================ --}}
    <section id="why" class="section bg-stoneish-100">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'Why choose us',
                'title' => 'Why people call us back',
            ])

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($site['why'] as $index => $reason)
                    <article data-reveal data-reveal-delay="{{ $index + 1 }}"
                        class="cv-card group relative overflow-hidden rounded-xl border border-stoneish-200 bg-white shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                        <div class="relative">
                            <div class="aspect-[4/3] overflow-hidden bg-stoneish-200">
                                @include('components.picture', [
                                    'src' => $reason['image'],
                                    'alt' => $reason['title'],
                                    'sizes' => '(max-width: 639px) calc(100vw - 2.5rem), (max-width: 1023px) calc(50vw - 2rem), 280px',
                                    'maxWidth' => 640,
                                    'class' =>
                                        'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105',
                                    'wrapperClass' => 'block h-full w-full',
                                ])
                            </div>
                            <span
                                class="absolute -bottom-5 left-5 flex h-11 w-11 items-center justify-center rounded-lg bg-clay-600 font-display text-lg font-extrabold text-white shadow-card">
                                {{ $index + 1 }}
                            </span>
                        </div>
                        <div class="p-6 pt-9">
                            <h3 class="text-lg">{{ $reason['title'] }}</h3>
                            <p class="mt-2.5 text-[15px] leading-relaxed text-ink-600">{{ $reason['body'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================ TESTIMONIALS ============================ --}}
    <section id="testimonial" class="section bg-white">
        <div class="container grid gap-14 lg:grid-cols-2 lg:items-center lg:gap-20">
            <div class="relative">
                @include('components.picture', [
                    'src' => 'testimonials.jpg',
                    'alt' => 'Completed brick facade restoration',
                    'sizes' => '(max-width: 1023px) calc(100vw - 2.5rem), 560px',
                    'maxWidth' => 1280,
                    'class' => 'aspect-[4/3] w-full rounded-2xl object-cover shadow-lift',
                    'wrapperClass' => 'block',
                ])
                <div
                    class="absolute -bottom-6 -right-2 hidden rounded-xl border border-stoneish-200 bg-white p-5 shadow-lift sm:block lg:-right-6">
                    <div class="flex items-center gap-1 text-amber-500">
                        @for ($i = 0; $i < 5; $i++)
                            @include('components.icon', [
                                'name' => 'star',
                                'class' => 'h-4 w-4 fill-current stroke-0',
                            ])
                        @endfor
                    </div>
                    <p class="mt-2 font-display text-sm font-bold text-ink-950">Reviewed by owners in all five boroughs</p>
                </div>
            </div>

            <div data-slider>
                @include('components.section-heading', [
                    'eyebrow' => 'Reviews',
                    'title' => 'What our customers say',
                    'align' => 'left',
                ])

                <div class="relative mt-9 min-h-[300px] sm:min-h-[260px]">
                    @foreach ($site['testimonials'] as $index => $testimonial)
                        <figure data-slide
                            class="absolute inset-0 translate-y-3 opacity-0 transition duration-500 ease-out"
                            aria-hidden="true">
                            <span class="text-clay-500/25">
                                @include('components.icon', [
                                    'name' => 'quote',
                                    'class' => 'h-9 w-9 fill-current stroke-0',
                                ])
                            </span>
                            <blockquote class="mt-4 text-[17px] leading-relaxed text-ink-700 sm:text-lg">
                                {{ $testimonial['quote'] }}
                            </blockquote>
                            <figcaption class="mt-5 flex items-center gap-3">
                                <span
                                    class="flex h-10 w-10 items-center justify-center rounded-full bg-ink-950 font-display text-sm font-bold text-amber-400">
                                    {{ Str::substr($testimonial['name'], 0, 1) }}
                                </span>
                                <span>
                                    <span
                                        class="block font-display font-bold text-ink-950">{{ $testimonial['name'] }}</span>
                                    <span class="block text-sm text-ink-500">{{ $testimonial['location'] }}</span>
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>

                <div class="mt-6 flex items-center" role="group" aria-label="Choose a testimonial">
                    @foreach ($site['testimonials'] as $index => $testimonial)
                        <button type="button" data-slide-to="{{ $index }}" aria-current="false"
                            class="flex h-11 w-7 items-center justify-center"
                            aria-label="Show testimonial {{ $index + 1 }}">
                            <span data-slide-dot
                                class="h-2.5 w-2.5 rounded-full bg-ink-950/20 transition-all duration-300"></span>
                        </button>
                    @endforeach

                    <span class="ml-auto flex gap-2 pl-3">
                        <button type="button" data-slide-step="-1"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-stoneish-300 text-ink-700 transition hover:border-ink-950 hover:bg-ink-950 hover:text-white"
                            aria-label="Previous testimonial">
                            @include('components.icon', [
                                'name' => 'chevron-right',
                                'class' => 'h-4 w-4 rotate-180',
                            ])
                        </button>
                        <button type="button" data-slide-step="1"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-stoneish-300 text-ink-700 transition hover:border-ink-950 hover:bg-ink-950 hover:text-white"
                            aria-label="Next testimonial">
                            @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4'])
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ FAQ ============================ --}}
    <section id="faq" class="section bg-stoneish-100">
        <div class="container grid gap-12 lg:grid-cols-[minmax(0,360px)_1fr] lg:gap-16">
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'FAQs',
                    'title' => 'Questions we get asked a lot',
                    'body' => 'These come up on almost every first visit.',
                    'align' => 'left',
                ])
                <div class="mt-8 rounded-xl border border-stoneish-200 bg-white p-6">
                    <p class="font-display font-bold text-ink-950">Still not sure what you are looking at?</p>
                    <p class="mt-2 text-[15px] leading-relaxed text-ink-600">Send us a photo of the wall and we will
                        tell you what is going on with it.</p>
                    <a href="{{ $site['phone_href'] }}" class="btn-dark mt-5 w-full">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                        {{ $site['phone'] }}
                    </a>
                </div>
            </div>

            <div data-reveal>
                @include('components.faq-accordion')
            </div>
        </div>
    </section>

    {{-- ============================ CTA ============================ --}}
    @include('components.cta-band', [
        'title' => 'Call us about your brickwork',
        'body' =>
            'Brick is most of what you see walking around New York, and it only stays standing if somebody looks after it. If yours needs work, we would like to be the ones who do it.',
    ])

    {{-- ============================ LIGHTBOX ============================ --}}
    <div id="lightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-ink-950/95 p-4" role="dialog"
        aria-modal="true" aria-label="Project photo">
        <div class="absolute inset-0" data-lightbox-close></div>
        <button type="button" data-lightbox-close
            class="absolute right-4 top-4 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/20 text-white transition hover:bg-white hover:text-ink-950"
            aria-label="Close">
            @include('components.icon', ['name' => 'close', 'class' => 'h-5 w-5'])
        </button>
        <button type="button" data-lightbox-step="-1"
            class="absolute left-4 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/20 text-white transition hover:bg-white hover:text-ink-950"
            aria-label="Previous photo">
            @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-5 w-5 rotate-180'])
        </button>
        <button type="button" data-lightbox-step="1"
            class="absolute right-4 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/20 text-white transition hover:bg-white hover:text-ink-950"
            aria-label="Next photo">
            @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-5 w-5'])
        </button>
        <figure class="relative max-h-full w-full max-w-4xl">
            <img data-lightbox-image src="" alt="" class="max-h-[80vh] w-full rounded-xl object-contain">
            <figcaption data-lightbox-caption class="mt-4 text-center font-display text-sm text-white/70"></figcaption>
        </figure>
    </div>
@endsection
