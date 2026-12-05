<?php

use App\Support\PluginRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Switches on the new advertising plugins so they can be seen while testing:
 * Banner Ads with sample banners, and Google AdSense in Test mode (grey boxes, no real ads).
 * Replace the samples in Admin → Plugins → Banner Ads, and add your AdSense ID in Admin → Plugins → Google AdSense.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->switchOn('google-adsense', function (array $config): array {
            $config['mode'] = 'test';

            return $config;
        });

        $this->switchOn('banner-ads', function (array $config): array {
            if (! empty(json_decode((string) ($config['banners'] ?? ''), true))) {
                return $config; // real banners already added
            }
            $config['banners'] = (string) json_encode([
                ['title' => 'Sample banner (above the footer)', 'placement' => 'footer', 'image' => '/images/ads/sample-wide.svg', 'starts' => '', 'ends' => '', 'link' => '/contact#enquiry'],
                ['title' => 'Sample banner (beside product details)', 'placement' => 'product', 'image' => '/images/ads/sample-box.svg', 'starts' => '', 'ends' => '', 'link' => '/contact#enquiry'],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            return $config;
        });
    }

    /**
     * @param  callable(array<string, string>): array<string, string>  $change
     */
    private function switchOn(string $key, callable $change): void
    {
        $row = DB::table('plugins')->where('key', $key)->first();
        $config = $row ? (json_decode((string) $row->config, true) ?: []) : [];
        $config = $change(array_merge(PluginRegistry::defaults($key), $config));

        DB::table('plugins')->updateOrInsert(['key' => $key], [
            'is_enabled' => true,
            'config' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => now(),
            'created_at' => $row->created_at ?? now(),
        ]);
    }

    public function down(): void
    {
        //
    }
};
