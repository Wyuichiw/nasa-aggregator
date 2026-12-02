@php
    $edge = 'inline-flex h-10 min-w-[2.5rem] items-center justify-center border border-seam-strong bg-raised px-3 text-sm font-medium text-ink transition-colors';
    $edgeLink = $edge.' hover:bg-[#1a2740] hover:border-[#4a5f93]';
    $edgeOff = $edge.' cursor-not-allowed text-dust/60';
@endphp

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">

        {{-- Phones: previous / next only --}}
        <div class="flex items-center justify-between gap-3 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="btn btn-quiet cursor-not-allowed opacity-50" aria-disabled="true">{!! __('pagination.previous') !!}</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-quiet">{!! __('pagination.previous') !!}</a>
            @endif

            <span class="tnum text-sm text-dust">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-quiet">{!! __('pagination.next') !!}</a>
            @else
                <span class="btn btn-quiet cursor-not-allowed opacity-50" aria-disabled="true">{!! __('pagination.next') !!}</span>
            @endif
        </div>

        {{-- Larger screens: summary and numbered pages --}}
        <div class="hidden items-center justify-between gap-4 sm:flex">
            <p class="tnum text-sm text-dust">
                {!! __('Showing') !!}
                @if ($paginator->firstItem())
                    <span class="font-medium text-ink">{{ $paginator->firstItem() }}</span>
                    {!! __('to') !!}
                    <span class="font-medium text-ink">{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                {!! __('of') !!}
                <span class="font-medium text-ink">{{ $paginator->total() }}</span>
                {!! __('results') !!}
            </p>

            <span class="inline-flex rounded-md">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="{{ $edgeOff }} rounded-l-md">
                        <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="{{ $edgeLink }} rounded-l-md">
                        <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="{{ $edge }} -ml-px cursor-default text-dust">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $edge }} tnum -ml-px cursor-default !border-signal/60 !bg-signal/15 !text-signal-300">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $edgeLink }} tnum -ml-px" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="{{ $edgeLink }} -ml-px rounded-r-md">
                        <x-icon name="chevron-down" class="h-4 w-4 -rotate-90" />
                    </a>
                @else
                    <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="{{ $edgeOff }} -ml-px rounded-r-md">
                        <x-icon name="chevron-down" class="h-4 w-4 -rotate-90" />
                    </span>
                @endif
            </span>
        </div>
    </nav>
@endif
