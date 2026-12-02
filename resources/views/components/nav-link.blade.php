@props(['active' => false, 'icon' => null])
@php
    $classes = 'relative flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition-colors duration-150 '
        .($active
            ? 'text-ink before:absolute before:inset-y-2 before:left-0 before:w-[3px] before:rounded-full before:bg-[#ff9564]'
            : 'text-dust hover:bg-white/5 hover:text-ink');
@endphp
<a {{ $attributes->merge(['class' => $classes]) }} @if ($active) aria-current="page" @endif>
    @if ($icon)
        <x-icon :name="$icon" class="h-[18px] w-[18px] flex-none {{ $active ? 'text-signal' : '' }}" />
    @endif
    <span>{{ $slot }}</span>
</a>
