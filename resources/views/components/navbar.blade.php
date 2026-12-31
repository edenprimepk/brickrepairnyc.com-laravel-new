@php
    $site = config('site');
    $services = $site['services'];
    $serviceSlugs = array_keys($services);
    $onServices = request()->is('our-services') || in_array(ltrim(request()->path(), '/'), $serviceSlugs, true);
    $onResources = request()->is('blog*') || request()->is('case-studies');

    // `soon` marks a section that has a holding page but no content yet.
    $resources = [
        ['label' => 'Blog', 'href' => '/blog', 'note' => 'Tips, guides and restoration insights', 'active' => request()->is('blog*'), 'soon' => false],
        ['label' => 'Case Studies', 'href' => '/case-studies', 'note' => 'Jobs written up, start to finish', 'active' => request()->is('case-studies'), 'soon' => true],
    ];

    $navLink = function ($active) {
        return $active
            ? 'text-coal-900 after:scale-x-100'
            : 'text-coal-600 hover:text-coal-900 after:scale-x-0 hover:after:scale-x-100';
    };
    $navBase =
        'relative py-2 text-[15px] font-medium transition after:absolute after:inset-x-0 after:-bottom-0.5 after:h-px after:origin-left after:bg-gold-500 after:transition-transform after:duration-300';
    $mobileLink = 'block border-b border-paper-200 py-4 font-display text-xl font-bold tracking-tight';
@endphp

<a href="#main"
    class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-gold-500 focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-coal-950">
    Skip to content
</a>

<!-- Utility bar -->
<div class="hidden bg-coal-900 text-paper-200/75 lg:block">
    <div class="container flex h-10 items-center justify-between text-[13px]">
        <p class="flex items-center gap-2.5">
            @include('components.icon', ['name' => 'shield', 'class' => 'h-4 w-4 text-gold-400'])
            <span>Licensed, bonded and insured masonry contractor, serving all five boroughs</span>
        </p>
        <div class="flex items-center gap-7">
            <span class="flex items-center gap-2">
                @include('components.icon', ['name' => 'clock', 'class' => 'h-4 w-4 text-gold-400'])
                {{ $site['hours'] }}
            </span>
            <a href="mailto:{{ $site['email'] }}" class="hidden items-center gap-2 transition hover:text-white xl:flex">
                @include('components.icon', ['name' => 'mail', 'class' => 'h-4 w-4 text-gold-400'])
                {{ $site['email'] }}
            </a>
            <a href="{{ $site['phone_href'] }}"
                class="flex items-center gap-2 font-semibold text-white transition hover:text-gold-300">
                @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4 text-gold-400'])
                {{ $site['phone'] }}
            </a>
        </div>
    </div>
</div>

