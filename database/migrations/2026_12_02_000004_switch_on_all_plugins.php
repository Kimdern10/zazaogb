<?php

use App\Support\PluginRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Switch on every built-in plugin, keeping any settings already saved.
 * "Coming Soon / Maintenance Mode" stays off, because it would hide the whole website from visitors.
 */
return new class extends Migration
{
    private const KEEP_OFF = ['coming-soon'];

    public function up(): void
    {
        foreach (array_keys(PluginRegistry::builtIn()) as $key) {
            if (in_array($key, self::KEEP_OFF, true)) {
                continue;
            }

            if (DB::table('plugins')->where('key', $key)->exists()) {
                DB::table('plugins')->where('key', $key)->update(['is_enabled' => true, 'updated_at' => now()]);
            } else {
                DB::table('plugins')->insert([
                    'key' => $key,
                    'is_enabled' => true,
                    'config' => json_encode(PluginRegistry::defaults($key)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Nothing to undo automatically: switch plugins off in Admin → Plugins.
    }
};
