@extends('components.master-layout')

@section('meta-tags')
    {!! str_replace('>', ">\n", $blog->meta_tags) !!}
    <title>{{ $blog->title }}</title>
@endsection

@push('head')
    @include('components.prose-styles')
@endpush

@section('content')
    @include('components.schema', ['data' => \App\Support\Schema::blogPosting($blog)])
    @include('components.schema', [
        'data' => \App\Support\Schema::breadcrumbs(['Blog' => '/blog', $blog->title => null]),
    ])

    <article>
        <header class="relative overflow-hidden border-b border-paper-200 bg-paper-100">
            <div class="pointer-events-none absolute inset-0 bg-bond-dark opacity-[0.045]" aria-hidden="true"></div>

            <div class="container relative max-w-4xl pb-14 pt-8 text-center sm:pb-16 sm:pt-10">
                <nav aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-[13px] text-coal-500">
                        <li><a href="/" class="transition hover:text-gold-700">Home</a></li>
                        <li aria-hidden="true" class="text-coal-400">/</li>
                        <li><a href="/blog" class="transition hover:text-gold-700">Blog</a></li>
                    </ol>
                </nav>

                <div class="mt-10 animate-fade-up lg:mt-12">
                    <p class="eyebrow">
                        <time datetime="{{ date('Y-m-d', strtotime($blog->created_at)) }}">
                            {{ date('F j, Y', strtotime($blog->created_at)) }}
                        </time>
                    </p>
                    <h1 class="mt-5 text-[2.1rem] sm:text-5xl lg:text-[3.25rem]">{{ $blog->title }}</h1>
                </div>
            </div>
        </header>

        <div class="container mt-10 sm:mt-14">
            <img src="/{{ ltrim($blog->image, '/') }}" alt="{{ trim($blog->image_alt) }}"
                title="{{ trim($blog->image_title) }}" decoding="async"
                class="aspect-[16/8] w-full rounded-3xl border border-paper-200 object-cover">
        </div>

        <div class="container grid gap-14 py-14 lg:grid-cols-[minmax(0,1fr)_minmax(0,340px)] lg:gap-20 lg:py-20">
            <div class="prose prose-lg min-w-0">
                {!! $blog->body !!}
            </div>

            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div class="relative overflow-hidden rounded-3xl bg-coal-900 p-8 text-white">
                    <div class="pointer-events-none absolute inset-0 bg-bond-light opacity-[0.05]" aria-hidden="true"></div>
                    <div class="relative">
                        <p class="eyebrow-light">Free estimate</p>
                        <p class="mt-5 font-display text-[1.75rem] font-bold tracking-tight leading-tight">Seeing this on your own wall?</p>
                        <p class="mt-4 text-[15px] leading-relaxed text-white/70">
                            We will come out, look at it in person and tell you what it needs. No charge for that.
                        </p>
                        <a href="{{ config('site.phone_href') }}" class="btn-light mt-7 w-full">
                            @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4 text-gold-700'])
                            {{ config('site.phone') }}
                        </a>
                        <a href="/contact-us" class="btn-ghost-light mt-3 w-full">Request a quote</a>
                    </div>
                </div>

                <nav class="mt-6 rounded-3xl border border-paper-200 bg-white p-6" aria-label="Services">
                    <h2 class="px-3 font-sans text-xs font-semibold uppercase tracking-[0.2em] text-coal-500">Our services</h2>
                    <ul class="mt-4">
                        @foreach (config('site.services') as $item)
                            <li>
                                <a href="{{ route($item['route']) }}"
                                    class="flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-[15px] text-coal-600 transition hover:bg-paper-100 hover:text-coal-900">
                                    {{ $item['title'] }}
                                    @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-3.5 w-3.5 shrink-0 opacity-50'])
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <a href="/blog" class="link-arrow mt-6 px-3">
                    @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 rotate-180'])
                    Back to all posts
                </a>
            </aside>
        </div>
    </article>

    @include('components.cta-band')
@endsection
