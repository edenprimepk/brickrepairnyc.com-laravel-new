@extends('components.master-layout')

@php

    $service = config('site.services.brick-steps-repair');

@endphp
@section('meta-tags')
    <title>Expert Brick Steps Repair Services in New York City</title>
    <meta name="description" content="Professional brick steps repair services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.">
@endsection

@section('og-tags')
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Expert Brick Steps Repair Services in New York City" />
    <meta property="og:description" content="Professional brick steps repair services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions." />
    <meta property="og:url" content="{{ url('brick-steps-repair') }}" />
    <meta property="og:site_name" content="Falcon Brickworks NYC" />
    <meta property="og:image" content="{{ asset('assets/img/' . $service['image']) }}" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
    @include('components.service-detail', ['service' => $service])
@endsection
