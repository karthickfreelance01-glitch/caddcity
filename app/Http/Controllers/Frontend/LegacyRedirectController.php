<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;

/**
 * 301-redirects the old static URLs (index.html, category-courses.html?cat=..., course-details.html?course=...)
 * so links already indexed by Google keep working.
 */
class LegacyRedirectController extends Controller
{
    protected array $courseAliases = [
        'civil' => 'autocad-civil', 'electrical' => 'autocad-electrical', 'revit-arch' => 'revit-architecture',
        'staad' => 'staad-pro', '3dsmax' => '3ds-max', 'bim' => '5d-bim', 'navisworks' => '5d-bim-navisworks',
        'v-ray' => 'vray', 'ppm' => 'primavera', 'ms-project' => 'microsoft-ppm', 'autocad-mech' => 'autocad-mechanical',
        'mep' => 'revit-mep', 'inventor' => 'autodesk-inventor', 'gd&t' => 'gdt', 'fea' => 'nx-nastran',
    ];

    public function __invoke(Request $request, string $page)
    {
        switch ($page) {
            case 'index':
                return redirect()->route('home', [], 301);
            case 'about':
                return redirect()->route('about', [], 301);
            case 'contact':
                return redirect()->route('contact', [], 301);
            case 'enquiry':
                return redirect()->route('enquiry', [], 301);
            case 'courses':
                return redirect()->route('courses.index', [], 301);
            case 'category-courses':
                $key = strtolower((string) $request->query('cat', ''));
                $category = CourseCategory::where('legacy_key', $key)->orWhere('slug', $key)->first();

                return $category
                    ? redirect()->route('courses.category', $category, 301)
                    : redirect()->route('courses.index', [], 301);
            case 'course-details':
                $key = strtolower(trim((string) $request->query('course', '')));
                $key = $this->courseAliases[$key] ?? $key;
                $course = Course::with('category')->where('slug', $key)->orWhere('legacy_slug', $key)->first();

                return $course
                    ? redirect()->to($course->url, 301)
                    : redirect()->route('courses.index', [], 301);
        }

        abort(404);
    }
}
