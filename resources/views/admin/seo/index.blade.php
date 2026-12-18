@extends('admin.layouts.app')
@section('title', 'SEO')

@section('content')
<div class="alert alert-info small">
  <i class="fa-solid fa-circle-info me-1"></i>
  Your sitemap is at <a href="{{ route('sitemap') }}" target="_blank">{{ route('sitemap') }}</a>. Submit it in Google Search Console.
  Old <code>.html</code> links from the previous website are redirected automatically (301).
</div>

<div class="card admin-card mb-4">
  <div class="card-header"><h2 class="h6 fw-bold mb-0">Static Pages</h2></div>
  <div class="table-responsive">
    <table class="table align-middle mb-0 small">
      <thead><tr><th>Page</th><th>Meta title</th><th>Meta description</th><th></th></tr></thead>
      <tbody>
        @foreach($pages as $p)
        <tr>
          <td class="fw-semibold">{{ $p->page_name }}</td>
          <td>{{ $p->meta_title ?: '—' }} @include('admin.seo.length', ['text' => $p->meta_title, 'max' => 60])</td>
          <td>{{ \Illuminate\Support\Str::limit($p->meta_description, 90) ?: '—' }} @include('admin.seo.length', ['text' => $p->meta_description, 'max' => 160])</td>
          <td class="text-end"><a href="{{ route('admin.seo.edit', $p) }}" class="btn btn-sm btn-light"><i class="fa-solid fa-pen"></i></a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="card admin-card mb-4">
  <div class="card-header"><h2 class="h6 fw-bold mb-0">Category Pages</h2><small class="text-muted">Edited inside each category</small></div>
  <div class="table-responsive">
    <table class="table align-middle mb-0 small">
      <thead><tr><th>Category</th><th>Meta title</th><th>Meta description</th><th></th></tr></thead>
      <tbody>
        @foreach($categories as $c)
        <tr>
          <td class="fw-semibold">{{ $c->name }}</td>
          <td>{{ $c->meta_title ?: '—' }} @include('admin.seo.length', ['text' => $c->meta_title, 'max' => 60])</td>
          <td>{{ \Illuminate\Support\Str::limit($c->meta_description, 90) ?: '—' }}</td>
          <td class="text-end"><a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-light"><i class="fa-solid fa-pen"></i></a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="card admin-card">
  <div class="card-header"><h2 class="h6 fw-bold mb-0">Course Pages</h2><small class="text-muted">Edited inside each course</small></div>
  <div class="table-responsive">
    <table class="table align-middle mb-0 small">
      <thead><tr><th>Course</th><th>Category</th><th>Meta title</th><th></th></tr></thead>
      <tbody>
        @foreach($courses as $c)
        <tr>
          <td class="fw-semibold">{{ $c->title }}</td>
          <td>{{ $c->category?->name }}</td>
          <td>{{ $c->meta_title ?: '—' }} @include('admin.seo.length', ['text' => $c->meta_title, 'max' => 60])</td>
          <td class="text-end"><a href="{{ route('admin.courses.edit', $c) }}" class="btn btn-sm btn-light"><i class="fa-solid fa-pen"></i></a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
