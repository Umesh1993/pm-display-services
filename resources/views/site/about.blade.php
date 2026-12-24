@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => 'About us', 'title' => $settings['site_name']])
    @foreach ($sections as $section)
        <section class="section {{ $loop->even ? 'white' : '' }}">
            <div class="wrap">
                @if (str_contains((string) $section->body, '|'))
                    @include('partials.heading', ['label' => $section->subtitle, 'title' => $section->title])
                    <div class="features">
                        @foreach ($section->items() as [$title, $detail])<div><h3>{{ $title }}</h3><p>{{ $detail }}</p></div>@endforeach
                    </div>
                @else
                    <div class="split">
                        <div class="frame">@include('partials.media', ['url' => $section->imageUrl(), 'alt' => $section->title])</div>
                        <div>
                            @include('partials.heading', ['label' => $section->subtitle, 'title' => $section->title])
                            <p>{!! nl2br(e($section->body)) !!}</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endforeach
@endsection
