{{-- Shared, unobtrusive cosmic scene for every view. All assets are decorative. --}}
<div class="universe-scene" aria-hidden="true">
    <div class="universe-aura universe-aura-warm"></div>
    <div class="universe-aura universe-aura-cool"></div>
    <div class="universe-specks"></div>
    <div class="universe-jupiter">
        <img src="{{ asset('images/cosmos/jupiter.webp') }}" alt="" loading="eager" decoding="async" fetchpriority="high" width="650" height="650">
    </div>
    <div class="universe-earth">
        <img class="universe-earth-day" src="{{ asset('images/cosmos/earth-day.webp') }}" alt="" loading="eager" decoding="async" fetchpriority="low" width="650" height="650">
        <img class="universe-earth-night" src="{{ asset('images/cosmos/earth-night.webp') }}" alt="" loading="eager" decoding="async" fetchpriority="low" width="650" height="650">
    </div>
    <svg class="universe-lines" viewBox="0 0 1250 900" preserveAspectRatio="xMidYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M560 370C704 154 1052 91 1350 238" stroke="currentColor" stroke-width="1" opacity=".22"/>
        <path d="M460 454C754 127 1127 248 1361 463" stroke="currentColor" stroke-width=".8" opacity=".13"/>
        <path d="M-90 826C262 480 610 590 879 645" stroke="currentColor" stroke-width="1.2" opacity=".19"/>
        <path d="M1000 226l6 16 16 6-16 6-6 16-6-16-16-6 16-6z" fill="currentColor" opacity=".36" stroke="none"/>
        <circle cx="543" cy="226" r="2.5" fill="currentColor" opacity=".55" stroke="none"/>
        <circle cx="806" cy="112" r="2" fill="currentColor" opacity=".45" stroke="none"/>
    </svg>
</div>
