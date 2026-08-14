<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        {{ $title ?? 'CampusRide' }}
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen bg-[#F4F1E7] text-[#26382E] antialiased">

    @auth
        @include('components.navbar')
    @endauth

    <main>
        @yield('content')
    </main>

</body>

</html>