@extends('layouts.app')

@php
  $hero = cms_section('course', 'hero') ?? [];
  $labels = cms_section('course', 'labels') ?? [];
  $defaults = cms_section('course', 'defaults') ?? [];
  $waText = str_replace(['{course}', '{duration}'], [$course->title, $course->duration],
      $labels['whatsapp_message'] ?? 'Hello, I want more details & fee structure for the *{course}* ({duration}) course.');
@endphp

@section('whatsapp_text', $waText)

@push('styles')
<style>
  .detail-header-banner {
    background: linear-gradient(rgba(16, 59, 119, 0.9), rgba(29, 92, 182, 0.85)),
                url('https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    padding: 85px 0 65px 0;
    color: #ffffff;
  }
  .module-item {
    background: #ffffff;
    border: 1px solid var(--cc-border);
    border-radius: 12px;
    padding: 18px 20px;
    margin-bottom: 15px;
    transition: all 0.25s ease;
  }
  .module-item:hover {
    border-color: var(--cc-brand-blue);
    box-shadow: 0 6px 18px rgba(29, 92, 182, 0.08);
    transform: translateX(4px);
  }
  .sidebar-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--cc-border);
    box-shadow: 0 10px 25px rgba(29, 92, 182, 0.08);
    position: sticky;
    top: 90px;
  }
  .sidebar-card li strong { text-align: right; padding-left: 10px; }
</style>
@endpush

@section('content')

<section class="detail-header-banner position-relative overflow-hidden d-flex align-items-center" style="min-height: 290px;">
  <img src="{{ media($course->banner_image ?: ($hero['image'] ?? null), 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1920&q=80') }}"
       alt="{{ $course->title }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="filter: brightness(0.24); z-index: 1;">

  <div class="container py-4 position-relative" style="z-index: 2;" data-aos="fade-up">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
      <a href="{{ route('courses.category', $category) }}" class="btn btn-outline-light rounded-pill btn-sm px-3 py-1 fw-semibold shadow-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> {{ $hero['back_text'] ?? 'Back to Courses' }}
      </a>
      <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold shadow-sm">{{ $category->name }}</span>
    </div>
    <h1 class="display-5 fw-bold text-white mb-2">{{ $course->title }}</h1>
    <p class="lead opacity-90 text-light mb-0 fs-6">{{ $course->short_description }}</p>
  </div>
</section>

