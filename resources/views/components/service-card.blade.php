@php
    $index = $index ?? 0;
@endphp
{{-- The card holds no other interactive content, so the whole thing is one link:
     a full-size touch target with no stretched-pseudo-element trickery. --}}
<article data-reveal data-reveal-delay="{{ $index % 3 + 1 }}" class="cv-card h-full">
    <a href="{{ route($service['route']) }}"
        class="group relative flex h-full flex-col overflow-hidden rounded-xl border border-stoneish-200 bg-white shadow-card transition duration-300 hover:-translate-y-1 hover:border-stoneish-300 hover:shadow-lift">
        <span class="relative block aspect-[2/1] overflow-hidden bg-stoneish-200 sm:aspect-[16/10]">
            @include('components.picture', [
                'src' => $service['image'],
                'alt' => $service['alt'],
                'sizes' => '(max-width: 639px) calc(100vw - 2.5rem), (max-width: 1023px) calc(50vw - 2rem), 372px',
                'maxWidth' => 960,
                'class' => 'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105',
                'wrapperClass' => 'block h-full w-full',
            ])
            <span class="absolute inset-0 bg-gradient-to-t from-ink-950/45 via-transparent to-transparent"></span>
            <span
                class="absolute left-4 top-4 rounded-md bg-ink-950/80 px-2.5 py-1 font-display text-[11px] font-bold uppercase tracking-widest text-amber-400">
                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
            </span>
        </span>

        <span class="flex flex-1 flex-col p-5 sm:p-6">
            <h3 class="text-lg transition group-hover:text-clay-600 sm:text-xl">{{ $service['title'] }}</h3>
            <span class="mt-2.5 block flex-1 text-[15px] leading-relaxed text-ink-600">{{ $service['summary'] }}</span>
            <span
                class="mt-4 inline-flex items-center gap-2 font-display text-[13px] font-bold uppercase tracking-[0.12em] text-clay-600 transition group-hover:gap-3">
                Read more
                @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
            </span>
        </span>
    </a>
</article>
