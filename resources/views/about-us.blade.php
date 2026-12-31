@extends('components.master-layout')

@section('meta-tags')
    <title>About Falcon Brickworks NYC | Brick Repair &amp; Masonry Contractor</title>
    <meta name="description"
        content="Falcon Brickworks NYC is a licensed, bonded and insured masonry contractor with 30+ years of brick repair and restoration work across all five boroughs of New York City.">
@endsection

@section('og-tags')
    <meta property="og:type" content="website" />
    <meta property="og:title" content="About Falcon Brickworks NYC | Brick Repair &amp; Masonry Contractor" />
    <meta property="og:description"
        content="Falcon Brickworks NYC is a licensed, bonded and insured masonry contractor with 30+ years of brick repair and restoration work across all five boroughs of New York City." />
    <meta property="og:url" content="{{ url('about-us') }}" />
    <meta property="og:site_name" content="Falcon Brickworks NYC" />
    <meta property="og:image" content="{{ asset('assets/img/who-we-are.jpg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection

@php

    $site = config('site');

@endphp

@section('content')
    @include('components.schema', [
        'data' => \App\Support\Schema::page(
            'AboutPage',
            'About Falcon Brickworks NYC | Brick Repair & Masonry Contractor',
            'Falcon Brickworks NYC is a licensed, bonded and insured masonry contractor with 30+ years of brick repair and restoration work across all five boroughs of New York City.'),
    ])

    @include('components.page-hero', [
        'eyebrow' => 'About us',
        'title' => 'A masonry crew that only does masonry',
        'subtitle' =>
            'Falcon Brickworks NYC has spent more than thirty years repointing, rebuilding and restoring brick across New York City. Licensed, bonded and insured, and registered with the city agencies a job on your building needs.',
        'image' => 'choose-2.jpg',
        'imageAlt' => 'Masons working from ladders on a brick row house',
        'crumbs' => ['About Us' => null],
    ])

    @include('components.trust-bar')

    {{-- ============================ WHO WE ARE ============================ --}}
    <section class="section">
        <div class="container grid items-center gap-16 lg:grid-cols-2 lg:gap-20">
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'Who we are',
                    'title' => 'Thirty years on <em>New York brick</em>',
                    'align' => 'left',
                ])
                <div data-reveal class="mt-7 space-y-5 text-base leading-[1.75] text-coal-600 sm:text-[17px]">
                    <p>
                        We are a brick repair and masonry restoration company based in the Bronx, working in all five
                        boroughs. Brownstones, walk-ups, row houses and commercial buildings: if it is built of brick
                        and it is in New York City, it is the kind of building our crews are on most weeks.
                    </p>
                    <p>
                        Our masons do brickwork and not much else. That focus is why we can usually tell you what is
                        happening to a wall before we open anything up, and why the repair we leave behind is matched
                        to the brick and mortar that were already there.
                    </p>
                    <p>
                        Every job starts the same way. We come out, look at the wall with you, and put the scope and
                        the price in writing before anyone picks up a tool.
                    </p>
                </div>
                <div data-reveal class="mt-9 flex flex-wrap gap-3">
                    <a href="/contact-us" class="btn-primary">
                        Book a free inspection
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                    <a href="/our-services" class="btn-outline">See our services</a>
                </div>
            </div>

            <div data-reveal class="grid grid-cols-2 gap-4 sm:gap-5">
                <div class="photo aspect-[3/4]">
                    @include('components.picture', [
                        'src' => 'choose-4.jpg',
                        'alt' => 'Brick wall of a New York row house, seen along its length',
                        'sizes' => '(max-width: 1023px) calc(50vw - 2rem), 280px',
                        'maxWidth' => 640,
                        'class' => 'h-full w-full object-cover',
                        'wrapperClass' => 'block h-full w-full',
                    ])
                </div>
                <div class="mt-12 space-y-4 sm:space-y-5">
                    <div class="overflow-hidden rounded-2xl bg-paper-200">
                        @include('components.picture', [
                            'src' => 'who-we-are.jpg',
                            'alt' => 'Repaired brickwork below a window on a New York building',
                            'sizes' => '(max-width: 1023px) calc(50vw - 2rem), 280px',
                            'maxWidth' => 640,
                            'class' => 'aspect-[4/3] w-full object-cover',
                            'wrapperClass' => 'block',
                        ])
                    </div>
                    <div class="rounded-2xl bg-gold-500 p-6 text-coal-950">
                        <p class="font-display text-5xl font-bold leading-none tracking-tight">{{ $site['years'] }}</p>
                        <p class="mt-3 text-sm font-medium leading-snug text-coal-950/80">years of pointing, rebuilding and restoring
                            brick in New York City</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ WHAT WE STAND FOR ============================ --}}
    <section class="section border-y border-paper-200 bg-white">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'How we do business',
                'title' => 'Why people <em>call us back</em>',
                'body' => 'Four things we hold to on every job, whatever the size of it.',
            ])

            <ol class="mt-14 grid gap-x-12 border-t border-paper-300 md:grid-cols-2">
                @foreach ($site['why'] as $index => $reason)
                    <li data-reveal data-reveal-delay="{{ $index % 2 + 1 }}"
                        class="flex items-start gap-6 border-b border-paper-300 py-8">
                        <span class="numeral w-12 shrink-0 text-4xl">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3>{{ $reason['title'] }}</h3>
                            <p class="mt-2.5 text-base leading-relaxed text-coal-600">{{ $reason['body'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ============================ REGISTRATIONS + AREA ============================ --}}
    <section class="section bg-paper-100">
        <div class="container grid gap-16 lg:grid-cols-2 lg:gap-20">
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'Registrations',
                    'title' => 'Registered, licensed <em>and insured</em>',
                    'body' =>
                        'These are the registrations we hold. They are what lets us pull permits, work on a city sidewalk and put a crew on your building legally.',
                    'align' => 'left',
                ])
                <ul class="mt-9 grid gap-4 sm:grid-cols-2">
                    @foreach ($site['credentials'] as $index => $credential)
                        <li data-reveal data-reveal-delay="{{ $index % 2 + 1 }}"
                            class="flex items-start gap-4 rounded-2xl border border-paper-200 bg-white p-5">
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
            </div>

            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'Service area',
                    'title' => 'All five <em>boroughs</em>',
                    'body' => 'One shop in the Bronx, crews across the city. The inspection and the estimate are free wherever the building is.',
                    'align' => 'left',
                ])
                <ul data-reveal class="mt-9 border-t border-paper-300">
                    @foreach ($site['boroughs'] as $borough)
                        <li class="flex items-center justify-between border-b border-paper-300 py-4">
                            <span class="font-display text-xl font-bold tracking-tight text-coal-900">{{ $borough }}</span>
                            @include('components.icon', ['name' => 'pin', 'class' => 'h-5 w-5 text-gold-700'])
                        </li>
                    @endforeach
                </ul>
                <dl data-reveal class="mt-7 space-y-2 text-[15px] text-coal-600">
                    <div class="flex gap-2">
                        <dt class="font-medium text-coal-900">Shop:</dt>
                        <dd>{{ $site['address']['full'] }}</dd>
                    </div>
                    <div class="flex gap-2">
                        <dt class="font-medium text-coal-900">Hours:</dt>
                        <dd>{{ $site['hours'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    {{-- ============================ PROCESS ============================ --}}
    <section class="section">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'How we work',
                'title' => 'How a job runs, <em>start to finish</em>',
                'body' =>
                    'Same process on a single chimney as on a whole facade. You always know what is coming next and what it costs.',
            ])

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

    {{-- ============================ REVIEWS ============================ --}}
    <div class="border-t border-paper-200">
        @include('components.reviews', ['surface' => 'bg-white'])
    </div>

    @include('components.cta-band', [
        'surface' => 'bg-white',
        'title' => 'Have us look at your building',
        'body' =>
            'Call the shop or send a few details. We will come and look at it, tell you what is failing and give you a fixed price in writing.',
    ])
@endsection
