<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    {{--
    <meta charset="UTF-8"> --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge">
    <link rel="icon" href="https://www.parsvnath.in/favicon/favicon.ico" type="image/x-icon">

    <!-- Favicon and App Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon/web-app-manifest-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon/web-app-manifest-512x512.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}">

    <!-- Web Manifest -->
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">

    <!-- Windows Tile -->
    <meta name="msapplication-TileColor" content="#2d89ef">
    <meta name="msapplication-TileImage" content="{{ asset('favicon/favicon-96x96.png') }}">
    <meta name="theme-color" content="#ffffff">
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MP75RQZVGZ"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-MP75RQZVGZ');
    </script>

    <meta name="google-site-verification" content="0EopPpETcAA6Q5pMQLU0n_1yKwIe8QA6c6goB8_4nQA" />


    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    @php
        use Illuminate\Support\Facades\Request;

        $currentUrl = request()->fullUrl();
        $domain = request()->getSchemeAndHttpHost();

        $uriData = [
            Request::segment(1) ?? 'na',
            Request::segment(2) ?? 'na',
            Request::segment(3) ?? 'na',
            Request::segment(4) ?? 'na',
            Request::segment(5) ?? 'na',
        ];

        $metaData = \App\Models\Metas::fetchMetaTagsBySlug($uriData);
        $isHomePage = request()->path() === '';
    @endphp

    @if ($metaData)
        <title>{{ $metaData->meta_title }}</title>
        <meta name="description" content="{{ $metaData->meta_description }}">
        <meta name="keywords" content="{{ $metaData->meta_keywords }}">

        <!-- OG Tags -->
        <meta property="og:title" content="{{ $metaData->og_title ?? $metaData->meta_title }}">
        <meta property="og:description" content="{{ $metaData->og_description ?? $metaData->meta_description }}">
        <meta property="og:type" content="{{ $metaData->og_type ?? 'website' }}">
        <meta property="og:site_name" content="{{ $metaData->og_site_name ?? 'Parsvnath Publication House' }}">
        <meta property="og:image" content="{{ $metaData->og_image ?? '' }}">
        <meta property="og:url" content="{{ $currentUrl }}">


        <!-- Canonical -->
        @if (!empty($metaData->sitemap_url) && $metaData->sitemap_url != 'na')
            <link rel="canonical" href="{{ $domain . '/' . ltrim($metaData->sitemap_url, '/') }}">
        @else
            <link rel="canonical" href="{{ $domain }}">
        @endif

        <!-- Schema -->
        {!! $metaData->schema_markup ?? '' !!}

        <!-- Indexing -->
        @if ($metaData->no_index_status === 'Y')
            <meta name="robots" content="noindex">
        @else
            <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
        @endif

        <!-- General Searchbot Rules -->
        <meta name="robots" content="noarchive">
        <meta name="revisit-after" content="1 days">
        <meta name="googlebot" content="noodp">
        <meta name="msnbot" content="noodp">
        <meta name="slurp" content="noodp, noydir">
        <meta name="teoma" content="noodp">
    @else
        <!-- Default Fallback Tags (homepage or if meta not found) -->
        <title>Parsvnath Publishing House – India’s Best in Publishing</title>
        <meta name="description"
            content="test Parsvnath Publishing House is India’s best in publishing, delivering precision, purpose, and passion through high-quality books, journals, and academic publications. Trusted by authors and institutions nationwide.">
        <meta name="keywords"
            content="Test Parsvnath Publishing House, best publishing house in India, publishing with precision, book publishing India, academic publishing, journals publishing, Indian publishers, professional publishing services">

        <!-- OG & Twitter (default) -->
        <meta property="og:title" content="Parsvnath Publishing House – India’s Best in Publishing">
        <meta property="og:description"
            content="Parsvnath Publishing House is India’s best in publishing, delivering precision, purpose, and passion through high-quality books, journals, and academic publications. Trusted by authors and institutions nationwide.">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Parsvnath Publishing House">
        <meta property="og:url" content="{{ $currentUrl }}">

        @if (!$isHomePage)
            <meta name="robots" content="noindex">
        @endif
    @endif

</head>

<body class="d-flex flex-column min-vh-100" data-has-fixed-nav="1">

    @php
        // Define routes where navbar should be displayed
        $navbarRoutes = ['home', 'about', 'contact', 'journals.index', 'journals.landing'];
        $currentRoute = Route::currentRouteName();
        $showNavbar = in_array($currentRoute, $navbarRoutes) ||
            request()->is('/') ||
            request()->is('about') ||
            request()->is('contact') ||
            request()->is('journals') ||
            request()->is('journals/*');
    @endphp

    @if($showNavbar)
        @include('components.navbar')
    @endif