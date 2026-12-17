@props([
    'title',
    'eyebrow' => null,
    'lead' => null,
    'note' => null,
    'image' => 'images/hero-ship',
    'portraitImage' => 'images/hero-ship-portrait',
    'tabletImage' => 'images/hero-ship-tablet',
    'alt' => '',
])
{{--
    Cinematic homepage hero. The photograph covers the whole section; the
    heading sits left of the ship and the copy and actions sit right of it.
    The image is the LCP element: never lazy loaded, fetched at high priority.
    Slots: default (actions).
--}}
<section class="hero" aria-labelledby="hero-title">
    <picture class="hero__media">
        {{-- srcset lists only the variants that exist, so any replacement source size is served correctly. --}}
        <source media="(max-aspect-ratio: 1/1) and (min-aspect-ratio: 13/20)" type="image/avif" sizes="100vw" srcset="{{ Img::srcset($tabletImage, 'avif') }}">
        <source media="(max-aspect-ratio: 1/1) and (min-aspect-ratio: 13/20)" type="image/webp" sizes="100vw" srcset="{{ Img::srcset($tabletImage, 'webp') }}">
        <source media="(max-aspect-ratio: 1/1)" type="image/avif" sizes="100vw" srcset="{{ Img::srcset($portraitImage, 'avif') }}">
        <source media="(max-aspect-ratio: 1/1)" type="image/webp" sizes="100vw" srcset="{{ Img::srcset($portraitImage, 'webp') }}">
        <source type="image/avif" sizes="100vw" srcset="{{ Img::srcset($image, 'avif') }}">
        <img src="{{ Img::fallback($image, 'webp', 1920) }}" sizes="100vw" srcset="{{ Img::srcset($image, 'webp') }}"
             width="1920" height="1080" alt="{{ $alt }}" fetchpriority="high">
    </picture>

    <div class="hero__inner">
        <div class="hero__primary">
            @if ($eyebrow)
                <p class="eyebrow eyebrow--light">{{ $eyebrow }}</p>
            @endif
            <h1 class="hero__title" id="hero-title">{!! $title !!}</h1>
        </div>

        <div class="hero__secondary">
            @if ($lead)
                <p class="hero__text">{{ $lead }}</p>
            @endif
            <div class="hero__actions">{{ $slot }}</div>
            @if ($note)
                <p class="hero__note">{{ $note }}</p>
            @endif
        </div>
    </div>
</section>
