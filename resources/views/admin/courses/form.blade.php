@extends('admin.layouts.app')
@section('title', $course->exists ? 'Edit Course: '.$course->title : 'Add Course')

@php
  $modules = old('modules', $course->modules ?? []);
  $modules = array_values(is_array($modules) ? $modules : []);
  $topics = old('key_topics', implode("\n", $course->key_topics ?? []));
  $outcomes = old('outcomes', implode("\n", $course->outcomes ?? []));
  $defaults = cms_section('course', 'defaults') ?? [];
@endphp

@section('content')
<a href="{{ route('admin.courses.index') }}" class="btn btn-sm btn-light rounded-pill mb-3"><i class="fa-solid fa-arrow-left me-1"></i> All courses</a>

<form method="POST" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}" enctype="multipart/form-data">
  @csrf
  @if($course->exists) @method('PUT') @endif

  <div class="row g-4">
    <div class="col-xl-8">

      <div class="card admin-card mb-4">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Course Details</h2></div>
        <div class="card-body row g-3">
          <div class="col-md-8">
            <label class="form-label small fw-semibold">Full title * <span class="text-muted fw-normal">(course page heading)</span></label>
            <input type="text" name="title" value="{{ old('title', $course->title) }}" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Duration</label>
            <input type="text" name="duration" value="{{ old('duration', $course->duration) }}" class="form-control" placeholder="60 Hours">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Short title for cards <span class="text-muted fw-normal">(optional)</span></label>
            <input type="text" name="card_title" value="{{ old('card_title', $course->card_title) }}" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">URL slug</label>
            <input type="text" name="slug" value="{{ old('slug', $course->slug) }}" class="form-control" placeholder="auto from title">
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Short description <span class="text-muted fw-normal">(banner sub heading)</span></label>
            <textarea name="short_description" rows="2" class="form-control">{{ old('short_description', $course->short_description) }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Card description <span class="text-muted fw-normal">(category page card, empty = short description)</span></label>
            <textarea name="card_description" rows="2" class="form-control">{{ old('card_description', $course->card_description) }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Course overview</label>
            <textarea name="full_description" rows="6" class="form-control">{{ old('full_description', $course->full_description) }}</textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Key topics <span class="text-muted fw-normal">(card badges, one per line)</span></label>
            <textarea name="key_topics" rows="5" class="form-control">{{ $topics }}</textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Career outcomes <span class="text-muted fw-normal">(one per line)</span></label>
            <textarea name="outcomes" rows="5" class="form-control">{{ $outcomes }}</textarea>
          </div>
        </div>
      </div>

      <div class="card admin-card mb-4">
        <div class="card-body">
          <div class="repeater" data-repeater>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h2 class="h6 fw-bold mb-0">Syllabus Modules <span class="text-muted fw-normal small">(<span data-count>{{ count($modules) }}</span>)</span></h2>
              <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" data-add-row><i class="fa-solid fa-plus me-1"></i> Add module</button>
            </div>
            <div data-rows>
              @foreach($modules as $i => $m)
                @include('admin.courses.module-row', ['index' => $i, 'm' => $m])
              @endforeach
            </div>
            <template data-template>
              @include('admin.courses.module-row', ['index' => '__INDEX__', 'm' => []])
            </template>
          </div>
        </div>
      </div>

      <div class="card admin-card">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">SEO</h2></div>
        <div class="card-body row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $course->meta_title) }}" class="form-control" data-counter="60">
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta description</label>
            <textarea name="meta_description" rows="2" class="form-control" data-counter="160">{{ old('meta_description', $course->meta_description) }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta keywords</label>
            <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $course->meta_keywords) }}" class="form-control">
          </div>
          <div class="col-12">
            @include('admin.partials.image-input', ['name' => 'og_image', 'label' => 'Social share image (empty = course image)', 'value' => old('og_image', $course->og_image)])
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="card admin-card mb-4">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Publish</h2></div>
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Category *</label>
            <select name="course_category_id" class="form-select" required>
              <option value="">Select...</option>
              @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('course_category_id', $course->course_category_id) == $c->id)>{{ $c->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="status" value="1" id="status" @checked(old('status', $course->status))>
            <label class="form-check-label" for="status">Live on website</label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $course->is_featured))>
            <label class="form-check-label" for="is_featured">Featured</label>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Sort order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $course->sort_order ?? 0) }}" class="form-control form-control-sm" min="0">
          </div>
          <button class="btn btn-brand w-100 rounded-pill fw-bold"><i class="fa-solid fa-floppy-disk me-1"></i> Save Course</button>
          @if($course->exists && $course->category)
            <a href="{{ $course->url }}" target="_blank" class="btn btn-light w-100 rounded-pill mt-2"><i class="fa-solid fa-eye me-1"></i> View page</a>
          @endif
        </div>
      </div>

      <div class="card admin-card mb-4">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Images</h2></div>
        <div class="card-body d-grid gap-3">
          <div>@include('admin.partials.image-input', ['name' => 'image', 'label' => 'Course image (cards & sidebar)', 'value' => old('image', $course->image)])</div>
          <div>@include('admin.partials.image-input', ['name' => 'banner_image', 'label' => 'Banner image (optional)', 'value' => old('banner_image', $course->banner_image)])</div>
        </div>
      </div>

      <div class="card admin-card">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Sidebar Info</h2><small class="text-muted">Empty fields use the defaults from Page Content &gt; Course Detail Page</small></div>
        <div class="card-body d-grid gap-2">
          @foreach(['training_mode' => 'Training mode', 'certification' => 'Certification', 'batch_slots' => 'Batch slots', 'location' => 'Location', 'fee' => 'Course fee (optional)'] as $k => $l)
          <div>
            <label class="form-label small fw-semibold mb-1">{{ $l }}</label>
            <input type="text" name="{{ $k }}" value="{{ old($k, $course->$k) }}" class="form-control form-control-sm" placeholder="{{ $defaults[$k] ?? '' }}">
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</form>
@endsection
