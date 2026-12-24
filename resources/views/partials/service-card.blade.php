<a class="card" href="{{ route('services.show', $service->slug) }}">
    <div class="card-media">@include('partials.media', ['url' => $service->imageUrl(), 'alt' => $service->title])</div>
    <div class="card-body">
        <h3>{{ $service->title }}</h3>
        <p>{{ $service->summary }}</p>
        <span class="more">View details</span>
    </div>
</a>
