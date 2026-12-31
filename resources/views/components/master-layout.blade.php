<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    @include('components.header')
    @yield('meta-tags')
    @yield('og-tags')
</head>

<body class="min-h-screen bg-stoneish-50">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PT9RGLM5" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    @include('components.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('components.footer')

    <script src="{{ \App\Support\Asset::versioned('assets/js/site.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
