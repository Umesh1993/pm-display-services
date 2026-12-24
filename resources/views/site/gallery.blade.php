@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => 'Our work', 'title' => 'Gallery'])
    <section class="section">
        <div class="wrap">
            <div class="chips">
                <a href="{{ route('gallery') }}" @class(['on' => ! request('category') && ! request('event')])>All</a>
                @foreach ($categories as $category)<a href="{{ route('gallery', ['category' => $category->slug]) }}" @class(['on' => request('category') === $category->slug])>{{ $category->name }}</a>@endforeach
            </div>
            <div class="chips">
                @foreach (config('admin.events') as $event)<a href="{{ route('gallery', ['event' => $event]) }}" @class(['on' => request('event') === $event])>{{ $event }}</a>@endforeach
                <a href="{{ route('videos') }}">Video gallery</a>
            </div>
            <div class="masonry">
                @foreach ($items as $item)
                    <a href="{{ $item->imageUrl() }}" data-zoom data-caption="{{ $item->title }}"><img src="{{ $item->imageUrl() }}" alt="{{ $item->title ?: 'Catering display setup' }}" loading="lazy"></a>
                @endforeach
            </div>
            @if ($items->isEmpty())<p class="center">Photos will appear here soon.</p>@endif
            {{ $items->links() }}
        </div>
    </section>
@endsection
