@extends('admin.layouts.app')
@section('title', 'Course Categories')

@section('content')
<div class="d-flex mb-3">
  <p class="text-muted mb-0 small">Categories appear on the Courses page, in the navbar dropdown and in the Home page slider.</p>
  <a href="{{ route('admin.categories.create') }}" class="btn btn-brand rounded-pill ms-auto"><i class="fa-solid fa-plus me-1"></i> Add Category</a>
</div>

<div class="card admin-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th style="width:60px">#</th><th>Category</th><th>Courses</th><th>Menu</th><th>Home</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        @forelse($categories as $cat)
        <tr>
          <td class="text-muted">{{ $cat->sort_order }}</td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <img src="{{ media($cat->card_image) }}" class="rounded object-fit-cover" style="width:56px;height:40px" alt="">
              <div>
                <div class="fw-semibold">{{ $cat->name }}</div>
                <small class="text-muted">/courses/{{ $cat->slug }}</small>
              </div>
            </div>
          </td>
          <td><a href="{{ route('admin.courses.index', ['category' => $cat->id]) }}" class="badge text-bg-light border text-decoration-none">{{ $cat->courses_count }} courses</a></td>
          <td>{!! $cat->show_in_menu ? '<i class="fa-solid fa-check text-success"></i>' : '<i class="fa-solid fa-xmark text-muted"></i>' !!}</td>
          <td>{!! $cat->show_on_home ? '<i class="fa-solid fa-check text-success"></i>' : '<i class="fa-solid fa-xmark text-muted"></i>' !!}</td>
          <td><span class="badge text-bg-{{ $cat->status ? 'success' : 'secondary' }}">{{ $cat->status ? 'Live' : 'Hidden' }}</span></td>
          <td class="text-end text-nowrap">
            <a href="{{ route('courses.category', $cat) }}" target="_blank" class="btn btn-sm btn-light" title="View"><i class="fa-solid fa-eye"></i></a>
            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-light" title="Edit"><i class="fa-solid fa-pen"></i></a>
            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted py-4">No categories yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
