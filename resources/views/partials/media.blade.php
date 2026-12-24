@if ($url)
    <img src="{{ $url }}" alt="{{ $alt }}" loading="lazy">
@else
    @include('partials.art')
@endif
