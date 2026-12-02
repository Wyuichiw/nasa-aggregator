<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    @php
        $fmt = fn ($number, int $decimals = 0) => number_format((float) $number, $decimals, '.', "\u{00A0}");
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $explanation = $apod ? trim(strip_tags(html_entity_decode($apod->explanation ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'))) : '';
        $copyright = $apod ? trim(strip_tags(html_entity_decode($apod->copyright ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'))) : '';
    @endphp

    <div class="dashboard-page mx-auto w-full min-w-0 max-w-[1430px] space-y-9 pb-12 lg:space-y-12">
        <section class="cosmos-hero editorial-hero relative isolate mb-10 w-full min-w-0 px-0 pt-3 sm:px-0 sm:pt-5 lg:px-0" aria-label="Space overview">
        <div class="dash-intro relative z-10 px-1 pb-3 pt-5 sm:px-3 sm:pb-5 sm:pt-7">
            {{-- The shared cosmic background provides the atmospheric accent.
                 Do not place an off-canvas absolute glow here: it expands the
                 page scrollable width on tablet and mid-sized laptop screens. --}}
            <p class="dash-eyebrow mb-3">Your space overview</p>
            <div class="flex min-w-0 flex-wrap items-end justify-between gap-4">
                <div class="min-w-0 w-full sm:w-auto">
                    <h1 class="dash-headline text-ink">Space is closer<br class="hidden sm:block"> than you think.</h1>
                    <p class="mt-3 max-w-[65ch] text-sm leading-7 text-dust sm:text-base">Discover NASA's astronomy picture and explore the near-Earth asteroids saved in this application.</p>
                </div>
                <time datetime="{{ now()->toDateString() }}" class="mb-1 shrink-0 text-sm text-dust">{{ now()->format('d.m.Y') }}</time>
            </div>
        </div>

        {{-- Real database counts, not demo metrics. No risk ranking is inferred from the score. --}}
        <section aria-label="NASA Aggregator at a glance" class="cosmos-metrics relative z-10 grid grid-cols-2 gap-x-3 gap-y-4 border-t border-seam/60 py-5 sm:grid-cols-3 sm:gap-x-0 sm:py-7">
            <div class="dash-metric">
                <p class="dash-kicker">Asteroids in the catalog</p>
                <p class="dash-metric-number mt-2 text-ink">{{ $fmt($asteroidCount) }}</p>
                <p class="mt-2 text-xs leading-5 text-dust">Objects saved from NASA data</p>
            </div>
            <div class="dash-metric">
                <p class="dash-kicker">Potentially hazardous <x-info-help topic="hazard" /></p>
                <p class="dash-metric-number mt-2 text-alert">{{ $fmt($hazardousCount) }}</p>
                <p class="mt-2 text-xs leading-5 text-dust">NASA classification · not a collision prediction</p>
            </div>
            <div class="dash-metric col-span-2 sm:col-span-1">
                <p class="dash-kicker">Astronomy media saved</p>
                <p class="dash-metric-number mt-2 text-signal">{{ $fmt($mediaCount) }}</p>
                <p class="mt-2 text-xs leading-5 text-dust">APOD photos and videos in this app</p>
            </div>
        </section>

        </section>

        <div class="grid min-w-0 grid-cols-1 items-start gap-8 xl:grid-cols-[minmax(0,1.6fr)_minmax(300px,1fr)] xl:gap-10">
            {{-- Hero: astronomy is the visual focal point, without a stack of nested rectangles. --}}
            <section aria-labelledby="apod-heading" class="min-w-0">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="dash-eyebrow">Discover</p>
                        <h2 id="apod-heading" class="mt-1 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Astronomy Picture of the Day</h2>
                    </div>
                    @if ($apod)
                        <time datetime="{{ $apod->media_date->toDateString() }}" class="text-sm text-dust">{{ $apod->media_date->format('d.m.Y') }}</time>
                    @endif
                </div>
                @if ($apod)
                    <div class="dash-feature overflow-hidden rounded-[1.25rem] ring-1 ring-seam/40">
                        <div class="apod-visual rounded-t-[1.25rem]">
                            @if ($apod->media_type === 'image')
                                @php
                                    $apodHasLocalImage = $apod->local_storage_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($apod->local_storage_path);
                                    $apodImageUrl = $apodHasLocalImage ? asset('storage/'.$apod->local_storage_path) : $apod->source_url;
                                    $apodPreviewPath = $apodHasLocalImage ? \App\Support\ApodPreview::path($apod->local_storage_path) : null;
                                    $apodPreviewUrl = $apodPreviewPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($apodPreviewPath)
                                        ? asset('storage/'.$apodPreviewPath)
                                        : null;
                                    $apodDisplayUrl = $apodPreviewUrl ?: $apodImageUrl;
                                @endphp
                                @if ($apodImageUrl)
                                    <img src="{{ $apodDisplayUrl }}" alt="" aria-hidden="true" loading="lazy" decoding="async" fetchpriority="low" class="apod-backdrop" onerror="this.style.display='none'">
                                @endif
                            @endif
                            <div class="apod-foreground"><x-media-visual :item="$apod" :hero="true" :preview-url="$apodPreviewUrl ?? null" /></div>
                        </div>
                        <div class="px-5 pb-6 pt-5 sm:px-7 sm:pb-8 sm:pt-7">
                            <h3 class="max-w-[27ch] text-[clamp(1.7rem,2.8vw,2.6rem)] font-bold leading-tight tracking-tight text-ink">{{ $apod->title }}</h3>
                            <div x-data="{ open: false }" class="mt-4 max-w-[70ch]">
                                <p class="leading-7 text-dust" :class="open ? '' : 'line-clamp-3'">{{ $explanation }}</p>
                                @if (mb_strlen($explanation) > 280)
                                    <button type="button" class="link mt-3 text-sm font-semibold" @click="open = !open" :aria-expanded="open.toString()">
                                        <span x-text="open ? 'Show less' : 'Read full explanation'">Read full explanation</span>
                                    </button>
                                @endif
                            </div>
                            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-seam/65 pt-5">
                                @if ($copyright)
                                    <p class="max-w-[44ch] break-words text-xs leading-5 text-dust">Copyright: {{ $copyright }}</p>
                                @else
                                    <span></span>
                                @endif
                                @if ($apod->source_url)
                                    <a href="{{ $apod->source_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-quiet btn-sm">View original <x-icon name="external" class="h-4 w-4" /></a>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="rounded-xl border border-seam/70 bg-panel py-8">
                        <x-empty-state icon="image" title="No NASA APOD data available yet." message="The Astronomy Picture of the Day appears here once the APOD import has run." />
                    </div>
                @endif
            </section>

            {{-- Next approaches: readable hierarchy, three entries maximum, no fake data. --}}
            <section aria-labelledby="approach-heading" class="min-w-0">
                <div class="mb-4">
                    <p class="dash-eyebrow">Near-Earth monitoring</p>
                    <h2 id="approach-heading" class="mt-1 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">Close approaches this week</h2>
                    <p class="mt-2 text-sm text-dust">Next three passes of Earth · {{ $weekStart->format('d.m') }} to {{ $weekEnd->format('d.m') }}</p>
                </div>
                @if ($upcomingApproaches->isNotEmpty())
                    <ol class="overflow-hidden rounded-xl border border-seam/70 bg-panel px-5 sm:px-6">
                        @foreach ($upcomingApproaches as $approach)
                            @php
                                $asteroid = $approach->asteroid;
                                $when = $approach->close_approach_datetime;
                                $distance = (float) $approach->miss_distance_km;
                                $lunar = $distance / 384400;
                            @endphp
                            <li class="dash-approach py-5 sm:py-6">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold uppercase tracking-[.14em] text-dust">Asteroid {{ $loop->iteration }}</p>
                                        <h3 class="mt-1 text-xl font-bold tracking-tight text-ink">{{ $asteroid->name }}</h3>
                                        <p class="mt-0.5 text-xs text-dust">NASA ID: {{ $asteroid->nasa_reference_id }}</p>
                                    </div>
                                    <x-hazard-badge :hazardous="$asteroid->is_potentially_hazardous" />
                                </div>
                                <div class="mt-4 grid grid-cols-2 gap-x-4 gap-y-4">
                                    <div class="col-span-2">
                                        <p class="dash-kicker">Approach date ({{ config('app.timezone') }})</p>
                                        <time datetime="{{ $when->toIso8601String() }}" class="mt-1 block text-base font-semibold text-ink">{{ $when->format('d.m.Y H:i') }}</time>
                                        <p class="text-xs text-dust">{{ $when->diffForHumans() }}</p>
                                    </div>
                                    <div>
                                        <p class="dash-kicker">Distance to Earth <x-info-help topic="distance" /></p>
                                        <p class="mt-1 text-lg font-semibold tabular-nums text-ink">{{ $fmt($distance) }} <span class="text-xs font-medium">km</span></p>
                                        <p class="text-xs text-dust">≈ {{ $fmt($lunar, 1) }} Moon distances</p>
                                    </div>
                                    <div>
                                        <p class="dash-kicker">Relative speed <x-info-help topic="velocity" /></p>
                                        <p class="mt-1 text-lg font-semibold tabular-nums text-ink">{{ $fmt($approach->relative_velocity_kmh) }} <span class="text-xs font-medium">km/h</span></p>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <p class="mb-1 text-xs text-dust">Calculated hazard score <x-info-help topic="score" /></p>
                                    <x-hazard-meter :score="$asteroid->calculated_hazard_index" width="min-w-[4rem] max-w-[12rem] flex-1" />
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <a href="{{ route('asteroids.index') }}" class="link mt-5 inline-block text-sm font-semibold">Explore the asteroid catalog →</a>
                @else
                    <div class="rounded-xl border border-seam/60 bg-panel px-2 py-6">
                        <x-empty-state icon="radar" title="No upcoming asteroid approaches found." message="There are no future Earth approaches in the current week's imported records. The catalog may still contain older encounters.">
                            <a href="{{ route('asteroids.index') }}" class="btn btn-quiet btn-sm">Open the Asteroid Catalog</a>
                        </x-empty-state>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
