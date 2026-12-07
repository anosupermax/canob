<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Canobs Global Travel and Tours Limited'))</title>

    {{-- SEO Meta --}}
    <meta name="description" content="@yield('meta_description', 'Canobs Global Travel and Tours Limited is a Nigerian travel and tourism company providing reliable visa advisory services, flight reservations, hotel accommodation, airport transfers, tour packages, travel insurance, and study abroad visa processing.')">
    <meta name="keywords" content="@yield('meta_keywords', 'travel agency Nigeria, visa advisory, flight booking, hotel reservation, airport transfers, tour packages, travel insurance, study abroad visa, Canobs Global Travel')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <meta name="theme-color" content="#071B33">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', config('app.name', 'Canobs Global Travel and Tours Limited'))">
    <meta property="og:description" content="@yield('meta_description', 'Canobs Global Travel and Tours Limited is a Nigerian travel and tourism company providing reliable visa advisory services, flight reservations, hotel accommodation, airport transfers, tour packages, travel insurance, and study abroad visa processing.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Canobs Global Travel and Tours Limited">
    <meta property="og:image" content="@yield('og_image', asset('images/canobs/hero-plane.jpg'))">
    <meta property="og:image:alt" content="Canobs Global Travel and Tours Limited">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('app.name', 'Canobs Global Travel and Tours Limited'))">
    <meta name="twitter:description" content="@yield('meta_description', 'Canobs Global Travel and Tours Limited is a Nigerian travel and tourism company providing reliable visa advisory services, flight reservations, hotel accommodation, airport transfers, tour packages, travel insurance, and study abroad visa processing.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/canobs/hero-plane.jpg'))">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Tailwind CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-white">
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')
</body>
</html>
