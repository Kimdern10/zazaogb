<?php

namespace App\Support;

use App\Models\Plugin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Prices for the Live Metal Prices strip (plugin: metal-prices).
 *
 * Automatic: fetched from Metals.dev (London Metal Exchange prices for base metals) and kept
 * for a few hours, so the free plan (100 requests a month) is never used up. If a fetch fails,
 * the last good prices are shown. Manual: the prices the admin typed in.
 */
class MetalPrices
{
    /** Metals.dev field => [name on the strip, unit, group]. */
    public const METALS = [
        'lme_copper' => ['Copper', 't', 'lme'],
        'lme_aluminum' => ['Aluminium', 't', 'lme'],
        'lme_zinc' => ['Zinc', 't', 'lme'],
        'lme_nickel' => ['Nickel', 't', 'lme'],
        'lme_lead' => ['Lead', 't', 'lme'],
        'gold' => ['Gold', 'oz', 'precious'],
        'silver' => ['Silver', 'oz', 'precious'],
        'platinum' => ['Platinum', 'oz', 'precious'],
    ];

    /** Troy ounces in one metric tonne (1,000,000 g ÷ 31.1034768 g). */
    private const TROY_OUNCES_PER_TONNE = 32150.7466;

    // v2: LME prices are now stored per tonne (v1 stored them per troy ounce).
    private const CACHE = 'metal-prices:v2';

    /** Days of closing prices kept, to work out the daily up/down change. */
    private const HISTORY_DAYS = 10;

    /**
     * @param  array<string, string>  $config
     * @return array{items: array<int, array{name: string, price: string, unit: string, change: float|null, lme: bool}>, updated: string|null, error: string|null}
     */
    public static function get(array $config): array
    {
        if (($config['source'] ?? 'api') === 'manual') {
            return ['items' => static::manual($config), 'updated' => null, 'error' => null];
        }

        if (($config['source'] ?? 'api') === 'demo') {
            return ['items' => static::demo($config), 'updated' => null, 'error' => null, 'demo' => true];
        }

        $key = trim((string) ($config['api_key'] ?? ''));
        if ($key === '') {
            return ['items' => [], 'updated' => null, 'error' => 'No Metals.dev API key yet.'];
        }

        $hours = max(1, (int) ($config['refresh_hours'] ?? 8));
        $stored = Cache::get(self::CACHE);

        $fresh = is_array($stored)
            && ($stored['key'] ?? null) === md5($key)
            && ($stored['fetched_at'] ?? 0) > now()->subHours($hours)->timestamp;

        // After a failed fetch, wait 30 minutes before trying again (protects the monthly quota).
        $recentlyFailed = is_array($stored) && ($stored['failed_at'] ?? 0) > now()->subMinutes(30)->timestamp && ($stored['key'] ?? null) === md5($key);

        if (! $fresh && ! $recentlyFailed) {
            $stored = static::fetch($key, is_array($stored) ? $stored : null);
            Cache::forever(self::CACHE, $stored);
        }

        // Daily change: today's price against the last trading day's price (green up, red down).
        $baseline = static::baseline($stored, $key);

        $show = $config['show'] ?? 'all';
        $items = [];
        foreach (self::METALS as $field => [$name, $unit, $group]) {
            if ($show === 'lme' && $group !== 'lme') {
                continue;
            }
            $price = $stored['prices'][$field] ?? null;
            if (! is_numeric($price) || $price <= 0) {
                continue;
            }
            $previous = $baseline[$field] ?? ($stored['previous'][$field] ?? null);
            $items[] = [
                'name' => $name,
                'price' => static::money((float) $price),
                'unit' => $unit,
                'change' => is_numeric($previous) && $previous > 0 ? round(($price - $previous) / $previous * 100, 2) : null,
                'lme' => $group === 'lme',
            ];
        }

        return [
            'items' => $items,
            'updated' => $stored['metal_time'] ?? null,
            'error' => $stored['error'] ?? null,
        ];
    }

