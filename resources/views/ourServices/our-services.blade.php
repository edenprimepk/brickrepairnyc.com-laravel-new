@extends('components.master-layout')

@section('meta-tags')
    <title>Our All Brick Repair Services</title>
    <meta name="description"
        content="Explore our services including tuckpointing, spot pointing, parapet wall repair, chimney restoration, and more. Get expert brick repairs from trusted local contractors.">
@endsection

@php

    $site = config('site');

@endphp
@section('content')
    @include('components.schema', [
        'data' => \App\Support\Schema::serviceList(
            'Our All Brick Repair Services',
            'Explore our services including tuckpointing, spot pointing, parapet wall repair, chimney restoration, and more. Get expert brick repairs from trusted local contractors.'),
    ])

    @include('components.page-hero', [
        'eyebrow' => 'What we do',
        'title' => 'Brick repair across all five boroughs',
        'subtitle' =>
            'Ten services, one crew. A single open joint or a whole parapet rebuild, either way it starts with a free look at the wall and a written price.',
        'image' => 'image-3.jpg',
        'imageAlt' => 'Arched window in a New York brick facade under repair',
        'crumbs' => ['Services' => null],
    ])

    @include('components.trust-bar')

    <section class="section">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'Our range of services',
                'title' => 'Find the repair <em>your building needs</em>',
                'body' =>
                    'Brick lasts for generations, but only if somebody keeps water out of it. These are the repairs that keep a New York facade sound and looking like it should.',
            ])

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (array_values($site['services']) as $index => $service)
                    @include('components.service-card', [
                        'service' => $service,
                        'index' => $index,
                        'number' => $index + 1,
                    ])
                @endforeach

                {{-- Closing tile: fills the last two cells of the grid. --}}
                <div data-reveal
                    class="relative flex flex-col justify-between gap-8 overflow-hidden rounded-2xl bg-coal-900 p-8 text-white sm:col-span-2 sm:p-10">
                    <div class="pointer-events-none absolute inset-0 bg-bond-light opacity-[0.05]" aria-hidden="true"></div>
                    <div class="relative max-w-xl">
                        <p class="eyebrow-light">Something else?</p>
                        <p class="mt-5 font-display text-3xl font-bold tracking-tight leading-tight sm:text-4xl">Not on the list? Ask
                            anyway.</p>
                        <p class="mt-4 text-base leading-relaxed text-white/70">
                            Lintels, waterproofing, sidewalk sheds, a violation from a facade inspection. If it is
                            masonry, tell us what you are looking at and we will say straight away whether it is our
                            kind of job.
                        </p>
                    </div>
                    <div class="relative flex flex-wrap gap-3">
                        <a href="/contact-us" class="btn-light">
                            Ask a mason
                            @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                        </a>
                        <a href="{{ $site['phone_href'] }}" class="btn-ghost-light">
                            @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                            {{ $site['phone'] }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section border-y border-paper-200 bg-white">
        <div class="container">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                @include('components.section-heading', [
                    'eyebrow' => 'How we work',
                    'title' => 'How a job runs, <em>start to finish</em>',
                    'body' =>
                        'Same process on a single chimney as on a whole facade. You always know what is coming next and what it costs.',
                    'align' => 'left',
                ])
                <a href="/contact-us" class="btn-primary shrink-0 self-start lg:self-auto">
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

    <section class="section">
        <div class="container grid gap-12 lg:grid-cols-[minmax(0,380px)_1fr] lg:gap-20">
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'FAQs',
                    'title' => 'Common questions about <em>brick repair</em>',
                    'align' => 'left',
                ])
            </div>
            <div data-reveal>
                @include('components.faq-accordion')
            </div>
        </div>
    </section>

    @include('components.cta-band')
@endsection
