<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Rentio')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F4F2EA] font-sans antialiased">

    @hasSection('content')
        @yield('content')
    @else
        <div class="mx-auto my-12 max-w-md border border-[#E5E5DD] bg-white p-8">
            {{ $slot ?? '' }}
        </div>
    @endif

</body>

</html>
