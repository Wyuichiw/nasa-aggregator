<x-app-layout>
    <x-slot name="header">Asteroid Catalog</x-slot>

    <div class="page-intro">
        <div class="page-atmosphere" aria-hidden="true"></div>
        <p class="page-kicker mb-3">Near-Earth objects</p>
        <h1 class="page-heading">Meet the asteroids near Earth.</h1>
        <p class="page-deck mt-3">Explore the asteroids in our NASA dataset. Compare how big they are, how fast they travel, and how close their recorded approaches come to Earth.</p>
    </div>

    @php
        // Thin non-breaking space keeps big numbers on one line: 4 512 380
        $fmt = fn ($value, int $decimals = 0) => number_format((float) $value, $decimals, '.', "\u{00A0}");

        $sortBy = $filters['sort_by'] ?? 'distance';
        $sortDirection = $filters['sort_direction'] ?? 'asc';

        // Header links keep every active filter and flip the direction.
        $sortUrl = function (string $key) use ($sortBy, $sortDirection) {
            $direction = ($sortBy === $key && $sortDirection === 'asc') ? 'desc' : 'asc';

            return request()->fullUrlWithQuery([
                'sort_by' => $key,
                'sort_direction' => $direction,
                'page' => null,
            ]);
        };

        $sortable = [
            'diameter' => 'Diameter',
            'distance' => 'Closest distance',
            'velocity' => 'Relative speed',
        ];

        $activeFilters = collect(['date_from', 'date_to', 'hazardous'])
            ->filter(fn ($key) => filled($filters[$key] ?? null))
            ->count();

        $hasDateFilter = filled($filters['date_from'] ?? null) || filled($filters['date_to'] ?? null);
    @endphp

    <p class="mb-5 max-w-3xl text-sm leading-6 text-dust">Each asteroid appears once. The distance is the closest recorded approach, and the speed is the highest recorded for that object. Filter by date to compare a specific period.</p>

    <!-- Filters -->
    <section class="editorial-filter"
             aria-labelledby="filters-heading"
             x-data="{ open: window.matchMedia('(min-width: 1024px)').matches || {{ ($errors->any() || $activeFilters > 0) ? 'true' : 'false' }} }">
        <div class="flex items-center justify-between gap-3 px-5 py-3.5 lg:hidden">
            <h2 id="filters-heading" class="flex items-center gap-2 text-sm font-medium text-ink">
                <x-icon name="sliders" class="h-4 w-4 text-dust" />
                Filters
                @if ($activeFilters > 0)
                    <span class="badge badge-info px-2 py-0.5">{{ $activeFilters }} active</span>
                @endif
            </h2>

            <button type="button" class="btn btn-ghost btn-sm" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="asteroid-filters">
                <span x-text="open ? 'Hide' : 'Show'">Hide</span>
            </button>
        </div>

        <form id="asteroid-filters" method="GET" action="{{ route('asteroids.index') }}" x-show="open" class="px-5 pb-5 pt-1 lg:p-5">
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

            <div class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-[repeat(6,minmax(0,1fr))_auto] xl:items-end">
                <div>
                    <x-input-label for="date_from" value="Date from" />
                    <input type="date" id="date_from" name="date_from"
                           value="{{ $filters['date_from'] ?? '' }}"
                           class="field"
                           @error('date_from') aria-invalid="true" @enderror>
                    @error('date_from')
                        <p class="mt-1.5 text-sm text-alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <x-input-label for="date_to" value="Date to" />
                    <input type="date" id="date_to" name="date_to"
                           value="{{ $filters['date_to'] ?? '' }}"
                           class="field"
                           @error('date_to') aria-invalid="true" @enderror>
                    @error('date_to')
                        <p class="mt-1.5 text-sm text-alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-2 lg:col-span-1">
                    <x-input-label for="hazardous" value="Hazard status" />
                    <select id="hazardous" name="hazardous" class="field">
                        <option value="">All Asteroids</option>
                        <option value="1" @selected(($filters['hazardous'] ?? '') === '1')>Hazardous Only</option>
                        <option value="0" @selected(($filters['hazardous'] ?? '') === '0')>Safe Only</option>
                    </select>
                    @error('hazardous')
                        <p class="mt-1.5 text-sm text-alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <x-input-label for="sort_by" value="Sort by" />
                    <select id="sort_by" name="sort_by" class="field">
                        @foreach ([
                            'distance' => 'Closest distance',
                            'velocity' => 'Relative speed',
                            'diameter' => 'Max diameter',
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected($sortBy === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="sort_direction" value="Direction" />
                    <select id="sort_direction" name="sort_direction" class="field">
                        <option value="asc" @selected($sortDirection === 'asc')>Ascending</option>
                        <option value="desc" @selected($sortDirection === 'desc')>Descending</option>
                    </select>
                </div>

                <div>
                    <x-input-label for="per_page" value="Per page" />
                    <select id="per_page" name="per_page" class="field">
                        @foreach ([10, 20, 50, 100] as $number)
                            <option value="{{ $number }}" @selected((int) ($filters['per_page'] ?? 10) === $number)>{{ $number }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-span-2 flex gap-3 lg:col-span-3 xl:col-span-1">
                    <button type="submit" class="btn btn-primary flex-1 xl:flex-none">Apply</button>
                    <a href="{{ route('asteroids.index') }}" class="btn btn-quiet flex-1 xl:flex-none">
                        <x-icon name="reset" class="h-4 w-4" />
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </section>

    <!-- Results -->
    <section class="overflow-hidden" aria-labelledby="results-heading">
        <div class="flex flex-wrap items-end justify-between gap-3 px-1 py-6">
            <div>
                <h2 id="results-heading" class="section-heading">Asteroids in the catalog</h2>
                <p class="mt-2 text-sm text-dust">
                    Total found: <span class="tnum font-medium text-ink">{{ $fmt($asteroids->total()) }}</span>
                    @if ($hasDateFilter)
                        <span class="block sm:inline">
                            (distance and speed only use approaches in the selected dates)
                        </span>
                    @endif
                </p>
            </div>
        </div>

        @if ($asteroids->count() > 0)
            <div class="overflow-x-auto"><table class="tbl">
                <thead>
                    <tr>
                        <th scope="col" class="pl-6">Asteroid</th>

                        @foreach ($sortable as $key => $label)
                            @php
                                $isActive = $sortBy === $key;
                            @endphp
                            <th scope="col"
                                class="xl:text-right"
                                @if ($isActive) aria-sort="{{ $sortDirection === 'asc' ? 'ascending' : 'descending' }}" @endif>
                                <a href="{{ $sortUrl($key) }}"
                                   class="inline-flex items-center gap-1 rounded transition-colors hover:text-ink {{ $isActive ? 'text-ink' : '' }}">
                                    {{ $label }}
                                    @if ($isActive)
                                        <x-icon :name="$sortDirection === 'asc' ? 'arrow-up' : 'arrow-down'" class="h-3.5 w-3.5 text-signal" />
                                    @endif
                                </a>
                            </th>
                        @endforeach

                        <th scope="col"><span title="Potentially hazardous asteroid classification supplied by NASA, not a collision prediction">NASA hazard status <x-info-help topic="hazard" /></span></th>
                        <th scope="col"><span title="App-calculated index, not NASA’s Potentially Hazardous classification">Hazard score <x-info-help topic="score" /></span></th>
                        <th scope="col" class="pr-6">Watchlist</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($asteroids as $asteroid)
                        @php
                            $lunar = $asteroid->min_distance_km !== null ? (float) $asteroid->min_distance_km / 384400 : null;
                        @endphp
                        <tr>
                            <td data-label="Asteroid" class="xl:pl-6">
                                <p class="text-base font-semibold text-ink">{{ $asteroid->name }}</p>
                                <p class="text-xs text-dust">NASA ID: {{ $asteroid->nasa_reference_id }}</p>
                            </td>

                            <td data-label="Diameter" class="xl:text-right" title="Estimated maximum diameter">
                                {{ $fmt($asteroid->estimated_diameter_max_m, 1) }} m
                            </td>

                            <td data-label="Distance" class="xl:text-right">
                                @if ($asteroid->min_distance_km !== null)
                                    <span>
                                        {{ $fmt($asteroid->min_distance_km) }} km
                                        <span class="block text-xs text-dust" >
                                            {{ $fmt($lunar, $lunar >= 10 ? 1 : 2) }} lunar distances
                                        </span>
                                    </span>
                                @else
                                    <span class="text-dust">&mdash;</span>
                                @endif
                            </td>

                            <td data-label="Velocity" class="xl:text-right">
                                @if ($asteroid->max_velocity_kmh !== null)
                                    {{ $fmt($asteroid->max_velocity_kmh) }} km/h
                                @else
                                    <span class="text-dust">&mdash;</span>
                                @endif
                            </td>

                            <td data-label="Hazard">
                                <x-hazard-badge :hazardous="$asteroid->is_potentially_hazardous" />
                            </td>

                            <td data-label="Hazard score">
                                <x-hazard-meter :score="$asteroid->calculated_hazard_index" width="w-20 flex-none" class="justify-end xl:justify-start" />
                            </td>

                            <td data-label="Action" class="xl:pr-6">
                                @if ($watchedAsteroidIds->contains($asteroid->id))
                                    <span class="badge badge-info">
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        In Watchlist
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('watchlist.store') }}">
                                        @csrf

                                        <input type="hidden" name="asteroid_id" value="{{ $asteroid->id }}">

                                        <button type="submit"
                                                class="btn btn-quiet btn-sm whitespace-nowrap"
                                                aria-label="Add to Watchlist: {{ $asteroid->name }}">
                                            <x-icon name="plus" class="h-4 w-4" />
                                            Add to Watchlist
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table></div>
        @else
            <x-empty-state
                icon="radar"
                title="No asteroids found for the selected filters."
                message="Widen the date range or reset the filters to see more asteroids.">
                <a href="{{ route('asteroids.index') }}" class="btn btn-quiet btn-sm">Reset filters</a>
            </x-empty-state>
        @endif

        @if ($asteroids->hasPages())
            <div class="border-t border-seam px-5 py-4 sm:px-6">
                {{ $asteroids->links() }}
            </div>
        @endif
    </section>
</x-app-layout>
