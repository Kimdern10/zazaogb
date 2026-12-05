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

    /** The first frame of the admin's video, shown while the video loads so there is no jump. */
    public const HERO_POSTER = 'images/site/hero-video-poster.jpg';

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
     * The first frame of the admin's own video, or null (then the stock photo is used).
     */
    public static function heroPosterUrl(): ?string
    {
        $path = public_path(self::HERO_POSTER);
        if (self::heroVideoUrl() === null || ! is_file($path)) {
            return null;
        }

        // A smaller WebP copy of the same frame loads faster; used only when it is not older than the JPG.
        $webp = preg_replace('/\.jpg$/', '.webp', self::HERO_POSTER);
        if (is_file(public_path($webp)) && filemtime(public_path($webp)) >= filemtime($path)) {
            return asset($webp).'?v='.filemtime(public_path($webp));
        }

        return asset(self::HERO_POSTER).'?v='.filemtime($path);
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

    /**
     * Smaller video sources for phones: a smaller phone copy of your video
     * (images/site/hero-video-mobile.mp4, when there is one) or your main video; the stock video's small 360p copy.
     *
     * @return array<int, string>
     */
    public static function heroVideoPhoneSources(): array
    {
        if (Setting::get('hero_mode') === 'photos') {
            return [];
        }
        if (($own = self::heroVideoUrl()) !== null) {
            $phone = public_path('images/site/hero-video-mobile.mp4');

            return [is_file($phone) ? asset('images/site/hero-video-mobile.mp4').'?v='.filemtime($phone) : $own];
        }

        return [self::DEFAULT_VIDEO[array_key_last(self::DEFAULT_VIDEO)]];
    }

    public static function deleteHeroVideo(): void
    {
        File::delete([public_path('images/site/hero-video.mp4'), public_path('images/site/hero-video.webm'), public_path(self::HERO_POSTER), public_path('images/site/hero-video-poster.webp'), public_path('images/site/hero-video-mobile.mp4')]);
    }

    public static function profileUrl(): ?string
    {
        $path = public_path(self::PROFILE);

        return is_file($path) ? asset(self::PROFILE).'?v='.filemtime($path) : null;
    }
}
