@php
    $site = config('site');
    $services = $site['services'];
    $half = (int) ceil(count($services) / 2);
    $serviceColumns = array_chunk($services, $half, true);
@endphp

<footer class="relative overflow-hidden bg-ink-950 text-white/70" role="contentinfo">
    <div class="pointer-events-none absolute inset-0 bg-brick-course opacity-40" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-amber-500/60 to-transparent"
        aria-hidden="true"></div>

    <div class="relative">
        <!-- Footer columns -->
        <div class="container grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-12">

            <div class="lg:col-span-4">
                @include('components.picture', [
                    'src' => 'img-logo.png',
                    'alt' => $site['name'],
                    'sizes' => '220px',
                    'maxWidth' => 400,
                    'class' => 'h-12 w-auto',
                    'wrapperClass' => 'block',
                ])
                <p class="mt-5 max-w-xs text-sm leading-relaxed">
                    Brick pointing, facade restoration and masonry repair across New York City. Thirty years of it,
                    on brownstones, walk-ups and commercial buildings.
                </p>

                <dl class="mt-6 space-y-3 text-sm">
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-amber-400">
                            @include('components.icon', ['name' => 'pin', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Address</span>
                        </dt>
                        <dd>{{ $site['address']['full'] }}</dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-amber-400">
                            @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Phone</span>
                        </dt>
                        <dd><a href="{{ $site['phone_href'] }}"
                                class="transition hover:text-white">{{ $site['phone'] }}</a></dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-amber-400">
                            @include('components.icon', ['name' => 'mail', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Email</span>
                        </dt>
                        <dd><a href="mailto:{{ $site['email'] }}"
                                class="transition hover:text-white">{{ $site['email'] }}</a></dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-amber-400">
                            @include('components.icon', ['name' => 'clock', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Hours</span>
                        </dt>
                        <dd>{{ $site['hours'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-2">
                <h2 class="font-display text-xs font-bold uppercase tracking-[0.18em] text-white">Company</h2>
                <ul class="mt-5 space-y-2.5 text-sm">
                    <li><a href="/" class="transition hover:text-amber-400">Home</a></li>
                    <li><a href="/our-services" class="transition hover:text-amber-400">Services</a></li>
                    <li><a href="/blog" class="transition hover:text-amber-400">Blog</a></li>
                    <li><a href="/contact-us" class="transition hover:text-amber-400">Contact Us</a></li>
                    <li><a href="/privacy-policy" class="transition hover:text-amber-400">Privacy Policy</a></li>
                    <li><a href="/terms-of-use" class="transition hover:text-amber-400">Terms of Use</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h2 class="font-display text-xs font-bold uppercase tracking-[0.18em] text-white">Our Services</h2>
                <div class="mt-5 grid grid-cols-1 gap-x-6 gap-y-2.5 text-sm sm:grid-cols-2">
                    @foreach ($serviceColumns as $column)
                        <ul class="space-y-2.5">
                            @foreach ($column as $service)
                                <li>
                                    <a href="{{ route($service['route']) }}"
                                        class="transition hover:text-amber-400">{{ $service['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="font-display text-xs font-bold uppercase tracking-[0.18em] text-white">Service Area</h2>
                <ul class="mt-5 space-y-2.5 text-sm">
                    @foreach ($site['boroughs'] as $borough)
                        <li class="flex items-center gap-2">
                            @include('components.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5 text-amber-400'])
                            {{ $borough }}
                        </li>
                    @endforeach
                </ul>

                <h2 class="mt-8 font-display text-xs font-bold uppercase tracking-[0.18em] text-white">Registered With
                </h2>
                <ul class="mt-4 flex flex-wrap gap-2">
                    @foreach ($site['credentials'] as $credential)
                        <li class="rounded-md border border-white/15 px-2.5 py-1 text-[11px] font-semibold tracking-wide text-white/80"
                            title="{{ $credential['name'] }}">
                            {{ $credential['abbr'] }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div
                class="container flex flex-col items-center justify-between gap-3 py-6 text-[13px] sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ $site['name'] }}. All rights reserved.</p>
                <p class="flex items-center gap-2">
                    @include('components.icon', ['name' => 'shield', 'class' => 'h-4 w-4 text-amber-400'])
                    Licensed and insured masonry contractor, New York, NY
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Sticky mobile call bar -->
<div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 gap-px border-t border-ink-800 bg-ink-800 lg:hidden">
    <a href="{{ $site['phone_href'] }}"
        class="flex items-center justify-center gap-2 bg-ink-950 py-3.5 font-display text-sm font-bold uppercase tracking-wider text-white">
        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4 text-amber-400'])
        Call now
    </a>
    <a href="/contact-us"
        class="flex items-center justify-center gap-2 bg-amber-500 py-3.5 font-display text-sm font-bold uppercase tracking-wider text-ink-950">
        Free estimate
    </a>
</div>
<div class="h-[54px] lg:hidden" aria-hidden="true"></div>
