@extends('admin.layouts.app')
@section('title', $category->exists ? 'Edit Category: '.$category->name : 'Add Category')

@section('content')
<a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-light rounded-pill mb-3"><i class="fa-solid fa-arrow-left me-1"></i> All categories</a>

<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data">
  @csrf
  @if($category->exists) @method('PUT') @endif

  <div class="row g-4">
    <div class="col-xl-8">
      <div class="card admin-card mb-4">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Basic Details</h2></div>
        <div class="card-body row g-3">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Name *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">URL slug</label>
            <div class="input-group"><span class="input-group-text small">/courses/</span>
              <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="form-control" placeholder="auto from name">
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Page heading</label>
            <input type="text" name="page_title" value="{{ old('page_title', $category->page_title) }}" class="form-control" placeholder="Shown on the category page banner">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Page sub heading</label>
            <input type="text" name="page_subtitle" value="{{ old('page_subtitle', $category->page_subtitle) }}" class="form-control">
          </div>
          <div class="col-12">
            @include('admin.partials.image-input', ['name' => 'banner_image', 'label' => 'Page banner image (optional, overrides the default)', 'value' => old('banner_image', $category->banner_image)])
          </div>
        </div>
      </div>

      <div class="card admin-card mb-4">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Card on the Courses Page</h2></div>
        <div class="card-body row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">Card description</label>
            <textarea name="card_description" rows="3" class="form-control">{{ old('card_description', $category->card_description) }}</textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Badge text</label>
            <input type="text" name="card_badge" value="{{ old('card_badge', $category->card_badge) }}" class="form-control" placeholder="empty = auto (e.g. 3 Courses)">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Badge icon</label>
            <input type="text" name="card_badge_icon" value="{{ old('card_badge_icon', $category->card_badge_icon) }}" class="form-control" placeholder="fa-solid fa-bolt">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Button text</label>
            <input type="text" name="card_button_text" value="{{ old('card_button_text', $category->card_button_text) }}" class="form-control" placeholder="View All Courses">
          </div>
          <div class="col-12">
            @include('admin.partials.image-input', ['name' => 'card_image', 'label' => 'Card image', 'value' => old('card_image', $category->card_image)])
          </div>
        </div>
      </div>

      <div class="card admin-card mb-4">
        <div class="card-header d-flex">
          <h2 class="h6 fw-bold mb-0">Home Page Slider</h2>
          <div class="form-check form-switch ms-auto mb-0">
            <input class="form-check-input" type="checkbox" name="show_on_home" value="1" id="show_on_home" @checked(old('show_on_home', $category->show_on_home))>
            <label class="form-check-label small" for="show_on_home">Show on Home</label>
          </div>
        </div>
        <div class="card-body row g-3">
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Small label</label>
            <input type="text" name="home_label" value="{{ old('home_label', $category->home_label) }}" class="form-control" placeholder="Mechanical">
          </div>
          <div class="col-md-8">
            <label class="form-label small fw-semibold">Description (empty = card description)</label>
            <input type="text" name="home_description" value="{{ old('home_description', $category->home_description) }}" class="form-control">
          </div>
          <div class="col-12">
            @include('admin.partials.image-input', ['name' => 'home_image', 'label' => 'Image (empty = card image)', 'value' => old('home_image', $category->home_image)])
          </div>
        </div>
      </div>

      <div class="card admin-card">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">SEO</h2></div>
        <div class="card-body row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}" class="form-control" data-counter="60">
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta description</label>
            <textarea name="meta_description" rows="2" class="form-control" data-counter="160">{{ old('meta_description', $category->meta_description) }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta keywords</label>
            <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $category->meta_keywords) }}" class="form-control">
          </div>
          <div class="col-12">
            @include('admin.partials.image-input', ['name' => 'og_image', 'label' => 'Social share image (empty = card image)', 'value' => old('og_image', $category->og_image)])
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="card admin-card sticky-xl-top" style="top: 80px;">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Publish</h2></div>
        <div class="card-body">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="status" value="1" id="status" @checked(old('status', $category->status))>
            <label class="form-check-label" for="status">Live on website</label>
          </div>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" name="show_in_menu" value="1" id="show_in_menu" @checked(old('show_in_menu', $category->show_in_menu))>
            <label class="form-check-label" for="show_in_menu">Show in navbar dropdown</label>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Navbar label</label>
            <input type="text" name="menu_label" value="{{ old('menu_label', $category->menu_label) }}" class="form-control form-control-sm" placeholder="empty = name">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Navbar icon</label>
            <div class="input-group input-group-sm">
              <span class="input-group-text icon-preview"><i class="{{ fa_icon($category->menu_icon, 'fa-solid fa-icons') }}"></i></span>
              <input type="text" name="menu_icon" value="{{ old('menu_icon', $category->menu_icon) }}" class="form-control icon-input" placeholder="fa-solid fa-gear">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Sort order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" class="form-control form-control-sm" min="0">
          </div>
          <button class="btn btn-brand w-100 rounded-pill fw-bold"><i class="fa-solid fa-floppy-disk me-1"></i> Save</button>
          @if($category->exists)
            <a href="{{ route('courses.category', $category) }}" target="_blank" class="btn btn-light w-100 rounded-pill mt-2"><i class="fa-solid fa-eye me-1"></i> View page</a>
            <a href="{{ route('admin.courses.create', ['category' => $category->id]) }}" class="btn btn-light w-100 rounded-pill mt-2"><i class="fa-solid fa-plus me-1"></i> Add course here</a>
          @endif
        </div>
      </div>
    </div>
  </div>
</form>
@endsection
