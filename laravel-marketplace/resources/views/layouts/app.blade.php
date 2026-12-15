<!DOCTYPE html>
<html>
<head>
    <title>Laravel Marketplace - @yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body>
    @include('partials.nav')
    @yield('content')
</body>
</html>