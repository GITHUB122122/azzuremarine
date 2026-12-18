@props(['tone' => 'white', 'context' => 'header'])
{{--
    Official Azzure Marine Associates logo lockup (emblem and company name in one image).
    tone: white on dark backgrounds (header, mobile menu, footer), blue on light backgrounds.
    context: picks the rendered widths from resources/scss/components/_header.scss.
    The header copy is above the fold and loads eagerly; every other copy is lazy loaded.
--}}
@php
    $base = 'images/azzure-'.($tone === 'blue' ? 'blue' : 'white');
    $sizes = [
        'header' => '(min-width: 1200px) 272px, (min-width: 992px) 248px, (min-width: 576px) 236px, 220px',
        'footer' => '280px',
    ][$context] ?? '240px';
    // Intrinsic ratio from the smallest variant, so width and height always match the artwork.
    [$w, $h] = @getimagesize(public_path("{$base}-240.webp")) ?: [240, 47];
@endphp
<img class="brand-logo brand-logo--{{ $context }}"
     src="{{ Img::fallback($base, 'webp', 480) }}" srcset="{{ Img::srcset($base, 'webp') }}" sizes="{{ $sizes }}"
     width="{{ $w }}" height="{{ $h }}" alt="{{ config('site.company.legal_name') }}" decoding="async"
     @if ($context !== 'header') loading="lazy" @endif>
