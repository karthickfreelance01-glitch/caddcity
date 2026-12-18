@extends('admin.layouts.app')
@section('title', 'Page Content')

@section('content')
<p class="text-muted">Edit the text, images and lists on every page of the website. Courses, categories, contact numbers and SEO have their own menus.</p>
<div class="row g-3">
  @foreach($pages as $key => $p)
  <div class="col-md-6 col-xl-4">
    <div class="card admin-card h-100">
      <div class="card-body d-flex gap-3 align-items-start">
        <div class="stat-icon"><i class="{{ $p['icon'] ?? 'fa-solid fa-file' }}"></i></div>
        <div class="flex-grow-1">
          <h2 class="h6 fw-bold mb-1">{{ $p['label'] }}</h2>
          <p class="small text-muted mb-2">{{ count($p['sections']) }} section(s): {{ collect($p['sections'])->pluck('label')->map(fn ($l) => \Illuminate\Support\Str::before($l, ' ('))->implode(', ') }}</p>
          <a href="{{ route('admin.pages.edit', $key) }}" class="btn btn-sm btn-brand rounded-pill px-3"><i class="fa-solid fa-pen me-1"></i> Edit</a>
          @if(!empty($p['url']))
            <a href="{{ route($p['url']) }}" target="_blank" class="btn btn-sm btn-light rounded-pill px-3"><i class="fa-solid fa-eye me-1"></i> View</a>
          @endif
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection
