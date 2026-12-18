@extends('admin.layouts.app')
@section('title', 'Enquiry '.$enquiry->reference)

@section('content')
<a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-light rounded-pill mb-3"><i class="fa-solid fa-arrow-left me-1"></i> All enquiries</a>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card admin-card">
      <div class="card-header d-flex align-items-center">
        <h2 class="h6 fw-bold mb-0">{{ $enquiry->name }}</h2>
        <span class="badge text-bg-{{ $enquiry->status_badge }} ms-2">{{ \App\Models\Enquiry::STATUSES[$enquiry->status] ?? $enquiry->status }}</span>
        <small class="text-muted ms-auto">{{ $enquiry->created_at->format('d M Y, h:i A') }}</small>
      </div>
      <div class="card-body">
        <dl class="row mb-0 small">
          @foreach([
              'Phone' => $enquiry->phone, 'Email' => $enquiry->email, 'Qualification' => $enquiry->qualification,
              'Stream' => $enquiry->stream, 'Course' => $enquiry->course, 'Preferred batch' => $enquiry->batch,
              'Form' => ucfirst($enquiry->type).' page', 'Submitted from' => $enquiry->source_url, 'IP' => $enquiry->ip_address,
          ] as $label => $val)
            @if($val)
              <dt class="col-sm-4 text-muted fw-semibold">{{ $label }}</dt>
              <dd class="col-sm-8">{{ $val }}</dd>
            @endif
          @endforeach
          <dt class="col-sm-4 text-muted fw-semibold">Message</dt>
          <dd class="col-sm-8">{!! nl2br(e($enquiry->message ?: '-')) !!}</dd>
        </dl>
        <div class="d-flex gap-2 mt-3">
          <a href="{{ tel_url($enquiry->phone) }}" class="btn btn-sm btn-brand rounded-pill"><i class="fa-solid fa-phone me-1"></i> Call</a>
          <a href="https://wa.me/{{ strlen(digits($enquiry->phone)) === 10 ? '91'.digits($enquiry->phone) : digits($enquiry->phone) }}?text={{ rawurlencode('Hello '.$enquiry->name.', thank you for your enquiry with '.setting('site_name', 'CADD CITY').'.') }}" target="_blank" class="btn btn-sm btn-success rounded-pill"><i class="fa-brands fa-whatsapp me-1"></i> WhatsApp</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="card admin-card mb-3">
      @csrf @method('PUT')
      <div class="card-header"><h2 class="h6 fw-bold mb-0">Follow-up</h2></div>
      <div class="card-body">
        <label class="form-label small fw-semibold">Status</label>
        <select name="status" class="form-select mb-3">
          @foreach(\App\Models\Enquiry::STATUSES as $k => $v)
            <option value="{{ $k }}" @selected($enquiry->status === $k)>{{ $v }}</option>
          @endforeach
        </select>
        <label class="form-label small fw-semibold">Internal note</label>
        <textarea name="admin_note" rows="4" class="form-control mb-3" placeholder="Called on..., fee shared...">{{ $enquiry->admin_note }}</textarea>
        <button class="btn btn-brand rounded-pill px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Save</button>
      </div>
    </form>

    <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this enquiry permanently?')">
      @csrf @method('DELETE')
      <button class="btn btn-sm btn-outline-danger rounded-pill"><i class="fa-solid fa-trash me-1"></i> Delete enquiry</button>
    </form>
  </div>
</div>
@endsection