<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-lg-3">
    <div class="row g-5 align-items-start">

      <div class="col-lg-8" data-aos="fade-right">

        @if($course->full_description)
        <div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
          <h2 class="h4 fw-bold text-dark mb-3"><i class="fa-solid fa-circle-info me-2 text-primary" style="color: var(--cc-brand-blue) !important;"></i> {{ $labels['overview_title'] ?? 'Course Overview' }}</h2>
          <p class="text-secondary mb-0 leading-relaxed">{!! nl2br(e($course->full_description)) !!}</p>
        </div>
        @endif

        @if(!empty($course->modules))
        <div class="bg-white p-4 rounded-4 border shadow-sm mb-4">
          <h2 class="h4 fw-bold text-dark mb-4"><i class="fa-solid fa-list-check me-2 text-primary" style="color: var(--cc-brand-blue) !important;"></i> {{ $labels['syllabus_title'] ?? 'Detailed Curriculum & Syllabus Breakdown' }}</h2>
          @foreach($course->modules as $i => $m)
          <div class="module-item">
            <div class="d-flex align-items-center gap-2 mb-1">
              <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1 rounded" style="color: var(--cc-brand-blue) !important;">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
              <h3 class="h6 fw-bold text-dark mb-0">{{ $m['name'] ?? '' }}</h3>
            </div>
            <p class="small text-secondary mb-0 ps-4">{{ $m['description'] ?? '' }}</p>
          </div>
          @endforeach
        </div>
        @endif

        @if(!empty($course->outcomes))
        <div class="bg-white p-4 rounded-4 border shadow-sm">
          <h2 class="h4 fw-bold text-dark mb-3"><i class="fa-solid fa-trophy me-2 text-primary" style="color: var(--cc-brand-blue) !important;"></i> {{ $labels['outcomes_title'] ?? 'Career & Practical Outcomes' }}</h2>
          <ul class="list-unstyled mb-0">
            @foreach($course->outcomes as $o)
            <li class="mb-2 d-flex align-items-start small text-secondary">
              <i class="fa-solid fa-circle-check text-primary me-2 mt-1 fs-6" style="color: var(--cc-brand-blue) !important;"></i>
              <span>{{ $o }}</span>
            </li>
            @endforeach
          </ul>
        </div>
        @endif

      </div>

      <div class="col-lg-4" data-aos="fade-left">
        <div class="sidebar-card p-4">
          @if($course->image)
          <div class="rounded-3 overflow-hidden mb-3" style="height: 180px;">
            <img src="{{ media($course->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $course->title }}">
          </div>
          @endif

          <h5 class="fw-bold text-dark mb-3">{{ $course->title ?: ($labels['sidebar_title'] ?? 'Course Details') }}</h5>

          @php
            $rows = [
                ['fa-regular fa-clock', 'Duration', $course->duration],
                ['fa-solid fa-chalkboard-user', 'Training Mode', $course->training_mode ?: ($defaults['training_mode'] ?? null)],
                ['fa-solid fa-certificate', 'Certification', $course->certification ?: ($defaults['certification'] ?? null)],
                ['fa-solid fa-calendar-day', 'Batch Slots', $course->batch_slots ?: ($defaults['batch_slots'] ?? null)],
                ['fa-solid fa-location-dot', 'Location', $course->location ?: ($defaults['location'] ?? null)],
                ['fa-solid fa-indian-rupee-sign', 'Course Fee', $course->fee],
            ];
            $rows = array_values(array_filter($rows, fn ($r) => filled($r[2])));
          @endphp
          <ul class="list-unstyled small mb-4">
            @foreach($rows as $r)
            <li class="py-2 {{ $loop->last ? '' : 'border-bottom' }} d-flex justify-content-between">
              <span class="text-muted text-nowrap"><i class="{{ $r[0] }} me-2 text-primary" style="color: var(--cc-brand-blue) !important;"></i>{{ $r[1] }}</span>
              <strong class="text-dark">{{ $r[2] }}</strong>
            </li>
            @endforeach
          </ul>

          <a href="{{ whatsapp_url($waText) }}" target="_blank" rel="noopener" class="btn btn-brand-blue rounded-pill w-100 py-3 fw-bold shadow-sm mb-2 text-center">
            <i class="fa-brands fa-whatsapp me-2 fs-5"></i> {{ $labels['whatsapp_button'] ?? 'Enroll / Inquire on WhatsApp' }}
          </a>

          <a href="{{ route('enquiry', ['course' => $course->slug]) }}" class="btn btn-outline-secondary rounded-pill w-100 py-2 fw-semibold text-center small">
            <i class="fa-solid fa-pencil me-1"></i> {{ $labels['enquiry_button'] ?? 'Submit Online Enquiry' }}
          </a>
        </div>
      </div>

    </div>

    @if($related->count())
    <div class="mt-5 pt-2">
      <h3 class="h5 fw-bold text-dark mb-3">More in {{ $category->name }}</h3>
      <div class="row g-3">
        @foreach($related as $r)
        <div class="col-md-4">
          <a href="{{ route('courses.show', [$category, $r]) }}" class="d-flex gap-3 align-items-center bg-white border rounded-4 p-3 shadow-sm text-decoration-none h-100">
            <img src="{{ media($r->image) }}" alt="{{ $r->title }}" class="rounded-3 object-fit-cover flex-shrink-0" style="width: 70px; height: 60px;" loading="lazy">
            <div>
              <div class="fw-bold text-dark small">{{ $r->display_card_title }}</div>
              @if($r->duration)<small class="text-muted"><i class="fa-regular fa-clock me-1"></i>{{ $r->duration }}</small>@endif
            </div>
          </a>
        </div>
        @endforeach
      </div>
    </div>
    @endif

  </div>
</section>

@endsection
