@extends('layouts.app')

@php($hero = cms_section('courses', 'hero'))

@push('styles')
<style>
  .courses-header-banner {
    position: relative;
    background: linear-gradient(rgba(16, 59, 119, 0.88), rgba(29, 92, 182, 0.8)),
                url('https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    padding: 85px 0 65px 0;
    color: #ffffff;
  }
  .card-category-box {
    border: 1px solid var(--cc-border);
    border-radius: 16px;
    background: #ffffff;
    overflow: hidden;
    transition: all 0.35s ease;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    height: 100%;
  }
  .card-category-box:hover {
    transform: translateY(-7px);
    box-shadow: 0 16px 30px rgba(29, 92, 182, 0.14) !important;
    border-color: #90caf9;
    color: inherit;
  }
  .card-img-wrapper { position: relative; height: 190px; overflow: hidden; }
  .card-img-wrapper img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
  .card-category-box:hover .card-img-wrapper img { transform: scale(1.08); }
  .cat-btn-action {
    border: 1.5px solid var(--cc-brand-blue);
    color: var(--cc-brand-blue);
    font-weight: 700;
    border-radius: 30px;
    padding: 9px 18px;
    font-size: 0.88rem;
    transition: all 0.3s ease;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }
  .card-category-box:hover .cat-btn-action { background-color: var(--cc-brand-blue); color: #ffffff; }
</style>
@endpush

@section('content')

@if($hero !== null)
<section class="courses-header-banner position-relative overflow-hidden text-center d-flex align-items-center" style="min-height: 280px;">
  @if(!empty($hero['image']))
  <img src="{{ media($hero['image']) }}" alt="{{ $hero['title'] ?? 'Courses' }}"
       class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="filter: brightness(0.28); z-index: 1;">
  @endif
  <div class="container py-4 position-relative" style="z-index: 2;" data-aos="fade-up">
    @if(!empty($hero['badge']))
    <span class="badge bg-white text-dark text-uppercase px-3 py-2 fw-bold mb-3 shadow-sm">
      <i class="fa-solid fa-layer-group text-primary me-1" style="color: var(--cc-brand-blue) !important;"></i> {{ $hero['badge'] }}
    </span>
    @endif
    <h1 class="display-5 fw-bold mb-2 text-white">{{ $hero['title'] ?? 'Courses' }}</h1>
    <p class="lead opacity-90 mb-0 fs-6 fs-md-5 text-white-50">{{ $hero['subtitle'] ?? '' }}</p>
  </div>
</section>
@endif

<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-lg-3">
    <div class="row g-4 justify-content-center">
      @forelse($categories as $i => $cat)
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 + $i * 50 }}">
        <a href="{{ route('courses.category', $cat) }}" class="card-category-box shadow-sm">
          <div class="card-img-wrapper">
            <img src="{{ media($cat->card_image) }}" alt="{{ $cat->name }}" loading="lazy">
            <span class="position-absolute top-0 end-0 m-3 badge bg-dark bg-opacity-75 text-white fw-bold px-3 py-2 rounded-pill small">
              @if($cat->card_badge_icon)<i class="{{ fa_icon($cat->card_badge_icon) }} me-1 text-warning"></i>@endif {{ $cat->badge_text }}
            </span>
          </div>
          <div class="p-4 pt-4 mt-2 d-flex flex-column flex-grow-1">
            <h4 class="fw-bold text-dark mb-2">{{ $cat->name }}</h4>
            <p class="text-secondary small mb-4 flex-grow-1">{{ $cat->card_description }}</p>
            <div class="cat-btn-action mt-auto">
              {{ $cat->card_button_text ?: 'View All Courses' }} <i class="fa-solid fa-arrow-right"></i>
            </div>
          </div>
        </a>
      </div>
      @empty
      <div class="col-12 text-center text-muted py-5">Courses will be published soon.</div>
      @endforelse
    </div>
  </div>
</section>

@endsection
