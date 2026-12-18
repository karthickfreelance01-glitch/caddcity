<div class="repeater-row" data-row>
  <div class="repeater-row-tools">
    <span class="row-handle text-muted small">Module <span data-row-number>{{ is_numeric($index) ? $index + 1 : '' }}</span></span>
    <div class="btn-group btn-group-sm">
      <button type="button" class="btn btn-light" data-move="up" title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
      <button type="button" class="btn btn-light" data-move="down" title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
      <button type="button" class="btn btn-light text-danger" data-remove-row title="Remove"><i class="fa-solid fa-trash"></i></button>
    </div>
  </div>
  <div class="row g-2">
    <div class="col-12">
      <input type="text" name="modules[{{ $index }}][name]" value="{{ $m['name'] ?? '' }}" class="form-control form-control-sm" placeholder="Module 1: Module name">
    </div>
    <div class="col-12">
      <textarea name="modules[{{ $index }}][description]" rows="2" class="form-control form-control-sm" placeholder="Topics covered in this module">{{ $m['description'] ?? '' }}</textarea>
    </div>
  </div>
</div>
