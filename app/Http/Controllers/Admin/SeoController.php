<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\SeoPage;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        // Make sure every static page has a row
        foreach (config('cms.seo_pages') as $key => $name) {
            SeoPage::firstOrCreate(['page_key' => $key], ['page_name' => $name, 'robots' => 'index, follow']);
        }

        return view('admin.seo.index', [
            'pages' => SeoPage::orderBy('id')->get(),
            'categories' => CourseCategory::ordered()->get(['id', 'name', 'slug', 'meta_title', 'meta_description']),
            'courses' => Course::with('category:id,name')->orderBy('course_category_id')->orderBy('sort_order')
                ->get(['id', 'course_category_id', 'title', 'slug', 'meta_title', 'meta_description']),
        ]);
    }

    public function edit(SeoPage $seoPage)
    {
        return view('admin.seo.edit', ['seo' => $seoPage]);
    }

    public function update(Request $request, SeoPage $seoPage)
    {
        $data = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:200'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'og_image_file' => ['nullable', 'image', 'max:4096'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'robots' => ['nullable', 'string', 'max:60'],
            'schema_markup' => ['nullable', 'string', 'max:20000'],
        ]);

        unset($data['og_image_file']);
        if ($request->hasFile('og_image_file')) {
            delete_upload($seoPage->og_image);
            $data['og_image'] = store_upload($request->file('og_image_file'), 'seo');
        }
        $data['robots'] = $data['robots'] ?: 'index, follow';

        $seoPage->update($data);

        return redirect()->route('admin.seo.edit', $seoPage)->with('success', 'SEO for '.$seoPage->page_name.' updated.');
    }
}