<!-- Main header -->
<header id="site-header"
    class="sticky top-0 z-50 border-b border-paper-200 bg-paper-50/95 backdrop-blur-md transition-shadow duration-300">
    {{-- Large screens: a 1fr / auto / 1fr grid, so the nav is centred on the
         page itself rather than in whatever space the logo and button leave. --}}
    <div class="container flex h-[72px] items-center justify-between gap-6 lg:grid lg:h-20 lg:grid-cols-[1fr_auto_1fr]">

        <a href="/" class="flex shrink-0 items-center lg:justify-self-start" aria-label="{{ $site['name'] }} home">
            @include('components.picture', [
                'src' => 'img-logo-dark.png',
                'alt' => $site['name'],
                'sizes' => '190px',
                'maxWidth' => 400,
                'class' => 'h-10 w-auto lg:h-11',
                'loading' => 'eager',
                'wrapperClass' => 'block',
            ])
        </a>

        <!-- Desktop nav -->
        <nav class="hidden items-center gap-7 lg:flex xl:gap-9" aria-label="Primary">
            <a href="/" class="{{ $navBase }} {{ $navLink(request()->is('/')) }}">Home</a>
            <a href="/about-us" class="{{ $navBase }} {{ $navLink(request()->is('about-us')) }}">About</a>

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
                    class="invisible absolute left-1/2 top-full z-50 w-[720px] -translate-x-1/2 translate-y-2 pt-4 opacity-0 transition duration-200 ease-out group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                    <div class="grid grid-cols-[230px_1fr] overflow-hidden rounded-2xl border border-paper-200 bg-white shadow-lift">
                        <div class="relative flex flex-col justify-between bg-coal-950 p-6 text-white">
                            <div class="pointer-events-none absolute inset-0 bg-bond-light opacity-[0.07]" aria-hidden="true"></div>
                            <div class="relative">
                                <p class="eyebrow-light">Masonry</p>
                                <p class="mt-4 font-display text-2xl font-bold tracking-tight leading-tight">Ten repairs, one crew.</p>
                                <p class="mt-3 text-sm leading-relaxed text-white/75">Not sure which one your wall needs?
                                    We will tell you after a free look.</p>
                            </div>
                            <a href="{{ url('our-services') }}"
                                class="relative mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white transition-[gap] hover:gap-3">
                                See all services
                                @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                            </a>
                        </div>
                        <ul class="grid grid-cols-2 gap-x-2 p-4">
                            @foreach ($services as $service)
                                <li>
                                    <a href="{{ route($service['route']) }}"
                                        class="block rounded-lg px-3.5 py-2.5 text-[15px] font-medium text-coal-800 transition hover:bg-paper-100 hover:text-gold-700">
                                        {{ $service['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="group relative">
                {{-- Not a page of its own: a button, so it is reachable by keyboard
                     and the panel opens on focus as well as hover. --}}
                <button type="button" aria-haspopup="true"
                    class="{{ $navBase }} flex items-center gap-1.5 {{ $navLink($onResources) }}">
                    Resources
                    @include('components.icon', [
                        'name' => 'chevron-down',
                        'class' => 'h-3.5 w-3.5 transition-transform duration-300 group-hover:rotate-180',
                    ])
                </button>

                <div
                    class="invisible absolute left-1/2 top-full z-50 w-[320px] -translate-x-1/2 translate-y-2 pt-4 opacity-0 transition duration-200 ease-out group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                    <ul class="overflow-hidden rounded-2xl border border-paper-200 bg-white p-2.5 shadow-lift">
                        @foreach ($resources as $resource)
                            <li>
                                <a href="{{ $resource['href'] }}"
                                    @if ($resource['active']) aria-current="page" @endif
                                    class="group/item block rounded-xl px-4 py-3 transition hover:bg-paper-100">
                                    <span class="flex items-center gap-2.5">
                                        <span
                                            class="text-[15px] font-semibold transition group-hover/item:text-gold-700 {{ $resource['active'] ? 'text-gold-700' : 'text-coal-900' }}">{{ $resource['label'] }}</span>
                                        @if ($resource['soon'])
                                            <span
                                                class="rounded-full bg-gold-200 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-coal-800">Coming
                                                soon</span>
                                        @endif
                                    </span>
                                    <span class="mt-0.5 block text-[13px] text-coal-600">{{ $resource['note'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <a href="/contact-us" class="{{ $navBase }} {{ $navLink(request()->is('contact-us')) }}">Contact Us</a>
        </nav>

        <!-- Desktop actions -->
        <div class="hidden items-center lg:flex lg:justify-self-end">
            <a href="/contact-us" class="btn-primary !px-6 !py-3">Free estimate</a>
        </div>

        <!-- Mobile actions -->
        <div class="flex items-center gap-2 lg:hidden">
            <a href="{{ $site['phone_href'] }}"
                class="flex h-11 w-11 items-center justify-center rounded-full bg-gold-500 text-coal-950"
                aria-label="Call {{ $site['phone'] }}">
                @include('components.icon', ['name' => 'phone', 'class' => 'h-5 w-5'])
            </a>
            <button type="button" data-menu-open
                class="flex h-11 w-11 items-center justify-center rounded-full border border-paper-300 text-coal-900"
                aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu">
                @include('components.icon', ['name' => 'menu', 'class' => 'h-5 w-5'])
            </button>
        </div>
    </div>
</header>

<!-- Mobile drawer -->
<div id="mobile-menu" class="fixed inset-0 z-[60] hidden lg:hidden" role="dialog" aria-modal="true"
    aria-label="Site menu">
    <div class="absolute inset-0 bg-coal-950/50 backdrop-blur-sm" data-menu-close></div>

    <div data-menu-panel
        class="absolute inset-y-0 right-0 flex w-[min(24rem,92vw)] translate-x-full flex-col bg-paper-50 shadow-lift transition-transform duration-300 ease-out">
        <div class="flex h-[72px] shrink-0 items-center justify-between border-b border-paper-200 px-5">
            @include('components.picture', [
                'src' => 'img-logo-dark.png',
                'alt' => $site['name'],
                'sizes' => '190px',
                'maxWidth' => 400,
                'class' => 'h-10 w-auto',
                'wrapperClass' => 'block',
            ])
            <button type="button" data-menu-close
                class="flex h-11 w-11 items-center justify-center rounded-full border border-paper-300 text-coal-900"
                aria-label="Close menu">
                @include('components.icon', ['name' => 'close', 'class' => 'h-5 w-5'])
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-5 pb-8 pt-3" aria-label="Mobile">
            <a href="/" class="{{ $mobileLink }} {{ request()->is('/') ? 'text-gold-700' : 'text-coal-900' }}">Home</a>
            <a href="/about-us"
                class="{{ $mobileLink }} {{ request()->is('about-us') ? 'text-gold-700' : 'text-coal-900' }}">About</a>

            <details class="group border-b border-paper-200" {{ $onServices ? 'open' : '' }}>
                <summary
                    class="flex cursor-pointer list-none items-center justify-between py-4 font-display text-xl font-bold tracking-tight {{ $onServices ? 'text-gold-700' : 'text-coal-900' }}">
                    Services
                    @include('components.icon', [
                        'name' => 'chevron-down',
                        'class' => 'h-4 w-4 transition-transform duration-300 group-open:rotate-180',
                    ])
                </summary>
                <ul class="pb-4">
                    <li>
                        <a href="{{ url('our-services') }}" class="block py-2 text-[15px] font-semibold text-gold-700">All
                            services</a>
                    </li>
                    @foreach ($services as $service)
                        <li>
                            <a href="{{ route($service['route']) }}"
                                class="block py-2 text-[15px] text-coal-600 transition hover:text-coal-900">{{ $service['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </details>

            <details class="group border-b border-paper-200" {{ $onResources ? 'open' : '' }}>
                <summary
                    class="flex cursor-pointer list-none items-center justify-between py-4 font-display text-xl font-bold tracking-tight {{ $onResources ? 'text-gold-700' : 'text-coal-900' }}">
                    Resources
                    @include('components.icon', [
                        'name' => 'chevron-down',
                        'class' => 'h-4 w-4 transition-transform duration-300 group-open:rotate-180',
                    ])
                </summary>
                <ul class="pb-4">
                    @foreach ($resources as $resource)
                        <li>
                            <a href="{{ $resource['href'] }}"
                                class="flex items-center gap-2.5 py-2 text-[15px] transition hover:text-coal-900 {{ $resource['active'] ? 'font-semibold text-gold-700' : 'text-coal-600' }}">
                                {{ $resource['label'] }}
                                @if ($resource['soon'])
                                    <span
                                        class="rounded-full bg-gold-200 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-coal-800">Coming
                                        soon</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>
            <a href="/contact-us"
                class="{{ $mobileLink }} {{ request()->is('contact-us') ? 'text-gold-700' : 'text-coal-900' }}">Contact Us</a>

            <div class="mt-8 space-y-3">
                <a href="/contact-us" class="btn-primary w-full">Get a free estimate</a>
                <a href="{{ $site['phone_href'] }}" class="btn-outline w-full">
                    @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                    {{ $site['phone'] }}
                </a>
            </div>

            <dl class="mt-8 space-y-3 text-sm text-coal-600">
                <div class="flex items-start gap-3">
                    @include('components.icon', ['name' => 'pin', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-gold-700'])
                    <dd>{{ $site['address']['full'] }}</dd>
                </div>
                <div class="flex items-start gap-3">
                    @include('components.icon', ['name' => 'clock', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-gold-700'])
                    <dd>{{ $site['hours'] }}</dd>
                </div>
            </dl>
        </nav>
    </div>
</div>
