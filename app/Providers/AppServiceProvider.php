<?php

namespace App\Providers;

use App\Models\CourseCategory;
use App\Models\Enquiry;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Course dropdown in the public navbar
        View::composer('partials.navbar', function ($view) {
            try {
                $menu = CourseCategory::active()->where('show_in_menu', true)->ordered()
                    ->get(['id', 'name', 'slug', 'menu_label', 'menu_icon']);
            } catch (\Throwable $e) {
                $menu = collect();
            }
            $view->with('menuCategories', $menu);
        });

        // Unread enquiry badge in the admin sidebar
        View::composer('admin.layouts.app', function ($view) {
            try {
                $view->with('newEnquiries', Enquiry::where('status', 'new')->count());
            } catch (\Throwable $e) {
                $view->with('newEnquiries', 0);
            }
        });
    }
}
