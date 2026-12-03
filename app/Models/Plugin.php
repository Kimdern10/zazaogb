<?php

namespace App\Models;

use App\Support\PluginRegistry;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Once;

/**
 * @property int $id
 * @property string $key
 * @property bool $is_enabled
 * @property array<string, string>|null $config
 */
class Plugin extends Model
{
    protected $fillable = ['key', 'is_enabled', 'config'];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'config' => 'array',
        ];
    }

    /**
     * All saved plugin rows, keyed by plugin key (loaded once per request).
     *
     * @return Collection<array-key, Plugin>
     */
    public static function loaded(): Collection
    {
        return once(function () {
            try {
                return self::query()->get()->keyBy('key');
            } catch (\Throwable) {
                return new Collection;
            }
        });
    }

    public static function forgetLoaded(): void
    {
        Once::flush();
    }

    /**
     * Settings of an enabled plugin, or null when the plugin is switched off.
     *
     * @return array<string, string>|null
     */
    public static function active(string $key): ?array
    {
        if (! PluginRegistry::has($key)) {
            return null;
        }

        $plugin = static::loaded()->get($key);

        if (! $plugin?->is_enabled) {
            return null;
        }

        return $plugin->values();
    }

    /**
     * Saved settings merged over the registry defaults.
     *
     * @return array<string, string>
     */
    public function values(): array
    {
        $values = PluginRegistry::defaults($this->key);

        foreach ($this->config ?? [] as $field => $value) {
            if (array_key_exists($field, $values)) {
                $values[$field] = (string) $value;
            }
        }

        return $values;
    }
}
