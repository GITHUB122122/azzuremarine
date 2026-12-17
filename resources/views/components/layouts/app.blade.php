@props([
    'title',
    'description',
    'canonical' => null,
    'ogImage' => 'images/og/home.jpg',
    'ogImageAlt' => 'Container ship underway at sea, viewed head on from the bow',
    'structuredData' => null,
    'headerOverlay' => false,
])
@php
    $site = config('site');
    $path = trim(request()->path(), '/');
    $canonical ??= $site['canonical_url'].'/'.($path === '' ? '' : $path);
@endphp
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $site['indexable'] ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#0b2340">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['company']['name'] }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="en_GB">
    {{-- 1200x630 JPEG: the most widely supported link preview format. --}}
    <meta property="og:image" content="{{ $site['canonical_url'].'/'.$ogImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $ogImageAlt }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $site['canonical_url'].'/'.$ogImage }}">

    <link rel="icon" type="image/png" sizes="112x117" href="{{ Img::to('images/azzure-marine-mark-112.png') }}">
    <link rel="apple-touch-icon" href="{{ Img::to('images/azzure-marine-mark-112.png') }}">

    <link rel="preload" href="{{ asset('fonts/manrope-latin-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/inter-latin-var.woff2') }}" as="font" type="font/woff2" crossorigin>

    <script>document.documentElement.classList.replace('no-js', 'js');</script>
    {{ $head ?? '' }}
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

    @if ($structuredData)
        <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
</head>
<body>
    <a class="skip-link" href="#main">Skip to main content</a>

    <x-site-header :overlay="$headerOverlay" />

    <main id="main">
        {{ $slot }}
    </main>

    <x-site-footer />
</body>
</html>
