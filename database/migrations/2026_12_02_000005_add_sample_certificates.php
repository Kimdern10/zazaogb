<?php

use App\Support\PluginRegistry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Sample certificates so the Certifications plugin can be seen while testing.
 * Replace them with your real licences in Admin → Plugins → Certifications & Licences.
 */
return new class extends Migration
{
    public function up(): void
    {
        $row = DB::table('plugins')->where('key', 'certifications')->first();
        $config = $row ? (json_decode((string) $row->config, true) ?: []) : PluginRegistry::defaults('certifications');

        if (! empty(json_decode((string) ($config['items'] ?? ''), true))) {
            return; // real certificates already added
        }

        $config['items'] = json_encode([
            ['title' => 'Sample: Mining Lease', 'issuer' => 'Mining Cadastre Office', 'number' => 'ML-0000 (replace me)', 'year' => '2026', 'file' => ''],
            ['title' => 'Sample: Export Permit (Solid Minerals)', 'issuer' => 'Ministry of Solid Minerals', 'number' => 'EXP-0000 (replace me)', 'year' => '2026', 'file' => ''],
            ['title' => 'Sample: Company Registration', 'issuer' => 'Corporate Affairs Commission', 'number' => 'RC 000000 (replace me)', 'year' => '2024', 'file' => ''],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $config['show_on'] = 'both';

        DB::table('plugins')->updateOrInsert(['key' => 'certifications'], [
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
