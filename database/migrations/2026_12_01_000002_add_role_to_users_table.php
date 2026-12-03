<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Team members: every admin-panel user gets a role (administrator, editor or enquiries officer).
 * Existing admins become administrators.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->nullable()->after('is_admin');
            }
            if (! Schema::hasColumn('users', 'invited_by')) {
                $table->foreignId('invited_by')->nullable()->after('role');
            }
        });

        DB::table('users')->where('is_admin', true)->whereNull('role')->update(['role' => 'admin']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['invited_by', 'role'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
