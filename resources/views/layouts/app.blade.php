<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Civic Spark')</title>
    <link rel="stylesheet" href="{{ asset('build/assets/app-8_qwFcEX.css') }}">
</head>
<body class="bg-gray-100">
    <header>
        @include('partials.navigation')
    </header>
    <main>
        @yield('content')
    </main>
    <footer>
        @include('partials.footer')
    </footer>
    <script src="{{ asset('build/assets/app-C0G0cght.js') }}"></script>
</body>
</html>
