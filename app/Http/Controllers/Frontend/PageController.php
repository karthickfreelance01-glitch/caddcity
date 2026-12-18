<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use App\Support\Seo;

class PageController extends Controller
{
    public function home()
    {
        $streams = CourseCategory::active()->where('show_on_home', true)->ordered()->get();

        return view('pages.home', [
            'seo' => Seo::page('home'),
            'streams' => $streams,
        ]);
    }

    public function about()
    {
        return view('pages.about', ['seo' => Seo::page('about', ['title' => 'About Us'])]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'seo' => Seo::page('contact', ['title' => 'Contact Us']),
            'categories' => CourseCategory::active()->ordered()->get(['id', 'name']),
        ]);
    }

    public function enquiry()
    {
        $categories = CourseCategory::active()->ordered()
            ->with(['activeCourses:id,course_category_id,title,card_title,slug'])
            ->get(['id', 'name', 'slug']);

        return view('pages.enquiry', [
            'seo' => Seo::page('enquiry', ['title' => 'Course Enquiry']),
            'categories' => $categories,
            'selectedCourse' => request('course'),
        ]);
    }
}
