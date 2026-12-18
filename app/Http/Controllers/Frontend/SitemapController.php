<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('about'), 'priority' => '0.8'],
            ['loc' => route('courses.index'), 'priority' => '0.9'],
            ['loc' => route('contact'), 'priority' => '0.7'],
            ['loc' => route('enquiry'), 'priority' => '0.7'],
        ];

        foreach (CourseCategory::active()->ordered()->get() as $cat) {
            $urls[] = ['loc' => route('courses.category', $cat), 'priority' => '0.8', 'lastmod' => $cat->updated_at];
        }

        $courses = Course::active()->with('category')->whereHas('category', fn ($q) => $q->where('status', true))->get();
        foreach ($courses as $course) {
            $urls[] = ['loc' => $course->url, 'priority' => '0.8', 'lastmod' => $course->updated_at];
        }

        return response()->view('sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }
}
