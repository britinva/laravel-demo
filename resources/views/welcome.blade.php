<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Words') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[radial-gradient(circle_at_top,_#fff7ed,_#fffbeb_38%,_#f8fafc_100%)] text-slate-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-6xl flex-col justify-center px-6 py-16 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-[1.1fr,0.9fr]">
                <section>
                    <p class="text-sm font-semibold uppercase tracking-[0.45em] text-amber-700">Words</p>
                    <h1 class="mt-6 max-w-2xl text-5xl font-semibold leading-tight text-slate-950 sm:text-6xl">
                        A small Laravel app for learning production the practical way.
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                        Register, sign in, and manage a clean list of words with both a server-rendered dashboard and a built-in JSON API.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                Go to dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                Log in
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center rounded-full border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-950">
                                Create account
                            </a>
                        @endauth
                    </div>
                </section>

                <section class="rounded-[2rem] border border-white/70 bg-white/80 p-8 shadow-[0_30px_90px_rgba(15,23,42,0.08)] backdrop-blur">
                    <div class="grid gap-4">
                        <div class="rounded-3xl bg-amber-100 px-5 py-4">
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-700">What you get</p>
                            <ul class="mt-3 space-y-2 text-sm text-slate-700">
                                <li>Landing page, auth flow, and dashboard</li>
                                <li>Word CRUD in the browser</li>
                                <li>API endpoints protected by Sanctum</li>
                            </ul>
                        </div>

                        <div class="rounded-3xl bg-slate-950 px-5 py-5 text-white">
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-amber-300">Why this shape</p>
                            <p class="mt-3 text-sm leading-7 text-slate-200">
                                One Laravel app keeps the first deployment small enough to reason about while still giving you room to add logging, monitoring, and eventing later.
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
