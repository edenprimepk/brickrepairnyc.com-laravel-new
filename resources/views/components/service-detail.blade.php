@php
    $site = config('site');
    $related = collect($site['services'])
        ->reject(fn($item) => $item['slug'] === $service['slug'])
        ->take(3);
@endphp

@include('components.schema', ['data' => \App\Support\Schema::service($service)])

@include('components.page-hero', [
    'eyebrow' => 'Masonry service',
    'title' => $service['h1'],
    'subtitle' => $service['summary'],
    'image' => $service['image'],
    'imageAlt' => $service['alt'],
    'crumbs' => ['Services' => url('our-services'), $service['title'] => null],
    'ctaHref' => '#custom-form',
])

<section class="section">
    <div class="container grid gap-14 lg:grid-cols-[minmax(0,1fr)_minmax(0,360px)] lg:gap-20">

        {{-- Main column --}}
        <div class="min-w-0">
            {{-- The hero photo only exists on large screens; this is its small-screen stand-in. --}}
            <figure class="mb-10 overflow-hidden rounded-2xl bg-paper-200 lg:hidden">
                @include('components.picture', [
                    'src' => $service['image'],
                    'alt' => $service['alt'],
                    'sizes' => 'calc(100vw - 2.5rem)',
                    'maxWidth' => 960,
                    'class' => 'aspect-[16/10] w-full object-cover',
                    'wrapperClass' => 'block',
                ])
            </figure>

            <div data-reveal>
                <p class="eyebrow">Overview</p>
                <h2 class="mt-5">{{ $service['title'] }} in <em>New York City</em></h2>
                <p class="mt-6 text-base leading-[1.75] text-coal-600 sm:text-lg sm:leading-[1.75]">{{ $service['body'] }}</p>
            </div>

            {{-- What the job includes --}}
            <div data-reveal class="mt-14">
                <h2 class="text-2xl sm:text-3xl lg:text-3xl">What the job includes</h2>
                <ol class="mt-7 border-t border-paper-300">
                    @foreach ($service['highlights'] as $index => $highlight)
                        <li class="flex items-baseline gap-6 border-b border-paper-300 py-6">
                            <span class="numeral w-10 shrink-0 text-3xl">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-[17px] leading-relaxed text-coal-800">{{ $highlight }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Process --}}
            <div data-reveal class="mt-14">
                <h2 class="text-2xl sm:text-3xl lg:text-3xl">How the job runs</h2>
                <ol class="mt-7 grid gap-4 sm:grid-cols-2">
                    @foreach ($site['process'] as $index => $step)
                        <li class="rounded-2xl border border-paper-200 bg-white p-6">
                            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-700">
                                Step {{ $index + 1 }}
                            </span>
                            <h3 class="mt-3 text-lg sm:text-xl">{{ $step['title'] }}</h3>
                            <p class="mt-2.5 text-[15px] leading-relaxed text-coal-600">{{ $step['body'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Contact --}}
            <div data-reveal class="mt-14 rounded-3xl border border-paper-200 bg-white p-6 shadow-soft sm:p-10">
                <p class="eyebrow">Free estimate</p>
                <h2 class="mt-5 text-2xl sm:text-3xl lg:text-[2rem]">Get a price for this job</h2>
                <p class="mt-4 text-base leading-relaxed text-coal-600">
                    Call or send the form. We will come out, look at the wall, show you similar work we have done
                    nearby and give you a fixed price in writing.
                </p>
                <div class="mt-8 border-t border-paper-200 pt-8">
                    @include('components.contact-form', [
                        'source' => 'contact_service_' . str_replace('-', '_', $service['slug']),
                        'submitLabel' => 'Request my free estimate',
                    ])
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="relative overflow-hidden rounded-3xl bg-coal-900 p-8 text-white">
                <div class="pointer-events-none absolute inset-0 bg-bond-light opacity-[0.05]" aria-hidden="true"></div>
                <div class="relative">
                    <p class="eyebrow-light">Talk to a mason</p>
                    <p class="mt-5 font-display text-3xl font-bold tracking-tight leading-tight">Free estimate, fixed price.</p>
                    <p class="mt-4 text-[15px] leading-relaxed text-white/70">
                        We come out, look at the wall and tell you what it needs. No charge for that, and nobody
                        will chase you afterwards.
                    </p>
                    <a href="{{ $site['phone_href'] }}" class="btn-light mt-7 w-full">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4 text-gold-700'])
                        {{ $site['phone'] }}
                    </a>
                    <a href="#custom-form" class="btn-ghost-light mt-3 w-full">Send a message</a>

                    <dl class="mt-8 space-y-3 border-t border-white/10 pt-6 text-sm text-white/70">
                        <div class="flex items-start gap-3">
                            <dt class="mt-0.5 text-gold-400">
                                @include('components.icon', ['name' => 'clock', 'class' => 'h-4 w-4'])
                                <span class="sr-only">Hours</span>
                            </dt>
                            <dd>{{ $site['hours'] }}</dd>
                        </div>
                        <div class="flex items-start gap-3">
                            <dt class="mt-0.5 text-gold-400">
                                @include('components.icon', ['name' => 'pin', 'class' => 'h-4 w-4'])
                                <span class="sr-only">Service area</span>
                            </dt>
                            <dd>{{ implode(', ', $site['boroughs']) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <nav class="mt-6 rounded-3xl border border-paper-200 bg-white p-6" aria-label="All services">
                <h2 class="px-3 font-sans text-xs font-semibold uppercase tracking-[0.2em] text-coal-500">All services</h2>
                <ul class="mt-4">
                    @foreach ($site['services'] as $item)
                        @php
                            $isCurrent = $item['slug'] === $service['slug'];
                        @endphp
                        <li>
                            <a href="{{ route($item['route']) }}"
                                @if ($isCurrent) aria-current="page" @endif
                                class="flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-[15px] transition {{ $isCurrent ? 'bg-gold-50 font-semibold text-gold-800' : 'text-coal-600 hover:bg-paper-100 hover:text-coal-900' }}">
                                {{ $item['title'] }}
                                @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-3.5 w-3.5 shrink-0 opacity-50'])
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </aside>
    </div>
</section>

{{-- Related services --}}
<section class="border-t border-paper-200 bg-paper-100">
    <div class="container section">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            @include('components.section-heading', [
                'eyebrow' => 'Related work',
                'title' => 'Other work <em>we do</em>',
                'align' => 'left',
            ])
            <a href="{{ url('our-services') }}" class="link-arrow shrink-0">
                All services
                @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
            </a>
        </div>
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($related->values() as $index => $item)
                @include('components.service-card', ['service' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
</section>

@include('components.cta-band', ['surface' => 'bg-paper-100'])
