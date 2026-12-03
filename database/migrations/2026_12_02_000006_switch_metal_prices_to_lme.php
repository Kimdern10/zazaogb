<?php

use App\Support\PluginRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Live Metal Prices: switch from the TradingView widget to the new LME price strip (Metals.dev or typed-in prices).
 */
return new class extends Migration
{
    public function up(): void
    {
        $row = DB::table('plugins')->where('key', 'metal-prices')->first();
        $config = $row ? (json_decode((string) $row->config, true) ?: []) : PluginRegistry::defaults('metal-prices');

        unset($config['symbols']);
        $config = array_merge(PluginRegistry::defaults('metal-prices'), array_intersect_key($config, PluginRegistry::defaults('metal-prices')));

        DB::table('plugins')->updateOrInsert(['key' => 'metal-prices'], [
            'is_enabled' => $row->is_enabled ?? true,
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
