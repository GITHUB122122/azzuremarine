{{-- Reusable service detail template for all eight official services. --}}
@php
    $contact = config('site.contact');
    $img = $service['image'];
    $related = $services->whereIn('slug', $service['related'] ?? []);
@endphp
<x-layouts.app
    :title="$service['seo_title'] ?? $service['title'].' | Azzure Marine Associates'"
    :description="$service['meta_description']"
    :og-image="'images/og/'.$service['slug'].'.jpg'"
    :og-image-alt="$service['alt']"
    :structured-data="$structuredData">

    <x-page-header eyebrow="Marine service"
        :title="$service['title']" :lead="$service['summary']" :breadcrumbs="$breadcrumbs" :image-alt="$service['alt']"
        :sources="[
            'avif' => Img::to($img.'-4x5-640.avif').' 640w, '.Img::to($img.'-4x5-800.avif').' 800w',
            'webp' => Img::to($img.'-4x5-640.webp').' 640w, '.Img::to($img.'-4x5-800.webp').' 800w',
            'src' => Img::to($img.'-4x5-800.webp'), 'width' => 800, 'height' => 1000,
        ]">
        <div style="margin-top:2rem"><a class="btn btn-accent btn-lg" href="#enquiry">Request this service <x-icon name="arrow" /></a></div>
    </x-page-header>

    <section class="section" aria-labelledby="service-heading">
        <div class="container split">
            <article class="prose">
                <p class="eyebrow">Scope of service</p>
                <h2 id="service-heading">{{ $service['heading'] }}</h2>
                @foreach ($service['body'] as $paragraph)
                    <p @if ($loop->first) class="prose__lead" @endif>{{ $paragraph }}</p>
                @endforeach

                @if ($service['points'])
                    <h3>{{ $service['points_title'] }}</h3>
                    <ul class="scope-list">
                        @foreach ($service['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                @endif

                @foreach ($service['closing'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

                @if ($related->isNotEmpty())
                    <h3>Related services</h3>
                    <ul class="link-list">
                        @foreach ($related as $item)
                            <li><a href="{{ $item['url'] }}">{{ $item['title'] }} <x-icon name="arrow" width="16" height="16" /></a></li>
                        @endforeach
                    </ul>
                @endif
            </article>

            <aside class="split__aside">
                <div class="aside-block">
                    <h2 class="aside-block__title">Request this service</h2>
                    <p class="aside-block__text">Tell us about your vessel and port, or call our Fujairah office.</p>
                    <a class="btn btn-accent" href="#enquiry">Request an Inspection <x-icon name="arrow" width="18" height="18" /></a>
                    <ul class="aside-block__contacts">
                        @foreach (['phone', 'mobile'] as $key)
                            <li><a href="{{ $contact[$key]['href'] }}"><x-icon :name="$key" width="16" height="16" /> {{ $contact[$key]['label'] }} {{ $contact[$key]['display'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <nav class="aside-block" aria-labelledby="other-services-title">
                    <h2 class="aside-block__title" id="other-services-title">Other services</h2>
                    <ul class="link-list">
                        @foreach ($others as $other)
                            <li><a href="{{ $other['url'] }}">{{ $other['title'] }} <x-icon name="arrow" width="16" height="16" /></a></li>
                        @endforeach
                    </ul>
                    <a class="link-arrow" href="{{ route('services.index') }}">All services <x-icon name="arrow" width="16" height="16" /></a>
                </nav>
            </aside>
        </div>
    </section>

    <x-enquiry-band :services="$services" :selected="$service['slug']" :title="'Request '.$service['title']" />
</x-layouts.app>
