@props(['active' => false, 'icon' => null])
<a {{ $attributes->class([
    'relative flex min-h-[3.5rem] flex-col items-center justify-center gap-1 px-1 text-xs font-medium leading-none transition-colors',
    'text-signal before:absolute before:left-1/2 before:top-0 before:h-0.5 before:w-8 before:-translate-x-1/2 before:rounded-full before:bg-signal' => $active,
    'text-dust hover:text-ink' => ! $active,
]) }} @if ($active) aria-current="page" @endif>
    @if ($icon)
        <x-icon :name="$icon" class="h-5 w-5" />
    @endif
    <span>{{ $slot }}</span>
</a>
