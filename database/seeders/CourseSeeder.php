<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = json_decode(file_get_contents(__DIR__.'/data/courses.json'), true);

        foreach ($categories as $cat) {
            $courses = $cat['courses'] ?? [];
            unset($cat['courses']);

            $category = CourseCategory::firstOrCreate(['slug' => $cat['slug']], $cat + [
                'meta_title' => $cat['name'].' Courses in Kumbakonam | CADD CITY',
                'meta_description' => $cat['card_description'] ?? null,
                'status' => true,
                'show_in_menu' => true,
            ]);

            foreach ($courses as $course) {
                Course::firstOrCreate(['slug' => $course['slug']], $course + [
                    'course_category_id' => $category->id,
                    'meta_title' => $course['title'].' Course in Kumbakonam | CADD CITY',
                    'meta_description' => $course['short_description'] ?? null,
                    'status' => true,
                ]);
            }
        }
    }
}
