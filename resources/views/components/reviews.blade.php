@php
    $site = config('site');
    $surface = $surface ?? 'bg-paper-100';
    $reviews = $reviews ?? $site['testimonials'];
@endphp
<section id="testimonial" class="section {{ $surface }}">
    <div class="container">
        <div class="flex flex-col gap-7 lg:flex-row lg:items-end lg:justify-between">
            @include('components.section-heading', [
                'eyebrow' => 'Reviews',
                'title' => 'What our <em>customers say</em>',
                'align' => 'left',
            ])

            <div data-reveal
                class="flex shrink-0 items-center gap-4 self-start rounded-2xl border border-paper-200 bg-white px-5 py-4 lg:self-auto">
                <span class="flex items-center gap-0.5 text-gold-500" role="img" aria-label="Five stars">
                    @for ($i = 0; $i < 5; $i++)
                        @include('components.icon', ['name' => 'star', 'class' => 'h-5 w-5 fill-current stroke-0'])
                    @endfor
                </span>
                <span class="text-sm font-medium leading-snug text-coal-800">Reviewed by owners<br>in all five boroughs</span>
            </div>
        </div>

        {{-- Carousel: a scroll-snap track, so swipe and keyboard scrolling work with
             no script at all. site.js adds the arrows, dots and auto-advance, and
             moves one card at a time. Two cards show from md up, one below. --}}
        <div data-carousel data-reveal class="mt-12">
            <ul data-carousel-track tabindex="0" aria-label="Customer reviews"
                class="flex snap-x snap-mandatory gap-5 overflow-x-auto overscroll-x-contain rounded-2xl lg:gap-6">
                @foreach ($reviews as $review)
                    <li class="w-full shrink-0 snap-start md:w-[calc(50%-0.625rem)] lg:w-[calc(50%-0.75rem)]">
                        <figure
                            class="relative flex h-full flex-col rounded-2xl border border-paper-200 bg-white p-7 sm:p-8">
                            <span class="absolute right-7 top-7 text-gold-200 sm:right-8 sm:top-8" aria-hidden="true">
                                @include('components.icon', ['name' => 'quote', 'class' => 'h-10 w-10 fill-current stroke-0'])
                            </span>

                            <span class="flex items-center gap-0.5 text-gold-500" role="img" aria-label="Five stars">
                                @for ($i = 0; $i < 5; $i++)
                                    @include('components.icon', ['name' => 'star', 'class' => 'h-4 w-4 fill-current stroke-0'])
                                @endfor
                            </span>

                            <blockquote class="mt-5 flex-1 text-base leading-relaxed text-coal-700">
                                {{ $review['quote'] }}
                            </blockquote>

                            <figcaption class="mt-7 flex items-center gap-3.5 border-t border-paper-200 pt-6">
                                <span
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-base font-semibold text-coal-950">
                                    {{ Str::substr($review['name'], 0, 1) }}
                                </span>
                                <span>
                                    <span class="block font-semibold text-coal-900">{{ $review['name'] }}</span>
                                    <span class="block text-sm text-coal-600">{{ $review['location'] }}</span>
                                </span>
                            </figcaption>
                        </figure>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex items-center justify-between gap-6">
                {{-- Filled in by site.js: one dot per stop. --}}
                <div data-carousel-dots class="flex items-center" role="group" aria-label="Choose a review"></div>

                <div class="flex gap-2.5">
                    <button type="button" data-carousel-prev
                        class="flex h-12 w-12 items-center justify-center rounded-full border border-paper-300 bg-white text-coal-800 transition hover:border-gold-500 hover:bg-gold-500 hover:text-coal-950"
                        aria-label="Previous review">
                        @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4 rotate-180'])
                    </button>
                    <button type="button" data-carousel-next
                        class="flex h-12 w-12 items-center justify-center rounded-full border border-paper-300 bg-white text-coal-800 transition hover:border-gold-500 hover:bg-gold-500 hover:text-coal-950"
                        aria-label="Next review">
                        @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-4 w-4'])
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
