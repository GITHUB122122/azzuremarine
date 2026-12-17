@props(['title' => 'Need a marine surveyor?', 'text' => 'Contact our Fujairah office to discuss your vessel, cargo or audit requirements.'])
@php($contact = config('site.contact'))
<section class="cta-band" aria-labelledby="cta-title">
    <div class="container cta-band__inner">
        <div>
            <p class="eyebrow eyebrow--light">Get in touch</p>
            <h2 class="cta-band__title" id="cta-title">{{ $title }}</h2>
            <p class="cta-band__text">{{ $text }}</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn-accent btn-lg" href="{{ route('contact') }}#enquiry">Request an Inspection <x-icon name="arrow" /></a>
            <a class="btn btn-outline-light btn-lg" href="{{ $contact['phone']['href'] }}"><x-icon name="phone" /> {{ $contact['phone']['display'] }}</a>
        </div>
    </div>
</section>
