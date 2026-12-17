@props(['services', 'selected' => null, 'variant' => 'compact'])
{{--
    BACKEND INTEGRATION POINT: enquiry form.
    Variants: "compact" (inline band) and "full" (contact page).
    While no `enquiries.store` route exists the form is inert (frontend demo
    mode): it validates in the browser and explains that online requests are
    not yet connected. No data is sent anywhere. Once the route exists the form
    posts normally with CSRF protection. Field names: name, phone (full only),
    port, vessel_name, service, email, message (full only), website (honeypot).
--}}
@php
    $action = Route::has('enquiries.store') ? route('enquiries.store') : null;
    $contact = config('site.contact');
    $full = $variant === 'full';
    $id = fn ($field) => 'enquiry-'.$field;
@endphp
<form class="enquiry-form enquiry-form--{{ $variant }}" data-enquiry-form novalidate
      @if ($action) method="post" action="{{ $action }}" @else data-backend-pending data-pending-message="Online requests are not connected yet, so nothing has been sent. Please call {{ $contact['phone']['display'] }} or {{ $contact['mobile']['display'] }}." @endif>
    @if ($action) @csrf @endif

    <div class="enquiry-form__fields">
        @if ($full)
            <div class="enquiry-form__field">
                <label for="{{ $id('name') }}">Your name</label>
                <input class="form-control" id="{{ $id('name') }}" name="name" type="text" autocomplete="name" required maxlength="120">
            </div>
            <div class="enquiry-form__field">
                <label for="{{ $id('phone') }}">Phone number</label>
                <input class="form-control" id="{{ $id('phone') }}" name="phone" type="tel" autocomplete="tel" maxlength="40">
            </div>
        @endif
        <div class="enquiry-form__field">
            <label for="{{ $id('port') }}">Port / Location</label>
            <input class="form-control" id="{{ $id('port') }}" name="port" type="text" autocomplete="off" required maxlength="120" placeholder="e.g. Fujairah anchorage">
        </div>
        <div class="enquiry-form__field">
            <label for="{{ $id('vessel') }}">Vessel name</label>
            <input class="form-control" id="{{ $id('vessel') }}" name="vessel_name" type="text" autocomplete="off" maxlength="120" placeholder="Vessel name">
        </div>
        <div class="enquiry-form__field">
            <label for="{{ $id('service') }}">Service needed</label>
            <select class="form-select" id="{{ $id('service') }}" name="service" required>
                <option value="">Select a service</option>
                @foreach ($services as $service)
                    <option value="{{ $service['slug'] }}" @selected($service['slug'] === $selected)>{{ $service['title'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="enquiry-form__field">
            <label for="{{ $id('email') }}">Contact email</label>
            <input class="form-control" id="{{ $id('email') }}" name="email" type="email" autocomplete="email" required maxlength="190" placeholder="name@company.com">
        </div>
        @if ($full)
            <div class="enquiry-form__field enquiry-form__field--wide">
                <label for="{{ $id('message') }}">Message</label>
                <textarea class="form-control" id="{{ $id('message') }}" name="message" rows="5" maxlength="3000" placeholder="Vessel, cargo, dates and any other details"></textarea>
            </div>
        @endif
        <div class="enquiry-form__hp" aria-hidden="true">
            <label for="{{ $id('website') }}">Leave this field empty</label>
            <input id="{{ $id('website') }}" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>
        <div class="enquiry-form__field enquiry-form__field--submit">
            <button class="btn btn-accent" type="submit" @unless ($action) disabled data-enable-with-js @endunless>
                {{ $full ? 'Send Enquiry' : 'Submit Request' }} <x-icon name="arrow" width="18" height="18" />
            </button>
        </div>
    </div>

    <p class="enquiry-form__status" role="status" aria-live="polite" data-enquiry-status hidden></p>

    @unless ($action)
        <noscript>
            <p class="enquiry-form__status">Online requests are not yet available. Please call
                <a href="{{ $contact['phone']['href'] }}">{{ $contact['phone']['display'] }}</a> or
                <a href="{{ $contact['mobile']['href'] }}">{{ $contact['mobile']['display'] }}</a>.</p>
        </noscript>
    @endunless
</form>
