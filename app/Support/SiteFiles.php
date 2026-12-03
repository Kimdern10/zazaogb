<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\File;

/**
 * Files the admin uploads in Company & Theme → Photos & files.
 */
class SiteFiles
{
    public const PROFILE = 'files/zazaogb-company-profile.pdf';

    public static function heroVideoUrl(): ?string
    {
        foreach (['mp4', 'webm'] as $extension) {
            $path = public_path("images/site/hero-video.{$extension}");
            if (is_file($path)) {
                return asset("images/site/hero-video.{$extension}").'?v='.filemtime($path);
            }
        }

        return null;
    }

    /**
     * Free stock video (Mixkit License) that plays until the admin uploads their own:
     * a dump truck driving through a mining quarry. Sources are tried in order.
     *
     * @var array<int, string>
     */
    public const DEFAULT_VIDEO = [
        'https://assets.mixkit.co/videos/45903/45903-720.mp4',
        'https://assets.mixkit.co/videos/45903/45903-360.mp4',
    ];

    /**
     * Video sources for the home page, or an empty list when the admin chose the photo slideshow.
     *
     * @return array<int, string>
     */
    public static function heroVideoSources(): array
    {
        if (Setting::get('hero_mode') === 'photos') {
            return [];
        }

        return ($own = self::heroVideoUrl()) ? [$own] : self::DEFAULT_VIDEO;
    }

    public static function deleteHeroVideo(): void
    {
        File::delete([public_path('images/site/hero-video.mp4'), public_path('images/site/hero-video.webm')]);
    }

    public static function profileUrl(): ?string
    {
        $path = public_path(self::PROFILE);

        return is_file($path) ? asset(self::PROFILE).'?v='.filemtime($path) : null;
    }
}
