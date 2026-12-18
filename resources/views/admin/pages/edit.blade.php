@extends('admin.layouts.app')
@section('title', 'Edit: '.$config['label'])

@section('content')
<div class="d-flex flex-wrap gap-2 align-items-center mb-3">
  <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-light rounded-pill"><i class="fa-solid fa-arrow-left me-1"></i> All pages</a>
  @if(!empty($config['url']))
    <a href="{{ route($config['url']) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fa-solid fa-eye me-1"></i> View page</a>
  @endif
  <div class="ms-auto d-none d-md-flex flex-wrap gap-1">
    @foreach($config['sections'] as $sKey => $s)
      <a href="#sec-{{ $sKey }}" class="badge text-bg-light text-decoration-none border">{{ \Illuminate\Support\Str::before($s['label'], ' (') }}</a>
    @endforeach
  </div>
</div>

<form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data">
  @csrf
  @method('PUT')
  <input type="hidden" name="_section" value="">

  @foreach($config['sections'] as $sKey => $section)
    @php
      $row = $rows[$sKey] ?? null;
      $values = $row?->data ?? [];
      $isActive = $row ? $row->is_active : true;
    @endphp
    <div class="card admin-card mb-4" id="sec-{{ $sKey }}">
      <div class="card-header d-flex align-items-center">
        <h2 class="h6 fw-bold mb-0">{{ $section['label'] }}</h2>
        <div class="form-check form-switch ms-auto mb-0">
          <input class="form-check-input" type="checkbox" role="switch" name="active[{{ $sKey }}]" id="active_{{ $sKey }}" value="1" @checked($isActive)>
          <label class="form-check-label small" for="active_{{ $sKey }}">Show on website</label>
        </div>
      </div>
      <div class="card-body">
        @include('admin.partials.schema-fields', [
            'fields' => $section['fields'],
            'values' => $values,
            'baseName' => 'data['.$sKey.']',
            'baseFile' => 'files['.$sKey.']',
        ])
      </div>
    </div>
  @endforeach

  <div class="sticky-save">
    <button class="btn btn-brand rounded-pill px-4 fw-bold"><i class="fa-solid fa-floppy-disk me-1"></i> Save {{ $config['label'] }}</button>
  </div>
</form>
@endsection
