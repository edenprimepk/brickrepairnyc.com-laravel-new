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
    @include('components.schema', [
        'data' => \App\Support\Schema::page(
            'ContactPage',
            'Contact Us Today to Get a Free Estimate',
            'Contact Falcon Brickworks NYC for a free quote or to schedule an inspection. Fast response, reliable service, and licensed professionals.'),
    ])

    @include('components.page-hero', [
        'eyebrow' => 'Get in touch',
        'title' => 'Tell us about the brickwork',
        'subtitle' =>
            'Call us or send the form and we will book a free look at the wall. Most estimates go out within a working day.',
        'image' => 'image-2.jpg',
        'crumbs' => ['Contact Us' => null],
        'ctaHref' => '#custom-form',
    ])

    <section class="section">
        <div class="container grid gap-14 lg:grid-cols-[minmax(0,400px)_1fr] lg:gap-20">

            {{-- Contact details --}}
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'Contact details',
                    'title' => 'Reach the shop <em>directly</em>',
                    'body' =>
                        'Call the shop or send the form, either one works. You will hear back from a person, not an autoresponder.',
                    'align' => 'left',
                ])

                <dl class="mt-10 border-t border-paper-300">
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
                            class="flex items-start gap-5 border-b border-paper-300 py-6">
                            <span
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gold-50 text-gold-700">
                                @include('components.icon', ['name' => $item['icon'], 'class' => 'h-5 w-5'])
                            </span>
                            <div class="min-w-0">
                                <dt class="text-xs font-semibold uppercase tracking-[0.18em] text-coal-500">
                                    {{ $item['label'] }}</dt>
                                <dd class="mt-1.5 break-words text-[17px] font-semibold text-coal-900">
                                    @if ($item['href'])
                                        <a href="{{ $item['href'] }}"
                                            class="transition hover:text-gold-700">{{ $item['value'] }}</a>
                                    @else
                                        {{ $item['value'] }}
                                    @endif
                                </dd>
                            </div>
                        </div>
                    @endforeach
                </dl>

                <div data-reveal class="mt-8">
                    <h2 class="font-sans text-xs font-semibold uppercase tracking-[0.18em] text-coal-500">Service area</h2>
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($site['boroughs'] as $borough)
                            <li
                                class="rounded-full border border-paper-300 bg-white px-4 py-1.5 text-sm font-medium text-coal-700">
                                {{ $borough }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Form --}}
            <div data-reveal class="rounded-3xl border border-paper-200 bg-white p-6 shadow-soft sm:p-10">
                <p class="eyebrow">Free estimate</p>
                <h2 class="mt-5 text-[1.75rem] sm:text-3xl lg:text-[2rem]">Get a free quote</h2>
                <p class="mt-3 text-base leading-relaxed text-coal-600">
                    The more you can tell us about what the wall is doing, the closer the first number will be.
                </p>
                <div class="mt-8 border-t border-paper-200 pt-8">
                    @include('components.contact-form', ['source' => 'contact_page'])
                </div>
            </div>
        </div>
    </section>

    <section class="section border-t border-paper-200 bg-white">
        <div class="container grid gap-12 lg:grid-cols-[minmax(0,380px)_1fr] lg:gap-20">
            <div>
                @include('components.section-heading', [
                    'eyebrow' => 'FAQs',
                    'title' => 'Before <em>you call</em>',
                    'align' => 'left',
                ])
            </div>
            <div data-reveal>
                @include('components.faq-accordion')
            </div>
        </div>
    </section>

    @include('components.cta-band', ['surface' => 'bg-white'])
@endsection
