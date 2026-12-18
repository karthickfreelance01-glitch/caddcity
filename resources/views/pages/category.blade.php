@extends('layouts.app')

@php($hero = cms_section('category', 'hero') ?? [])

@push('styles')
<style>
  .category-hero {
    background: linear-gradient(rgba(16, 59, 119, 0.88), rgba(29, 92, 182, 0.82)),
                url('https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    padding: 70px 0 50px 0;
    color: #ffffff;
  }
  .card-course {
    transition: all 0.3s ease;
    border-radius: 14px;
    border: 1px solid var(--cc-border);
    background: #ffffff;
    overflow: hidden;
    cursor: pointer;
  }
  .card-course:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 26px rgba(29, 92, 182, 0.14) !important;
    border-color: #90caf9;
  }
  .course-card-img-wrap { height: 150px; overflow: hidden; position: relative; }
  .course-card-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
  .card-course:hover .course-card-img-wrap img { transform: scale(1.06); }
  .syllabus-badge {
    background-color: #f0f6ff;
    color: var(--cc-brand-blue);
    font-size: 0.74rem;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-block;
    margin: 2px 1px;
    border: 1px solid rgba(29, 92, 182, 0.12);
  }
</style>
@endpush

@section('content')

<section class="category-hero position-relative overflow-hidden text-center d-flex align-items-center" style="min-height: 280px;">
  <img src="{{ media($category->banner_image ?: ($hero['image'] ?? null), 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1920&q=80') }}"
       alt="{{ $category->name }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="filter: brightness(0.25); z-index: 1;">

  <div class="container py-4 position-relative" style="z-index: 2;" data-aos="fade-up">
    <a href="{{ route('courses.index') }}" class="btn btn-outline-light rounded-pill btn-sm px-3 py-2 mb-3 fw-semibold shadow-sm">
      <i class="fa-solid fa-arrow-left me-1"></i> {{ $hero['back_text'] ?? 'Back to All Categories' }}
    </a>
    <h1 class="display-5 fw-bold text-white mb-2">{{ $category->page_title ?: $category->name }}</h1>
    <p class="lead opacity-90 text-light mb-0 fs-6">{{ $category->page_subtitle ?: ($hero['default_subtitle'] ?? '') }}</p>
  </div>
</section>

<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-3">
    <div class="row g-4">
      @forelse($courses as $idx => $c)
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $idx * 70 }}">
        <div class="card h-100 shadow-sm card-course d-flex flex-column" onclick="window.location.href='{{ route('courses.show', [$category, $c]) }}'">

          <div class="course-card-img-wrap">
            <img src="{{ media($c->image) }}" alt="{{ $c->display_card_title }}" loading="lazy">
            @if($c->duration)
            <span class="position-absolute top-0 end-0 m-2 badge bg-dark bg-opacity-75 text-white fw-bold px-2 py-1 rounded-pill" style="font-size: 0.75rem;">
              <i class="fa-regular fa-clock me-1 text-warning"></i>{{ $c->duration }}
            </span>
            @endif
          </div>

          <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1 rounded-pill" style="color: var(--cc-brand-blue) !important; font-size: 0.72rem;">
                {{ $hero['module_label'] ?? 'Module' }} {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
              </span>
              <span class="text-primary small fw-bold" style="font-size: 0.75rem;">{{ $hero['details_text'] ?? 'Click for Details' }} <i class="fa-solid fa-arrow-right ms-1"></i></span>
            </div>

            <h5 class="fw-bold text-dark mb-2 fs-6">{{ $c->display_card_title }}</h5>
            <p class="text-secondary small mb-2 flex-grow-1" style="font-size: 0.82rem; line-height: 1.4;">{{ $c->card_description ?: $c->short_description }}</p>

            @if(!empty($c->key_topics))
            <div class="mb-3">
              <strong class="d-block text-dark mb-1" style="font-size: 0.75rem;">{{ $hero['topics_label'] ?? 'Key Modules:' }}</strong>
              @foreach($c->key_topics as $t)
                <span class="syllabus-badge">{{ $t }}</span>
              @endforeach
            </div>
            @endif

            <div class="mt-auto pt-2 border-top d-flex gap-2">
              <a href="{{ route('courses.show', [$category, $c]) }}" class="btn btn-brand-blue rounded-pill w-100 fw-bold py-2 shadow-sm text-center" style="font-size: 0.85rem;" onclick="event.stopPropagation();">
                <i class="fa-solid fa-book-open me-1"></i> {{ $hero['button_text'] ?? 'Full Syllabus & Details' }}
              </a>
            </div>
          </div>

        </div>
      </div>
      @empty
      <div class="col-12">
        <div class="bg-white border rounded-4 p-5 text-center text-muted">
          <i class="fa-solid fa-hourglass-half fs-2 text-brand-blue mb-3 d-block"></i>
          {{ $hero['empty_text'] ?? 'Courses will be announced soon.' }}
          <div class="mt-3"><a href="{{ route('enquiry') }}" class="btn btn-brand-blue rounded-pill px-4">Enquire Now</a></div>
        </div>
      </div>
      @endforelse
    </div>
  </div>
</section>

@endsection
