@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => 'What we do', 'title' => 'Our Services'])
    <section class="section">
        <div class="wrap">
            <div class="grid">
                @forelse ($services as $service) @include('partials.service-card') @empty <p>Services will appear here soon.</p> @endforelse
            </div>
        </div>
    </section>
    <section class="section dark">
        <div class="wrap">
            @include('partials.heading', ['label' => 'All categories', 'title' => 'Every kind of counter'])
            <div class="tiles">
                @foreach ($categories as $category)
                    <a href="{{ route('projects', ['category' => $category->slug]) }}"><strong>{{ $category->name }}</strong><span>{{ $category->description }}</span></a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
