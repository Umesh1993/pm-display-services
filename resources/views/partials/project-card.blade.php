<a class="card tall" href="{{ route('projects.show', $project->slug) }}">
    <div class="card-media">@include('partials.media', ['url' => $project->coverUrl(), 'alt' => $project->title])</div>
    <div class="card-body">
        <p class="eyebrow">{{ $project->category?->name }}</p>
        <h3>{{ $project->title }}</h3>
        <p>{{ $project->event_type }}@if ($project->location) · {{ $project->location }}@endif</p>
    </div>
</a>
