@props([
    'title',
    'eyebrow' => null,
    'lead' => null,
    'breadcrumbs' => [],
    'image' => null,      // base path; uses -4x5-{640,960} (photos) or the srcset passed in $sources
    'imageAlt' => '',
    'sources' => null,    // optional ['avif' => srcset, 'webp' => srcset, 'src' => url, 'width' => , 'height' => ]
    'background' => null, // full width banner photo base, e.g. images/banners/about (-12x5-* wide, -4x5-* phones)
    'backgroundAlt' => '',
])
{{-- Inner page header. With an image it becomes a split editorial header; the photo is the LCP image. --}}
@php
    $sources ??= $image ? [
        'avif' => Img::to($image.'-4x5-640.avif').' 640w, '.Img::to($image.'-4x5-960.avif').' 960w',
        'webp' => Img::to($image.'-4x5-640.webp').' 640w, '.Img::to($image.'-4x5-960.webp').' 960w',
        'src' => Img::to($image.'-4x5-960.webp'), 'width' => 960, 'height' => 1200,
    ] : null;
@endphp
<section @class(['page-header', 'page-header--media' => $sources && ! $background, 'page-header--banner' => $background]) aria-labelledby="page-title">
    @if ($background)
        {{-- Banner photo behind the text: it is the LCP image, so it is high priority and never lazy loaded. --}}
        <picture class="page-header__backdrop">
            <source media="(min-width: 768px)" type="image/avif" sizes="100vw" srcset="{{ Img::srcset($background.'-12x5', 'avif') }}">
            <source media="(min-width: 768px)" type="image/webp" sizes="100vw" srcset="{{ Img::srcset($background.'-12x5', 'webp') }}">
            <source type="image/avif" sizes="100vw" srcset="{{ Img::srcset($background.'-4x5', 'avif') }}">
            <img src="{{ Img::fallback($background.'-4x5', 'webp', 800) }}" srcset="{{ Img::srcset($background.'-4x5', 'webp') }}" sizes="100vw"
                 width="800" height="1000" alt="{{ $backgroundAlt }}" fetchpriority="high">
        </picture>
    @endif
    <div class="container page-header__inner">
        <div class="page-header__text">
            @if ($breadcrumbs)
                <x-breadcrumbs :items="$breadcrumbs" />
            @endif
            @if ($eyebrow)
                <p class="eyebrow">{{ $eyebrow }}</p>
            @endif
            <h1 class="page-header__title" id="page-title">{{ $title }}</h1>
            @if ($lead)
                <p class="page-header__lead">{{ $lead }}</p>
            @endif
            {{ $slot }}
        </div>
        @if ($sources && ! $background)
            <figure class="page-header__media">
                <picture>
                    <source type="image/avif" srcset="{{ $sources['avif'] }}" sizes="(min-width: 992px) 45vw, 100vw">
                    <img src="{{ $sources['src'] }}" srcset="{{ $sources['webp'] }}" sizes="(min-width: 992px) 45vw, 100vw"
                         width="{{ $sources['width'] }}" height="{{ $sources['height'] }}" alt="{{ $imageAlt }}" fetchpriority="high" decoding="async">
                </picture>
            </figure>
        @endif
    </div>
</section>
