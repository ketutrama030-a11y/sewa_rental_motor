<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#F8FAFC]">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/80 backdrop-blur-md sticky top-0 z-40 border-b border-indigo-50/50">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <div class="font-outfit text-2xl font-bold tracking-tight text-slate-900">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="relative">
                <div class="absolute top-0 right-0 -z-10 w-[500px] h-[500px] bg-indigo-50/50 rounded-full blur-3xl opacity-50 translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 left-0 -z-10 w-[500px] h-[500px] bg-blue-50/30 rounded-full blur-3xl opacity-30 -translate-x-1/2 translate-y-1/2"></div>
                
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
