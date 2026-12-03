<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The new design defaults to Emerald & Gold. Sites still on the old
 * "navy" default move to it; any other choice is kept.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->where('key', 'theme')->where('value', 'navy')->update(['value' => 'emerald']);
    }

    public function down(): void
    {
        //
    }
};
