@php
    $site = config('site');
    $services = $site['services'];
    $serviceSlugs = array_keys($services);
    $onServices = request()->is('our-services') || in_array(ltrim(request()->path(), '/'), $serviceSlugs, true);

    $navLink = function ($active) {
        return $active
            ? 'text-amber-400 after:scale-x-100'
            : 'text-white/75 hover:text-white after:scale-x-0 hover:after:scale-x-100';
    };
    $navBase =
        'relative py-2 font-display text-[15px] font-semibold transition after:absolute after:inset-x-0 after:-bottom-0.5 after:h-0.5 after:origin-left after:bg-amber-400 after:transition-transform after:duration-300';
@endphp

<a href="#main"
    class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-amber-500 focus:px-5 focus:py-3 focus:font-display focus:text-sm focus:font-bold focus:text-ink-950">
    Skip to content
</a>

<!-- Utility bar -->
<div class="hidden border-b border-white/[0.07] bg-ink-900 text-white/60 lg:block">
    <div class="container flex h-10 items-center justify-between text-[13px]">
        <p class="flex items-center gap-2">
            @include('components.icon', ['name' => 'shield', 'class' => 'h-4 w-4 text-amber-400'])
            <span>Licensed, bonded and insured. We work in all five boroughs.</span>
        </p>
        <div class="flex items-center gap-6">
            <span class="flex items-center gap-2">
                @include('components.icon', ['name' => 'clock', 'class' => 'h-4 w-4 text-amber-400'])
                {{ $site['hours'] }}
            </span>
            <a href="mailto:{{ $site['email'] }}"
                class="hidden items-center gap-2 transition hover:text-white xl:flex">
                @include('components.icon', ['name' => 'mail', 'class' => 'h-4 w-4 text-amber-400'])
                {{ $site['email'] }}
            </a>
            <a href="{{ $site['phone_href'] }}"
                class="flex items-center gap-2 font-display font-bold text-white transition hover:text-amber-400">
                @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4 text-amber-400'])
                {{ $site['phone'] }}
            </a>
        </div>
    </div>
</div>

