@extends('admin.layouts.app')
@section('title', 'Settings')

@section('content')
<ul class="nav nav-pills settings-tabs mb-3 flex-wrap gap-1">
  @foreach($groups as $gKey => $g)
    <li class="nav-item">
      <a class="nav-link {{ $gKey === $group ? 'active' : '' }}" href="{{ route('admin.settings.edit', $gKey) }}"><i class="{{ $g['icon'] }} me-1"></i> {{ $g['label'] }}</a>
    </li>
  @endforeach
</ul>

<form method="POST" action="{{ route('admin.settings.update', $group) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="card admin-card">
    <div class="card-header"><h2 class="h6 fw-bold mb-0">{{ $config['label'] }}</h2></div>
    <div class="card-body">
      @include('admin.partials.schema-fields', [
          'fields' => $config['fields'],
          'values' => array_merge($values, collect(old('data', []))->all()),
          'baseName' => 'data',
          'baseFile' => 'files',
      ])
    </div>
    <div class="card-footer bg-white">
      <button class="btn btn-brand rounded-pill px-4 fw-bold"><i class="fa-solid fa-floppy-disk me-1"></i> Save {{ $config['label'] }}</button>
    </div>
  </div>
</form>
@endsection
