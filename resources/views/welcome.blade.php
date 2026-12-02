<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <meta name="theme-color" content="#0B1020">
        @include('partials.theme-head')

        <title>NASA Aggregator</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="preload" as="style" href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet"></noscript>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans antialiased bg-void text-ink">
        @include('partials.cosmic-scene')
        <div class="relative isolate min-h-screen overflow-hidden">
            <!-- Atmosphere fills the entire viewport, not the centered content column. -->
            <div class="welcome-atmosphere pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
            <div class="welcome-orbit pointer-events-none -z-10" aria-hidden="true"></div>
            <div class="relative mx-auto flex min-h-screen max-w-6xl flex-col px-5 py-6 sm:px-8">
            <header class="welcome-header relative z-10">
                <a href="{{ url('/') }}" class="welcome-brand flex min-w-0 items-center gap-3 rounded-md">
                    <x-application-logo class="h-8 w-8 text-signal" />
                    <span class="welcome-brand-name min-w-0 whitespace-nowrap font-display text-[1.7rem] font-semibold leading-none tracking-wide">NASA Aggregator</span>
                </a>

                <div class="welcome-theme-control"><x-theme-toggle /></div>
            </header>

            <main class="relative z-10 flex flex-1 flex-col justify-center py-16">
                <h1 class="max-w-3xl font-display text-5xl font-bold leading-[1.06] tracking-[-.045em] sm:text-6xl lg:text-7xl">
                    Discover the universe.<br class="hidden sm:block"> Understand what comes near.
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-dust">
                    Explore near-Earth asteroids, save the objects you care about, and discover remarkable astronomy stories from NASA. One place to turn complex space data into something you can understand.
                </p>

                <div class="mt-9 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Open the dashboard</a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">Create an account</a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-quiet">Log in</a>
                        @endif
                    @endauth
                </div>
            </main>
            </div>
        </div>
    </body>
</html>
