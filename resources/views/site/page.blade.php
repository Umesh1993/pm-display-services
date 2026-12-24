@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => $settings['site_name'], 'title' => $page->title])
    <section class="section"><div class="wrap narrow"><p>{!! nl2br(e($page->body)) !!}</p></div></section>
@endsection
