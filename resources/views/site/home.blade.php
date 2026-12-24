@extends('layouts.site')
@section('content')
    @if ($banner)
        <section class="hero">
            <div class="hero-bg">
                @if ($banner->video)
                    <video autoplay muted loop playsinline src="{{ $banner->videoUrl() }}" @if ($banner->image) poster="{{ $banner->imageUrl() }}" @endif></video>
                @else
                    @include('partials.media', ['url' => $banner->imageUrl(), 'alt' => ''])
                @endif
            </div>
            <div class="wrap">
                <p class="eyebrow">{{ $banner->eyebrow }}</p>
                <h1>{{ $banner->heading }}</h1>
                <p class="lead">{{ $banner->subheading }}</p>
                <div class="actions">
                    @if ($banner->button_text)<a class="btn btn-gold" href="{{ $banner->button_link }}">{{ $banner->button_text }}</a>@endif
                    @if ($banner->button2_text)<a class="btn btn-line" href="{{ $banner->button2_link }}">{{ $banner->button2_text }}</a>@endif
                </div>
            </div>
        </section>
    @endif

    @if ($intro = $sections->get('intro'))
        <section class="section">
            <div class="wrap split">
                <div class="frame">@include('partials.media', ['url' => $intro->imageUrl(), 'alt' => $intro->title])</div>
                <div>
                    @include('partials.heading', ['label' => $intro->subtitle, 'title' => $intro->title])
                    <p>{!! nl2br(e($intro->body)) !!}</p>
                    <a class="btn btn-dark" href="{{ route('about') }}">About us</a>
                </div>
            </div>
        </section>
    @endif

    @if (($s = $sections->get('services')) && count($services))
        <section class="section white">
            <div class="wrap">
                @include('partials.heading', ['label' => $s->subtitle, 'title' => $s->title])
                <div class="grid">@foreach ($services as $service) @include('partials.service-card') @endforeach</div>
            </div>
        </section>
    @endif

    @if (($s = $sections->get('projects')) && count($projects))
        <section class="section">
            <div class="wrap">
                @include('partials.heading', ['label' => $s->subtitle, 'title' => $s->title])
                <div class="grid">@foreach ($projects as $project) @include('partials.project-card') @endforeach</div>
                <p class="center"><a class="btn btn-dark" href="{{ route('projects') }}">All projects</a></p>
            </div>
        </section>
    @endif

    @if (($s = $sections->get('categories')) && count($categories))
        <section class="section dark">
            <div class="wrap">
                @include('partials.heading', ['label' => $s->subtitle, 'title' => $s->title])
                <div class="tiles">
                    @foreach ($categories as $category)
                        <a href="{{ route('projects', ['category' => $category->slug]) }}"><strong>{{ $category->name }}</strong><span>{{ $category->description }}</span></a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($s = $sections->get('gallery')) && count($gallery))
        <section class="section">
            <div class="wrap">
                @include('partials.heading', ['label' => $s->subtitle, 'title' => $s->title])
                <div class="masonry">
                    @foreach ($gallery as $item)
                        <a href="{{ $item->imageUrl() }}" data-zoom data-caption="{{ $item->title }}"><img src="{{ $item->imageUrl() }}" alt="{{ $item->title ?: 'Catering display setup' }}" loading="lazy"></a>
                    @endforeach
                </div>
                <p class="center"><a class="btn btn-dark" href="{{ route('gallery') }}">Full gallery</a></p>
            </div>
        </section>
    @endif

    @if (($s = $sections->get('videos')) && count($videos))
        <section class="section white">
            <div class="wrap">
                @include('partials.heading', ['label' => $s->subtitle, 'title' => $s->title])
                <div class="grid">@foreach ($videos as $video) @include('partials.video-card') @endforeach</div>
            </div>
        </section>
    @endif

    @if ($why = $sections->get('why'))
        <section class="section">
            <div class="wrap">
                @include('partials.heading', ['label' => $why->subtitle, 'title' => $why->title])
                <div class="features">
                    @foreach ($why->items() as [$title, $detail])
                        <div><h3>{{ $title }}</h3><p>{{ $detail }}</p></div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($s = $sections->get('testimonials')) && count($testimonials))
        <section class="section white">
            <div class="wrap">
                @include('partials.heading', ['label' => $s->subtitle, 'title' => $s->title])
                <div class="grid">
                    @foreach ($testimonials as $testimonial)
                        <blockquote>
                            @if ($testimonial->rating)<p class="stars" aria-label="{{ $testimonial->rating }} out of 5">{{ str_repeat('★', $testimonial->rating) }}</p>@endif
                            <p>{{ $testimonial->message }}</p>
                            <footer>{{ $testimonial->name }}<span>{{ $testimonial->event_type }}</span></footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($s = $sections->get('enquiry'))
        <section class="section dark">
            <div class="wrap split top">
                <div>
                    @include('partials.heading', ['label' => $s->subtitle, 'title' => $s->title])
                    <p>{{ $s->body }}</p>
                </div>
                @include('partials.enquiry-form')
            </div>
        </section>
    @endif
@endsection
