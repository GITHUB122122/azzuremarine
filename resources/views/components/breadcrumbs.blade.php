@props(['items' => []])
{{-- Items: [['label' => ..., 'url' => ...]]; the last item is the current page. --}}
<nav class="breadcrumbs" aria-label="Breadcrumb">
    <ol>
        @foreach ($items as $item)
            <li>
                @if ($loop->last)
                    <span aria-current="page">{{ $item['label'] }}</span>
                @else
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
