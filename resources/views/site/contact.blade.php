@extends('layouts.site')
@section('content')
    @include('partials.page-hero', ['label' => 'Say hello', 'title' => 'Contact Us'])
    <section class="section">
        <div class="wrap split top">
            <div>
                @include('partials.heading', ['label' => 'Reach us', 'title' => 'We would love to hear about your event'])
                <dl class="details">
                    @if ($settings['phone'])<dt>Phone</dt><dd><a href="tel:{{ $settings['phone'] }}">{{ $settings['phone'] }}</a></dd>@endif
                    @if ($settings['whatsapp'])<dt>WhatsApp</dt><dd><a href="https://wa.me/{{ $settings['whatsapp'] }}" target="_blank" rel="noopener">+{{ $settings['whatsapp'] }}</a></dd>@endif
                    @if ($settings['email'])<dt>Email</dt><dd><a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></dd>@endif
                    <dt>Address</dt><dd>{{ $settings['address'] }}</dd>
                    <dt>Service areas</dt><dd>{{ $settings['service_areas'] }}</dd>
                </dl>
                @if ($settings['map_url'])<iframe class="map" src="{{ $settings['map_url'] }}" loading="lazy" title="Location map" referrerpolicy="no-referrer-when-downgrade"></iframe>@endif
            </div>
            @include('partials.enquiry-form')
        </div>
    </section>
@endsection
