@php
    $align = $align ?? 'center';
    $tone = $tone ?? 'dark';
    $eyebrow = $eyebrow ?? null;
    $body = $body ?? null;
    $tag = $tag ?? 'h2';
    $light = $tone === 'light';
@endphp
<div data-reveal class="{{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    @if ($eyebrow)
        <p class="{{ $light ? 'eyebrow-light' : 'eyebrow' }}">{{ $eyebrow }}</p>
    @endif
    <{{ $tag }} class="mt-5 {{ $light ? '!text-white' : '' }}">{!! $title !!}</{{ $tag }}>
    @if ($body)
        <p class="mt-5 text-base leading-relaxed sm:text-[17px] {{ $light ? 'text-white/75' : 'text-coal-600' }}">
            {!! $body !!}
        </p>
    @endif
</div>
