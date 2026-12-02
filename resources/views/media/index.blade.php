<x-app-layout>
    <x-slot name="header">NASA Media Library</x-slot>

    <div class="page-intro">
        <div class="page-atmosphere" aria-hidden="true"></div>
        <p class="page-kicker mb-3">Astronomy stories</p>
        <h1 class="page-heading">The universe, one image at a time.</h1>
        <p class="page-deck mt-3">Browse the photographs, discoveries and stories saved from NASA’s Astronomy Picture of the Day.</p>
    </div>

    @php
        $search = trim($filters['search'] ?? '');
        $tagId = $filters['tag'] ?? null;
        $activeTag = $tagId ? $tags->firstWhere('id', (int) $tagId) : null;
        $hasFilters = $search !== '' || $tagId;
    @endphp

    <!-- Search and filters -->
    <section class="editorial-filter px-1 py-7 sm:px-3" aria-label="Search the media library">
        @if ($errors->any())
            <x-alert type="error" class="mb-5">
                <p class="font-medium">Please correct the following errors:</p>
                <ul class="mt-1 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form method="GET" action="{{ route('media.index') }}">
            <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_15rem_auto] lg:items-end">
                <!-- Fulltext Search -->
                <div>
                    <x-input-label for="search" value="Search media" />
                    <div class="relative">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-dust" />
                        <input
                            type="search"
                            id="search"
                            name="search"
                            value="{{ $filters['search'] ?? '' }}"
                            placeholder="Search galaxies, planets, nebulae..."
                            maxlength="200"
                            class="field py-3 pl-11 text-base"
                        >
                    </div>
                </div>

                <!-- Tag Filter -->
                <div>
                    <x-input-label for="tag" value="Filter by tag" />
                    <select id="tag" name="tag" class="field py-3 text-base">
                        <option value="">All Tags</option>

                        @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}" @selected((string) ($filters['tag'] ?? '') === (string) $tag->id)>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-primary min-h-[3rem] flex-1 px-6 lg:flex-none">Search</button>
                    <a href="{{ route('media.index') }}" class="btn btn-quiet min-h-[3rem] flex-1 lg:flex-none">
                        <x-icon name="reset" class="h-4 w-4" />
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <p class="mt-4 flex items-start gap-2 text-sm leading-6 text-dust">
            <x-icon name="info" class="mt-0.5 h-4 w-4 flex-none" />
            <span>Search covers the titles and descriptions of Astronomy Pictures of the Day saved in this app. It does not search NASA&rsquo;s full image and video library.</span>
        </p>
    </section>

    <!-- Media results -->
    <section aria-labelledby="gallery-heading">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-x-6 gap-y-3">
            <div>
                <h2 id="gallery-heading" class="section-heading">Astronomy gallery</h2>
                <p class="mt-2 text-sm text-dust">
                    Total found: <span class="tnum font-medium text-ink">{{ number_format($media->total()) }}</span>
                </p>
            </div>

            @if ($hasFilters)
                <ul class="flex flex-wrap items-center gap-2" aria-label="Active filters">
                    @if ($search !== '')
                        <li>
                            <a href="{{ route('media.index', array_filter(['tag' => $tagId])) }}"
                               class="tag gap-1.5 py-1.5"
                               aria-label="Remove search filter: {{ $search }}">
                                Search: &ldquo;{{ $search }}&rdquo;
                                <x-icon name="x" class="h-3.5 w-3.5" />
                            </a>
                        </li>
                    @endif

                    @if ($tagId)
                        <li>
                            <a href="{{ route('media.index', array_filter(['search' => $search])) }}"
                               class="tag gap-1.5 py-1.5"
                               aria-label="Remove tag filter">
                                Tag: {{ $activeTag?->name ?? $tagId }}
                                <x-icon name="x" class="h-3.5 w-3.5" />
                            </a>
                        </li>
                    @endif
                </ul>
            @endif
        </div>

        @if ($media->count() > 0)
            <ul class="media-gallery-grid grid min-w-0 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($media as $item)
                    <li class="min-w-0">
                        <article class="editorial-gallery-card flex h-full min-w-0 flex-col">
                            <!-- Media preview -->
                            <x-media-visual :item="$item" />

                            <!-- Media details -->
                            <div class="flex min-w-0 flex-1 flex-col px-5 pb-6 pt-4">
                                <time class="text-xs text-dust" datetime="{{ $item->media_date->toDateString() }}">
                                    {{ $item->media_date->format('d.m.Y') }}
                                </time>

                                <h3 class="mt-2 break-words text-xl font-semibold leading-snug tracking-tight text-ink">
                                    {{ $item->title }}
                                </h3>

                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-dust">
                                    {{ \Illuminate\Support\Str::limit(
                                        strip_tags(html_entity_decode(
                                            $item->explanation,
                                            ENT_QUOTES | ENT_HTML5,
                                            'UTF-8'
                                        )),
                                        180
                                    ) }}
                                </p>

                                <!-- Tags -->
                                @if ($item->tags->isNotEmpty())
                                    <ul class="mt-4 flex flex-wrap gap-2" aria-label="Tags">
                                        @foreach ($item->tags as $tag)
                                            <li>
                                                <a href="{{ route('media.index', ['tag' => $tag->id]) }}" class="tag">
                                                    {{ $tag->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if ($item->copyright || $item->source_url)
                                    <div class="mt-auto flex flex-wrap items-center justify-between gap-x-4 gap-y-2 pt-5 text-sm">
                                        @if ($item->copyright)
                                            <p class="min-w-0 max-w-full truncate text-xs text-dust" title="{{ trim(strip_tags(html_entity_decode($item->copyright, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) }}">
                                                &copy; {{ trim(strip_tags(html_entity_decode($item->copyright, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) }}
                                            </p>
                                        @endif

                                        @if ($item->source_url)
                                            <a href="{{ $item->source_url }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="link ml-auto inline-flex items-center gap-1.5">
                                                View original
                                                <x-icon name="external" class="h-3.5 w-3.5" />
                                                <span class="sr-only">(opens in a new tab)</span>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $media->links() }}
            </div>
        @else
            <div class="panel">
                <x-empty-state
                    icon="image"
                    title="No NASA media found."
                    message="Try another search term or reset the filters.">
                    @if ($hasFilters)
                        <a href="{{ route('media.index') }}" class="btn btn-quiet btn-sm">Reset filters</a>
                    @endif
                </x-empty-state>
            </div>
        @endif
    </section>
</x-app-layout>
