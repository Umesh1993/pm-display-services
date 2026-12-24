<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Admin login · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="login">
    <form method="post" action="{{ route('admin.login') }}" class="panel">
        @csrf
        <h1>{{ config('app.name') }}</h1>
        <p class="muted">Admin panel</p>
        @if ($errors->any())<p class="alert bad">{{ $errors->first() }}</p>@endif
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Password<input type="password" name="password" required></label>
        <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="btn btn-gold">Log in</button>
    </form>
</body>
</html>
