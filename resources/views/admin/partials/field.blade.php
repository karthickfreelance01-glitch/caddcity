{{--
  Generic field renderer for schema-driven forms.
  Vars: $field (array), $name (input name), $fileName (file input name, for images), $value, $key (field key)
--}}
@php
  $type = $field['type'] ?? 'text';
  $label = $field['label'] ?? ucfirst(str_replace('_', ' ', $key));
  $fid = 'f_'.md5($name);
  if ($type === 'lines' && is_array($value)) { $value = implode("\n", $value); }
@endphp

<div class="col-md-{{ $field['col'] ?? 12 }}">
  <label class="form-label small fw-semibold" for="{{ $fid }}">{{ $label }}</label>

  @switch($type)
    @case('textarea')
    @case('lines')
    @case('html')
      <textarea name="{{ $name }}" id="{{ $fid }}" rows="{{ $field['rows'] ?? 3 }}" class="form-control form-control-sm {{ $type === 'html' ? 'font-monospace' : '' }}">{{ $value }}</textarea>
      @break

    @case('select')
      <select name="{{ $name }}" id="{{ $fid }}" class="form-select form-select-sm">
        @foreach($field['options'] ?? [] as $optValue => $optLabel)
          <option value="{{ $optValue }}" @selected((string) $value === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
      </select>
      @break

    @case('icon')
      <div class="input-group input-group-sm">
        <span class="input-group-text icon-preview" style="min-width: 40px;"><i class="{{ fa_icon($value, 'fa-solid fa-icons') }}"></i></span>
        <input type="text" name="{{ $name }}" id="{{ $fid }}" value="{{ $value }}" class="form-control icon-input" placeholder="fa-solid fa-star">
      </div>
      @break

    @case('image')
      <div class="image-field d-flex gap-2 align-items-start">
        <div class="image-thumb">
          @if($value)
            <img src="{{ media($value) }}" alt="">
          @else
            <i class="fa-regular fa-image"></i>
          @endif
        </div>
        <div class="flex-grow-1">
          <input type="text" name="{{ $name }}" id="{{ $fid }}" value="{{ $value }}" class="form-control form-control-sm mb-1 image-url" placeholder="Paste an image URL, or upload below">
          <input type="file" name="{{ $fileName }}" accept="image/*" class="form-control form-control-sm image-file">
        </div>
      </div>
      @break

    @default
      <input type="{{ $type === 'url' ? 'text' : 'text' }}" name="{{ $name }}" id="{{ $fid }}" value="{{ $value }}" class="form-control form-control-sm" @if($type === 'url') placeholder="https://... or /page" @endif>
  @endswitch

  @if(!empty($field['help']))
    <div class="form-text">{{ $field['help'] }}</div>
  @endif
</div>
