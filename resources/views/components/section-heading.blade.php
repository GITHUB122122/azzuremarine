@props(['eyebrow' => null, 'title', 'id' => null, 'tone' => 'dark'])
<div {{ $attributes->merge(['class' => 'section-heading section-heading--'.$tone]) }}>
    @if ($eyebrow)
        <p class="section-heading__eyebrow">{{ $eyebrow }}</p>
    @endif
    <h2 class="section-heading__title" @if ($id) id="{{ $id }}" @endif>{{ $title }}</h2>
    @if (trim($slot))
        <div class="section-heading__text">{{ $slot }}</div>
    @endif
</div>
