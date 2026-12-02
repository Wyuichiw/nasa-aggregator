<?php

namespace App\Console\Commands;

use App\Models\NasaMedia;
use App\Support\ApodPreview;
use Illuminate\Console\Command;
use Throwable;

class OptimizeApodImages extends Command
{
    protected $signature = 'apod:optimize-images';

    protected $description = 'Create optional WebP previews for previously downloaded NASA APOD images';

    public function handle(): int
    {
        $created = 0;
        $skipped = 0;

        foreach (NasaMedia::query()->where('media_type', 'image')->whereNotNull('local_storage_path')->cursor() as $media) {
            try {
                if (ApodPreview::generate($media->local_storage_path)) {
                    $created++;
                } else {
                    $skipped++;
                }
            } catch (Throwable $exception) {
                report($exception);
                $skipped++;
            }
        }

        $this->info("APOD previews available: {$created}; skipped: {$skipped}.");

        if (! extension_loaded('gd')) {
            $this->warn('PHP GD is not enabled; originals remain in use.');
        }

        return self::SUCCESS;
    }
}
