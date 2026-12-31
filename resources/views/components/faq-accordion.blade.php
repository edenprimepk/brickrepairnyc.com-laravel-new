@php
    $faqs = $faqs ?? config('site.faqs');
@endphp
<div data-accordion class="border-t border-paper-300">
    @foreach ($faqs as $index => $faq)
        <details class="group cv-row border-b border-paper-300" @if ($index === 0) open @endif>
            <summary class="flex cursor-pointer list-none items-start justify-between gap-6 py-6">
                <h3 class="text-[17px] font-semibold text-coal-900 transition group-hover:text-gold-700 sm:text-lg">
                    {{ $faq['q'] }}</h3>
                <span
                    class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-paper-300 text-coal-700 transition duration-300 group-open:rotate-180 group-open:border-gold-500 group-open:bg-gold-500 group-open:text-coal-950">
                    @include('components.icon', ['name' => 'chevron-down', 'class' => 'h-3.5 w-3.5'])
                </span>
            </summary>
            <div class="max-w-2xl pb-7 pr-12 text-base leading-relaxed text-coal-600">
                {{ $faq['a'] }}
            </div>
        </details>
    @endforeach
</div>
