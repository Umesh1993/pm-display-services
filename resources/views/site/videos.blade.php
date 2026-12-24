@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => 'In motion', 'title' => 'Videos'])
    <section class="section">
        <div class="wrap">
            <div class="grid">
                @forelse ($videos as $video) @include('partials.video-card') @empty <p>Videos will appear here soon.</p> @endforelse
            </div>
        </div>
    </section>
@endsection
