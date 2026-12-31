@extends('components.master-layout')

@section('meta-tags')
    <title>Contact Us Today to Get a Free Estimate</title>
    <meta name="description"
        content="Contact Falcon Brickworks NYC for a free quote or to schedule an inspection. Fast response, reliable service, and licensed professionals.">
@endsection

@php

    $site = config('site');

@endphp
@section('content')

    @include('components.page-hero', [
        'eyebrow' => 'Get in touch',
        'title' => 'Tell us about the brickwork',
        'subtitle' =>
            'Call us or send the form and we will book a free look at the wall. Most estimates go out within a working day.',
        'image' => 'img-content-02.jpg',
        'crumbs' => ['Contact Us' => null],
        'ctaHref' => '#custom-form',
    ])

    <section class="section">
        <div class="container grid gap-12 lg:grid-cols-[minmax(0,380px)_1fr] lg:gap-16">

            {{-- Contact details --}}
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'Contact details',
                    'title' => 'Reach the shop directly',
                    'body' =>
                        'Call the shop or send the form, either one works. You will hear back from a person, not an autoresponder.',
                    'align' => 'left',
                ])

                <dl class="mt-9 space-y-4">
                    @php
                        $details = [
                            ['icon' => 'phone', 'label' => 'Phone', 'value' => $site['phone'], 'href' => $site['phone_href']],
                            ['icon' => 'mail', 'label' => 'Email address', 'value' => $site['email'], 'href' => 'mailto:' . $site['email']],
                            ['icon' => 'pin', 'label' => 'Office address', 'value' => $site['address']['full'], 'href' => null],
                            ['icon' => 'clock', 'label' => 'Working hours', 'value' => $site['hours'], 'href' => null],
                        ];
                    @endphp
                    @foreach ($details as $index => $item)
                        <div data-reveal data-reveal-delay="{{ $index + 1 }}"
                            class="flex items-start gap-4 rounded-xl border border-stoneish-200 bg-white p-5 shadow-card">
                            <dt class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-clay-100 text-clay-600">
                                @include('components.icon', ['name' => $item['icon'], 'class' => 'h-5 w-5'])
                                <span class="sr-only">{{ $item['label'] }}</span>
                            </dt>
                            <dd class="min-w-0">
                                <p class="font-display text-[11px] font-bold uppercase tracking-[0.16em] text-ink-500">
                                    {{ $item['label'] }}</p>
                                @if ($item['href'])
                                    <a href="{{ $item['href'] }}"
                                        class="mt-1 block break-words font-display text-[15px] font-bold text-ink-950 transition hover:text-clay-600">{{ $item['value'] }}</a>
                                @else
                                    <p class="mt-1 font-display text-[15px] font-bold text-ink-950">{{ $item['value'] }}
                                    </p>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-6 rounded-xl border border-stoneish-200 bg-white p-6">
                    <h2 class="font-display text-xs font-bold uppercase tracking-[0.16em] text-ink-500">Service area</h2>
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($site['boroughs'] as $borough)
                            <li
                                class="rounded-md border border-stoneish-200 bg-stoneish-100 px-3 py-1.5 text-sm text-ink-700">
                                {{ $borough }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Form --}}
            <div data-reveal class="overflow-hidden rounded-2xl border border-stoneish-200 bg-white shadow-card">
                <div class="border-b border-stoneish-200 bg-stoneish-100 px-7 py-7 sm:px-9">
                    <h2 class="text-2xl sm:text-3xl">Get a free quote</h2>
                    <p class="mt-2.5 text-[15px] leading-relaxed text-ink-600">
                        The more you can tell us about what the wall is doing, the closer the first number will be.
                    </p>
                </div>
                <div class="px-7 py-8 sm:px-9">
                    @include('components.contact-form', ['source' => 'contact_page'])
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-stoneish-200 bg-stoneish-100">
        <div class="container section">
            <div class="grid gap-12 lg:grid-cols-[minmax(0,360px)_1fr] lg:gap-16">
                <div>
                    @include('components.section-heading', [
                        'eyebrow' => 'FAQs',
                        'title' => 'Before you call',
                        'align' => 'left',
                    ])
                </div>
                <div data-reveal>
                    @include('components.faq-accordion')
                </div>
            </div>
        </div>
    </section>

    @include('components.cta-band')
@endsection
