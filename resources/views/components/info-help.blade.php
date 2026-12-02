{{-- Accessible explanation via hover, keyboard focus, click/tap. --}}
@props(['topic' => 'score'])
@php
    $messages = [
        'hazard' => 'NASA classifies some asteroids as potentially hazardous using their estimated size and how closely their orbits can approach Earth. This classification is not a collision prediction. “Safe” here means not classified as potentially hazardous.',
        'score' => 'Calculated Hazard Score (0–100) is an internal metric, not a NASA probability of impact. The app weights estimated maximum diameter (30%), relative velocity (25%) and approach proximity (45%). Each input is normalized before combining the scores. Higher values do not by themselves predict a collision.',
        'distance' => 'The nearest recorded Earth-approach distance in the imported data, measured in kilometres. One lunar distance is approximately 384,400 km (the average Earth–Moon distance). It does not necessarily refer to a future approach.',
        'velocity' => 'The greatest recorded relative approach speed in the imported records, in kilometres per hour. This is the asteroid’s speed relative to Earth, not its surface impact speed.',
    ];
    $message = $messages[$topic] ?? $messages['score'];
@endphp
<span class="info-help-wrap" x-data="{ shown: false }" @keydown.escape.window="shown = false" @click.outside="shown = false">
    <button type="button" class="info-help" aria-label="Explain {{ $topic }}" :aria-expanded="shown.toString()" @mouseenter="shown = true" @mouseleave="shown = false" @focus="shown = true" @blur="shown = false" @click.stop="shown = !shown">i</button>
    <span x-cloak x-show="shown" x-transition.opacity.duration.100ms class="info-tooltip" role="tooltip">{{ $message }}</span>
</span>
