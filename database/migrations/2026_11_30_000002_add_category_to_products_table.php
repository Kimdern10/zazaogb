<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('category', 40)->nullable()->after('slug');
        });

        // Put the products that are already in the database into a group.
        $groups = [
            'precious' => ['gold', 'silver', 'platinum'],
            'base' => ['copper', 'millberry', 'alumin', 'zinc', 'lead', 'nickel', 'tin'],
            'critical' => ['titanium', 'lithium', 'magnesium', 'manganese', 'cobalt', 'chrome'],
        ];

        foreach (DB::table('products')->get(['id', 'name']) as $product) {
            foreach ($groups as $category => $words) {
                foreach ($words as $word) {
                    if (str_contains(strtolower($product->name), $word)) {
                        DB::table('products')->where('id', $product->id)->update(['category' => $category]);

                        continue 3;
                    }
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
