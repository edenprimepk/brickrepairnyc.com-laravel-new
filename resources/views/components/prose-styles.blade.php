@php
    $proseFile = public_path('assets/css/prose.css');
    $inlineProse = is_readable($proseFile) ? file_get_contents($proseFile) : null;
@endphp
@if ($inlineProse)
    <style>{!! $inlineProse !!}</style>
@else
    <link href="{{ \App\Support\Asset::versioned('assets/css/prose.css') }}" rel="stylesheet">
@endif
