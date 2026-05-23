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

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center py-8 px-4 bg-gradient-to-r from-black via-gray-900 to-sky-600">
        <div>
            <a href="/">
                <!-- <x-application-logo class="w-20 h-20 fill-current text-gray-500" /> -->
                <h1 class="text-white text-center text-5xl md:text-7xl font-medium leading-none font-garamond">
                    Uhari
                </h1>
                @if (isset($title))
                <p class="mt-1 text-gray-300 tracking-wide text-lg">
                    {{ $title }}
                </p>
                @endif
            </a>
        </div>

        <div class="w-full max-w-md mt-10 md:mt-4 px-5 sm:px-8 py-6 rounded-xl bg-[#2F506B]/60 backdrop-blur-md border border-white/20 shadow-xl">
            {{ $slot }}
        </div>
    </div>
</body>

</html>