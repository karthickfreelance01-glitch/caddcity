@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
  @foreach([
      ['New Enquiries', $stats['new_enquiries'], 'fa-solid fa-bell', route('admin.enquiries.index', ['status' => 'new'])],
      ['Enquiries Today', $stats['today'], 'fa-solid fa-calendar-day', route('admin.enquiries.index', ['from' => today()->toDateString()])],
      ['This Month', $stats['month'], 'fa-solid fa-chart-line', route('admin.enquiries.index', ['from' => now()->startOfMonth()->toDateString()])],
      ['Total Enquiries', $stats['enquiries'], 'fa-solid fa-inbox', route('admin.enquiries.index')],
      ['Course Categories', $stats['categories'], 'fa-solid fa-folder-tree', route('admin.categories.index')],
      ['Courses (live / total)', $stats['active_courses'].' / '.$stats['courses'], 'fa-solid fa-book-open', route('admin.courses.index')],
  ] as [$label, $value, $icon, $link])
  <div class="col-sm-6 col-xl-4 col-xxl-2">
    <a href="{{ $link }}" class="card admin-card stat-card h-100 text-decoration-none">
      <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon"><i class="{{ $icon }}"></i></div>
        <div>
          <div class="stat-value">{{ $value }}</div>
          <div class="small text-muted">{{ $label }}</div>
        </div>
      </div>
    </a>
  </div>
  @endforeach
</div>

<div class="row g-4">
  <div class="col-xl-8">
    <div class="card admin-card h-100">
      <div class="card-header d-flex align-items-center">
        <h2 class="h6 fw-bold mb-0">Latest Enquiries</h2>
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-light rounded-pill ms-auto">View all</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
          <thead><tr><th>Date</th><th>Name</th><th>Phone</th><th>Course / Stream</th><th>Status</th></tr></thead>
          <tbody>
            @forelse($latest as $e)
            <tr onclick="location.href='{{ route('admin.enquiries.show', $e) }}'" style="cursor:pointer">
              <td class="text-nowrap">{{ $e->created_at->format('d M, h:i A') }}</td>
              <td class="fw-semibold">{{ $e->name }}</td>
              <td><a href="{{ tel_url($e->phone) }}" onclick="event.stopPropagation()">{{ $e->phone }}</a></td>
              <td>{{ $e->course ?: $e->stream ?: '-' }}</td>
              <td><span class="badge text-bg-{{ $e->status_badge }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No enquiries yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card admin-card mb-4">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Most Requested Courses</h2></div>
      <ul class="list-group list-group-flush small">
        @forelse($topCourses as $t)
          <li class="list-group-item d-flex justify-content-between"><span>{{ $t->course }}</span><span class="badge text-bg-primary rounded-pill">{{ $t->total }}</span></li>
        @empty
          <li class="list-group-item text-muted">No data yet.</li>
        @endforelse
      </ul>
    </div>

    <div class="card admin-card">
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Quick Actions</h2></div>
      <div class="card-body d-grid gap-2">
        <a href="{{ route('admin.courses.create') }}" class="btn btn-brand btn-sm rounded-pill"><i class="fa-solid fa-plus me-1"></i> Add Course</a>
        <a href="{{ route('admin.pages.edit', 'home') }}" class="btn btn-light btn-sm rounded-pill"><i class="fa-solid fa-house me-1"></i> Edit Home Page</a>
        <a href="{{ route('admin.settings.edit', 'contact') }}" class="btn btn-light btn-sm rounded-pill"><i class="fa-solid fa-address-book me-1"></i> Contact Details</a>
        <a href="{{ route('admin.seo.index') }}" class="btn btn-light btn-sm rounded-pill"><i class="fa-solid fa-magnifying-glass-chart me-1"></i> SEO</a>
        <a href="{{ route('sitemap') }}" target="_blank" class="btn btn-light btn-sm rounded-pill"><i class="fa-solid fa-sitemap me-1"></i> sitemap.xml</a>
      </div>
    </div>
  </div>
</div>
@endsection