<!-- Main header -->
<header id="site-header"
    class="sticky top-0 z-50 border-b border-white/10 bg-ink-950 transition-shadow duration-300">
    <div class="container flex h-[76px] items-center justify-between gap-6">

        <a href="/" class="flex shrink-0 items-center" aria-label="{{ $site['name'] }} home">
            @include('components.picture', [
                'src' => 'img-logo.png',
                'alt' => $site['name'],
                'sizes' => '200px',
                'maxWidth' => 400,
                'class' => 'h-10 w-auto sm:h-11',
                'loading' => 'eager',
                'fetchpriority' => 'high',
                'wrapperClass' => 'block',
            ])
        </a>

        <!-- Desktop nav -->
        <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
            <a href="/" class="{{ $navBase }} {{ $navLink(request()->is('/')) }}">Home</a>

            <div class="group relative">
                <a href="{{ url('our-services') }}" aria-haspopup="true"
                    class="{{ $navBase }} flex items-center gap-1.5 {{ $navLink($onServices) }}">
                    Services
                    @include('components.icon', [
                        'name' => 'chevron-down',
                        'class' => 'h-3.5 w-3.5 transition-transform duration-300 group-hover:rotate-180',
                    ])
                </a>

                <div
                    class="invisible absolute left-1/2 top-full z-50 w-[640px] -translate-x-1/2 translate-y-2 pt-3 opacity-0 transition duration-200 ease-out group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                    <div class="overflow-hidden rounded-2xl border border-stoneish-200 bg-white shadow-lift">
                        <div class="grid grid-cols-2 gap-x-2 p-3">
                            @foreach ($services as $service)
                                <a href="{{ route($service['route']) }}"
                                    class="group/item flex items-start gap-3 rounded-xl px-3 py-2.5 transition hover:bg-stoneish-100">
                                    <span
                                        class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-clay-100 text-clay-600 transition group-hover/item:bg-clay-600 group-hover/item:text-white">
                                        @include('components.icon', ['name' => 'tools', 'class' => 'h-4 w-4'])
                                    </span>
                                    <span>
                                        <span
                                            class="block font-display text-sm font-bold text-ink-950">{{ $service['title'] }}</span>
                                        <span
                                            class="mt-0.5 block text-xs leading-snug text-ink-500">{{ Str::words($service['summary'], 8, '…') }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                        <div
                            class="flex items-center justify-between border-t border-stoneish-200 bg-stoneish-100 px-5 py-3.5">
                            <p class="text-[13px] text-ink-600">Not sure which one you need?</p>
                            <a href="{{ url('our-services') }}"
                                class="inline-flex items-center gap-1.5 font-display text-[13px] font-bold uppercase tracking-wider text-clay-600 transition hover:text-clay-700">
                                See all services
                                @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-3.5 w-3.5'])
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <a href="/blog" class="{{ $navBase }} {{ $navLink(request()->is('blog*')) }}">Blog</a>
            <a href="/contact-us" class="{{ $navBase }} {{ $navLink(request()->is('contact-us')) }}">Contact</a>
        </nav>

        <!-- Desktop actions -->
        <div class="hidden items-center lg:flex">
            <a href="/contact-us" class="btn-primary !px-6 !py-3.5 !text-[13px]">Free Estimate</a>
        </div>

        <!-- Mobile actions -->
        <div class="flex items-center gap-2 lg:hidden">
            <a href="{{ $site['phone_href'] }}"
                class="flex h-11 w-11 items-center justify-center rounded-lg bg-amber-500 text-ink-950"
                aria-label="Call {{ $site['phone'] }}">
                @include('components.icon', ['name' => 'phone', 'class' => 'h-5 w-5'])
            </a>
            <button type="button" data-menu-open
                class="flex h-11 w-11 items-center justify-center rounded-lg border border-white/20 text-white"
                aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                @include('components.icon', ['name' => 'menu', 'class' => 'h-5 w-5'])
            </button>
        </div>
    </div>
</header>

<!-- Mobile drawer -->
<div id="mobile-menu" class="fixed inset-0 z-[60] hidden lg:hidden" role="dialog" aria-modal="true"
    aria-label="Site menu">
    <div class="absolute inset-0 bg-ink-950/70 backdrop-blur-sm" data-menu-close></div>

    <div data-menu-panel
        class="absolute inset-y-0 right-0 flex w-[min(24rem,90vw)] translate-x-full flex-col bg-ink-950 shadow-lift transition-transform duration-300 ease-out">
        <div class="flex h-[76px] shrink-0 items-center justify-between border-b border-white/10 px-5">
            @include('components.picture', [
                'src' => 'img-logo.png',
                'alt' => $site['name'],
                'sizes' => '200px',
                'maxWidth' => 400,
                'class' => 'h-10 w-auto',
                'wrapperClass' => 'block',
            ])
            <button type="button" data-menu-close
                class="flex h-10 w-10 items-center justify-center rounded-lg border border-white/20 text-white"
                aria-label="Close menu">
                @include('components.icon', ['name' => 'close', 'class' => 'h-5 w-5'])
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-5 py-6" aria-label="Mobile">
            <a href="/"
                class="block border-b border-white/10 py-3.5 font-display text-lg font-bold {{ request()->is('/') ? 'text-amber-400' : 'text-white' }}">Home</a>

            <details class="group border-b border-white/10" {{ $onServices ? 'open' : '' }}>
                <summary
                    class="flex cursor-pointer list-none items-center justify-between py-3.5 font-display text-lg font-bold {{ $onServices ? 'text-amber-400' : 'text-white' }}">
                    Services
                    @include('components.icon', [
                        'name' => 'chevron-down',
                        'class' => 'h-4 w-4 transition-transform duration-300 group-open:rotate-180',
                    ])
                </summary>
                <ul class="pb-3">
                    <li>
                        <a href="{{ url('our-services') }}"
                            class="block py-2 text-[15px] font-semibold text-amber-400">All services</a>
                    </li>
                    @foreach ($services as $service)
                        <li>
                            <a href="{{ route($service['route']) }}"
                                class="block py-2 text-[15px] text-white/70 transition hover:text-white">{{ $service['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </details>

            <a href="/blog"
                class="block border-b border-white/10 py-3.5 font-display text-lg font-bold {{ request()->is('blog*') ? 'text-amber-400' : 'text-white' }}">Blog</a>
            <a href="/contact-us"
                class="block border-b border-white/10 py-3.5 font-display text-lg font-bold {{ request()->is('contact-us') ? 'text-amber-400' : 'text-white' }}">Contact</a>

            <div class="mt-8 space-y-3">
                <a href="/contact-us" class="btn-primary w-full">Get a free estimate</a>
                <a href="{{ $site['phone_href'] }}" class="btn-ghost-light w-full">
                    @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                    {{ $site['phone'] }}
                </a>
            </div>

            <dl class="mt-8 space-y-3 text-sm text-white/60">
                <div class="flex items-start gap-3">
                    @include('components.icon', ['name' => 'pin', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-amber-400'])
                    <dd>{{ $site['address']['full'] }}</dd>
                </div>
                <div class="flex items-start gap-3">
                    @include('components.icon', ['name' => 'clock', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-amber-400'])
                    <dd>{{ $site['hours'] }}</dd>
                </div>
            </dl>
        </nav>
    </div>
</div>
