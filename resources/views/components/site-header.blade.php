@props(['overlay' => false])
@php $site = config('site'); @endphp
<header class="site-header @if ($overlay) site-header--overlay @endif" data-header>
    <div class="container site-header__inner">
        <a class="brand" href="{{ route('home') }}">
            <x-brand-mark :size="46" />
            <span class="brand__text">
                <span class="brand__name">Azzure Marine</span>
                <span class="brand__sub">Associates</span>
            </span>
        </a>

        <button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false" data-nav-toggle>
            <span class="nav-toggle__bars" aria-hidden="true"></span>
            <span class="visually-hidden">Menu</span>
        </button>

        <nav class="primary-nav" id="primary-nav" aria-label="Primary" data-nav>
            <ul class="primary-nav__list">
                @foreach ($site['navigation'] as $item)
                    @php
                        $href = route($item['route']).(isset($item['fragment']) ? '#'.$item['fragment'] : '');
                        $section = strtok($item['route'], '.');
                        $active = ! isset($item['fragment']) && request()->routeIs($item['route'], $section.'.*');
                    @endphp
                    <li><a class="primary-nav__link" href="{{ $href }}" @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
            <a class="btn btn-accent primary-nav__cta" href="{{ route('contact') }}#enquiry">
                Request Inspection <x-icon name="arrow" width="16" height="16" />
            </a>
        </nav>
    </div>
</header>
