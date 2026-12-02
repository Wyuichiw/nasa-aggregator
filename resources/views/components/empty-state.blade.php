@props(['icon' => 'info', 'title', 'message' => null])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center px-6 py-14 text-center']) }}>
    <span class="flex h-12 w-12 items-center justify-center rounded-full border border-seam bg-raised text-dust">
        <x-icon :name="$icon" class="h-6 w-6" />
    </span>
    <p class="mt-4 text-base font-medium text-ink">{{ $title }}</p>
    @if ($message)
        <p class="mt-1 max-w-md text-sm text-dust">{{ $message }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5 flex flex-wrap justify-center gap-3">{{ $slot }}</div>
    @endif
</div>
