@props([
    'portfolio',
    'title' => 'Portfolio',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $portfolio['headline'] }}">

        <title>{{ $title }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700&family=dm-serif-display:400&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/css/pages/portfolio.css', 'resources/js/pages/portfolio.js'])
    </head>
    <body data-page="portfolio">
        <div class="site-shell">
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="hero-orb left-[-8rem] top-20"></div>
                <div class="hero-orb hero-orb-secondary right-[-6rem] top-56"></div>
            </div>

            <x-portfolio.navigation :brand="$portfolio['brand']" />

            {{ $slot }}
        </div>
    </body>
</html>
