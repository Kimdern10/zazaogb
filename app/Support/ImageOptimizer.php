<?php

namespace App\Support;

use App\Models\Plugin;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

/**
 * Saves an uploaded photo into public/{folder} (plugin: Image Compression).
 *
 * With the plugin on, big photos are resized and saved as WebP (or kept as JPG/PNG).
 * If the plugin is off, PHP's image tools (GD) are missing, or anything goes wrong,
 * the original file is saved unchanged, so an upload never fails because of this.
 */
class ImageOptimizer
{
    /**
     * @return string the saved path relative to public/, e.g. "uploads/products/gold-1712345678.webp"
     */
    public static function store(UploadedFile $file, string $folder, string $basename): string
    {
        $folder = trim($folder, '/');
        File::ensureDirectoryExists(public_path($folder));

        $config = Plugin::active('image-optimizer');

        if ($config && function_exists('imagecreatetruecolor')) {
            try {
                if ($path = static::optimise($file, $folder, $basename, $config)) {
                    return $path;
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $name = $basename.'.'.(strtolower($file->extension() ?: $file->getClientOriginalExtension()) ?: 'jpg');
        $file->move(public_path($folder), $name);

        return $folder.'/'.$name;
    }

    /**
     * @param  array<string, string>  $config
     */
    protected static function optimise(UploadedFile $file, string $folder, string $basename, array $config): ?string
    {
        $source = $file->getRealPath();
        if ($source === false) {
            return null;
        }
        $info = @getimagesize($source);
        $type = $info === false ? null : $info[2];

        $image = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
            IMAGETYPE_PNG => @imagecreatefrompng($source),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($source) : false,
            default => false,
        };

        if (! $image) {
            return null;
        }

        // Photos from phones are often stored sideways with a rotation note: apply it.
        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($source);
            $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
            $rotated = match ($orientation) {
                3 => imagerotate($image, 180, 0),
                6 => imagerotate($image, -90, 0),
                8 => imagerotate($image, 90, 0),
                default => null,
            };
            if ($rotated) {
                $image = $rotated;
            }
        }

        $maxWidth = max(400, (int) ($config['max_width'] ?: 2000));
        $quality = min(95, max(40, (int) ($config['quality'] ?: 80)));
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width > $maxWidth) {
            $newHeight = max(1, (int) round($height * $maxWidth / $width));
            $resized = imagecreatetruecolor($maxWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
            $image = $resized;
        } else {
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        $webp = ($config['format'] ?? 'webp') === 'webp' && function_exists('imagewebp');
        $extension = $webp ? 'webp' : ($type === IMAGETYPE_PNG ? 'png' : ($type === IMAGETYPE_WEBP ? 'webp' : 'jpg'));
        $target = public_path($folder.'/'.$basename.'.'.$extension);

        $saved = match ($extension) {
            'webp' => imagewebp($image, $target, $quality),
            'png' => imagepng($image, $target, 8),
            default => imagejpeg($image, $target, $quality),
        };

        if (! $saved || ! is_file($target) || filesize($target) === 0) {
            @unlink($target);

            return null;
        }

        // Keep the original if "optimising" made a small file bigger.
        if (filesize($target) > $file->getSize() && $extension === strtolower($file->extension())) {
            @unlink($target);

            return null;
        }

        return $folder.'/'.$basename.'.'.$extension;
    }
}
