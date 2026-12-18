@extends('admin.layouts.app')
@section('title', 'SEO: '.$seo->page_name)

@section('content')
<a href="{{ route('admin.seo.index') }}" class="btn btn-sm btn-light rounded-pill mb-3"><i class="fa-solid fa-arrow-left me-1"></i> SEO overview</a>

<form method="POST" action="{{ route('admin.seo.update', $seo) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="row g-4">
    <div class="col-xl-8">
      <div class="card admin-card mb-4">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Search Engine</h2></div>
        <div class="card-body row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $seo->meta_title) }}" class="form-control" data-counter="60" id="seoTitle">
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta description</label>
            <textarea name="meta_description" rows="3" class="form-control" data-counter="160" id="seoDesc">{{ old('meta_description', $seo->meta_description) }}</textarea>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Meta keywords (comma separated)</label>
            <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $seo->meta_keywords) }}" class="form-control">
          </div>
          <div class="col-md-8">
            <label class="form-label small fw-semibold">Canonical URL (optional)</label>
            <input type="text" name="canonical_url" value="{{ old('canonical_url', $seo->canonical_url) }}" class="form-control" placeholder="Leave empty to use the page URL">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Robots</label>
            <select name="robots" class="form-select">
              @foreach(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $r)
                <option value="{{ $r }}" @selected(old('robots', $seo->robots) === $r)>{{ $r }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

      <div class="card admin-card mb-4">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Social Sharing (Facebook / WhatsApp / LinkedIn)</h2></div>
        <div class="card-body row g-3">
          <div class="col-12">
            <label class="form-label small fw-semibold">OG title (empty = meta title)</label>
            <input type="text" name="og_title" value="{{ old('og_title', $seo->og_title) }}" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">OG description (empty = meta description)</label>
            <textarea name="og_description" rows="2" class="form-control">{{ old('og_description', $seo->og_description) }}</textarea>
          </div>
          <div class="col-12">
            @include('admin.partials.image-input', ['name' => 'og_image', 'label' => 'Share image (1200×630 recommended)', 'value' => old('og_image', $seo->og_image)])
          </div>
        </div>
      </div>

      <div class="card admin-card">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Extra Schema (JSON-LD, optional)</h2></div>
        <div class="card-body">
          <textarea name="schema_markup" rows="6" class="form-control font-monospace small" placeholder='{"@@context":"https://schema.org", ...}'>{{ old('schema_markup', $seo->schema_markup) }}</textarea>
          <div class="form-text">Organization schema is added automatically on every page.</div>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="card admin-card sticky-xl-top" style="top: 80px;">
        <div class="card-header"><h2 class="h6 fw-bold mb-0">Google Preview</h2></div>
        <div class="card-body">
          <div class="google-preview">
            <div class="gp-url">{{ url('/') }}</div>
            <div class="gp-title" id="gpTitle">{{ $seo->meta_title ?: setting('site_name') }}</div>
            <div class="gp-desc" id="gpDesc">{{ $seo->meta_description }}</div>
          </div>
          <button class="btn btn-brand w-100 rounded-pill fw-bold mt-3"><i class="fa-solid fa-floppy-disk me-1"></i> Save SEO</button>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
  document.getElementById('seoTitle').addEventListener('input', e => document.getElementById('gpTitle').textContent = e.target.value);
  document.getElementById('seoDesc').addEventListener('input', e => document.getElementById('gpDesc').textContent = e.target.value);
</script>
@endpush
