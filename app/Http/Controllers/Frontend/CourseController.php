<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Support\Seo;

class CourseController extends Controller
{
    public function index()
    {
        $categories = CourseCategory::active()->ordered()->withCount('activeCourses')->get();

        return view('pages.courses', [
            'seo' => Seo::page('courses', ['title' => 'Courses']),
            'categories' => $categories,
        ]);
    }

    public function category(CourseCategory $category)
    {
        abort_unless($category->status, 404);

        $courses = $category->activeCourses()->get();

        return view('pages.category', [
            'seo' => Seo::make([
                'title' => $category->meta_title ?: $category->name,
                'description' => $category->meta_description ?: $category->card_description,
                'keywords' => $category->meta_keywords,
                'image' => $category->og_image ?: $category->card_image,
            ]),
            'category' => $category,
            'courses' => $courses,
        ]);
    }

    public function show(CourseCategory $category, Course $course)
    {
        abort_unless($category->status && $course->status, 404);

        $related = $category->activeCourses()->where('id', '!=', $course->id)->limit(3)->get();

        return view('pages.course', [
            'seo' => Seo::make([
                'title' => $course->meta_title ?: $course->title,
                'description' => $course->meta_description ?: $course->short_description,
                'keywords' => $course->meta_keywords,
                'image' => $course->og_image ?: $course->image,
                'schema' => json_encode([
                    '@context' => 'https://schema.org',
                    '@type' => 'Course',
                    'name' => $course->title,
                    'description' => $course->short_description,
                    'provider' => [
                        '@type' => 'EducationalOrganization',
                        'name' => setting('site_name', 'CADD CITY'),
                        'sameAs' => url('/'),
                    ],
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ]),
            'category' => $category,
            'course' => $course,
            'related' => $related,
        ]);
    }
}
