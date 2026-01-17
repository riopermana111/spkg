@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        
        <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div
            class="min-h-screen w-full
                   flex items-center justify-center
                   px-4 md:px-0
                   bg-cover bg-center bg-no-repeat relative"
            style="background-image: url('/assets/images/login-bg2.jpg')"
        >
            {{-- Overlay gelap + blur --}}
            <div class="absolute inset-0 bg-black/40 dark:bg-black/60 backdrop-blur-sm"></div>

            {{-- Container konten (slot) --}}
            <div class="relative z-10 py-5 w-full max-w-md bg-white rounded-xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
