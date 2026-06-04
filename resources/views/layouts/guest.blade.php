<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Scripts -->
        @php
            $isDev = file_exists(public_path('hot'));
            $manifest = !$isDev && file_exists(public_path('build/manifest.json')) ? json_decode(file_get_contents(public_path('build/manifest.json')), true) : [];
        @endphp
        @if($isDev)
            <script type="module" src="http://localhost:5173/@vite/client"></script>
            <link rel="stylesheet" href="http://localhost:5173/resources/css/app.css">
            <script type="module" src="http://localhost:5173/resources/js/app.js"></script>
        @else
            <link rel="stylesheet" href="{{ asset('build/' . ($manifest['resources/css/app.css']['file'] ?? '')) }}">
            <script type="module" src="{{ asset('build/' . ($manifest['resources/js/app.js']['file'] ?? '')) }}"></script>
        @endif
    </head>
    <body>
        <div class="font-sans text-gray-900 antialiased">
            {{ $slot }}
        </div>
    </body>
</html>
