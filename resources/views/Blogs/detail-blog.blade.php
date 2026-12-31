@extends('components.master-layout')

@section('meta-tags')
    {!! str_replace('>', ">\n", $blog->meta_tags) !!}
    <title>{{ $blog->title }}</title>
@endsection

@push('head')
    @include('components.prose-styles')
@endpush

@section('content')

    <article>
        <header class="relative overflow-hidden bg-ink-950">
            <div class="absolute inset-0" aria-hidden="true">
                {{-- Post image is admin-uploaded, so it has no optimised variants; still a
                     decorative backdrop, so it stays out of the DOM as a background. --}}
                <div class="absolute inset-0 bg-cover bg-center opacity-25"
                    style="background-image:url('/{{ ltrim($blog->image, '/') }}')"></div>
                <div class="absolute inset-0 bg-gradient-to-br from-ink-950 via-ink-950/90 to-ink-900/70"></div>
                <div class="absolute inset-0 bg-brick-course opacity-25"></div>
            </div>

            <div class="container relative pb-14 pt-12 sm:pb-16 sm:pt-16">
                <nav aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[13px] text-white/55">
                        <li><a href="/" class="transition hover:text-amber-400">Home</a></li>
                        <li aria-hidden="true" class="text-white/25">
                            @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-3 w-3'])
                        </li>
                        <li><a href="/blog" class="transition hover:text-amber-400">Blog</a></li>
                    </ol>
                </nav>

                <div class="mt-7 max-w-3xl">
                    <p class="eyebrow-light">
                        <span class="h-px w-6 bg-amber-400"></span>
                        <time datetime="{{ date('Y-m-d', strtotime($blog->created_at)) }}">
                            {{ date('F j, Y', strtotime($blog->created_at)) }}
                        </time>
                    </p>
                    <h1 class="mt-4 !text-white">{{ $blog->title }}</h1>
                </div>
            </div>
        </header>

        <div class="container mt-10 sm:mt-12">
            <img src="/{{ ltrim($blog->image, '/') }}" alt="{{ trim($blog->image_alt) }}"
                title="{{ trim($blog->image_title) }}" decoding="async"
                class="aspect-[16/8] w-full rounded-2xl border border-stoneish-200 object-cover shadow-lift">
        </div>

        <div class="container grid gap-12 py-14 lg:grid-cols-[1fr_minmax(0,320px)] lg:gap-16 lg:py-20">
            <div class="prose prose-lg">
                {!! $blog->body !!}
            </div>

            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-2xl bg-ink-950 p-7 text-white shadow-lift">
                    <p class="eyebrow-light">
                        <span class="h-px w-6 bg-amber-400"></span>
                        Free estimate
                    </p>
                    <p class="mt-4 font-display text-xl font-bold">Seeing this on your own wall?</p>
                    <p class="mt-3 text-sm leading-relaxed text-white/65">
                        We will come out, look at it in person and tell you what it needs. No charge for that.
                    </p>
                    <a href="{{ config('site.phone_href') }}" class="btn-primary mt-6 w-full">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                        {{ config('site.phone') }}
                    </a>
                    <a href="/contact-us" class="btn-ghost-light mt-3 w-full">Request a quote</a>
                </div>

                <nav class="mt-6 rounded-2xl border border-stoneish-200 bg-white p-6" aria-label="Services">
                    <h2 class="font-display text-xs font-bold uppercase tracking-[0.16em] text-ink-500">Our services</h2>
                    <ul class="mt-4 space-y-1">
                        @foreach (config('site.services') as $item)
                            <li>
                                <a href="{{ route($item['route']) }}"
                                    class="flex items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-[15px] text-ink-600 transition hover:bg-stoneish-100 hover:text-ink-950">
                                    {{ $item['title'] }}
                                    @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-3.5 w-3.5 shrink-0 opacity-50'])
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <a href="/blog"
                    class="mt-6 inline-flex items-center gap-2 font-display text-[13px] font-bold uppercase tracking-[0.12em] text-clay-600 transition hover:gap-3">
                    @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 rotate-180'])
                    Back to all posts
                </a>
            </aside>
        </div>
    </article>

    @include('components.cta-band')
@endsection
