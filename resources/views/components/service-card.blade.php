@php
    $index = $index ?? 0;
    // Position in the catalogue. Lists that are not the full catalogue (related
    // services) leave it out rather than renumber from one.
    $number = $number ?? null;
@endphp
{{-- The card holds no other interactive content, so the whole thing is one link:
     a full-size touch target with no stretched-pseudo-element trickery. --}}
<article data-reveal data-reveal-delay="{{ $index % 3 + 1 }}" class="cv-card h-full">
    <a href="{{ route($service['route']) }}"
        class="group flex h-full flex-col rounded-2xl border border-paper-200 bg-white p-2.5 transition duration-300 hover:border-paper-300 hover:shadow-lift">
        <span class="relative block aspect-[16/10] overflow-hidden rounded-xl bg-paper-200">
            @include('components.picture', [
                'src' => $service['image'],
                'alt' => $service['alt'],
                'sizes' => '(max-width: 639px) calc(100vw - 3.5rem), (max-width: 1023px) calc(50vw - 3rem), 364px',
                'maxWidth' => 960,
                'class' => 'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105',
                'wrapperClass' => 'block h-full w-full',
            ])
        </span>

        <span class="flex flex-1 flex-col px-4 pb-4 pt-6 sm:px-5 sm:pb-5">
            <span class="text-xs font-semibold uppercase tracking-[0.16em] text-gold-700">
                {{ $number ? 'No. ' . str_pad($number, 2, '0', STR_PAD_LEFT) : 'Masonry service' }}
            </span>
            <h3 class="mt-2 transition group-hover:text-gold-700">{{ $service['title'] }}</h3>
            <span class="mt-3 block flex-1 text-[15px] leading-relaxed text-coal-600">{{ $service['summary'] }}</span>
            <span class="link-arrow mt-6 border-t border-paper-200 pt-5 group-hover:gap-3 group-hover:text-gold-800">
                View service
                @include('components.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
            </span>
        </span>
    </a>
</article>
