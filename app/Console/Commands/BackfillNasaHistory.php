<?php

namespace App\Console\Commands;

use App\Models\NasaMedia;
use App\Services\NasaImportService;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class BackfillNasaHistory extends Command
{
    protected $signature = 'nasa:backfill
        {start : First date in YYYY-MM-DD format}
        {end? : Last date in YYYY-MM-DD format (defaults to yesterday in UTC)}
        {--only=all : Dataset to import (all, apod or asteroids)}';

    protected $description = 'Import historical NASA APOD and asteroid data for a date range';

    public function handle(NasaImportService $importService): int
    {
        $yesterday = CarbonImmutable::yesterday('UTC');
        $start = $this->parseDate($this->argument('start'));
        $end = $this->parseDate($this->argument('end') ?? $yesterday->toDateString());
        $dataset = $this->option('only');

        if ($start === null || $end === null || $start->gt($end) || $end->gt($yesterday)) {
            $this->error('Use a valid YYYY-MM-DD range ending by yesterday in UTC.');

            return self::INVALID;
        }

        if (! in_array($dataset, ['all', 'apod', 'asteroids'], true)) {
            $this->error('The --only option must be all, apod or asteroids.');

            return self::INVALID;
        }

        try {
            if ($dataset !== 'apod') {
                $this->importAsteroids($importService, $start, $end);
            }

            if ($dataset !== 'asteroids') {
                return $this->importApod($importService, $start, $end);
            }

            return self::SUCCESS;
        } catch (Throwable $exception) {
            report($exception);
            $this->error('NASA history import stopped: '.$exception->getMessage());

            return self::FAILURE;
        }
    }

    private function importAsteroids(
        NasaImportService $importService,
        CarbonImmutable $start,
        CarbonImmutable $end
    ): void {
        for ($windowStart = $start; $windowStart->lte($end); $windowStart = $windowEnd->addDay()) {
            $windowEnd = $windowStart->addDays(6)->min($end);
            $from = $windowStart->toDateString();
            $to = $windowEnd->toDateString();

            $this->line("Importing asteroids: {$from} to {$to}");
            $importService->importAsteroids($from, $to);
        }
    }

    private function importApod(
        NasaImportService $importService,
        CarbonImmutable $start,
        CarbonImmutable $end
    ): int {
        $missing = 0;
        $imported = 0;

        for ($day = $start; $day->lte($end); $day = $day->addDay()) {
            $date = $day->toDateString();

            if (NasaMedia::query()->where('media_date', $date)->exists()) {
                continue;
            }

            try {
                $importService->importApod($date);
                $imported++;
            } catch (InvalidArgumentException $exception) {
                $this->warn("APOD {$date}: ".$exception->getMessage());
                $missing++;
            } catch (RuntimeException $exception) {
                if ($exception->getCode() !== 404) {
                    throw new RuntimeException("APOD {$date}: ".$exception->getMessage(), previous: $exception);
                }

                $this->warn("APOD {$date}: no record returned by NASA.");
                $missing++;
            }
        }

        $this->info("APOD imported: {$imported}; unavailable or invalid: {$missing}.");

        return $missing === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function parseDate(string $date): ?CarbonImmutable
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date, new \DateTimeZone('UTC'));

        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            return null;
        }

        return CarbonImmutable::instance($parsed);
    }
}
