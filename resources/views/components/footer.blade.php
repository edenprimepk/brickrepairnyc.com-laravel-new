@php
    $site = config('site');
    $services = $site['services'];
    $half = (int) ceil(count($services) / 2);
    $serviceColumns = array_chunk($services, $half, true);
    $heading = 'font-sans text-xs font-semibold uppercase tracking-[0.2em] text-gold-300';
    $link = 'transition hover:text-white';
@endphp

<footer class="relative overflow-hidden bg-coal-950 text-paper-200/65" role="contentinfo">
    <div class="pointer-events-none absolute inset-0 bg-bond-light opacity-[0.035]" aria-hidden="true"></div>

    <div class="relative">
        <!-- Brand row -->
        <div class="container flex flex-col gap-8 border-b border-white/10 py-12 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-xl">
                @include('components.picture', [
                    'src' => 'img-logo.png',
                    'alt' => $site['name'],
                    'sizes' => '220px',
                    'maxWidth' => 400,
                    'class' => 'h-12 w-auto',
                    'wrapperClass' => 'block',
                ])
                <p class="mt-6 font-display text-xl font-semibold leading-snug tracking-tight text-paper-50 sm:text-2xl">
                    Brick pointing, facade restoration and masonry repair across New York City.
                </p>
            </div>
            <ul class="flex flex-wrap gap-2">
                @foreach ($site['credentials'] as $credential)
                    <li class="rounded-full border border-white/15 px-3.5 py-1.5 text-xs font-medium tracking-wide text-paper-200/85"
                        title="{{ $credential['name'] }}">
                        {{ $credential['abbr'] }}
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Columns -->
        <div class="container grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-12">

            <div class="lg:col-span-4">
                <h2 class="{{ $heading }}">Reach the shop</h2>
                <dl class="mt-6 space-y-4 text-[15px]">
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-gold-400">
                            @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Phone</span>
                        </dt>
                        <dd><a href="{{ $site['phone_href'] }}"
                                class="font-semibold text-paper-50 {{ $link }}">{{ $site['phone'] }}</a></dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-gold-400">
                            @include('components.icon', ['name' => 'mail', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Email</span>
                        </dt>
                        <dd><a href="mailto:{{ $site['email'] }}" class="{{ $link }}">{{ $site['email'] }}</a></dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-gold-400">
                            @include('components.icon', ['name' => 'pin', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Address</span>
                        </dt>
                        <dd>{{ $site['address']['full'] }}</dd>
                    </div>
                    <div class="flex items-start gap-3">
                        <dt class="mt-0.5 text-gold-400">
                            @include('components.icon', ['name' => 'clock', 'class' => 'h-4 w-4'])
                            <span class="sr-only">Hours</span>
                        </dt>
                        <dd>{{ $site['hours'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-4">
                <h2 class="{{ $heading }}">Our services</h2>
                <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-3 text-[15px] sm:grid-cols-2">
                    @foreach ($serviceColumns as $column)
                        <ul class="space-y-3">
                            @foreach ($column as $service)
                                <li>
                                    <a href="{{ route($service['route']) }}" class="{{ $link }}">{{ $service['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="{{ $heading }}">Company</h2>
                <ul class="mt-6 space-y-3 text-[15px]">
                    <li><a href="/" class="{{ $link }}">Home</a></li>
                    <li><a href="/about-us" class="{{ $link }}">About Us</a></li>
                    <li><a href="/our-services" class="{{ $link }}">Services</a></li>
                    <li><a href="/blog" class="{{ $link }}">Blog</a></li>
                    <li><a href="/case-studies" class="{{ $link }}">Case Studies</a></li>
                    <li><a href="/contact-us" class="{{ $link }}">Contact Us</a></li>
                    <li><a href="/privacy-policy" class="{{ $link }}">Privacy Policy</a></li>
                    <li><a href="/terms-of-use" class="{{ $link }}">Terms of Use</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h2 class="{{ $heading }}">Service area</h2>
                <ul class="mt-6 space-y-3 text-[15px]">
                    @foreach ($site['boroughs'] as $borough)
                        <li>{{ $borough }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="container flex flex-col items-center justify-between gap-3 py-6 text-[13px] sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ $site['name'] }}. All rights reserved.</p>
                <p class="flex items-center gap-2">
                    @include('components.icon', ['name' => 'shield', 'class' => 'h-4 w-4 text-gold-400'])
                    Licensed and insured masonry contractor, New York, NY
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Sticky mobile call bar -->
<div class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 border-t border-paper-200 bg-paper-50 lg:hidden">
    <a href="{{ $site['phone_href'] }}"
        class="flex items-center justify-center gap-2 py-4 text-[15px] font-semibold text-coal-900">
        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4 text-gold-700'])
        Call now
    </a>
    <a href="/contact-us"
        class="flex items-center justify-center gap-2 bg-gold-500 py-4 text-[15px] font-semibold text-coal-950">
        Free estimate
    </a>
</div>
<div class="h-[57px] lg:hidden" aria-hidden="true"></div>
