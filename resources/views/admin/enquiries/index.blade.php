@extends('admin.layouts.app')
@section('title', 'Enquiries')

@section('content')
<form class="card admin-card mb-3" method="GET">
  <div class="card-body row g-2 align-items-end">
    <div class="col-md-3">
      <label class="form-label small mb-1">Search</label>
      <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Name, phone, course...">
    </div>
    <div class="col-md-2">
      <label class="form-label small mb-1">Status</label>
      <select name="status" class="form-select form-select-sm">
        <option value="">All</option>
        @foreach(\App\Models\Enquiry::STATUSES as $k => $v)
          <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label small mb-1">Form</label>
      <select name="type" class="form-select form-select-sm">
        <option value="">All</option>
        <option value="enquiry" @selected(request('type') === 'enquiry')>Enquiry page</option>
        <option value="contact" @selected(request('type') === 'contact')>Contact page</option>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label small mb-1">From</label>
      <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm">
    </div>
    <div class="col-md-2">
      <label class="form-label small mb-1">To</label>
      <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm">
    </div>
    <div class="col-md-1 d-flex gap-1">
      <button class="btn btn-sm btn-brand w-100"><i class="fa-solid fa-filter"></i></button>
    </div>
    <div class="col-12 d-flex gap-2">
      <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-light rounded-pill">Reset</a>
      <a href="{{ route('admin.enquiries.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill ms-auto"><i class="fa-solid fa-file-csv me-1"></i> Export CSV (Excel)</a>
    </div>
  </div>
</form>

<div class="card admin-card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0 small">
      <thead><tr><th>#</th><th>Date</th><th>Name</th><th>Phone</th><th>Stream / Course</th><th>Batch</th><th>Form</th><th>Status</th><th></th></tr></thead>
      <tbody>
        @forelse($enquiries as $e)
        <tr class="{{ $e->status === 'new' ? 'fw-semibold' : '' }}">
          <td class="text-muted text-nowrap">{{ $e->reference }}</td>
          <td class="text-nowrap">{{ $e->created_at->format('d M Y') }}<br><small class="text-muted">{{ $e->created_at->format('h:i A') }}</small></td>
          <td>{{ $e->name }}</td>
          <td class="text-nowrap">
            <a href="{{ tel_url($e->phone) }}">{{ $e->phone }}</a>
            <a href="https://wa.me/{{ strlen(digits($e->phone)) === 10 ? '91'.digits($e->phone) : digits($e->phone) }}" target="_blank" class="text-success ms-1" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          </td>
          <td>{{ $e->stream ?: '-' }}@if($e->course)<br><small class="text-muted">{{ $e->course }}</small>@endif</td>
          <td><small>{{ $e->batch ?: '-' }}</small></td>
          <td><span class="badge text-bg-light border">{{ ucfirst($e->type) }}</span></td>
          <td><span class="badge text-bg-{{ $e->status_badge }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
          <td class="text-end"><a href="{{ route('admin.enquiries.show', $e) }}" class="btn btn-sm btn-light"><i class="fa-solid fa-eye"></i></a></td>
        </tr>
        @empty
        <tr><td colspan="9" class="text-center text-muted py-4">No enquiries found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
<div class="mt-3">{{ $enquiries->links() }}</div>
@endsection
