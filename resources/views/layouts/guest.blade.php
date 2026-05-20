<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,700&family=dm-serif-display:400&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('page-vite')
    </head>
    <body class="auth-page bg-slate-950 font-sans text-slate-900 antialiased">
        {{-- Shared auth shell without the previous logo block above the form card. --}}
        <div class="auth-shell">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
