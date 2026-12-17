@php
    $site = config('site');
    $contact = $site['contact'];
@endphp
<x-layouts.app
    title="Contact Marine Surveyors in Fujairah | Azzure Marine"
    description="Contact Azzure Marine Associates FZE in Fujairah, UAE. Call +971 9 228 2978 or +971 56 208 1499, or send an enquiry about your marine survey."
    :structured-data="$structuredData">

    <x-page-header eyebrow="Contact Us" title="Contact Azzure Marine Associates" :lead="$contact['intro']" :breadcrumbs="$breadcrumbs"
        background="images/banners/contact" background-alt="View from a ship's bridge over the helm towards open sea" />

    <section class="section" aria-label="Contact details and enquiry form">
        <div class="container contact-layout">
            <div>
                <h2 class="eyebrow">Contact information</h2>
                <ul class="contact-entries">
                    <li>
                        <span class="label">Office</span>
                        <address>
                            <span class="value">{{ $site['company']['legal_name'] }}</span>
                            <span class="meta">{{ $contact['address']['po_box'] }}, {{ $contact['address']['locality'] }}, {{ $contact['address']['country'] }}</span>
                        </address>
                    </li>
                    <li>
                        <span class="label">Telephone</span>
                        <a class="value" href="{{ $contact['phone']['href'] }}">{{ $contact['phone']['display'] }}</a>
                    </li>
                    <li>
                        <span class="label">Mobile</span>
                        <a class="value" href="{{ $contact['mobile']['href'] }}">{{ $contact['mobile']['display'] }}</a>
                    </li>
                    @if ($contact['email'])
                        <li>
                            <span class="label">Email</span>
                            <a class="value" href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
                        </li>
                    @endif
                    <li>
                        <span class="label">Partner office, {{ $site['partner']['city'] }}</span>
                        <span class="value">{{ $site['partner']['name'] }}</span>
                        <span class="meta">{{ $site['partner']['address'] }}</span>
                    </li>
                </ul>
            </div>

            <div class="form-panel" id="enquiry">
                <h2 class="form-panel__title">Send an enquiry</h2>
                <p class="form-panel__text">Online requests are not yet connected. Please call the office to discuss your requirements.</p>
                <x-enquiry-form :services="$services" variant="full" />
            </div>
        </div>
    </section>
</x-layouts.app>
