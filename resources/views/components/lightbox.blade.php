{{-- Opened by any [data-lightbox-trigger] on the page (resources/js/site.js). --}}
<div id="lightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-coal-950/95 p-4" role="dialog"
    aria-modal="true" aria-label="Project photo">
    <div class="absolute inset-0" data-lightbox-close></div>
    <button type="button" data-lightbox-close
        class="absolute right-4 top-4 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/25 text-white transition hover:bg-white hover:text-coal-900"
        aria-label="Close">
        @include('components.icon', ['name' => 'close', 'class' => 'h-5 w-5'])
    </button>
    <button type="button" data-lightbox-step="-1"
        class="absolute left-4 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 text-white transition hover:bg-white hover:text-coal-900"
        aria-label="Previous photo">
        @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-5 w-5 rotate-180'])
    </button>
    <button type="button" data-lightbox-step="1"
        class="absolute right-4 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 text-white transition hover:bg-white hover:text-coal-900"
        aria-label="Next photo">
        @include('components.icon', ['name' => 'chevron-right', 'class' => 'h-5 w-5'])
    </button>
    <figure class="relative max-h-full w-full max-w-4xl">
        <img data-lightbox-image src="" alt="" class="max-h-[80vh] w-full rounded-2xl object-contain">
        <figcaption data-lightbox-caption class="mt-4 text-center text-sm text-white/75"></figcaption>
    </figure>
</div>
