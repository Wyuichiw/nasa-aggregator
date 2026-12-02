<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="light dark">
        <meta name="theme-color" content="#0B1020">
        @include('partials.theme-head')

        <title>NASA Aggregator</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="preload" as="style" href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet"></noscript>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @include('partials.cosmic-scene')
        <a href="#content" class="skip-link">Skip to main content</a>

        <div class="grid min-h-screen lg:grid-cols-[minmax(0,1fr)_minmax(30rem,36rem)]">
            <!-- Brand panel (desktop) -->
            <aside class="guest-brand relative hidden flex-col justify-between overflow-hidden p-12 lg:flex xl:p-16">
                <a href="{{ url('/') }}" class="relative z-10 flex w-fit items-center gap-3 rounded-md text-ink">
                    <x-application-logo class="h-9 w-9 text-signal" />
                    <span class="whitespace-nowrap font-display text-3xl font-semibold leading-none tracking-wide">NASA Aggregator</span>
                </a>

                <div class="welcome-atmosphere pointer-events-none absolute inset-0" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-x-0 bottom-[17%] h-px bg-gradient-to-r from-transparent via-orange-300/40 to-transparent" aria-hidden="true"></div>

                <div class="relative z-10 max-w-lg">
                    <p class="max-w-[16ch] font-display text-5xl font-bold leading-[1.06] tracking-[-.045em] text-ink xl:text-6xl">
                        Explore space. Understand what comes close.
                    </p>
                    <p class="mt-6 max-w-md text-base leading-7 text-dust">
                        Browse NASA asteroid close approaches, keep a watchlist of the objects you care about, and search the Astronomy Pictures of the Day saved in this app.
                    </p>
                </div>

                <p class="relative z-10 text-sm text-dust">Data source: NASA Open APIs</p>
            </aside>

            <!-- Form column -->
            <main id="content" class="relative flex flex-col justify-center px-5 py-10 sm:px-10">
                <div class="guest-theme-anchor"><x-theme-toggle /></div>
                <a href="{{ url('/') }}" class="mx-auto mb-8 flex w-fit items-center gap-3 rounded-md text-ink lg:hidden">
                    <x-application-logo class="h-8 w-8 text-signal" />
                    <span class="whitespace-nowrap font-display text-xl font-bold leading-tight tracking-tight">NASA Aggregator</span>
                </a>

                <div class="mx-auto w-full max-w-md">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
