<div class="repeater-row" data-row>
  <div class="repeater-row-tools">
    <span class="row-handle text-muted small">#<span data-row-number>{{ is_numeric($index) ? $index + 1 : '' }}</span></span>
    <div class="btn-group btn-group-sm">
      <button type="button" class="btn btn-light" data-move="up" title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
      <button type="button" class="btn btn-light" data-move="down" title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
      <button type="button" class="btn btn-light text-danger" data-remove-row title="Remove"><i class="fa-solid fa-trash"></i></button>
    </div>
  </div>
  <div class="row g-2">
    @foreach($field['fields'] as $subKey => $subField)
      @include('admin.partials.field', [
          'field' => $subField,
          'key' => $subKey,
          'name' => $baseName.'['.$key.']['.$index.']['.$subKey.']',
          'fileName' => $baseFile.'['.$key.']['.$index.']['.$subKey.']',
          'value' => $row[$subKey] ?? '',
      ])
    @endforeach
  </div>
</div>
