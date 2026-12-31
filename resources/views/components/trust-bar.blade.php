@php
    $site = config('site');
@endphp
<section class="border-b border-stoneish-200 bg-white">
    <div class="container grid grid-cols-2 divide-stoneish-200 py-8 sm:divide-x lg:grid-cols-4">
        @foreach ($site['stats'] as $index => $stat)
            <div data-reveal data-reveal-delay="{{ $index + 1 }}"
                class="px-2 py-4 text-center sm:px-6">
                <p class="font-display text-3xl font-extrabold text-clay-600 sm:text-4xl">{{ $stat['value'] }}</p>
                <p class="mt-1.5 text-sm text-ink-600">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>
