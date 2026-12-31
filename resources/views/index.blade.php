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
    {{-- The FAQ is marked up here only; the same questions repeat on other pages. --}}
    @include('components.schema', ['data' => \App\Support\Schema::faq()])
    {{-- ============================ HERO ============================ --}}
    <section class="relative overflow-hidden bg-paper-50">
        <div class="pointer-events-none absolute inset-0 bg-bond-dark opacity-[0.045]" aria-hidden="true"></div>

        {{-- Photo panel: large screens only, the estimate card straddles its edge. --}}
        <div class="absolute inset-y-0 right-0 hidden w-[38%] overflow-hidden rounded-bl-[7rem] bg-paper-200 lg:block"
            aria-hidden="true">
            @include('components.picture', [
                'src' => 'image-2.jpg',
                'alt' => '',
                'sizes' => '38vw',
                'maxWidth' => 1280,
                'class' => 'h-full w-full object-cover',
                'wrapperClass' => 'block h-full w-full',
                'loading' => 'eager',
                'fetchpriority' => 'high',
                'desktopOnly' => true,
            ])
            <div class="absolute inset-0 bg-gradient-to-t from-coal-950/55 via-coal-950/5 to-coal-950/25"></div>
        </div>

        <div
            class="container relative grid items-center gap-12 py-12 sm:py-16 lg:grid-cols-[minmax(0,1fr)_minmax(0,430px)] lg:gap-12 lg:py-20 xl:grid-cols-[minmax(0,1fr)_minmax(0,470px)] xl:gap-16">

            <div class="min-w-0 animate-fade-up">
                <p class="eyebrow">Licensed &middot; Bonded &middot; Insured</p>

                <h1 class="mt-6 xl:text-[3.5rem]">
                    Brick restoration by <em>New York's finest</em> masonry crew.
                </h1>

                <p class="mt-7 max-w-xl text-base leading-relaxed text-coal-600 sm:text-lg">
                    For thirty years we have repointed, rebuilt and restored brick all over New York City, from
                    Bronx walk-ups to Brooklyn brownstones. Free estimate, a fixed price in writing, and a crew that
                    cleans up before it leaves.
                </p>

                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="{{ $site['phone_href'] }}" class="btn-primary">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                        Call {{ $site['phone'] }}
                    </a>
                    <a href="#services" class="btn-outline">
                        See our services
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>

                <div class="mt-12 border-t border-paper-300 pt-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-coal-500">Registered with</p>
                    <ul class="mt-4 flex flex-wrap items-center gap-x-7 gap-y-3">
                        @foreach ($site['credentials'] as $credential)
                            <li class="flex items-center gap-2 text-[15px] font-medium text-coal-800"
                                title="{{ $credential['name'] }}">
                                @include('components.icon', ['name' => 'shield', 'class' => 'h-4 w-4 text-gold-700'])
                                {{ $credential['abbr'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Estimate card --}}
            <div
                class="min-w-0 animate-fade-up anim-delay-2 rounded-3xl border border-paper-200 bg-white p-6 shadow-lift sm:p-9">
                <p class="eyebrow">Free estimate</p>
                <h2 class="mt-4 text-[1.75rem] sm:text-3xl lg:text-3xl">Tell us about the wall</h2>
                <p class="mt-2 text-[15px] text-coal-600">We reply the same working day.</p>

                <div class="mt-7">
                    @include('components.contact-form', [
                        'source' => 'contact_home',
                        'submitLabel' => 'Send my request',
                    ])
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ STATS ============================ --}}
    @include('components.trust-bar')

    {{-- ============================ ABOUT / REGISTRATIONS ============================ --}}
    <section id="about" class="section">
        <div class="container grid items-center gap-16 lg:grid-cols-2 lg:gap-20">

            <div data-reveal class="relative mx-auto w-full max-w-md lg:mx-0 lg:max-w-none">
                <div class="photo aspect-[4/5] w-[78%] !rounded-3xl">
                    @include('components.picture', [
                        'src' => 'image-3.jpg',
                        'alt' => 'Arched window in a restored New York brick facade',
                        'sizes' => '(max-width: 479px) 72vw, (max-width: 1023px) 340px, 440px',
                        'maxWidth' => 960,
                        'class' => 'h-full w-full object-cover',
                        'wrapperClass' => 'block h-full w-full',
                    ])
                </div>
                <div class="absolute bottom-8 right-0 w-[46%] overflow-hidden rounded-2xl border-[6px] border-paper-50 bg-paper-200 shadow-lift">
                    @include('components.picture', [
                        'src' => 'who-we-are.jpg',
                        'alt' => 'Falcon Brickworks NYC masons at work',
                        'sizes' => '(max-width: 1023px) 200px, 260px',
                        'maxWidth' => 640,
                        'class' => 'aspect-square w-full object-cover',
                        'wrapperClass' => 'block',
                    ])
                </div>
                <div
                    class="absolute right-[6%] top-[8%] flex h-28 w-28 flex-col items-center justify-center rounded-full bg-gold-500 text-center text-coal-950 shadow-lift sm:h-32 sm:w-32">
                    <span class="font-display text-4xl font-bold leading-none tracking-tight sm:text-[2.75rem]">{{ $site['years'] }}</span>
                    <span class="mt-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-coal-950/80">years in NYC</span>
                </div>
            </div>

            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'Registrations',
                    'title' => 'Registered, licensed <em>and insured</em>',
                    'body' =>
                        'These are the registrations we hold. They are what lets us pull permits, work on a city sidewalk and put a crew on your building legally.',
                    'align' => 'left',
                ])

                <ul class="mt-10 grid gap-x-8 sm:grid-cols-2">
                    @foreach ($site['credentials'] as $index => $credential)
                        <li data-reveal data-reveal-delay="{{ $index + 1 }}"
                            class="flex items-start gap-4 border-t border-paper-300 py-5">
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-50 text-gold-700">
                                @include('components.icon', ['name' => 'shield', 'class' => 'h-5 w-5'])
                            </span>
                            <div>
                                <p class="font-display text-lg font-semibold text-coal-900">{{ $credential['abbr'] }}</p>
                                @if ($credential['name'] !== $credential['abbr'])
                                    <p class="mt-0.5 text-sm leading-snug text-coal-600">{{ $credential['name'] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>

                <a href="/about-us" class="link-arrow mt-6">
                    More about the company
                    @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                </a>
            </div>
        </div>
    </section>

    {{-- ============================ SERVICES ============================ --}}
    <section id="services" class="section border-y border-paper-200 bg-white">
        <div class="container">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                @include('components.section-heading', [
                    'eyebrow' => 'Our range of services',
                    'title' => 'The repairs a New York facade <em>usually needs</em>',
                    'body' =>
                        'Brick lasts for generations, but not on its own. These are the ten repairs our crews run most weeks, on buildings all over the city.',
                    'align' => 'left',
                ])
                <a href="{{ url('our-services') }}" class="btn-outline shrink-0 self-start lg:self-auto">
                    All services
                    @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                </a>
            </div>

            {{-- Index of the catalogue: one row per service, each row one link. --}}
            <ul class="mt-14 grid border-t border-paper-300 lg:grid-cols-2 lg:gap-x-16">
                @foreach (array_values($site['services']) as $index => $service)
                    <li data-reveal class="cv-row border-b border-paper-300">
                        <a href="{{ route($service['route']) }}" class="group flex items-center gap-5 py-5 sm:gap-6">
                            <span class="block h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-paper-200 sm:h-24 sm:w-24">
                                @include('components.picture', [
                                    'src' => $service['image'],
                                    'alt' => '',
                                    'sizes' => '96px',
                                    'maxWidth' => 400,
                                    'class' =>
                                        'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-110',
                                    'wrapperClass' => 'block h-full w-full',
                                ])
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-gold-700">No.
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="mt-0.5 transition group-hover:text-gold-700">{{ $service['title'] }}</h3>
                                <span class="mt-1.5 line-clamp-2 text-[15px] leading-relaxed text-coal-600">
                                    {{ $service['summary'] }}</span>
                            </span>
                            <span
                                class="hidden h-11 w-11 shrink-0 items-center justify-center rounded-full border border-paper-300 text-coal-700 transition group-hover:border-gold-500 group-hover:bg-gold-500 group-hover:text-coal-950 sm:flex">
                                @include('components.icon', ['name' => 'arrow-up-right', 'class' => 'h-4 w-4'])
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Closing tile --}}
            <div data-reveal
                class="mt-12 flex flex-col gap-7 rounded-3xl bg-paper-100 p-7 sm:p-10 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <h3 class="text-2xl sm:text-[1.75rem]">Something else on the wall?</h3>
                    <p class="mt-3 text-base leading-relaxed text-coal-600">
                        Lintels, waterproofing, sidewalk sheds, a violation from a facade inspection. If it is
                        masonry, tell us what you are looking at and we will say straight away whether it is our
                        kind of job.
                    </p>
                </div>
                <a href="/contact-us" class="btn-dark shrink-0 self-start lg:self-auto">
                    Ask a mason
                    @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                </a>
            </div>
        </div>
    </section>

    {{-- ============================ PROCESS ============================ --}}
    <section class="section bg-paper-100">
        <div class="container">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                @include('components.section-heading', [
                    'eyebrow' => 'How we work',
                    'title' => 'How a job runs, <em>start to finish</em>',
                    'body' =>
                        'Most people call us back because they always knew what was happening next. That counts for as much as the trowel work.',
                    'align' => 'left',
                ])
                <a href="#custom-form" class="btn-primary shrink-0 self-start lg:self-auto">
                    Book a free inspection
                    @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                </a>
            </div>

            <ol class="mt-14 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($site['process'] as $index => $step)
                    <li data-reveal data-reveal-delay="{{ $index + 1 }}" class="border-t-2 border-coal-900 pt-6">
                        <span class="numeral text-5xl">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-5">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-[15px] leading-relaxed text-coal-600">{{ $step['body'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ============================ WORK GALLERY ============================ --}}
    <section id="work" class="section">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'Our works',
                'title' => 'Recent jobs <em>around the city</em>',
                'body' =>
                    'Facades, walls, stoops and chimneys we have brought back. Tap a photo to see it full size.',
            ])

            @php
                // Six shots on a four-column grid: one large, one wide, two wide closers.
                $spans = [0 => 'col-span-2 row-span-2', 3 => 'col-span-2', 4 => 'lg:col-span-2', 5 => 'lg:col-span-2'];
            @endphp
            <div class="mt-14 grid auto-rows-[160px] grid-cols-2 gap-3 sm:auto-rows-[220px] sm:gap-4 lg:grid-cols-4">
                @foreach ($site['gallery'] as $index => $shot)
                    <button type="button" data-reveal data-reveal-delay="{{ ($index % 4) + 1 }}"
                        data-lightbox-trigger="{{ asset('assets/img/' . $shot['image']) }}"
                        data-lightbox-caption="{{ $shot['caption'] }}"
                        class="group relative overflow-hidden rounded-2xl bg-paper-200 {{ $spans[$index] ?? '' }}">
                        {{-- Decorative: the caption below is the accessible name of the button. --}}
                        @include('components.picture', [
                            'src' => $shot['image'],
                            'alt' => '',
                            'sizes' => '(max-width: 1023px) calc(100vw - 2.5rem), 600px',
                            'maxWidth' => 960,
                            'class' =>
                                'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105',
                            'wrapperClass' => 'block h-full w-full',
                        ])
                        <span
                            class="absolute inset-x-2.5 bottom-2.5 flex items-center justify-between gap-2 rounded-full bg-white/95 px-3.5 py-2 text-left sm:inset-x-3 sm:bottom-3 sm:py-1.5 sm:pl-4 sm:pr-1.5 shadow-soft backdrop-blur transition duration-300 lg:translate-y-2 lg:opacity-0 lg:group-hover:translate-y-0 lg:group-hover:opacity-100 lg:group-focus-visible:translate-y-0 lg:group-focus-visible:opacity-100">
                            <span class="truncate text-sm font-semibold text-coal-900">{{ $shot['caption'] }}</span>
                            <span
                                class="hidden h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gold-500 text-coal-950 sm:flex">
                                @include('components.icon', ['name' => 'arrow-up-right', 'class' => 'h-4 w-4'])
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================ WHY CHOOSE US ============================ --}}
    <section id="why" class="section border-y border-paper-200 bg-white">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'Why choose us',
                'title' => 'Why people <em>call us back</em>',
            ])

            <div class="mt-14 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($site['why'] as $index => $reason)
                    <article data-reveal data-reveal-delay="{{ $index + 1 }}" class="cv-card group flex gap-5 sm:block">
                        <div class="photo aspect-[4/5] w-28 shrink-0 self-start sm:aspect-[4/3] sm:w-full lg:aspect-[4/5]">
                            @include('components.picture', [
                                'src' => $reason['image'],
                                'alt' => $reason['title'],
                                'sizes' => '(max-width: 639px) 112px, (max-width: 1023px) calc(50vw - 2.5rem), 280px',
                                'maxWidth' => 640,
                                'class' =>
                                    'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105',
                                'wrapperClass' => 'block h-full w-full',
                            ])
                        </div>
                        <div class="sm:mt-7">
                            <span class="numeral text-2xl">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-2">{{ $reason['title'] }}</h3>
                            <p class="mt-2.5 text-[15px] leading-relaxed text-coal-600">{{ $reason['body'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================ TESTIMONIALS ============================ --}}
    @include('components.reviews')

    {{-- ============================ FAQ ============================ --}}
    <section id="faq" class="section">
        <div class="container grid gap-12 lg:grid-cols-[minmax(0,380px)_1fr] lg:gap-20">
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'FAQs',
                    'title' => 'Questions we get <em>asked a lot</em>',
                    'body' => 'These come up on almost every first visit.',
                    'align' => 'left',
                ])
                <div class="mt-9 rounded-3xl border border-paper-200 bg-white p-7">
                    <p class="font-display text-xl font-semibold text-coal-900">Still not sure what you are looking at?</p>
                    <p class="mt-2.5 text-[15px] leading-relaxed text-coal-600">Send us a photo of the wall and we will
                        tell you what is going on with it.</p>
                    <a href="{{ $site['phone_href'] }}" class="btn-dark mt-6 w-full">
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
    @include('components.lightbox')
@endsection
