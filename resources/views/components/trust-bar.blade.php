@php
    $site = config('site');
@endphp
<section class="border-y border-paper-200 bg-white" aria-label="At a glance">
    <dl class="container grid grid-cols-2 lg:grid-cols-4">
        @foreach ($site['stats'] as $index => $stat)
            <div data-reveal data-reveal-delay="{{ $index + 1 }}"
                class="flex flex-col-reverse gap-2 px-2 py-8 sm:px-8 sm:py-10 {{ $index % 2 ? 'border-l border-paper-200' : '' }} {{ $index > 1 ? 'border-t border-paper-200 lg:border-t-0' : '' }} {{ $index === 2 ? 'lg:border-l' : '' }}">
                <dt class="text-sm text-coal-600">{{ $stat['label'] }}</dt>
                <dd class="font-display text-4xl font-bold tracking-tight text-coal-900 sm:text-5xl">{{ $stat['value'] }}</dd>
            </div>
        @endforeach
    </dl>
</section>
