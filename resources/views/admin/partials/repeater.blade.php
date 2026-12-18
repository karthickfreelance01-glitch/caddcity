{{--
  Repeater (list of rows). Vars: $field, $key, $baseName (e.g. data[stats]), $baseFile (e.g. files[stats]), $rows
--}}
@php $rows = array_values(is_array($rows ?? null) ? $rows : []); @endphp
<div class="col-12">
  <div class="repeater" data-repeater>
    <div class="d-flex justify-content-between align-items-center mb-2">
      <label class="form-label small fw-semibold mb-0">{{ $field['label'] ?? 'Items' }} <span class="text-muted fw-normal">(<span data-count>{{ count($rows) }}</span>)</span></label>
      <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" data-add-row><i class="fa-solid fa-plus me-1"></i> Add</button>
    </div>

    <div class="repeater-rows" data-rows>
      @foreach($rows as $i => $row)
        @include('admin.partials.repeater-row', ['index' => $i, 'row' => $row])
      @endforeach
    </div>

    <template data-template>
      @include('admin.partials.repeater-row', ['index' => '__INDEX__', 'row' => []])
    </template>
  </div>
</div>
