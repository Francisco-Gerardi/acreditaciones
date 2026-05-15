<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="auth-page">
            <div class="auth-card">
                <a class="auth-brand" href="{{ route('dashboard') }}">
                    <span class="auth-brand-mark">A</span>
                    <span>
                        <strong>Acreditaciones</strong>
                        <small>Gestion de eventos</small>
                    </span>
                </a>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
