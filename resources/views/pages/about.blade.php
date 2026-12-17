@php
    $site = config('site');
    $about = $site['about'];
    $contact = $site['contact'];
@endphp
<x-layouts.app
    title="About Azzure Marine Associates | Marine Surveyors, Fujairah"
    description="Azzure Marine Associates FZE is a Fujairah based maritime services company supporting shipowners and shipping companies with marine survey and consultancy."
    :structured-data="$structuredData">

    <x-page-header eyebrow="About Us" title="About Azzure Marine Associates" :lead="$site['company']['tagline']" :breadcrumbs="$breadcrumbs"
        background="images/banners/about" background-alt="Tanker berthed at a coastal oil terminal below green hills" />

    <section class="section" aria-labelledby="who-title">
        <div class="container">
            <p class="eyebrow">Who we are</p>
            <h2 class="display-title visually-hidden" id="who-title">Who we are</h2>
            <div class="intro-grid">
                <p class="prose__lead">{{ $about['intro'][0] }}</p>
                <div>
                    @foreach (array_slice($about['intro'], 1) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                    <p>{{ $about['focus'] }}</p>
                    <p>{{ $site['company']['experience'] }}</p>
                    <a class="link-arrow" href="{{ route('services.index') }}">Explore our services <x-icon name="arrow" width="18" height="18" /></a>
                </div>
            </div>

            <dl class="facts-strip">
                @foreach ($about['facts'] as $label => $value)
                    <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                @endforeach
                <div><dt>Telephone</dt><dd><a href="{{ $contact['phone']['href'] }}">{{ $contact['phone']['display'] }}</a></dd></div>
            </dl>
        </div>
    </section>

    <section class="section section--light" aria-labelledby="policies-title">
        <div class="container">
            <header class="section-intro section-intro--split">
                <div>
                    <p class="eyebrow">Values and policies</p>
                    <h2 class="display-title" id="policies-title">How we work</h2>
                </div>
                <p class="section-intro__text section-intro__aside">The principles behind every survey, inspection and audit we carry out.</p>
            </header>
            <ul class="policy-list">
                @foreach ($site['policies'] as $policy)
                    <li class="reveal">
                        <h3>{{ $policy['title'] }}</h3>
                        <p>{{ $policy['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section" aria-labelledby="team-title">
        <div class="container">
            <p class="eyebrow">Leadership</p>
            <h2 class="visually-hidden" id="team-title">Our people</h2>
            @foreach ($site['team'] as $person)
                <article class="person reveal">
                    <picture class="person__photo">
                        <source type="image/avif" srcset="{{ Img::to($person['image'].'-280.avif') }} 280w, {{ Img::to($person['image'].'-541.avif') }} 541w" sizes="(min-width: 768px) 300px, 80vw">
                        <img src="{{ Img::to($person['image'].'-541.webp') }}" srcset="{{ Img::to($person['image'].'-280.webp') }} 280w, {{ Img::to($person['image'].'-541.webp') }} 541w" sizes="(min-width: 768px) 300px, 80vw"
                             width="{{ $person['image_width'] }}" height="{{ $person['image_height'] }}" alt="Portrait of {{ $person['name'] }}" loading="lazy" decoding="async">
                    </picture>
                    <div class="prose">
                        <h3 class="person__name">{{ $person['name'] }}</h3>
                        <p class="person__role">Aframax tanker master and class qualified Lead Auditor</p>
                        @foreach ($person['bio'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section section--light" id="partnerships" aria-labelledby="partnerships-title">
        <div class="container">
            <p class="eyebrow">Partnerships</p>
            <h2 class="display-title" id="partnerships-title" style="margin-bottom:2rem">Partner office in Dubai</h2>
            <div class="partner">
                <h3 class="partner__name">{{ $site['partner']['name'] }}</h3>
                <p class="partner__address">{{ $site['partner']['address'] }}</p>
                <a class="link-arrow" href="{{ $site['partner']['url'] }}" rel="noopener" target="_blank">aaltomarine.com <x-icon name="link" width="16" height="16" /><span class="visually-hidden"> (opens in a new tab)</span></a>
            </div>
        </div>
    </section>

    <x-cta-band />
</x-layouts.app>
