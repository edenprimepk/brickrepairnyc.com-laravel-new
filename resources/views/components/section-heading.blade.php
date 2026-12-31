@php
    $align = $align ?? 'center';
    $tone = $tone ?? 'dark';
    $eyebrow = $eyebrow ?? null;
    $body = $body ?? null;
    $tag = $tag ?? 'h2';
@endphp
<div data-reveal
    class="{{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    @if ($eyebrow)
        <p class="{{ $tone === 'light' ? 'eyebrow-light' : 'eyebrow' }}">
            <span class="h-px w-6 {{ $tone === 'light' ? 'bg-amber-400' : 'bg-clay-600' }}"></span>
            {{ $eyebrow }}
        </p>
    @endif
    <{{ $tag }} class="mt-4 {{ $tone === 'light' ? '!text-white' : '' }}">{!! $title !!}</{{ $tag }}>
    @if ($body)
        <p class="mt-4 text-base leading-relaxed sm:text-[17px] {{ $tone === 'light' ? 'text-white/70' : 'text-ink-600' }}">
            {!! $body !!}
        </p>
    @endif
</div>
