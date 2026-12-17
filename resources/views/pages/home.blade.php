@php
    $site = config('site');
    $contact = $site['contact'];
@endphp
<x-layouts.app
    title="Marine Surveyors in Fujairah, UAE | Azzure Marine Associates"
    description="UAE based marine surveying company in Fujairah. Bunker, P&I claims, hull and machinery, pre purchase, cargo, liquid cargo, TMSA audit and lashing surveys."
    :structured-data="$structuredData"
    :header-overlay="true">

    <x-hero
        eyebrow="UAE based marine surveyors"
        title='<span>Marine Surveying</span> <span class="hero__accent">&amp; Technical</span> <span>Inspection</span>'
        :lead="$site['company']['tagline']"
        alt="Container ship underway at sea, viewed head on from the bow">
        <a class="btn btn-accent btn-lg" href="#enquiry">Request an Inspection <x-icon name="arrow" /></a>
        <a class="link-arrow link-arrow--light" href="{{ route('services.index') }}">Explore our services <x-icon name="arrow" width="18" height="18" /></a>
    </x-hero>

    {{-- Services: four columns on desktop, two on tablet, native swipe row on phones. --}}
    <section class="section" id="services" aria-labelledby="services-title">
        <div class="container">
            <header class="section-intro section-intro--split">
                <div>
                    <p class="eyebrow">Marine services</p>
                    <h2 class="display-title" id="services-title">Survey, inspection and audit services</h2>
                </div>
                <div class="section-intro__aside">
                    <p class="section-intro__text">For ship owners, ship managers, charterers, insurers and cargo interests.</p>
                    <a class="link-arrow" href="{{ route('services.index') }}">All services <x-icon name="arrow" width="18" height="18" /></a>
                </div>
            </header>

            <div class="service-grid service-grid--swipe">
                @foreach ($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section about-band" id="about" aria-labelledby="about-title">
        <div class="container about-band__grid">
            <figure class="about-band__media reveal">
                <picture>
                    {{-- Below 992px the frame is 3:2, so phones get the 3:2 crop instead of a cropped 4:5 file. --}}
                    <source media="(max-width: 991.98px)" type="image/avif" sizes="100vw"
                            srcset="{{ Img::to('images/photos/coastal-oil-terminal-3x2-800.avif') }} 800w, {{ Img::to('images/photos/coastal-oil-terminal-3x2-1280.avif') }} 1280w">
                    <source media="(max-width: 991.98px)" type="image/webp" sizes="100vw"
                            srcset="{{ Img::to('images/photos/coastal-oil-terminal-3x2-800.webp') }} 800w, {{ Img::to('images/photos/coastal-oil-terminal-3x2-1280.webp') }} 1280w">
                    <source type="image/avif" sizes="(min-width: 992px) 40vw, 100vw"
                            srcset="{{ Img::to('images/photos/coastal-oil-terminal-4x5-640.avif') }} 640w, {{ Img::to('images/photos/coastal-oil-terminal-4x5-960.avif') }} 960w">
                    <img src="{{ Img::to('images/photos/coastal-oil-terminal-4x5-640.webp') }}" sizes="(min-width: 992px) 40vw, 100vw"
                         srcset="{{ Img::to('images/photos/coastal-oil-terminal-4x5-640.webp') }} 640w, {{ Img::to('images/photos/coastal-oil-terminal-4x5-960.webp') }} 960w"
                         width="640" height="800" alt="Tanker berthed at a coastal oil terminal below green hills" loading="lazy" decoding="async">
                </picture>
            </figure>

            <div class="about-band__content">
                <p class="eyebrow">About Azzure Marine</p>
                <h2 class="display-title" id="about-title">Quality marine services, delivered from Fujairah</h2>
                <p class="lead-text">{{ $site['company']['summary'] }} {{ $site['company']['experience'] }}</p>

                <ul class="principles-list">
                    @foreach ($site['principles'] as $principle)
                        <li>
                            <h3>{{ $principle['title'] }}</h3>
                            <p>{{ $principle['text'] }}</p>
                        </li>
                    @endforeach
                </ul>

                <a class="link-arrow" href="{{ route('about') }}">More about the company <x-icon name="arrow" width="18" height="18" /></a>
            </div>
        </div>
    </section>

    <section class="section coverage" id="coverage" aria-labelledby="coverage-title">
        <div class="container">
            <div class="coverage__head">
                <div>
                    <p class="eyebrow">Operational coverage</p>
                    <h2 class="display-title" id="coverage-title">Based in Fujairah, United Arab Emirates</h2>
                </div>
                <p>Our team operates from Fujairah. Contact the office to arrange attendance for your vessel, port or location.</p>
            </div>

            <ul class="coverage__grid">
                <li>
                    <span class="coverage__label">Head office</span>
                    <p class="coverage__value">{{ $site['company']['legal_name'] }}</p>
                    <p class="coverage__meta">{{ $contact['address']['po_box'] }}, {{ $contact['address']['locality'] }}, {{ $contact['address']['country'] }}</p>
                </li>
                <li>
                    <span class="coverage__label">Telephone</span>
                    <p class="coverage__value"><a href="{{ $contact['phone']['href'] }}">{{ $contact['phone']['display'] }}</a></p>
                    <p class="coverage__meta">Mobile <a href="{{ $contact['mobile']['href'] }}">{{ $contact['mobile']['display'] }}</a></p>
                </li>
                <li>
                    <span class="coverage__label">Partner office, {{ $site['partner']['city'] }}</span>
                    <p class="coverage__value">{{ $site['partner']['name'] }}</p>
                    <p class="coverage__meta">{{ $site['partner']['address'] }}</p>
                </li>
            </ul>
        </div>
    </section>

    <x-enquiry-band :services="$services" />
</x-layouts.app>
