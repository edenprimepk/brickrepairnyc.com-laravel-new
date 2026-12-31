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

    @include('components.page-hero', [
        'eyebrow' => 'What we do',
        'title' => 'Brick repair across all five boroughs',
        'subtitle' =>
            'Ten services, one crew. A single open joint or a whole parapet rebuild, either way it starts with a free look at the wall and a written price.',
        'image' => 'img-header.jpg',
        'crumbs' => ['Services' => null],
    ])

    @include('components.trust-bar')

    <section class="section">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'Our range of services',
                'title' => 'Find the repair your building needs',
                'body' =>
                    'Brick lasts for generations, but only if somebody keeps water out of it. These are the repairs that keep a New York facade sound and looking like it should.',
            ])

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (array_values($site['services']) as $index => $service)
                    @include('components.service-card', ['service' => $service, 'index' => $index])
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-stoneish-200 bg-white">
        <div class="container section">
            <div class="grid gap-14 lg:grid-cols-[minmax(0,380px)_1fr] lg:gap-20">
                <div>
                    @include('components.section-heading', [
                        'eyebrow' => 'How we work',
                        'title' => 'How a job runs, start to finish',
                        'body' =>
                            'Same process on a single chimney as on a whole facade. You always know what is coming next and what it costs.',
                        'align' => 'left',
                    ])
                    <a href="/contact-us" class="btn-outline mt-8">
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

    <section class="section bg-stoneish-100">
        <div class="container grid gap-12 lg:grid-cols-[minmax(0,360px)_1fr] lg:gap-16">
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'FAQs',
                    'title' => 'Common questions about brick repair',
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
