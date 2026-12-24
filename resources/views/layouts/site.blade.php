<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] ?? $settings['site_name'] }}@if (! str_contains($seo['title'] ?? $settings['site_name'], $settings['site_name'])) | {{ $settings['site_name'] }}@endif</title>
    <meta name="description" content="{{ $seo['description'] ?? $settings['tagline'] }}">
    @if (! empty($seo['keywords']))<meta name="keywords" content="{{ $seo['keywords'] }}">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seo['title'] ?? $settings['site_name'] }}">
    <meta property="og:description" content="{{ $seo['description'] ?? $settings['tagline'] }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if (! empty($seo['image']))<meta property="og:image" content="{{ $seo['image'] }}">@endif
    @if ($settings['search_console'])<meta name="google-site-verification" content="{{ $settings['search_console'] }}">@endif
    @if ($settings['favicon'])<link rel="icon" href="{{ \App\Services\MediaService::url($settings['favicon']) }}">@endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>:root { --dark: {{ $settings['color_dark'] }}; --gold: {{ $settings['color_gold'] }}; --cream: {{ $settings['color_cream'] }}; }</style>
    @php
        $business = array_filter(['@context' => 'https://schema.org', '@type' => 'LocalBusiness', 'name' => $settings['site_name'], 'url' => url('/'), 'telephone' => $settings['phone'], 'email' => $settings['email'], 'address' => $settings['address'], 'areaServed' => $settings['service_areas']]);
    @endphp
    <script type="application/ld+json">{!! json_encode($business, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) !!}</script>
    @if ($settings['ga_id'])
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['ga_id'] }}"></script>
        <script>window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', '{{ $settings['ga_id'] }}');</script>
    @endif
</head>
<body>
    <a class="skip" href="#main">Skip to content</a>
    <header class="site-header" data-header>
        <div class="wrap">
            <a href="{{ route('home') }}" class="brand" aria-label="{{ $settings['site_name'] }} home">@include('partials.logo')</a>
            <button type="button" class="burger" data-toggle="[data-nav]" aria-label="Open menu"><span></span><span></span><span></span></button>
            <nav data-nav>
                @foreach (['home' => 'Home', 'about' => 'About', 'services' => 'Services', 'projects' => 'Projects', 'gallery' => 'Gallery', 'videos' => 'Videos', 'contact' => 'Contact'] as $route => $label)
                    <a href="{{ route($route) }}" @class(['on' => request()->routeIs($route, $route.'.*')])>{{ $label }}</a>
                @endforeach
                <a href="{{ route('contact') }}#enquiry" class="btn btn-gold">Get a Quote</a>
            </nav>
        </div>
    </header>

    <main id="main">@yield('content')</main>

    <footer class="site-footer">
        <div class="wrap cols">
            <div>
                @include('partials.logo')
                <p>{{ $settings['tagline'] }}</p>
            </div>
            <div>
                <h3>Explore</h3>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('projects') }}">Projects</a>
                <a href="{{ route('gallery') }}">Gallery</a>
                <a href="{{ route('about') }}">About us</a>
            </div>
            <div>
                <h3>Contact</h3>
                @if ($settings['phone'])<a href="tel:{{ $settings['phone'] }}">{{ $settings['phone'] }}</a>@endif
                @if ($settings['email'])<a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a>@endif
                <p>{{ $settings['address'] }}</p>
            </div>
            @if (count($socials))
                <div>
                    <h3>Follow</h3>
                    @foreach ($socials as $social)<a href="{{ $social->url }}" target="_blank" rel="noopener">{{ $social->platform }}</a>@endforeach
                </div>
            @endif
        </div>
        <p class="wrap copy">© {{ date('Y') }} {{ $settings['site_name'] }}. All rights reserved.</p>
    </footer>

    @if ($settings['whatsapp'])
        <a class="whatsapp" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"
           href="https://wa.me/{{ $settings['whatsapp'] }}?text={{ rawurlencode('Hello '.$settings['site_name'].', I would like to know about your display setups.') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M12 3a9 9 0 0 0-7.7 13.6L3 21l4.5-1.2A9 9 0 1 0 12 3Z"/><path fill="currentColor" d="M8.8 7.6c.4 0 .7 0 1 .7l.8 1.9-.8 1.1c.8 1.6 2 2.7 3.7 3.400l1-1.2 2.100 1c0 1.200-1.100 2-2.200 2-2.700 0-6.700-3.700-6.700-6.600 0-1.300.6-2.300 1.100-2.300Z"/></svg>
            <span>WhatsApp</span>
        </a>
    @endif

    <div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="Image preview">
        <button type="button" data-close aria-label="Close">×</button>
        <button type="button" data-prev aria-label="Previous">‹</button>
        <figure><img alt=""><figcaption></figcaption></figure>
        <button type="button" data-next aria-label="Next">›</button>
    </div>
</body>
</html>
