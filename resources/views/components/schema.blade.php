{{--
    Prints one schema.org JSON-LD block into <head>.
    @include('components.schema', ['data' => \App\Support\Schema::faq()])
--}}
@push('head')
<script type="application/ld+json">{!! \App\Support\Schema::json($data) !!}</script>
@endpush
