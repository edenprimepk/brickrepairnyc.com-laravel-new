@extends('components.master-layout')

@section('meta-tags')
    <title>Brick Repair Tips, Guides &amp; Restoration Insights</title>
    <meta name="description"
        content="Explore the blog for expert advice on brick pointing, wall repair, chimney restoration, and more. Stay informed with our latest updates and how-to guides.">
@endsection

@php
    $posts = collect($blogs);
    $featured = $posts->first();
    $rest = $posts->skip(1);

    // Post bodies are WYSIWYG HTML: strip the markup and decode entities so the
    // excerpt reads as plain text rather than "they&rsquo;re".
    $excerpt = function ($html, $length) {
        return Str::limit(trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')), $length);
    };
@endphp

@section('content')

    @include('components.page-hero', [
        'eyebrow' => 'Field notes',
        'title' => 'Brick repair tips, guides & restoration insights',
        'subtitle' =>
            'Notes from the scaffold. How to read a failing joint, when a repair can wait and when it really cannot.',
        'image' => 'img-content-01.jpg',
        'crumbs' => ['Blog' => null],
    ])

    <section class="section">
        <div class="container">

            @if ($posts->isEmpty())
                <div class="mx-auto max-w-lg rounded-2xl border border-stoneish-200 bg-white p-10 text-center shadow-card">
                    <h2 class="text-2xl">No posts published yet</h2>
                    <p class="mt-3 text-[15px] leading-relaxed text-ink-600">
                        We write them between jobs. In the meantime, call and ask us the question directly.
                    </p>
                    <a href="{{ config('site.phone_href') }}" class="btn-clay mt-6">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                        {{ config('site.phone') }}
                    </a>
                </div>
            @else

                {{-- Featured post --}}
                <article data-reveal>
                    <a href="{{ url('blog', ['slug' => $featured->slug]) }}"
                        class="group grid overflow-hidden rounded-2xl border border-stoneish-200 bg-white shadow-card transition duration-300 hover:shadow-lift lg:grid-cols-2">
                    <span class="relative block aspect-[16/10] overflow-hidden bg-stoneish-200 lg:aspect-auto">
                        <img src="/{{ ltrim($featured->image, '/') }}" alt="{{ trim($featured->image_alt) }}"
                            title="{{ trim($featured->image_title) }}" loading="eager" decoding="async"
                            class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                    </span>
                    <span class="flex flex-col justify-center p-7 sm:p-10">
                        <p class="eyebrow">
                            <span class="h-px w-6 bg-clay-600"></span>
                            Latest post
                        </p>
                        <h2 class="mt-4 text-2xl transition group-hover:text-clay-600 sm:text-3xl">{{ $featured->title }}
                        </h2>
                        <span class="mt-4 block text-[15px] leading-relaxed text-ink-600">
                            {{ $excerpt($featured->body, 190) }}
                        </span>
                        <span class="mt-6 flex items-center gap-4 text-sm text-ink-500">
                            <time datetime="{{ date('Y-m-d', strtotime($featured->created_at)) }}">
                                {{ date('M d, Y', strtotime($featured->created_at)) }}
                            </time>
                            <span class="h-1 w-1 rounded-full bg-stoneish-300"></span>
                            <span
                                class="inline-flex items-center gap-2 font-display text-[13px] font-bold uppercase tracking-[0.12em] text-clay-600 transition group-hover:gap-3">
                                Read more
                                @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                            </span>
                        </span>
                    </span>
                    </a>
                </article>

                @if ($rest->isNotEmpty())
                    <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($rest as $index => $blog)
                            <article data-reveal data-reveal-delay="{{ $index % 3 + 1 }}" class="cv-card h-full">
                                <a href="{{ url('blog', ['slug' => $blog->slug]) }}"
                                    class="group flex h-full flex-col overflow-hidden rounded-xl border border-stoneish-200 bg-white shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-lift">
                                <span class="relative block aspect-[16/10] overflow-hidden bg-stoneish-200">
                                    <img src="/{{ ltrim($blog->image, '/') }}" alt="{{ trim($blog->image_alt) }}"
                                        title="{{ trim($blog->image_title) }}" loading="lazy" decoding="async"
                                        class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                                </span>
                                <span class="flex flex-1 flex-col p-6">
                                    <time class="text-xs font-semibold uppercase tracking-wider text-ink-500"
                                        datetime="{{ date('Y-m-d', strtotime($blog->created_at)) }}">
                                        {{ date('M d, Y', strtotime($blog->created_at)) }}
                                    </time>
                                    <h2 class="mt-2.5 text-lg leading-snug transition group-hover:text-clay-600">
                                        {{ $blog->title }}</h2>
                                    <span class="mt-3 block flex-1 text-[15px] leading-relaxed text-ink-600">
                                        {{ $excerpt($blog->body, 120) }}
                                    </span>
                                    <span
                                        class="mt-5 inline-flex items-center gap-2 font-display text-[13px] font-bold uppercase tracking-[0.12em] text-clay-600 transition group-hover:gap-3">
                                        Read more
                                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                                    </span>
                                </span>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>

    @include('components.cta-band')
@endsection
