@php
    $site = config('site');
    $title = $title ?? 'Not sure what your wall needs?';
    $body = $body ?? 'Call the shop or send a few details. We will come and look at it, tell you what is failing and give you a fixed price in writing.';
    // The band is an inset card, so it sits on the surface of the section above
    // it. Match that surface, and add top padding only when the section above
    // does not already end in its own.
    $surface = $surface ?? 'bg-paper-50';
    $padTop = $padTop ?? false;
@endphp
<section class="{{ $surface }} pb-16 sm:pb-20 lg:pb-24 {{ $padTop ? 'pt-16 sm:pt-20 lg:pt-24' : '' }}">
    <div class="container">
        <div class="relative overflow-hidden rounded-[2rem] bg-coal-950 px-6 py-14 sm:px-12 sm:py-16 lg:px-16 lg:py-20">
            <div class="absolute inset-0" aria-hidden="true">
                @include('components.backdrop', ['src' => 'image-1.jpg', 'opacity' => '0.16', 'class' => 'mix-blend-luminosity'])
                <div class="absolute inset-0 bg-gradient-to-r from-coal-950 via-coal-950/90 to-coal-950/60"></div>
                <div class="absolute inset-0 bg-bond-light opacity-[0.06]"></div>
            </div>

            <div class="relative flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl" data-reveal>
                    <p class="eyebrow-light">Free estimate</p>
                    <h2 class="mt-5 !text-white">{{ $title }}</h2>
                    <p class="mt-5 text-base leading-relaxed text-white/80 sm:text-[17px]">{{ $body }}</p>
                </div>

                <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row lg:flex-col xl:flex-row" data-reveal
                    data-reveal-delay="1">
                    <a href="{{ $site['phone_href'] }}" class="btn-primary">
                        @include('components.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                        {{ $site['phone'] }}
                    </a>
                    <a href="/contact-us" class="btn-ghost-light">
                        Request a quote
                        @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
