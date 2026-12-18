{{-- Image input for model forms. Vars: $name, $label, $value, $help (optional) --}}
<label class="form-label small fw-semibold">{{ $label }}</label>
<div class="image-field d-flex gap-2 align-items-start">
  <div class="image-thumb">
    @if($value)<img src="{{ media($value) }}" alt="">@else<i class="fa-regular fa-image"></i>@endif
  </div>
  <div class="flex-grow-1">
    <input type="text" name="{{ $name }}" value="{{ $value }}" class="form-control form-control-sm mb-1 image-url" placeholder="Paste an image URL, or upload below">
    <input type="file" name="{{ $name }}_file" accept="image/*" class="form-control form-control-sm image-file">
    @if(!empty($help))<div class="form-text">{{ $help }}</div>@endif
  </div>
</div>
