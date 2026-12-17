@props(['size' => 48])
{{-- Official Azzure Marine Associates mark (cropped from the original logo lockup, unaltered). --}}
<picture class="brand-mark">
    <source type="image/webp" srcset="{{ Img::to('images/azzure-marine-mark-56.webp') }} 1x, {{ Img::to('images/azzure-marine-mark-112.webp') }} 2x">
    <img src="{{ Img::to('images/azzure-marine-mark-56.png') }}" srcset="{{ Img::to('images/azzure-marine-mark-112.png') }} 2x"
         width="{{ round($size * 56 / 59) }}" height="{{ $size }}" alt="" decoding="async">
</picture>
