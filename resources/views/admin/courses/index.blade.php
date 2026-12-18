@extends('admin.layouts.app')
@section('title', 'Courses')

@section('content')
<form class="d-flex flex-wrap gap-2 mb-3" method="GET">
  <select name="category" class="form-select form-select-sm" style="max-width: 260px" onchange="this.form.submit()">
    <option value="">All categories</option>
    @foreach($categories as $c)
      <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
    @endforeach
  </select>
  <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="max-width: 260px" placeholder="Search course...">
  <button class="btn btn-sm btn-light"><i class="fa-solid fa-magnifying-glass"></i></button>
  <a href="{{ route('admin.courses.create', ['category' => request('category')]) }}" class="btn btn-brand rounded-pill ms-auto"><i class="fa-solid fa-plus me-1"></i> Add Course</a>
</form>

<div class="card admin-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Course</th><th>Category</th><th>Duration</th><th>Modules</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        @forelse($courses as $course)
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <img src="{{ media($course->image) }}" class="rounded object-fit-cover" style="width:56px;height:40px" alt="">
              <div>
                <div class="fw-semibold">{{ $course->title }}</div>
                <small class="text-muted">{{ $course->slug }}</small>
              </div>
            </div>
          </td>
          <td class="small">{{ $course->category?->name }}</td>
          <td class="small text-nowrap">{{ $course->duration }}</td>
          <td class="small">{{ count($course->modules ?? []) }}</td>
          <td><span class="badge text-bg-{{ $course->status ? 'success' : 'secondary' }}">{{ $course->status ? 'Live' : 'Hidden' }}</span></td>
          <td class="text-end text-nowrap">
            @if($course->category)
            <a href="{{ $course->url }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="fa-solid fa-eye"></i></a>
            @endif
            <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-light" title="Edit"><i class="fa-solid fa-pen"></i></a>
            <form action="{{ route('admin.courses.duplicate', $course) }}" method="POST" class="d-inline">@csrf
              <button class="btn btn-sm btn-light" title="Duplicate"><i class="fa-regular fa-copy"></i></button>
            </form>
            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this course?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No courses found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3">{{ $courses->links() }}</div>
@endsection
