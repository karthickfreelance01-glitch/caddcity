<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $pages = require __DIR__.'/data/pages.php';

        foreach ($pages as $page => $sections) {
            foreach ($sections as $section => $data) {
                PageSection::firstOrCreate(
                    ['page' => $page, 'section' => $section],
                    ['data' => $data, 'is_active' => true]
                );
            }
        }
    }
}
