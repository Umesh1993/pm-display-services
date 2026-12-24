@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => $project->category?->name ?? 'Project', 'title' => $project->title])
    <section class="section">
        <div class="wrap">
            <p class="meta">{{ $project->event_type }}@if ($project->location) · {{ $project->location }}@endif</p>
            <div class="masonry">
                @forelse ($project->images as $image)
                    <a href="{{ $image->imageUrl() }}" data-zoom data-caption="{{ $image->title }}">
                        <img src="{{ $image->imageUrl() }}" alt="{{ $image->title ?: $project->title }}" loading="lazy">
                        @if ($image->type !== 'normal')<span class="badge">{{ ucfirst($image->type) }}</span>@endif
                    </a>
                @empty
                    <div class="frame">@include('partials.art')</div>
                @endforelse
            </div>
            <div class="split top">
                <div>
                    @foreach (['About this setup' => $project->description, 'Design details' => $project->design_details, 'Customization' => $project->customization] as $title => $text)
                        @if ($text)<h2>{{ $title }}</h2><p>{!! nl2br(e($text)) !!}</p>@endif
                    @endforeach
                    @foreach ($project->videos as $video) @include('partials.video-card') @endforeach
                    <a class="btn btn-gold" href="#enquiry">Enquire about this design</a>
                </div>
                @include('partials.enquiry-form', ['display' => $project->title, 'enquiryProject' => $project->id])
            </div>
        </div>
    </section>
@endsection
