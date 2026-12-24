@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => 'Our work', 'title' => 'Display Projects'])
    <section class="section">
        <div class="wrap">
            <form class="filters" method="get">
                <label>Category
                    <select name="category" data-autosubmit><option value="">All categories</option>
                        @foreach ($categories as $category)<option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>@endforeach
                    </select>
                </label>
                <label>Event
                    <select name="event" data-autosubmit><option value="">All events</option>
                        @foreach (config('admin.events') as $event)<option @selected(request('event') === $event)>{{ $event }}</option>@endforeach
                    </select>
                </label>
                <noscript><button class="btn btn-dark">Filter</button></noscript>
            </form>
            <div class="grid">
                @forelse ($projects as $project) @include('partials.project-card') @empty <p>No projects in this selection yet.</p> @endforelse
            </div>
            {{ $projects->links() }}
        </div>
    </section>
@endsection
