@php
    $site = config('site');
    $related = collect($site['services'])
        ->reject(fn($item) => $item['slug'] === $service['slug'])
        ->take(3);
@endphp

@include('components.page-hero', [
    'eyebrow' => 'Masonry service',
    'title' => $service['h1'],
    'subtitle' => $service['summary'],
    'image' => $service['image'],
    'crumbs' => ['Services' => url('our-services'), $service['title'] => null],
    'ctaHref' => '#custom-form',
])

<section class="section">
    <div class="container grid gap-12 lg:grid-cols-[1fr_minmax(0,340px)] lg:gap-16">

        {{-- Main column --}}
        <div>
            <figure data-reveal class="overflow-hidden rounded-2xl border border-stoneish-200 shadow-card">
                @include('components.picture', [
                    'src' => $service['image'],
                    'alt' => $service['alt'],
                    'sizes' => '(max-width: 1023px) calc(100vw - 2.5rem), 760px',
                    'maxWidth' => 1280,
                    'class' => 'aspect-[16/9] w-full object-cover',
                    'loading' => 'eager',
                    'wrapperClass' => 'block',
                ])
            </figure>

            <div data-reveal class="mt-10">
                <h2>{{ $service['title'] }} in New York City</h2>
                <p class="mt-5 text-base leading-relaxed text-ink-600 sm:text-[17px]">{{ $service['body'] }}</p>
            </div>

            <div data-reveal class="mt-10 rounded-2xl border border-stoneish-200 bg-white p-7 shadow-card sm:p-9">
                <p class="eyebrow">
                    <span class="h-px w-6 bg-clay-600"></span>
                    What the job includes
                </p>
                <ul class="mt-6 space-y-4">
                    @foreach ($service['highlights'] as $highlight)
                        <li class="flex items-start gap-3.5">
                            <span
                                class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-clay-100 text-clay-600">
                                @include('components.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])
                            </span>
                            <span class="text-[15px] leading-relaxed text-ink-700">{{ $highlight }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div data-reveal class="mt-10">
                <h2>How the job runs</h2>
                <ol class="mt-7 grid gap-4 sm:grid-cols-2">
                    @foreach ($site['process'] as $index => $step)
                        <li class="rounded-xl border border-stoneish-200 bg-white p-5">
                            <span class="font-display text-xs font-bold uppercase tracking-[0.16em] text-clay-600">
                                Step {{ $index + 1 }}
                            </span>
                            <h3 class="mt-2 text-base sm:text-lg">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $step['body'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Contact --}}
            <div data-reveal
                class="mt-12 overflow-hidden rounded-2xl border border-stoneish-200 bg-white shadow-card">
                <div class="border-b border-stoneish-200 bg-stoneish-100 px-7 py-6 sm:px-9">
                    <h2 class="text-2xl sm:text-3xl">Get a price for this job</h2>
                    <p class="mt-3 text-[15px] leading-relaxed text-ink-600">
                        Call or send the form. We will come out, look at the wall, show you similar work we have
                        done nearby and give you a fixed price in writing.
                    </p>
                </div>
                <div class="px-7 py-8 sm:px-9">
                    @include('components.contact-form', [
                        'source' => 'contact_service_' . str_replace('-', '_', $service['slug']),
                        'submitLabel' => 'Request my free estimate',
                    ])
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="overflow-hidden rounded-2xl bg-ink-950 p-7 text-white shadow-lift">
                <p class="eyebrow-light">
                    <span class="h-px w-6 bg-amber-400"></span>
                    Talk to a mason
                </p>
                <p class="mt-4 font-display text-2xl font-bold">Free estimate</p>
                <p class="mt-3 text-sm leading-relaxed text-white/65">
                    We come out, look at the wall and tell you what it needs. No charge for that, and nobody
                    will chase you afterwards.
                </p>
                <a href="{{ $site['phone_href'] }}" class="btn-primary mt-6 w-full">
                    @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                    {{ $site['phone'] }}
                </a>
                <a href="#custom-form" class="btn-ghost-light mt-3 w-full">Send a message</a>

                <dl class="mt-7 space-y-3 border-t border-white/10 pt-6 text-sm text-white/65">
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-amber-400">
                            @include('components.icon', ['name' => 'clock', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Hours</span>
                        </dt>
                        <dd>{{ $site['hours'] }}</dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-amber-400">
                            @include('components.icon', ['name' => 'pin', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Service area</span>
                        </dt>
                        <dd>{{ implode(', ', $site['boroughs']) }}</dd>
                    </div>
                </dl>
            </div>

            <nav class="mt-6 rounded-2xl border border-stoneish-200 bg-white p-6" aria-label="All services">
                <h2 class="font-display text-xs font-bold uppercase tracking-[0.16em] text-ink-500">All services</h2>
                <ul class="mt-4 space-y-1">
                    @foreach ($site['services'] as $item)
                        @php
                            $isCurrent = $item['slug'] === $service['slug'];
                        @endphp
                        <li>
                            <a href="{{ route($item['route']) }}"
                                @if ($isCurrent) aria-current="page" @endif
                                class="flex items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-[15px] transition {{ $isCurrent ? 'bg-clay-100 font-semibold text-clay-700' : 'text-ink-600 hover:bg-stoneish-100 hover:text-ink-950' }}">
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
<section class="border-t border-stoneish-200 bg-stoneish-100">
    <div class="container section">
        @include('components.section-heading', [
            'eyebrow' => 'Related work',
            'title' => 'Other work we do',
            'align' => 'left',
        ])
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($related->values() as $index => $item)
                @include('components.service-card', ['service' => $item, 'index' => $index])
            @endforeach
        </div>
    </div>
</section>

@include('components.cta-band')
