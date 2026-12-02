@php
    $links = [
        ['route' => 'dashboard', 'active' => request()->routeIs('dashboard'), 'icon' => 'dashboard', 'label' => 'Dashboard', 'short' => 'Dashboard'],
        ['route' => 'asteroids.index', 'active' => request()->routeIs('asteroids.*'), 'icon' => 'radar', 'label' => 'Asteroid Catalog', 'short' => 'Catalog'],
        ['route' => 'media.index', 'active' => request()->routeIs('media.*'), 'icon' => 'image', 'label' => 'NASA Media', 'short' => 'Media'],
        ['route' => 'watchlist.index', 'active' => request()->routeIs('watchlist.*'), 'icon' => 'eye', 'label' => 'My Watchlist', 'short' => 'Watchlist'],
    ];
@endphp

<!-- Sidebar (desktop) -->
<aside class="app-sidebar fixed inset-y-0 left-0 z-40 hidden w-64 flex-col lg:flex">
    <div class="flex h-16 flex-none items-center border-b border-seam px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-md text-ink">
            <x-application-logo class="h-8 w-8 text-signal" />
            <span class="whitespace-nowrap font-display text-lg font-bold leading-tight tracking-tight">NASA Aggregator</span>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-5" aria-label="Main navigation">
        <ul class="space-y-1">
            @foreach ($links as $link)
                <li>
                    <x-nav-link :href="route($link['route'])" :active="$link['active']" :icon="$link['icon']">
                        {{ $link['label'] }}
                    </x-nav-link>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- Earth is part of the navigation scenery. Profile remains accessible from the account menu in the top bar. --}}
    <div class="sidebar-planet-stage" aria-hidden="true">
        <div class="sidebar-planet-glow"></div>
        <div class="sidebar-earth">
            <img class="sidebar-earth-day" src="{{ asset('images/cosmos/earth-day.webp') }}" alt="" width="650" height="650" loading="eager" decoding="async">
            <img class="sidebar-earth-night" src="{{ asset('images/cosmos/earth-night.webp') }}" alt="" width="650" height="650" loading="eager" decoding="async">
        </div>
        <span class="sidebar-star sidebar-star-one"></span>
        <span class="sidebar-star sidebar-star-two"></span>
    </div>
</aside>

<!-- Tab bar (mobile and tablet) -->
<nav class="mobile-nav fixed inset-x-0 bottom-0 z-40 border-t border-seam bg-rail/95 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden" aria-label="Main navigation">
    <ul class="mx-auto grid max-w-xl grid-cols-5">
        @foreach ($links as $link)
            <li class="contents">
                <x-responsive-nav-link :href="route($link['route'])" :active="$link['active']" :icon="$link['icon']">
                    {{ $link['short'] }}
                </x-responsive-nav-link>
            </li>
        @endforeach
        <li class="contents">
            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')" icon="user">
                {{ __('Profile') }}
            </x-responsive-nav-link>
        </li>
    </ul>
</nav>
