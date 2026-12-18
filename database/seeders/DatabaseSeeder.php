<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed
     * Safe to run again: existing rows are kept, only missing ones are added.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SettingSeeder::class,
            SeoSeeder::class,
            PageSectionSeeder::class,
            CourseSeeder::class,
        ]);
    }
}
