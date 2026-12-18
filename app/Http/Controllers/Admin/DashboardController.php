<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'categories' => CourseCategory::count(),
                'courses' => Course::count(),
                'active_courses' => Course::where('status', true)->count(),
                'enquiries' => Enquiry::count(),
                'new_enquiries' => Enquiry::where('status', 'new')->count(),
                'today' => Enquiry::whereDate('created_at', today())->count(),
                'month' => Enquiry::where('created_at', '>=', now()->startOfMonth())->count(),
            ],
            'latest' => Enquiry::latest()->limit(8)->get(),
            'topCourses' => Enquiry::whereNotNull('course')->where('course', '!=', '')
                ->selectRaw('course, COUNT(*) as total')->groupBy('course')->orderByDesc('total')->limit(5)->get(),
        ]);
    }

    public function clearCache()
    {
        Cache::flush();
        try {
            Artisan::call('view:clear');
        } catch (\Throwable $e) {
            // ignore
        }

        return back()->with('success', 'Cache cleared. The website now shows the latest content.');
    }
}
