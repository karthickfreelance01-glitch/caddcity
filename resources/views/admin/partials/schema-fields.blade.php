{{-- Renders all fields of a schema. Vars: $fields, $values, $baseName, $baseFile --}}
<div class="row g-3">
  @foreach($fields as $key => $field)
    @if(($field['type'] ?? 'text') === 'repeater')
      @include('admin.partials.repeater', ['field' => $field, 'key' => $key, 'rows' => $values[$key] ?? []])
    @else
      @include('admin.partials.field', [
          'field' => $field,
          'key' => $key,
          'name' => $baseName.'['.$key.']',
          'fileName' => $baseFile.'['.$key.']',
          'value' => $values[$key] ?? '',
      ])
    @endif
  @endforeach
</div>
