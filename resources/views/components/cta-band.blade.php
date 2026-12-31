@php
    $site = config('site');
    $title = $title ?? 'Not sure what your wall needs?';
    $body = $body ?? 'Call the shop or send a few details. We will come and look at it, tell you what is failing and give you a fixed price in writing.';
@endphp
<section class="relative overflow-hidden bg-ink-950">
    <div class="absolute inset-0" aria-hidden="true">
        @include('components.backdrop', ['src' => 'image-1.jpg', 'opacity' => '0.25'])
        <div class="absolute inset-0 bg-gradient-to-r from-ink-950 via-ink-950/90 to-ink-950/60"></div>
        <div class="absolute inset-0 bg-brick-course opacity-30"></div>
    </div>

    <div class="container relative section-tight">
        <div class="flex flex-col items-start gap-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-xl" data-reveal>
                <p class="eyebrow-light">
                    <span class="h-px w-6 bg-amber-400"></span>
                    Free estimate
                </p>
                <h2 class="mt-4 !text-white">{{ $title }}</h2>
                <p class="mt-4 text-base leading-relaxed text-white/70 sm:text-[17px]">{{ $body }}</p>
            </div>

            <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row" data-reveal data-reveal-delay="1">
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
</section>
