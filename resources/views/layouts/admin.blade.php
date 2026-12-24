<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') · {{ $settings['site_name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin">
    <aside class="admin-side" data-menu>
        <p class="admin-brand">{{ $settings['site_name'] }}</p>
        <nav>
            <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])>Dashboard</a>
            @if (auth()->user()->hasPermission('enquiries'))
                <a href="{{ route('admin.enquiries.index') }}" @class(['on' => request()->routeIs('admin.enquiries.*')])>Enquiries</a>
            @endif
            @foreach (config('admin.resources') as $key => $item)
                @if (auth()->user()->hasPermission($item['permission'] ?? $key))
                    <a href="{{ route('admin.resource.index', $key) }}" @class(['on' => request()->route('resource') === $key])>{{ $item['label'] }}</a>
                @endif
            @endforeach
            @if (auth()->user()->hasPermission('settings'))
                <a href="{{ route('admin.settings.edit') }}" @class(['on' => request()->routeIs('admin.settings.*')])>Website Settings</a>
            @endif
        </nav>
    </aside>
    <div class="admin-main">
        <header class="admin-top">
            <button type="button" class="admin-toggle" data-toggle="[data-menu]">Menu</button>
            <h1>@yield('title')</h1>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">View website</a>
            <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="link">Log out</button></form>
        </header>
        @if (session('status'))<p class="alert ok">{{ session('status') }}</p>@endif
        @if ($errors->any())
            <div class="alert bad">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
