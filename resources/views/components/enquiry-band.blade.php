@props([
    'services',
    'selected' => null,
    'title' => 'Request an Inspection',
    'sub' => 'Share the port, vessel and service required and our Fujairah office will follow up.',
])
@php($contact = config('site.contact'))
<section class="enquiry" id="enquiry" aria-labelledby="enquiry-title">
    <div class="container enquiry__grid">
        <div class="enquiry__intro">
            <p class="eyebrow eyebrow--light">Enquiries</p>
            <h2 class="enquiry__title" id="enquiry-title">{{ $title }}</h2>
            <p class="enquiry__sub">{{ $sub }}</p>
            <a class="enquiry__phone" href="{{ $contact['phone']['href'] }}">
                <small>Call the office</small>
                <span>{{ $contact['phone']['display'] }}</span>
            </a>
        </div>
        <x-enquiry-form :services="$services" :selected="$selected" />
    </div>
</section>
