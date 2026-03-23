<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <title> {{ env('APP_NAME') }} | @yield('page')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('layouts.head')
</head>

<body>
        @yield('content')
</body>
@include('layouts.scripts')
@yield('ownjs')
</html>