@php
    $site = config('site');
    $contact = $site['contact'];
    $policies = collect($site['policies'])->keyBy('title');
    $vision = $policies['Vision & Mission'];
    $ethics = $policies['Ethics Policy'];
    $values = $policies->only(['Core Values', 'Quality Policy', 'Safety & Environmental Policy']);
    $servicesBySlug = $services->keyBy('slug');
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

                <p class="about-band__text">{{ $site['about']['focus'] }}</p>

                {{-- Values and policies now have their own sections below, so this band carries company facts. --}}
                <dl class="about-band__facts">
                    @foreach ($site['about']['facts'] as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                <a class="link-arrow" href="{{ route('about') }}">More about the company <x-icon name="arrow" width="18" height="18" /></a>
            </div>
        </div>
    </section>

    {{-- Mission & Vision: navy band, statement left, ship's bridge photograph right. --}}
    <section class="section mission" id="mission" aria-labelledby="mission-title">
        <div class="container mission__grid">
            <div class="mission__content reveal">
                <p class="eyebrow eyebrow--light">Mission &amp; Vision</p>
                <h2 class="display-title" id="mission-title">The preferred choice for quality marine services</h2>
                <blockquote class="mission__statement">
                    <p>{{ $vision['text'] }}</p>
                </blockquote>
                <div class="mission__approach">
                    <h3>Our approach</h3>
                    <p>{{ $site['about']['intro'][1] }}</p>
                </div>
            </div>

            <figure class="mission__media reveal">
                <picture>
                    <source media="(max-width: 991.98px)" type="image/avif" sizes="100vw"
                            srcset="{{ Img::to('images/photos/bridge-helm-3x2-800.avif') }} 800w, {{ Img::to('images/photos/bridge-helm-3x2-1280.avif') }} 1280w">
                    <source media="(max-width: 991.98px)" type="image/webp" sizes="100vw"
                            srcset="{{ Img::to('images/photos/bridge-helm-3x2-800.webp') }} 800w, {{ Img::to('images/photos/bridge-helm-3x2-1280.webp') }} 1280w">
                    <source type="image/avif" sizes="(min-width: 992px) 40vw, 100vw"
                            srcset="{{ Img::to('images/photos/bridge-helm-4x5-640.avif') }} 640w, {{ Img::to('images/photos/bridge-helm-4x5-960.avif') }} 960w">
                    <img src="{{ Img::to('images/photos/bridge-helm-4x5-640.webp') }}" sizes="(min-width: 992px) 40vw, 100vw"
                         srcset="{{ Img::to('images/photos/bridge-helm-4x5-640.webp') }} 640w, {{ Img::to('images/photos/bridge-helm-4x5-960.webp') }} 960w"
                         width="640" height="800" alt="Helm and navigation consoles on a ship's bridge" loading="lazy" decoding="async">
                </picture>
            </figure>
        </div>
    </section>

    {{-- Core values, quality, safety and ethics, from the official company policies. --}}
    <section class="section section--light values" id="values" aria-labelledby="values-title">
        <div class="container">
            <header class="section-intro section-intro--split">
                <div>
                    <p class="eyebrow">Values and policies</p>
                    <h2 class="display-title" id="values-title">Quality, safety and professional ethics</h2>
                </div>
                <p class="section-intro__text section-intro__aside">The principles behind every survey, inspection and audit we carry out.</p>
            </header>

            <ul class="values__grid">
                @foreach ($values as $policy)
                    <li class="values__card reveal">
                        <span class="values__icon"><x-icon :name="$policy['icon']" width="22" height="22" /></span>
                        <h3>{{ $policy['title'] }}</h3>
                        @isset($policy['highlights'])
                            <ul class="values__tags" aria-label="Our core values">
                                @foreach ($policy['highlights'] as $highlight)
                                    <li>{{ $highlight }}</li>
                                @endforeach
                            </ul>
                        @endisset
                        <p>{{ $policy['text'] }}</p>
                    </li>
                @endforeach
                <li class="values__card values__card--wide reveal">
                    <div class="values__wide-head">
                        <span class="values__icon"><x-icon :name="$ethics['icon']" width="22" height="22" /></span>
                        <h3>{{ $ethics['title'] }}</h3>
                    </div>
                    <ul class="values__points">
                        @foreach (preg_split('/(?<=\.)\s+/', $ethics['text']) as $point)
                            <li><x-icon name="check" width="16" height="16" />{{ $point }}</li>
                        @endforeach
                    </ul>
                </li>
            </ul>
        </div>
    </section>

    {{-- Who we serve: client groups named in the company's own copy, linked to the matching services. --}}
    <section class="section audiences" id="who-we-serve" aria-labelledby="audiences-title">
        <div class="container">
            <header class="section-intro section-intro--split">
                <div>
                    <p class="eyebrow">Who we serve</p>
                    <h2 class="display-title" id="audiences-title">Owners, operators, insurers and cargo interests</h2>
                </div>
                <p class="section-intro__text section-intro__aside">Survey, inspection and audit services matched to the needs of each client group.</p>
            </header>

            <ul class="audiences__grid">
                @foreach ($site['home']['audiences'] as $audience)
                    <li class="audiences__item reveal">
                        <h3>{{ $audience['title'] }}</h3>
                        <p>{{ $audience['text'] }}</p>
                        <ul class="audiences__links">
                            @foreach ($audience['services'] as $slug)
                                @php $linked = $servicesBySlug[$slug]; @endphp
                                <li><a href="{{ $linked['url'] ?? route('services.index') }}">{{ $linked['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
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
                <li class="coverage__card reveal">
                    <span class="coverage__icon"><x-icon name="pin" width="20" height="20" /></span>
                    <span class="coverage__label">Head office, {{ $contact['address']['locality'] }}</span>
                    <p class="coverage__value">{{ $site['company']['legal_name'] }}</p>
                    <p class="coverage__meta">{{ $contact['address']['po_box'] }}, {{ $contact['address']['locality'] }}, {{ $contact['address']['country'] }}</p>
                </li>
                <li class="coverage__card reveal">
                    <span class="coverage__icon"><x-icon name="phone" width="20" height="20" /></span>
                    <span class="coverage__label">Telephone</span>
                    <p class="coverage__value"><a href="{{ $contact['phone']['href'] }}">{{ $contact['phone']['display'] }}</a></p>
                    <p class="coverage__meta">Mobile <a href="{{ $contact['mobile']['href'] }}">{{ $contact['mobile']['display'] }}</a></p>
                </li>
                <li class="coverage__card reveal">
                    <span class="coverage__icon"><x-icon name="anchor" width="20" height="20" /></span>
                    <span class="coverage__label">Partner office, {{ $site['partner']['city'] }}</span>
                    <p class="coverage__value">{{ $site['partner']['name'] }}</p>
                    <p class="coverage__meta">{{ $site['partner']['address'] }}</p>
                    <a class="coverage__link" href="{{ $site['partner']['url'] }}" rel="noopener" target="_blank">Partner website <x-icon name="link" width="14" height="14" /><span class="visually-hidden"> (opens in a new tab)</span></a>
                </li>
            </ul>

            <div class="coverage__actions">
                <a class="btn btn-accent" href="#enquiry">Request attendance <x-icon name="arrow" width="16" height="16" /></a>
                <a class="link-arrow" href="{{ $contact['phone']['href'] }}">Call {{ $contact['phone']['display'] }} <x-icon name="arrow" width="18" height="18" /></a>
            </div>
        </div>
    </section>

    {{-- FAQ: native details/summary, no JavaScript. Answers mirror the FAQPage structured data. --}}
    <section class="section faq" id="faq" aria-labelledby="faq-title">
        <div class="container faq__grid">
            <div class="faq__intro">
                <p class="eyebrow">FAQ</p>
                <h2 class="display-title" id="faq-title">Frequently asked questions</h2>
                <p class="section-intro__text">Answers about our location, services and how to arrange an inspection. For anything else, contact the office.</p>
                <a class="link-arrow" href="{{ route('contact') }}">Contact us <x-icon name="arrow" width="18" height="18" /></a>
            </div>

            <div class="faq__list">
                @foreach ($faqs as $faq)
                    <details class="faq__item" name="faq" @if ($loop->first) open @endif>
                        <summary><span>{{ $faq['question'] }}</span><span class="faq__toggle" aria-hidden="true"></span></summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <x-enquiry-band :services="$services" />
</x-layouts.app>
