<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    protected array $images = ['image', 'banner_image', 'og_image'];

    public function index(Request $request)
    {
        $courses = Course::with('category')
            ->when($request->filled('category'), fn ($q) => $q->where('course_category_id', $request->category))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->q.'%'))
            ->orderBy('course_category_id')->orderBy('sort_order')->orderBy('id')
            ->paginate(30)->withQueryString();

        return view('admin.courses.index', [
            'courses' => $courses,
            'categories' => CourseCategory::ordered()->get(['id', 'name']),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.courses.form', [
            'course' => new Course([
                'status' => true,
                'course_category_id' => $request->integer('category') ?: null,
                'modules' => [],
            ]),
            'categories' => CourseCategory::ordered()->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $course = Course::create($this->validated($request));

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Course created.');
    }

    public function edit(Course $course)
    {
        return view('admin.courses.form', [
            'course' => $course,
            'categories' => CourseCategory::ordered()->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $course->update($this->validated($request, $course));

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Course updated.');
    }

    public function duplicate(Course $course)
    {
        $copy = $course->replicate();
        $copy->title = $course->title.' (Copy)';
        $copy->card_title = $course->card_title ? $course->card_title.' (Copy)' : null;
        $copy->slug = $this->uniqueSlug($course->slug.'-copy');
        $copy->legacy_slug = null;
        $copy->status = false;
        $copy->save();

        return redirect()->route('admin.courses.edit', $copy)->with('success', 'Course duplicated. It is hidden until you enable it.');
    }

    public function destroy(Course $course)
    {
        foreach ($this->images as $img) {
            delete_upload($course->$img);
        }
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted.');
    }

    protected function uniqueSlug(string $slug): string
    {
        $base = $slug;
        $i = 2;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    protected function validated(Request $request, ?Course $course = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title'))]);

        $rules = [
            'course_category_id' => ['required', 'exists:course_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'card_title' => ['nullable', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('courses', 'slug')->ignore($course?->id)],
            'duration' => ['nullable', 'string', 'max:60'],
            'card_description' => ['nullable', 'string', 'max:1000'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'full_description' => ['nullable', 'string', 'max:10000'],
            'key_topics' => ['nullable', 'string', 'max:3000'],
            'outcomes' => ['nullable', 'string', 'max:5000'],
            'modules' => ['nullable', 'array'],
            'modules.*.name' => ['nullable', 'string', 'max:255'],
            'modules.*.description' => ['nullable', 'string', 'max:2000'],
            'training_mode' => ['nullable', 'string', 'max:150'],
            'certification' => ['nullable', 'string', 'max:150'],
            'batch_slots' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'fee' => ['nullable', 'string', 'max:100'],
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
                if ($course) {
                    delete_upload($course->$img);
                }
                $data[$img] = store_upload($request->file($img.'_file'), 'courses');
            }
        }

        $lines = fn ($v) => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $v))));
        $data['key_topics'] = $lines($data['key_topics'] ?? '');
        $data['outcomes'] = $lines($data['outcomes'] ?? '');
        $data['modules'] = collect($data['modules'] ?? [])
            ->map(fn ($m) => ['name' => trim($m['name'] ?? ''), 'description' => trim($m['description'] ?? '')])
            ->filter(fn ($m) => $m['name'] !== '' || $m['description'] !== '')
            ->values()->all();

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['status'] = $request->boolean('status');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
