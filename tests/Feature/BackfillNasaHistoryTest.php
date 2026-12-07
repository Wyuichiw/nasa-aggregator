<?php

namespace Tests\Feature;

use App\Models\NasaMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class BackfillNasaHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_asteroid_history_is_requested_in_non_overlapping_seven_day_windows(): void
    {
        config(['services.nasa.key' => 'test-key']);
        Http::preventStrayRequests();
        Http::fake([
            'api.nasa.gov/neo/rest/v1/feed*' => Http::response(['near_earth_objects' => []]),
        ]);

        $this->artisan('nasa:backfill', [
            'start' => '2023-12-25',
            'end' => '2024-01-02',
            '--only' => 'asteroids',
        ])->assertSuccessful();

        $windows = Http::recorded()->map(function (array $entry): array {
            $request = $entry[0];

            return [$request['start_date'], $request['end_date']];
        })->all();

        $this->assertSame([
            ['2023-12-25', '2023-12-31'],
            ['2024-01-01', '2024-01-02'],
        ], $windows);
    }

    public function test_apod_history_skips_a_missing_day_and_can_be_run_again(): void
    {
        Queue::fake();
        Http::preventStrayRequests();
        $credit = str_repeat('<a href="https://example.com/">Image contributor</a> ', 8);

        Http::fake([
            'science.nasa.gov/*/231225' => Http::response([
                ...$this->apod('2023-12-25'),
                'credit' => $credit,
            ]),
            'science.nasa.gov/*/231226' => Http::sequence()->push([], 404)->push($this->apod('2023-12-26')),
            'science.nasa.gov/*/231227' => Http::response($this->apod('2023-12-27')),
        ]);

        $arguments = [
            'start' => '2023-12-25',
            'end' => '2023-12-27',
            '--only' => 'apod',
        ];

        $this->artisan('nasa:backfill', $arguments)
            ->expectsOutputToContain('APOD 2023-12-26')
            ->assertFailed();

        $this->assertSame(['2023-12-25', '2023-12-27'], $this->savedDates());
        $this->assertDatabaseHas('nasa_media', ['media_date' => '2023-12-25', 'copyright' => $credit]);

        $this->artisan('nasa:backfill', $arguments)->assertSuccessful();

        Http::assertSentCount(4);
        $this->assertSame(['2023-12-25', '2023-12-26', '2023-12-27'], $this->savedDates());
    }

    public function test_recent_apod_import_includes_yesterday_and_fills_previous_gaps(): void
    {
        $this->travelTo(now('UTC')->setDate(2026, 11, 14)->setTime(9, 0));
        Queue::fake();
        Http::preventStrayRequests();
        Http::fake([
            'science.nasa.gov/*/261112' => Http::response($this->apod('2026-11-12')),
            'science.nasa.gov/*/261113' => Http::response($this->apod('2026-11-13')),
        ]);

        $this->artisan('nasa:fetch-apod', ['--days' => 2])->assertSuccessful();

        $this->assertSame(['2026-11-12', '2026-11-13'], $this->savedDates());
    }

    public function test_invalid_date_range_sends_no_requests(): void
    {
        Http::fake();

        $this->artisan('nasa:backfill', [
            'start' => '2024-02-30',
            'end' => '2024-03-02',
        ])->assertExitCode(2);

        Http::assertNothingSent();
    }

    private function apod(string $date): array
    {
        return [
            'date' => $date,
            'title' => 'NASA Galaxy',
            'explanation' => 'A galaxy in space.',
            'media_type' => 'image',
            'hdurl' => 'https://apod.nasa.gov/test.jpg',
        ];
    }

    private function savedDates(): array
    {
        return NasaMedia::query()
            ->orderBy('media_date')
            ->get()
            ->map(fn (NasaMedia $media): string => $media->media_date->toDateString())
            ->all();
    }
}
