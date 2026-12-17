<x-layouts.app
    title="Marine Survey & Inspection Services, UAE | Azzure Marine"
    description="Bunker, P&I claims, hull and machinery, pre purchase, cargo and port captaincy, liquid cargo, TMSA audit and lashing surveys from Fujairah, UAE."
    :structured-data="$structuredData">

    <x-page-header eyebrow="Marine services" title="Marine Surveying & Inspection Services"
        lead="Azzure Marine Associates is a UAE based marine surveying company providing quality services to ship owners, ship managers, ship charterers and maritime operators."
        :breadcrumbs="$breadcrumbs"
        background="images/banners/services" background-alt="Container cranes loading a container ship at a port terminal" />

    <section class="section" aria-labelledby="services-title">
        <div class="container">
            <h2 class="visually-hidden" id="services-title">Our services</h2>
            <ul class="service-rows">
                @foreach ($services as $service)
                    <li class="service-row reveal">
                        <div>
                            <h3 class="service-row__title"><a class="service-row__link" href="{{ $service['url'] }}">{{ $service['title'] }}</a></h3>
                            <p class="service-row__text">{{ $service['description'] }}</p>
                            <span class="service-row__more" aria-hidden="true">View service <x-icon name="arrow" width="16" height="16" /></span>
                        </div>
                        <div class="service-row__media">
                            <picture>
                                <source type="image/avif" sizes="(min-width: 992px) 360px, (min-width: 768px) 280px, 100vw"
                                        srcset="{{ Img::to($service['image'].'-3x2-480.avif') }} 480w, {{ Img::to($service['image'].'-3x2-800.avif') }} 800w">
                                <img src="{{ Img::to($service['image'].'-3x2-480.webp') }}" sizes="(min-width: 992px) 360px, (min-width: 768px) 280px, 100vw"
                                     srcset="{{ Img::to($service['image'].'-3x2-480.webp') }} 480w, {{ Img::to($service['image'].'-3x2-800.webp') }} 800w"
                                     width="480" height="320" alt="{{ $service['alt'] }}" @if ($loop->index > 0) loading="lazy" @endif decoding="async">
                            </picture>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-enquiry-band :services="$services" />
</x-layouts.app>
