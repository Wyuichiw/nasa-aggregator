@props(['type' => 'success'])
@php
    $isError = $type === 'error';
@endphp
<div role="{{ $isError ? 'alert' : 'status' }}"
     {{ $attributes->class([
        'flex items-start gap-3 rounded-lg border px-4 py-3 text-sm',
        'border-alert/40 bg-alert/10 text-alert' => $isError,
        'border-telemetry/35 bg-telemetry/10 text-telemetry' => ! $isError,
     ]) }}>
    <x-icon :name="$isError ? 'alert' : 'check-circle'" class="mt-0.5 h-5 w-5 flex-none" />
    <div class="min-w-0 flex-1">{{ $slot }}</div>
</div>
