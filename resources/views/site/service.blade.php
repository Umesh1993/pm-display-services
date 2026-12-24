@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => $service->category?->name ?? 'Service', 'title' => $service->title])
    <section class="section">
        <div class="wrap split top">
            <div>
                <div class="frame">@include('partials.media', ['url' => $service->imageUrl(), 'alt' => $service->title])</div>
                <p class="lead-dark">{{ $service->summary }}</p>
                <p>{!! nl2br(e($service->description)) !!}</p>
                @if ($service->category)<a class="btn btn-dark" href="{{ route('projects', ['category' => $service->category->slug]) }}">See designs</a>@endif
            </div>
            @include('partials.enquiry-form', ['display' => $service->title])
        </div>
    </section>
@endsection
