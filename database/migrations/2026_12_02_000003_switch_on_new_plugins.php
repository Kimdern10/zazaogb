<?php

use App\Support\PluginRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Switch on the new behind-the-scenes plugins (Spam Protection, Image Compression,
 * Activity Log and Request a Quote buttons). Admins can switch them off in Admin → Plugins.
 */
return new class extends Migration
{
    private const KEYS = ['spam-guard', 'image-optimizer', 'activity-log', 'quote-buttons'];

    public function up(): void
    {
        foreach (self::KEYS as $key) {
            if (! DB::table('plugins')->where('key', $key)->exists()) {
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
        DB::table('plugins')->whereIn('key', self::KEYS)->delete();
    }
};
