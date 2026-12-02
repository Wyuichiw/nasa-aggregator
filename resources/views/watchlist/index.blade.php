<x-app-layout>
    <x-slot name="header">My Watchlist</x-slot>

    <div class="page-intro">
        <p class="page-kicker mb-3">Your collection</p>
        <h1 class="page-heading">Objects worth following.</h1>
        <p class="page-deck mt-3">Keep selected asteroids in one place, compare their characteristics and leave personal notes.</p>
    </div>

    @php
        // Thin non-breaking space keeps big numbers on one line.
        $fmt = fn ($value, int $decimals = 0) => number_format((float) $value, $decimals, '.', "\u{00A0}");
    @endphp

    {{-- A failed note update is not tied to a visible field, so surface it here. --}}
    @if ($errors->has('notes') && old('asteroid_id') === null)
        <x-alert type="error">
            <p class="font-medium">Your note could not be saved.</p>
            <ul class="mt-1 list-inside list-disc text-sm">
                @foreach ($errors->get('notes') as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">

        <!-- Watched asteroids -->
        <section class="min-w-0" aria-labelledby="watched-heading">
            <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3 pb-5">
                <div>
                    <h2 id="watched-heading" class="section-heading">Watched Asteroids</h2>
                    <p class="mt-2 text-sm text-dust">
                        <span class="tnum font-medium text-ink">{{ $fmt($asteroids->total()) }}</span>
                        {{ $asteroids->total() === 1 ? 'asteroid' : 'asteroids' }} on your list
                    </p>
                </div>

                <a href="{{ route('asteroids.index') }}" class="btn btn-quiet btn-sm">
                    <x-icon name="radar" class="h-4 w-4" />
                    Open the Asteroid Catalog
                </a>
            </div>

            @if ($asteroids->count() > 0)
                <ul>
                    @foreach ($asteroids as $asteroid)
                        @php
                            $entryId = $asteroid->pivot->id;
                            $addedAt = $asteroid->pivot->created_at;
                        @endphp

                        <li x-data="{ noteOpen: {{ ($errors->has('notes') || filled($asteroid->pivot->notes)) ? 'true' : 'false' }} }" class="watch-record">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-semibold text-ink">{{ $asteroid->name }}</h3>
                                    <p class="text-xs text-dust">NASA ID: {{ $asteroid->nasa_reference_id }}</p>
                                </div>

                                <x-hazard-badge :hazardous="$asteroid->is_potentially_hazardous" />
                            </div>

                            <dl class="mt-5 grid grid-cols-2 gap-x-6 gap-y-4 text-sm lg:grid-cols-4">
                                <div>
                                    <dt class="text-xs text-dust">Maximum diameter</dt>
                                    <dd class="tnum font-medium text-ink">{{ $fmt($asteroid->estimated_diameter_max_m, 1) }} m</dd>
                                </div>

                                <div>
                                    <dt class="text-xs text-dust">Minimum diameter</dt>
                                    <dd class="tnum font-medium text-ink">{{ $fmt($asteroid->estimated_diameter_min_m, 1) }} m</dd>
                                </div>

                                <div>
                                    <dt class="mb-1 text-xs text-dust">Hazard score <x-info-help topic="score" /></dt>
                                    <dd><x-hazard-meter :score="$asteroid->calculated_hazard_index" /></dd>
                                </div>

                                <div>
                                    <dt class="text-xs text-dust">Added</dt>
                                    <dd class="tnum font-medium text-ink">{{ $addedAt ? $addedAt->format('d.m.Y') : '—' }}</dd>
                                </div>
                            </dl>

                            <div class="mt-4 flex items-center justify-between gap-4">
                                <button type="button" class="link text-sm font-semibold" @click="noteOpen = !noteOpen" :aria-expanded="noteOpen.toString()" aria-controls="note-editor-{{ $entryId }}">
                                    <span x-text="noteOpen ? 'Hide note editor' : 'Add / edit note'">Add / edit note</span>
                                </button>
                                <button type="button"
                                        class="btn btn-ghost btn-sm hover:!text-alert"
                                        @click="$refs.confirm.showModal()"
                                        aria-label="Remove {{ $asteroid->name }} from your watchlist">
                                    <x-icon name="trash" class="h-4 w-4" />
                                    Remove
                                </button>
                            </div>
                            <form id="note-editor-{{ $entryId }}" x-show="noteOpen" method="POST" action="{{ route('watchlist.update', $entryId) }}" class="watch-note mt-3">
                                @csrf
                                @method('PATCH')

                                <x-input-label for="note-{{ $entryId }}" value="Note" />
                                <textarea
                                    id="note-{{ $entryId }}"
                                    name="notes"
                                    rows="3"
                                    maxlength="2000"
                                    placeholder="Add a note about this asteroid"
                                    class="field"
                                >{{ $asteroid->pivot->notes }}</textarea>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <button type="submit" class="btn btn-quiet btn-sm">Save Note</button>

                                </div>
                            </form>

                            <!-- Confirmation before removing -->
                            <dialog x-ref="confirm" class="console-dialog" @click.self="$refs.confirm.close()" aria-labelledby="remove-title-{{ $entryId }}">
                                <form method="POST" action="{{ route('watchlist.destroy', $entryId) }}" class="p-6">
                                    @csrf
                                    @method('DELETE')

                                    <h2 id="remove-title-{{ $entryId }}" class="text-lg font-semibold text-ink">
                                        Remove {{ $asteroid->name }}?
                                    </h2>

                                    <p class="mt-2 text-sm leading-6 text-dust">
                                        It will leave your watchlist together with its note. You can add it again from the Asteroid Catalog.
                                    </p>

                                    <div class="mt-6 flex justify-end gap-3">
                                        <button type="button" class="btn btn-quiet" @click="$refs.confirm.close()">Cancel</button>
                                        <button type="submit" class="btn btn-danger-solid">Remove</button>
                                    </div>
                                </form>
                            </dialog>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-empty-state
                    icon="eye"
                    title="Your watchlist is empty."
                    message="Add asteroids from the catalog to follow their distance, speed and hazard score here.">
                    <a href="{{ route('asteroids.index') }}" class="btn btn-primary btn-sm">Open the Asteroid Catalog</a>
                </x-empty-state>
            @endif

            @if ($asteroids->hasPages())
                <div class="border-t border-seam px-5 py-4 sm:px-6">
                    {{ $asteroids->links() }}
                </div>
            @endif
        </section>

        <!-- Add an asteroid -->
        <section class="editorial-surface xl:sticky xl:top-24" aria-labelledby="add-heading">
            <div class="panel-head">
                <h2 id="add-heading" class="section-heading">Add an asteroid</h2>
            </div>

            <form method="POST" action="{{ route('watchlist.store') }}" class="space-y-5 p-5 sm:p-6">
                @csrf

                <div>
                    <x-input-label for="asteroid_id" value="Asteroid ID" />
                    <input
                        id="asteroid_id"
                        type="number"
                        name="asteroid_id"
                        value="{{ old('asteroid_id') }}"
                        class="field"
                        required
                        @error('asteroid_id') aria-invalid="true" @enderror
                    >
                    @error('asteroid_id')
                        <p class="mt-1.5 text-sm text-alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <x-input-label for="notes" value="Notes" />
                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        class="field"
                        maxlength="2000"
                        @error('notes') aria-invalid="true" @enderror
                    >{{ old('notes') }}</textarea>
                    @if (old('asteroid_id') !== null)
                        @error('notes')
                            <p class="mt-1.5 text-sm text-alert">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    <x-icon name="plus" class="h-4 w-4" />
                    Add to Watchlist
                </button>

                <p class="text-xs leading-5 text-dust">
                    The quickest way to follow an asteroid is the Add to Watchlist button in the Asteroid Catalog.
                </p>
            </form>
        </section>
    </div>
</x-app-layout>
