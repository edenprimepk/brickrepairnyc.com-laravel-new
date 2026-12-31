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
    @include('components.schema', [
        'data' => \App\Support\Schema::blog(
            $posts,
            'Brick Repair Tips, Guides & Restoration Insights',
            'Explore the blog for expert advice on brick pointing, wall repair, chimney restoration, and more. Stay informed with our latest updates and how-to guides.'),
    ])

    @include('components.page-hero', [
        'eyebrow' => 'Field notes',
        'title' => 'Brick repair tips, guides & restoration insights',
        'subtitle' =>
            'Notes from the scaffold. How to read a failing joint, when a repair can wait and when it really cannot.',
        'image' => 'choose-4.jpg',
        'crumbs' => ['Resources' => null, 'Blog' => null],
    ])

    <section class="section">
        <div class="container">

            @if ($posts->isEmpty())
                <div class="mx-auto max-w-lg rounded-3xl border border-paper-200 bg-white p-10 text-center shadow-soft">
                    <h2 class="text-2xl sm:text-3xl lg:text-3xl">No posts published yet</h2>
                    <p class="mt-4 text-base leading-relaxed text-coal-600">
                        We write them between jobs. In the meantime, call and ask us the question directly.
                    </p>
                    <a href="{{ config('site.phone_href') }}" class="btn-primary mt-7">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                        {{ config('site.phone') }}
                    </a>
                </div>
            @else

                {{-- Featured post --}}
                <article data-reveal>
                    <a href="{{ url('blog', ['slug' => $featured->slug]) }}"
                        class="group grid gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] lg:items-center lg:gap-14">
                        <span class="relative block aspect-[16/10] overflow-hidden rounded-3xl bg-paper-200">
                            <img src="/{{ ltrim($featured->image, '/') }}" alt="{{ trim($featured->image_alt) }}"
                                title="{{ trim($featured->image_title) }}" loading="eager" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                        </span>
                        <span class="block">
                            <span class="eyebrow">Latest post</span>
                            <h2 class="mt-5 transition group-hover:text-gold-700">{{ $featured->title }}</h2>
                            <span class="mt-5 block text-base leading-relaxed text-coal-600 sm:text-[17px]">
                                {{ $excerpt($featured->body, 190) }}
                            </span>
                            <span class="mt-7 flex items-center gap-5 border-t border-paper-300 pt-6 text-sm text-coal-600">
                                <time datetime="{{ date('Y-m-d', strtotime($featured->created_at)) }}">
                                    {{ date('M d, Y', strtotime($featured->created_at)) }}
                                </time>
                                <span class="link-arrow ml-auto group-hover:gap-3">
                                    Read the post
                                    @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                                </span>
                            </span>
                        </span>
                    </a>
                </article>

                @if ($rest->isNotEmpty())
                    <div class="mt-16 grid gap-x-6 gap-y-12 border-t border-paper-300 pt-16 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($rest as $index => $blog)
                            <article data-reveal data-reveal-delay="{{ $index % 3 + 1 }}" class="cv-card h-full">
                                <a href="{{ url('blog', ['slug' => $blog->slug]) }}" class="group flex h-full flex-col">
                                    <span class="relative block aspect-[16/10] overflow-hidden rounded-2xl bg-paper-200">
                                        <img src="/{{ ltrim($blog->image, '/') }}" alt="{{ trim($blog->image_alt) }}"
                                            title="{{ trim($blog->image_title) }}" loading="lazy" decoding="async"
                                            class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                                    </span>
                                    <span class="flex flex-1 flex-col pt-6">
                                        <time class="text-xs font-semibold uppercase tracking-[0.18em] text-gold-700"
                                            datetime="{{ date('Y-m-d', strtotime($blog->created_at)) }}">
                                            {{ date('M d, Y', strtotime($blog->created_at)) }}
                                        </time>
                                        <h2 class="mt-3 text-xl font-semibold leading-snug transition group-hover:text-gold-700 sm:text-[1.375rem] lg:text-[1.375rem]">
                                            {{ $blog->title }}</h2>
                                        <span class="mt-3 block flex-1 text-[15px] leading-relaxed text-coal-600">
                                            {{ $excerpt($blog->body, 120) }}
                                        </span>
                                        <span class="link-arrow mt-5 group-hover:gap-3">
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
