@props(['status'])
@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'flex items-start gap-2 rounded-md border border-telemetry/35 bg-telemetry/10 px-3 py-2.5 text-sm text-telemetry']) }}>
        <x-icon name="check-circle" class="mt-0.5 h-4 w-4 flex-none" />
        <span>{{ $status }}</span>
    </div>
@endif
