<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Sistem Hukum - BKK PURWODADI</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo-bkk-png-21.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-bkk-png-21.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- BKK Custom Theme -->
        <link rel="stylesheet" href="{{ asset('css/bkk-theme.css') }}">
    </head>
    <body class="font-sans antialiased min-h-screen flex flex-col">
        <div class="flex-grow bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-grow">
                {{ $slot }}
            </main>
        </div>
        
        <!-- Footer -->
        <footer class="bg-gray-50 border-t border-gray-200 mt-auto sticky bottom-0 z-40">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <div class="text-center text-xs text-gray-500">
                    © 2025 PT BPR BKK PURWODADI (Perseroda)
                </div>
            </div>
        </footer>
    </body>
</html>
