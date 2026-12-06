<?php

namespace App\Support;

/**
 * Small copies of photos for grids (gallery, news cards), so visitors don't download full-size photos
 * to fill a 400px-wide box. Made once, the first time they are needed, and kept in
 * public/images/stock/thumbs (not in Git). If the server can't make one, the original photo is used.
 */
class Thumbnails
{
    /** Public URL of a copy of $path (relative to public/) at most $width pixels wide. */
    public static function url(?string $path, int $width = 640): ?string
    {
        if (! $path || str_starts_with($path, 'http')) {
            return $path;
        }

        $path = ltrim((string) parse_url($path, PHP_URL_PATH), '/');
        $source = public_path($path);
        if (! is_file($source)) {
            return asset($path);
        }

        $thumb = 'images/stock/thumbs/'.$width.'-'.md5($path.'|'.filemtime($source)).'.webp';
        if (is_file(public_path($thumb)) || static::make($source, public_path($thumb), $width)) {
            return asset($thumb);
        }

        return asset($path);
    }

    protected static function make(string $source, string $target, int $width): bool
    {
        if (! function_exists('imagecreatetruecolor') || ! function_exists('imagewebp')) {
            return false;
        }

        try {
            $info = @getimagesize($source);
            if (! $info || $info[0] <= $width) {
                return false; // already small: just use the original
            }

            $image = match ($info[2]) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
                IMAGETYPE_PNG => @imagecreatefrompng($source),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($source) : false,
                default => false,
            };
            if (! $image) {
                return false;
            }

            $height = (int) round($info[1] * $width / $info[0]);
            $small = imagecreatetruecolor($width, max(1, $height));
            imagealphablending($small, false);
            imagesavealpha($small, true);
            imagecopyresampled($small, $image, 0, 0, 0, 0, $width, max(1, $height), $info[0], $info[1]);

            if (! is_dir(dirname($target))) {
                @mkdir(dirname($target), 0755, true);
            }
            $ok = imagewebp($small, $target, 72);
            imagedestroy($image);
            imagedestroy($small);

            return $ok && is_file($target);
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
