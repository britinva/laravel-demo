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
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center bg-[radial-gradient(circle_at_top,_#fff7ed,_#fffbeb_35%,_#f8fafc_100%)] px-4 py-10">
            <div>
                <a href="/">
                    <x-application-logo class="h-20 w-20 fill-current text-amber-700" />
                </a>
            </div>

            <div class="mt-6 w-full overflow-hidden rounded-3xl border border-white/70 bg-white/90 px-6 py-5 shadow-xl shadow-slate-900/5 sm:max-w-md">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