    /**
     * @param  array<string, mixed>|null  $old
     * @return array<string, mixed>
     */
    protected static function fetch(string $key, ?array $old): array
    {
        $sameKey = $old && ($old['key'] ?? null) === md5($key);
        $base = [
            'key' => md5($key),
            'prices' => $sameKey ? ($old['prices'] ?? []) : [],
            'previous' => $sameKey ? ($old['previous'] ?? []) : [],
            'metal_time' => $sameKey ? ($old['metal_time'] ?? null) : null,
            'fetched_at' => $sameKey ? ($old['fetched_at'] ?? 0) : 0,
            'history' => $sameKey ? ($old['history'] ?? []) : [],
        ];

        try {
            $response = Http::timeout(8)->acceptJson()->get('https://api.metals.dev/v1/latest', [
                'api_key' => $key,
                'currency' => 'USD',
                'unit' => 'toz',
            ]);
            $json = $response->json();

            if (! $response->successful() || ($json['status'] ?? '') !== 'success' || ! is_array($json['metals'] ?? null)) {
                $message = $json['error_message'] ?? ('Metals.dev answered with error '.$response->status().'.');

                return $base + ['error' => $message, 'failed_at' => now()->timestamp];
            }

            $prices = static::perTonne(array_intersect_key($json['metals'], self::METALS));
            $metalTime = $json['timestamps']['metal'] ?? now()->toIso8601String();

            // Remember one set of prices per day (the latest of that day), for the daily change.
            $history = is_array($base['history']) ? $base['history'] : [];
            $history[Carbon::parse($metalTime)->toDateString()] = $prices;
            krsort($history);
            $history = array_slice($history, 0, self::HISTORY_DAYS, true);

            return [
                'key' => md5($key),
                'prices' => $prices,
                // Keep the old prices to show the up/down change since the last update.
                'previous' => $base['prices'] ?: [],
                'metal_time' => $metalTime,
                'fetched_at' => now()->timestamp,
                'history' => $history,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            report($e);

            return $base + ['error' => 'Could not reach Metals.dev: '.$e->getMessage(), 'failed_at' => now()->timestamp];
        }
    }

    /**
     * Metals.dev gives every price per troy ounce; LME base metals are quoted per tonne.
     *
     * @param  array<string, mixed>  $prices
     * @return array<string, mixed>
     */
    protected static function perTonne(array $prices): array
    {
        foreach ($prices as $field => $value) {
            if (str_starts_with((string) $field, 'lme_') && is_numeric($value)) {
                $prices[$field] = round((float) $value * self::TROY_OUNCES_PER_TONNE, 2);
            }
        }

        return $prices;
    }

    /**
     * Prices from the last trading day before the current one. On a new install (no earlier day
     * saved yet) they are fetched once from Metals.dev's history, so the colours show straight away.
     *
     * @param  array<string, mixed>  $stored
     * @return array<string, mixed>
     */
    protected static function baseline(array &$stored, string $key): array
    {
        if (empty($stored['prices']) || empty($stored['metal_time'])) {
            return [];
        }
        $today = Carbon::parse($stored['metal_time'])->toDateString();

        if (($earlier = static::earlierDay($stored, $today)) !== []) {
            return $earlier;
        }

        // Nothing earlier saved yet: look back once (at most once a day, to protect the monthly quota).
        if (($stored['backfill_on'] ?? null) === now()->toDateString()) {
            return [];
        }
        $stored['backfill_on'] = now()->toDateString();
        $history = is_array($stored['history'] ?? null) ? $stored['history'] : [];

        try {
            $response = Http::timeout(8)->acceptJson()->get('https://api.metals.dev/v1/timeseries', [
                'api_key' => $key,
                'start_date' => Carbon::parse($today)->subDays(7)->toDateString(),
                'end_date' => Carbon::parse($today)->subDay()->toDateString(),
            ]);
            $rates = $response->json('rates');
            if ($response->successful() && is_array($rates)) {
                foreach ($rates as $day => $rate) {
                    $metals = is_array($rate['metals'] ?? null) ? $rate['metals'] : (is_array($rate) ? $rate : []);
                    $metals = static::perTonne(array_intersect_key($metals, self::METALS));
                    if ($metals !== [] && is_string($day)) {
                        $history[$day] = $metals;
                    }
                }
                krsort($history);
                $stored['history'] = array_slice($history, 0, self::HISTORY_DAYS, true);
            }
        } catch (\Throwable $e) {
            report($e);
        }
        Cache::forever(self::CACHE, $stored);

        return static::earlierDay($stored, $today);
    }

    /**
     * The newest saved day before $today whose prices actually moved (skips weekends and holidays).
     *
     * @param  array<string, mixed>  $stored
     * @return array<string, mixed>
     */
    protected static function earlierDay(array $stored, string $today): array
    {
        foreach (is_array($stored['history'] ?? null) ? $stored['history'] : [] as $day => $prices) {
            if ((string) $day >= $today || ! is_array($prices)) {
                continue;
            }
            foreach ($stored['prices'] as $field => $price) {
                if (isset($prices[$field]) && is_numeric($prices[$field]) && is_numeric($price) && abs((float) $prices[$field] - (float) $price) > 0.0001) {
                    return $prices;
                }
            }
        }

        return [];
    }

    /**
     * Forget stored prices (after the admin changes the key), so the next page view fetches again.
     */
    public static function forget(): void
    {
        Cache::forget(self::CACHE);
    }

    /**
     * @param  array<string, string>  $config
     * @return array<int, array{name: string, price: string, unit: string, change: float|null, lme: bool}>
     */
    protected static function manual(array $config): array
    {
        return collect(PluginRegistry::rows($config, 'manual_prices'))->map(function (array $row) {
            $price = trim((string) ($row['price'] ?? ''));
            $change = trim(str_replace('%', '', (string) ($row['change'] ?? '')));

            return [
                'name' => trim((string) ($row['name'] ?? '')),
                'price' => is_numeric(str_replace(',', '', $price)) ? static::money((float) str_replace(',', '', $price)) : $price,
                'unit' => ltrim(trim((string) ($row['unit'] ?? '')), '/'),
                'change' => is_numeric($change) ? (float) $change : null,
                'lme' => str_contains(strtolower((string) ($row['name'] ?? '')), 'lme'),
            ];
        })->filter(fn ($item) => $item['name'] !== '' && $item['price'] !== '')->values()->all();
    }

    /**
     * Test mode: fixed sample prices so the strip can be checked without an API key. Not real prices.
     *
     * @param  array<string, string>  $config
     * @return array<int, array{name: string, price: string, unit: string, change: float|null, lme: bool}>
     */
    protected static function demo(array $config): array
    {
        $sample = [
            'lme_copper' => [9850, 0.62], 'lme_aluminum' => [2640, -0.35], 'lme_zinc' => [2910, 0.18], 'lme_nickel' => [15420, -1.04],
            'lme_lead' => [1985, 0.27], 'gold' => [3611.97, -0.41], 'silver' => [43.31, 0.76], 'platinum' => [1287.01, 0.33],
        ];
        $items = [];
        foreach (self::METALS as $field => [$name, $unit, $group]) {
            if (($config['show'] ?? 'all') === 'lme' && $group !== 'lme') {
                continue;
            }
            $items[] = ['name' => $name, 'price' => static::money($sample[$field][0]), 'unit' => $unit, 'change' => $sample[$field][1], 'lme' => $group === 'lme'];
        }

        return $items;
    }

    protected static function money(float $value): string
    {
        return '$'.number_format($value, $value >= 1000 ? 0 : 2);
    }

    /**
     * Status line for the plugin settings page.
     *
     * @param  array<string, string>  $config
     */
    public static function status(array $config): ?string
    {
        if (($config['source'] ?? 'api') === 'demo') {
            return 'Test mode is on: the strip shows SAMPLE prices, not real ones. Add your Metals.dev key and choose "Automatic" before the site goes live.';
        }
        if (($config['source'] ?? 'api') === 'manual') {
            return null;
        }
        $stored = Cache::get(self::CACHE);
        if (! is_array($stored)) {
            return null;
        }
        if (! empty($stored['error'])) {
            return 'Last attempt failed: '.$stored['error'];
        }

        return ! empty($stored['fetched_at']) ? 'Prices last updated '.Carbon::createFromTimestamp($stored['fetched_at'])->diffForHumans().'.' : null;
    }

    public static function enabled(): bool
    {
        return Plugin::active('metal-prices') !== null;
    }
}
