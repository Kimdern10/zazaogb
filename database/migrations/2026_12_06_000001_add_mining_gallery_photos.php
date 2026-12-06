<?php

use App\Models\GalleryImage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

/**
 * Fills the gallery with free mining photos (Unsplash License) until real company photos are uploaded.
 * Each photo is downloaded once into public/images/stock (not kept in Git) on the server running the migration.
 * Replace or delete any of them in Admin → Gallery.
 */
return new class extends Migration
{
    /** @var array<string, string> Unsplash photo id => caption */
    private array $photos = [
        'photo-1523848309072-c199db53f137' => 'Excavators and haul trucks working an open-pit mine',
        'photo-1711012604128-8339024a3e12' => 'Excavator loading a dump truck in a rock quarry',
        'photo-1517089152318-42ec560349c0' => 'Aerial view of dump trucks on a mine site',
        'photo-1680463990599-9d318aaecf71' => 'Excavator at work inside a large open pit',
        'photo-1622645636770-11fbf0611463' => 'Haul truck carrying ore on a mine road',
        'photo-1571223641822-b82408a0e705' => 'Terraced benches of an open-pit mine from above',
        'photo-1517089596392-fb9a9033e05b' => 'Heavy equipment at work in a quarry, seen from above',
        'photo-1787393718167-b24c8e6a89d6' => 'Conveyor system in an open-pit mine at dusk',
        'photo-1586161148512-64a1b3dac527' => 'Mining truck in an underground tunnel',
    ];

    public function up(): void
    {
        $order = 1;
        foreach ($this->photos as $id => $caption) {
            $path = "images/stock/gallery-{$id}.webp";
            $sort = $order++;

            if (GalleryImage::withTrashed()->where('image', $path)->exists()) {
                continue;
            }

            if (! is_file(public_path($path)) && ! $this->download($id, public_path($path))) {
                continue; // no internet right now: skip this photo rather than show a broken image
            }

            GalleryImage::create(['image' => $path, 'caption' => $caption, 'sort_order' => $sort]);
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->photos) as $id) {
            GalleryImage::withTrashed()->where('image', "images/stock/gallery-{$id}.webp")->forceDelete();
        }
    }

    private function download(string $id, string $target): bool
    {
        try {
            $response = Http::timeout(20)->get("https://images.unsplash.com/{$id}", [
                'fit' => 'crop', 'w' => 1200, 'h' => 800, 'q' => 65, 'fm' => 'webp',
            ]);
            if (! $response->successful() || strlen($response->body()) < 1000) {
                return false;
            }
            File::ensureDirectoryExists(dirname($target));
            file_put_contents($target, $response->body());

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
};
