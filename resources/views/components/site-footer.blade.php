@php
    $site = config('site');
    $contact = $site['contact'];
    $services = app(\App\Support\ServiceCatalog::class)->all();
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="site-footer__grid">
            <div class="site-footer__brand">
                <a class="brand" href="{{ route('home') }}">
                    <x-brand-mark :size="44" />
                    <span class="brand__text">
                        <span class="brand__name">Azzure Marine Associates</span>
                        <span class="brand__sub brand__sub--plain">{{ $site['company']['descriptor'] }}</span>
                    </span>
                </a>
                <p class="site-footer__tagline">{{ $site['company']['tagline'] }}</p>
            </div>

            <nav class="site-footer__nav" aria-label="Services">
                <h2 class="site-footer__heading">Services</h2>
                <ul>
                    @foreach ($services as $service)
                        <li><a href="{{ $service['url'] ?? route('services.index') }}">{{ $service['title'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav class="site-footer__nav site-footer__nav--single" aria-label="Company">
                <h2 class="site-footer__heading">Company</h2>
                <ul>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('services.index') }}">Services</a></li>
                    <li><a href="{{ route('about') }}#partnerships">Partnerships</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('terms') }}">Terms and Conditions</a></li>
                </ul>
            </nav>

            <div class="site-footer__contact" id="contact">
                <h2 class="site-footer__heading">Contact</h2>
                <address>
                    <span class="site-footer__line"><x-icon name="pin" width="16" height="16" />
                        <span>{{ $site['company']['legal_name'] }}<br>
                        {{ $contact['address']['po_box'] }}, {{ $contact['address']['locality'] }}, {{ $contact['address']['country'] }}</span>
                    </span>
                    @foreach (['phone', 'mobile'] as $key)
                        <a class="site-footer__line" href="{{ $contact[$key]['href'] }}"><x-icon :name="$key" width="16" height="16" />
                            {{ $contact[$key]['label'] }} {{ $contact[$key]['display'] }}</a>
                    @endforeach
                    @if ($contact['email'])
                        <a class="site-footer__line" href="mailto:{{ $contact['email'] }}"><x-icon name="mail" width="16" height="16" />{{ $contact['email'] }}</a>
                    @endif
                </address>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p>&copy; {{ date('Y') }} {{ $site['company']['legal_name'] }}. All rights reserved.</p>
            <p><a href="{{ route('terms') }}">Terms and Conditions</a></p>
        </div>
    </div>
</footer>
