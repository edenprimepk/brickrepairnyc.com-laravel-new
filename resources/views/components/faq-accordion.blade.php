@php
    $faqs = $faqs ?? config('site.faqs');
@endphp
<div data-accordion class="divide-y divide-stoneish-200 overflow-hidden rounded-xl border border-stoneish-200 bg-white">
    @foreach ($faqs as $index => $faq)
        <details class="group cv-row" @if ($index === 0) open @endif>
            <summary
                class="flex cursor-pointer list-none items-start justify-between gap-4 px-5 py-5 transition hover:bg-stoneish-50 sm:px-7">
                <h3 class="text-base font-bold text-ink-950 sm:text-lg">{{ $faq['q'] }}</h3>
                <span
                    class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-stoneish-300 text-ink-600 transition duration-300 group-open:rotate-180 group-open:border-clay-600 group-open:bg-clay-600 group-open:text-white">
                    @include('components.icon', ['name' => 'chevron-down', 'class' => 'h-3.5 w-3.5'])
                </span>
            </summary>
            <div class="px-5 pb-6 pr-14 text-[15px] leading-relaxed text-ink-600 sm:px-7 sm:pr-20">
                {{ $faq['a'] }}
            </div>
        </details>
    @endforeach
</div>
