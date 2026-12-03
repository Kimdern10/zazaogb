<?php

namespace App\Console\Commands;

use App\Support\StockPhotos;
use Illuminate\Console\Command;

/**
 * Save local copies of all the website's stock photos, so they load from your own site
 * instead of Unsplash (faster, especially on phones in Nigeria).
 *
 *   php artisan zaza:photos
 */
class CachePhotos extends Command
{
    protected $signature = 'zaza:photos';

    protected $description = 'Download the stock photos to public/images/stock so they load fast';

    public function handle(): int
    {
        $list = StockPhotos::everything();
        $bar = $this->output->createProgressBar(count($list));
        $failed = 0;

        foreach ($list as [$id, $width]) {
            StockPhotos::download($id, $width) || $failed++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $failed
            ? $this->warn("Done, but {$failed} photo(s) could not be downloaded. Run the command again later.")
            : $this->info('All '.count($list).' photos are now served from your own website.');

        return self::SUCCESS;
    }
}
