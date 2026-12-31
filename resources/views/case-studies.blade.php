@extends('components.master-layout')

@section('meta-tags')
    <title>Case Studies | Falcon Brickworks NYC</title>
    <meta name="description"
        content="Brick repair and masonry restoration case studies from Falcon Brickworks NYC. Coming soon.">
    {{-- A holding page: nothing here for a search result to land on yet. --}}
    <meta name="robots" content="noindex, follow">
@endsection

@php

    $site = config('site');

@endphp

@section('content')

    <section class="relative overflow-hidden border-b border-paper-200 bg-paper-100">
        <div class="pointer-events-none absolute inset-0 bg-bond-dark opacity-[0.045]" aria-hidden="true"></div>

        <div class="container relative pb-20 pt-8 sm:pb-24 sm:pt-10 lg:pb-28">
            <nav aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] text-coal-500">
                    <li><a href="/" class="transition hover:text-gold-700">Home</a></li>
                    <li aria-hidden="true" class="text-coal-400">/</li>
                    <li>Resources</li>
                    <li aria-hidden="true" class="text-coal-400">/</li>
                    <li><span class="font-medium text-coal-900" aria-current="page">Case Studies</span></li>
                </ol>
            </nav>

            <div class="mx-auto mt-14 max-w-3xl animate-fade-up text-center lg:mt-20">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-gold-200 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-coal-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-gold-500"></span>
                    Coming soon
                </span>
                <h1 class="mt-7 xl:text-[3.5rem]">Case studies are <em>on the way</em></h1>
                <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-coal-600 sm:text-lg">
                    We are writing up a set of recent jobs: what the wall was doing, what we found when we opened it
                    up, and how the repair was carried out. They will be published here.
                </p>

                <div class="mt-9 flex flex-wrap justify-center gap-3">
                    <a href="/contact-us" class="btn-primary">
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
    </section>

    <section class="section">
        <div class="container">
            @include('components.section-heading', [
                'eyebrow' => 'In the meantime',
                'title' => 'Have a look at <em>these</em>',
            ])

            @php
                $links = [
                    ['title' => 'Recent work', 'body' => 'Photos of facades, walls, stoops and chimneys we have brought back.', 'href' => '/#work', 'cta' => 'See the gallery'],
                    ['title' => 'The blog', 'body' => 'How to read a failing joint, when a repair can wait and when it really cannot.', 'href' => '/blog', 'cta' => 'Read the blog'],
                    ['title' => 'Our services', 'body' => 'The ten repairs our crews run most weeks, and what each one involves.', 'href' => '/our-services', 'cta' => 'Browse services'],
                ];
            @endphp
            <div class="mt-14 grid gap-6 md:grid-cols-3">
                @foreach ($links as $index => $item)
                    <a href="{{ $item['href'] }}" data-reveal data-reveal-delay="{{ $index + 1 }}"
                        class="group flex flex-col rounded-3xl border border-paper-200 bg-white p-8 transition duration-300 hover:border-paper-300 hover:shadow-lift">
                        <span class="numeral text-3xl">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-5 transition group-hover:text-gold-700">{{ $item['title'] }}</h3>
                        <span class="mt-3 block flex-1 text-[15px] leading-relaxed text-coal-600">{{ $item['body'] }}</span>
                        <span class="link-arrow mt-7 group-hover:gap-3">
                            {{ $item['cta'] }}
                            @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    @include('components.cta-band')
@endsection
