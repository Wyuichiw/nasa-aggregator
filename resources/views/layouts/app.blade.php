@php
    $pageTitle = isset($header) ? trim(strip_tags((string) $header)) : '';
    $user = Auth::user();
    $initial = mb_strtoupper(mb_substr(trim($user->name), 0, 1));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="light dark">
        <meta name="theme-color" content="#0B1020">
        @include('partials.theme-head')

        <title>{{ $pageTitle !== '' ? $pageTitle.' · ' : '' }}NASA Aggregator</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="preload" as="style" href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet"></noscript>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased app-view">
        @include('partials.cosmic-scene')
        <a href="#content" class="skip-link">Skip to main content</a>

        @include('layouts.navigation')

        <div class="app-shell min-w-0 lg:pl-64">
            <!-- Top bar -->
            <header class="app-header sticky top-0 z-30 bg-void/95 backdrop-blur supports-[backdrop-filter]:bg-void/80">
                <div class="mx-auto flex h-14 max-w-[1400px] items-center gap-3 px-4 sm:px-6 lg:h-16 lg:px-8">
                    <a href="{{ route('dashboard') }}" class="-ml-1 flex h-9 w-9 flex-none items-center justify-center rounded-md text-signal lg:hidden" aria-label="NASA Aggregator, go to Dashboard">
                        <x-application-logo class="h-7 w-7" />
                    </a>

                    <div class="min-w-0 flex-1">
                        @isset($header)
                            <h1 class="truncate font-display text-xl font-semibold leading-tight tracking-tight text-ink lg:text-2xl">
                                {{ $header }}
                            </h1>
                        @endisset
                    </div>

                    <x-theme-toggle />

                    <!-- Profile menu -->
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button type="button"
                                    class="flex items-center gap-2.5 rounded-full border border-transparent py-1 pl-1 pr-2 text-sm text-ink transition-colors hover:bg-raised sm:pr-3"
                                    aria-haspopup="menu"
                                    x-bind:aria-expanded="open.toString()">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full border border-seam-strong bg-raised text-sm font-semibold text-signal-300" aria-hidden="true">{{ $initial }}</span>
                                <span class="hidden max-w-[10rem] truncate font-medium sm:block">{{ $user->name }}</span>
                                <x-icon name="chevron-down" class="hidden h-4 w-4 text-dust sm:block" />
                                <span class="sr-only sm:hidden">Account menu for {{ $user->name }}</span>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="border-b border-seam px-4 py-3">
                                <p class="truncate text-sm font-medium text-ink">{{ $user->name }}</p>
                                <p class="truncate text-xs text-dust">{{ $user->email }}</p>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')">
                                <x-icon name="user" class="h-4 w-4 text-dust" />
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" role="menuitem"
                                        class="flex w-full items-center gap-2.5 px-4 py-2.5 text-start text-sm text-ink transition-colors hover:bg-raised focus:outline-none focus-visible:bg-raised">
                                    <x-icon name="log-out" class="h-4 w-4 text-dust" />
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </header>

            <!-- Page Content -->
            <main id="content" tabindex="-1" class="min-w-0 pb-28 focus:outline-none lg:pb-12">
                <div class="mx-auto w-full max-w-[1480px] space-y-7 px-5 py-7 sm:px-8 lg:px-12 lg:py-10">
                    @if (session('success'))
                        <x-alert type="success">{{ session('success') }}</x-alert>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
