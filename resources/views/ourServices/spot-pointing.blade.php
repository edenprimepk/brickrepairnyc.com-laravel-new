@extends('components.master-layout')

@php

    $service = config('site.services.spot-pointing');

@endphp
@section('meta-tags')
    <title>Expert Spot Pointing Services in New York City</title>
    <meta name="description" content="Professional spot pointing services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.">
@endsection

@section('og-tags')
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Expert Spot Pointing Services in New York City" />
    <meta property="og:description" content="Professional spot pointing services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions." />
    <meta property="og:url" content="{{ url('spot-pointing') }}" />
    <meta property="og:site_name" content="Falcon Brickworks NYC" />
    <meta property="og:image" content="{{ asset('assets/img/' . $service['image']) }}" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
    @include('components.service-detail', ['service' => $service])
@endsection
