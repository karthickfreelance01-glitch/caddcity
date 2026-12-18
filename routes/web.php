<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\EnquiryController;
use App\Http\Controllers\Frontend\LegacyRedirectController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
Route::get('/enquiry', [PageController::class, 'enquiry'])->name('enquiry');
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:10,1')->name('enquiry.store');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{category:slug}', [CourseController::class, 'category'])->name('courses.category');
Route::get('/courses/{category:slug}/{course:slug}', [CourseController::class, 'show'])->scopeBindings()->name('courses.show');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Old static-site URLs -> 301 to the new pages
Route::get('/{page}.html', LegacyRedirectController::class)
    ->where('page', 'index|about|courses|category-courses|course-details|contact|enquiry');

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('pages', [Admin\PageContentController::class, 'index'])->name('pages.index');
        Route::get('pages/{page}', [Admin\PageContentController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{page}', [Admin\PageContentController::class, 'update'])->name('pages.update');

        Route::resource('categories', Admin\CourseCategoryController::class)->except('show');
        Route::resource('courses', Admin\CourseController::class)->except('show');
        Route::post('courses/{course}/duplicate', [Admin\CourseController::class, 'duplicate'])->name('courses.duplicate');

        Route::get('enquiries/export', [Admin\EnquiryController::class, 'export'])->name('enquiries.export');
        Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);

        Route::get('seo', [Admin\SeoController::class, 'index'])->name('seo.index');
        Route::get('seo/{seoPage}/edit', [Admin\SeoController::class, 'edit'])->name('seo.edit');
        Route::put('seo/{seoPage}', [Admin\SeoController::class, 'update'])->name('seo.update');

        Route::get('settings/{group?}', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings/{group}', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [Admin\ProfileController::class, 'update'])->name('profile.update');

        Route::post('cache/clear', [Admin\DashboardController::class, 'clearCache'])->name('cache.clear');
    });
});
