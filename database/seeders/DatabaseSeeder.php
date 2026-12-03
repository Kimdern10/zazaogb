<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * No users are created here: sign-up is switched off, so create your
     * admin login with `php artisan zaza:admin`.
     */
    public function run(): void
    {
        $this->call(SiteSeeder::class);
    }
}
