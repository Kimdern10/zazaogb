<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Free stock photos (Unsplash License) shown until the admin uploads their own.
 * Admin → Company & Theme → Photos replaces any of these; a product's own photo replaces its stock photo.
 */
class StockPhotos
{
    /**
     * Website sections → Unsplash photo id.
     *
     * @var array<string, string>
     */
    public const SECTIONS = [
        'hero' => 'photo-1628487749130-2d41acb1802a',      // open-pit mine from above
        'hero-2' => 'photo-1762463176312-1757d5125c85',    // gold bars on a dark surface
        'hero-3' => 'photo-1590496793907-4d66e2994b4d',    // container ship being loaded at dusk
        'why' => 'photo-1511651432281-5cf2a44004f4',       // engineer in a hard hat on site
        'office-ng' => 'photo-1618828665011-0abd973f7bb8', // Civic Towers, Lekki, Lagos
        'office-us' => 'photo-1555424221-250de2a343ad',    // Pennsylvania city and bridge
        'cta' => 'photo-1590497008432-598f04441de8',       // busy port under a dark sky
        'banner' => 'photo-1562892302-97faedd66f1c',       // freight containers from above
        'login' => 'photo-1762463176319-8416bf1e6a8e',     // gold bars in a pattern
        'foundation' => 'photo-1655720359248-eeace8c709c5', // hands held together
    ];

    /**
     * Product name keyword → Unsplash photo id.
     *
     * @var array<string, string>
     */
    public const PRODUCTS = [
        'gold' => 'photo-1762463176350-baed663b310c',
        'millberry' => 'photo-1640602344715-a6ef5c281037',
        'copper' => 'photo-1707409464255-e78eb873298a',
        'alumin' => 'photo-1707783764117-10cfd7096acd',
        'titanium' => 'photo-1697698532602-ccf880036281',
        'lithium' => 'photo-1676721492346-90bf798b6c34',
        'magnesium' => 'photo-1630189179044-54e9d1de75e2',
        'manganese' => 'photo-1676721603786-acf29e5a43a4',
    ];

    public const DEFAULT_PRODUCT = 'photo-1560427450-00fa9481f01e';

    /**
     * The admin's uploaded photo for a section (public/images/site), else the stock photo.
     */
    public static function resolve(string $name, int $width = 2000): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $path = public_path("images/site/{$name}.{$extension}");
            if (is_file($path)) {
                return asset("images/site/{$name}.{$extension}").'?v='.filemtime($path);
            }
        }

        return self::section($name, $width);
    }

    /** Widths the website serves stock photos at, so phones get small files and big screens sharp ones. */
    public const WIDTHS = [640, 900, 1200, 1600];

    /**
     * "srcset" list for a section's stock photo (the browser picks the right size for the screen),
     * or null when the admin has uploaded their own photo for it.
     */
    public static function srcset(string $name): ?string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            if (is_file(public_path("images/site/{$name}.{$extension}"))) {
                return null;
            }
        }
        if (! isset(self::SECTIONS[$name])) {
            return null;
        }

        return collect(self::WIDTHS)->map(fn (int $width) => self::url(self::SECTIONS[$name], $width).' '.$width.'w')->implode(', ');
    }

    public static function section(string $name, int $width = 2000): ?string
    {
        return isset(self::SECTIONS[$name]) ? self::url(self::SECTIONS[$name], $width) : null;
    }

    public static function product(?string $productName, int $width = 1000): string
    {
        $name = Str::lower((string) $productName);

        foreach (self::PRODUCTS as $keyword => $id) {
            if (Str::contains($name, $keyword)) {
                return self::url($id, $width);
            }
        }

        return self::url(self::DEFAULT_PRODUCT, $width);
    }

    /** Where copies of the stock photos are kept on this website (public/images/stock). */
    public const CACHE_DIR = 'images/stock';

    /** Photos still to copy from Unsplash after the current page has been sent. */
    /** @var array<string, array{0: string, 1: int}> */
    private static array $missing = [];

    /**
     * Address of a stock photo. Served from this website once a copy has been saved
     * (much faster than Unsplash for visitors in Nigeria); until then from Unsplash,
     * and a copy is saved in the background after the page is sent.
     */
    public static function url(string $id, int $width): string
    {
        $file = self::CACHE_DIR."/{$id}-{$width}.webp";
        if (is_file(public_path($file))) {
            return asset($file);
        }

        static::remember($id, $width);

        return self::remote($id, $width);
    }

    public static function remote(string $id, int $width): string
    {
        return "https://images.unsplash.com/{$id}?auto=format&fit=crop&w={$width}&q=72";
    }

    /**
     * Save a local WebP copy of one stock photo. Returns true when the copy exists.
     */
    public static function download(string $id, int $width): bool
    {
        $target = public_path(self::CACHE_DIR."/{$id}-{$width}.webp");
        if (is_file($target)) {
            return true;
        }

        try {
            $response = Http::timeout(15)->get("https://images.unsplash.com/{$id}", [
                'fit' => 'crop', 'w' => $width, 'q' => 72, 'fm' => 'webp',
            ]);
            if (! $response->successful() || strlen($response->body()) < 1000) {
                return false;
            }
            File::ensureDirectoryExists(dirname($target));
            file_put_contents($target.'.tmp', $response->body());
            rename($target.'.tmp', $target);

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    /**
     * Copy up to 3 missing photos after the response has been sent, so no visitor waits for it.
     */
    protected static function remember(string $id, int $width): void
    {
        if (app()->runningInConsole()) {
            return;
        }
        if (self::$missing === []) {
            app()->terminating(function () {
                foreach (array_slice(self::$missing, 0, 3) as [$missingId, $missingWidth]) {
                    $lock = Cache::lock("stock-photo:{$missingId}-{$missingWidth}", 60);
                    if ($lock->get()) {
                        try {
                            static::download($missingId, $missingWidth);
                        } finally {
                            $lock->release();
                        }
                    }
                }
                self::$missing = [];
            });
        }
        self::$missing["{$id}-{$width}"] = [$id, $width];
    }

    /**
     * Every stock photo at the sizes the website uses (for: php artisan zaza:photos).
     *
     * @return array<int, array{0: string, 1: int}>
     */
    public static function everything(): array
    {
        $list = [];
        foreach (self::SECTIONS as $name => $id) {
            $widths = match ($name) {
                'hero' => [640, 828, 1080, 1280, 1600],
                'hero-2', 'hero-3' => [1600],
                default => self::WIDTHS,
            };
            foreach ($widths as $w) {
                $list[] = [$id, $w];
            }
        }
        foreach ([...array_values(self::PRODUCTS), self::DEFAULT_PRODUCT] as $id) {
            $list[] = [$id, 1000];
        }

        return $list;
    }
}
