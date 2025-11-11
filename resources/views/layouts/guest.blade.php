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
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="mb-6">
                <a href="/" class="block">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <x-application-logo class="w-16 h-16 fill-current text-indigo-600" />
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-lg mt-6 px-8 py-6 bg-white shadow-2xl overflow-hidden sm:rounded-2xl backdrop-blur-sm bg-opacity-95">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
