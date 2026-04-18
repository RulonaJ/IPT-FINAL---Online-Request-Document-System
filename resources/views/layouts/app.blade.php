<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php($appName = config('app.name') === 'Laravel' ? 'Document Request System' : config('app.name'))
        <title>{{ $appName }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @include('partials.vite-assets')
    </head>
    <body class="antialiased">
        <div class="theme-shell shell-backdrop">
            @include('layouts.navigation')

            @isset($header)
                <header class="app-container pt-8">
                    <div class="app-panel px-6 py-6 sm:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="pb-12 pt-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
