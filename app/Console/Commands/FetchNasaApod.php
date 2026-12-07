<?php

namespace App\Console\Commands;

use App\Services\NasaImportService;
use Illuminate\Console\Command;
use InvalidArgumentException;
use Throwable;

class FetchNasaApod extends Command
{
    protected $signature = 'nasa:fetch-apod
        {--date= : APOD date in YYYY-MM-DD format}
        {--days= : Fill missing APOD dates from the previous 1 to 7 days}';

    protected $description = 'Import NASA APOD metadata and queue image download';

    public function handle(NasaImportService $importService): int
    {
        if ($this->option('days') !== null) {
            return $this->importRecentMissingDates();
        }

        $date = $this->option('date')
            ?: now('UTC')->subDay()->toDateString();

        try {
            $media = $importService->importApod($date);

            $this->info(
                "APOD imported: {$media->media_date->format('Y-m-d')} "
                ."({$media->media_type})"
            );

            return self::SUCCESS;
        } catch (InvalidArgumentException $exception) {
            $this->error($exception->getMessage());

            return self::INVALID;
        } catch (Throwable $exception) {
            report($exception);

            $this->error(
                'NASA APOD import failed: '.$exception->getMessage()
            );

            return self::FAILURE;
        }
    }

    private function importRecentMissingDates(): int
    {
        $days = filter_var($this->option('days'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 7],
        ]);

        if ($days === false || $this->option('date') !== null) {
            $this->error('Use --days from 1 to 7 without --date.');

            return self::INVALID;
        }

        return $this->call('nasa:backfill', [
            'start' => now('UTC')->subDays($days)->toDateString(),
            '--only' => 'apod',
        ]);
    }
}
