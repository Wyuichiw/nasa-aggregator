{{--
    Hazard Score (0-100) taken from asteroids.calculated_hazard_index.
    The bar is a plain proportion of the stored value: it does not invent risk bands.
--}}
@props(['score' => null, 'width' => 'w-20 flex-none'])
@php
    $value = $score === null ? null : max(0, min(100, (float) $score));
@endphp
@if ($value === null)
    <span class="text-dust" title="Hazard score not calculated yet">&mdash;</span>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
        <div class="h-1.5 {{ $width }} overflow-hidden rounded-full bg-raised"
             role="meter"
             aria-label="Hazard score"
             aria-valuemin="0"
             aria-valuemax="100"
             aria-valuenow="{{ round($value, 2) }}">
            <div class="h-full rounded-full bg-gradient-to-r from-signal to-ion" style="width: {{ round($value, 1) }}%"></div>
        </div>
        <span class="tnum text-sm font-semibold text-ink">{{ number_format($value, 2) }}</span>
    </div>
@endif
