<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseCategoryController extends Controller
{
    protected array $images = ['card_image', 'home_image', 'banner_image', 'og_image'];

    public function index()
    {
        $categories = CourseCategory::withCount('courses')->ordered()->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', [
            'category' => new CourseCategory(['status' => true, 'show_in_menu' => true, 'show_on_home' => true,
                'sort_order' => (CourseCategory::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request)
    {
        $category = CourseCategory::create($this->validated($request));

        return redirect()->route('admin.categories.edit', $category)->with('success', 'Category created.');
    }

    public function edit(CourseCategory $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, CourseCategory $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.edit', $category)->with('success', 'Category updated.');
    }

    public function destroy(CourseCategory $category)
    {
        $count = $category->courses()->count();
        if ($count) {
            return back()->with('error', "This category has $count course(s). Move or delete them first.");
        }

        foreach ($this->images as $img) {
            delete_upload($category->$img);
        }
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }

    protected function validated(Request $request, ?CourseCategory $category = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);

        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('course_categories', 'slug')->ignore($category?->id)],
            'page_title' => ['nullable', 'string', 'max:200'],
            'page_subtitle' => ['nullable', 'string', 'max:250'],
            'card_description' => ['nullable', 'string', 'max:1000'],
            'card_badge' => ['nullable', 'string', 'max:60'],
            'card_badge_icon' => ['nullable', 'string', 'max:60'],
            'card_button_text' => ['nullable', 'string', 'max:100'],
            'menu_label' => ['nullable', 'string', 'max:100'],
            'menu_icon' => ['nullable', 'string', 'max:100'],
            'home_label' => ['nullable', 'string', 'max:60'],
            'home_description' => ['nullable', 'string', 'max:1000'],
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
        foreach ($this->images as $img) {
            $rules[$img] = ['nullable', 'string', 'max:500'];
            $rules[$img.'_file'] = ['nullable', 'image', 'max:4096'];
        }

        $data = $request->validate($rules);

        foreach ($this->images as $img) {
            unset($data[$img.'_file']);
            if ($request->hasFile($img.'_file')) {
                if ($category) {
                    delete_upload($category->$img);
                }
                $data[$img] = store_upload($request->file($img.'_file'), 'categories');
            }
        }

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['status'] = $request->boolean('status');
        $data['show_in_menu'] = $request->boolean('show_in_menu');
        $data['show_on_home'] = $request->boolean('show_on_home');

        return $data;
    }
}
