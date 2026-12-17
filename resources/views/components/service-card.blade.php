@props(['service', 'sizes' => '(min-width: 1200px) 300px, (min-width: 576px) 45vw, 74vw'])
{{--
    Editorial service tile. Expects: slug, title, summary, image (base path,
    the pipeline adds -4x5-{width}), alt and url.
--}}
@php($href = $service['url'] ?? route('services.index'))
<article class="service-card reveal">
    <div class="service-card__media">
        <picture>
            <source type="image/avif" sizes="{{ $sizes }}"
                    srcset="{{ Img::to($service['image'].'-4x5-400.avif') }} 400w, {{ Img::to($service['image'].'-4x5-560.avif') }} 560w, {{ Img::to($service['image'].'-4x5-640.avif') }} 640w, {{ Img::to($service['image'].'-4x5-800.avif') }} 800w">
            <img src="{{ Img::to($service['image'].'-4x5-640.webp') }}" sizes="{{ $sizes }}"
                 srcset="{{ Img::to($service['image'].'-4x5-400.webp') }} 400w, {{ Img::to($service['image'].'-4x5-560.webp') }} 560w, {{ Img::to($service['image'].'-4x5-640.webp') }} 640w, {{ Img::to($service['image'].'-4x5-800.webp') }} 800w"
                 width="640" height="800" alt="{{ $service['alt'] }}" loading="lazy" decoding="async">
        </picture>
    </div>
    <div class="service-card__body">
        <h3 class="service-card__title"><a class="service-card__link" href="{{ $href }}">{{ $service['title'] }}</a></h3>
        <p class="service-card__summary">{{ $service['summary'] }}</p>
        <span class="service-card__more" aria-hidden="true">View service <x-icon name="arrow" width="16" height="16" /></span>
    </div>
</article>
