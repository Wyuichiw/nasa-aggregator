@props(['hazardous' => false])
@if ($hazardous)
    <span {{ $attributes->merge(['class' => 'badge badge-hazard']) }}>
        <x-icon name="alert" class="h-3.5 w-3.5" />
        Hazardous
    </span>
@else
    <span {{ $attributes->merge(['class' => 'badge badge-safe']) }}>
        <x-icon name="check-circle" class="h-3.5 w-3.5" />
        Safe
    </span>
@endif
