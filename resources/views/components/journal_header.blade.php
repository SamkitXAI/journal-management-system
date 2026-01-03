<!DOCTYPE html>
<html lang="en">

<head>
    {{-- <meta charset="UTF-8"> --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge">
    <link rel="icon" href="https://www.parsvnath.in/favicon/favicon.ico" type="image/x-icon">

    <!-- Google tag (gtag.js) -->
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

    @php
        $currentUrl = request()->fullUrl();
        $domain = request()->getSchemeAndHttpHost();

        $uriData = [
            \Illuminate\Support\Facades\Request::segment(1) ?? 'na',
            \Illuminate\Support\Facades\Request::segment(2) ?? 'na',
            \Illuminate\Support\Facades\Request::segment(3) ?? 'na',
            \Illuminate\Support\Facades\Request::segment(4) ?? 'na',
            \Illuminate\Support\Facades\Request::segment(5) ?? 'na',
        ];

        // 1) Try to get meta from DB (your existing logic)
        $metaData = \App\Models\Metas::fetchMetaTagsBySlug($uriData);
        $isHomePage = request()->path() === '';

        // 2) Only if NO meta found in DB, try to auto-generate for article pages
        if (!$metaData) {
            $isArticlePage =
                \Illuminate\Support\Facades\Request::segment(1) === 'journals' &&
                \Illuminate\Support\Facades\Request::segment(3) === 'articles';

            if ($isArticlePage) {
                $articleSlug = \Illuminate\Support\Facades\Request::segment(4);

                $article = \App\Models\Article::where('slug', $articleSlug)->first();

                if ($article) {
                    // Base title from article
                    $baseTitle = $article->meta_title ?? $article->title;

                    // <title> tag
                    $title = $baseTitle . ' | Parsvnath Publishing House';

                    // 🔹 DESCRIPTION = TITLE (as requested)
                    $description = $baseTitle;

                    // Keywords from meta if present, else derived from title
                    $keywords =
                        $article->meta_keywords ??
                        ($article->keywords ??
                            \Illuminate\Support\Str::of($baseTitle)->lower()->replace('  ', ' ')->replace(' ', ', '));

                    $metaData = (object) [
                        'meta_title' => $title,
                        'meta_description' => $description,
                        'meta_keywords' => $keywords,
                        'og_title' => $title,
                        'og_description' => $description,
                        'og_type' => 'article',
                        'og_site_name' => 'Parsvnath Publishing House',
                        'og_image' => $article->cover_image_url ?? null,
                        'sitemap_url' => $article->sitemap_url ?? request()->path(),
                        'schema_markup' => $article->schema_markup ?? null,
                        'no_index_status' => 'N',
                    ];
                }
            }
        }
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



    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
</head>

<body class="d-flex flex-column min-vh-100 bg-white text-gray-900 font-sans">
    <header>
        <!-- Top Bar -->
        <div class="top-bar">
            {{-- <div class="container d-flex justify-content-between align-items-center">
                <a href="#" class="springer-logo text-decoration-none"><strong>Parsvnath Publishing House</strong> <span class="fw-light"></span></a>
                <a href="#" class="text-decoration-none">Log in</a>
            </div> --}}
            <a href="{{ route('home') }}" class="springer-logo text-decoration-none ms-3">
                <img src="{{ asset('assets/img/logos/PPHlogo.png') }}" alt="Parsvnath Publishing House Logo"
                    height="50">
            </a>
            <div class="container d-flex justify-content-between align-items-center">
                {{-- <a href="#" class="text-decoration-none">Log in</a> --}}
            </div>

        </div>

        <!-- Main Header Navigation -->
        <!-- Publication level code-->
        {{-- <div class="header-main-nav">
            <div class="container d-flex justify-content-between align-items-center flex-wrap">
                <nav class="d-flex align-items-center">
                    <a href="#" class="nav-link">Find a journal</a>
                    <a href="#" class="nav-link">Publish with us</a>
                    <a href="#" class="nav-link">Track your research</a>
                </nav>
                <div class="d-flex align-items-center mt-2 mt-md-0">
                    <form class="search-form me-3">
                        <i class="bi bi-search search-icon"></i>
                        <input class="form-control form-control-sm" type="search" placeholder="Search">
                    </form>
                    <a href="#" class="text-decoration-none text-dark"><i class="bi bi-cart me-1"></i> Cart</a>
                </div>
            </div>
        </div> --}}


    </header>
