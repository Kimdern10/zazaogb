<?php

use App\Support\PluginRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Turn on the metal prices strip in Test mode (sample prices) until a Metals.dev key is added.
 */
return new class extends Migration
{
    public function up(): void
    {
        $row = DB::table('plugins')->where('key', 'metal-prices')->first();
        $config = array_merge(PluginRegistry::defaults('metal-prices'), $row ? (json_decode((string) $row->config, true) ?: []) : []);

        if (trim((string) ($config['api_key'] ?? '')) !== '' || ($config['source'] ?? '') === 'manual') {
            return; // already set up for real prices
        }

        $config['source'] = 'demo';

        DB::table('plugins')->updateOrInsert(['key' => 'metal-prices'], [
            'is_enabled' => true,
            'config' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'created_at' => $row->created_at ?? now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        //
    }
};
