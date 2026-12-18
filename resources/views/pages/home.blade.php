@extends('layouts.app')

@push('styles')
<style>
  .card-course {
    transition: all 0.3s ease;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
  }
  .card-course:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(29, 92, 182, 0.12) !important;
    border-color: #90caf9;
  }
  .card:hover .transition-zoom { transform: scale(1.05); }

  /* Seamless Infinite Scroller (list is rendered twice) */
  .stream-scroll-wrapper {
    overflow: hidden;
    width: 100%;
    position: relative;
    padding: 15px 0;
  }
  .stream-scroll-wrapper::before,
  .stream-scroll-wrapper::after {
    content: "";
    position: absolute;
    top: 0;
    width: 80px;
    height: 100%;
    z-index: 2;
    pointer-events: none;
  }
  .stream-scroll-wrapper::before { left: 0; background: linear-gradient(to right, #ffffff, rgba(255, 255, 255, 0)); }
  .stream-scroll-wrapper::after { right: 0; background: linear-gradient(to left, #ffffff, rgba(255, 255, 255, 0)); }
  .stream-scroll-track {
    display: flex;
    width: calc(360px * var(--stream-count) * 2);
    animation: scrollStream calc(4.8s * var(--stream-count)) linear infinite;
  }
  .stream-scroll-track:hover { animation-play-state: paused; }
  .stream-card-item {
    width: 336px;
    margin: 0 12px;
    flex-shrink: 0;
  }
  @keyframes scrollStream {
    0% { transform: translateX(0); }
    100% { transform: translateX(calc(-360px * var(--stream-count))); }
  }
</style>
@endpush

@section('content')

@php($hero = cms_section('home', 'hero'))
@if($hero !== null)
<div class="position-relative overflow-hidden" style="height: 70vh; min-height: 400px;">
  @if(!empty($hero['image']))
  <img src="{{ media($hero['image']) }}"
       class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
       alt="{{ $hero['title'] ?? '' }}"
       style="filter: brightness(0.35);">
  @endif

  <div class="position-relative w-100 h-100 d-flex align-items-center" style="z-index: 2;">
    <div class="container px-4 px-md-5">
      <div class="row">
        <div class="col-lg-10 col-md-11 text-start text-white">

          @if(!empty($hero['badge']))
          <span class="badge bg-white text-dark text-uppercase px-3 py-2 fw-bold mb-3 shadow-sm d-inline-block" data-aos="fade-down" data-aos-duration="800">
            <i class="fa-solid fa-location-dot me-1 text-primary" style="color: var(--cc-brand-blue) !important;"></i> {{ $hero['badge'] }}
          </span>
          @endif

          <h1 class="display-4 fw-bold lh-sm mb-3 text-white" data-aos="fade-up" data-aos-duration="1000">
            {{ $hero['title'] ?? '' }}
          </h1>

          @if(!empty($hero['subtitle']))
          <p class="lead mb-4 fw-normal text-white-50 fs-6 fs-md-5" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000" style="max-width: 780px;">
            {{ $hero['subtitle'] }}
          </p>
          @endif

          <div class="d-flex flex-wrap gap-3" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
            @if(!empty($hero['btn1_text']))
            <a href="{{ url($hero['btn1_link'] ?? '/courses') }}" class="btn btn-brand-blue rounded-pill px-4 py-2 fw-bold shadow-sm">
              <i class="fa-solid fa-layer-group me-1"></i> {{ $hero['btn1_text'] }}
            </a>
            @endif
            @if(!empty($hero['btn2_text']))
            <a href="{{ url($hero['btn2_link'] ?? '/about-us') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
              {{ $hero['btn2_text'] }}
            </a>
            @endif
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
@endif

@php($about = cms_section('home', 'about'))
@if($about !== null)
<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-4">
    <div class="row g-5 align-items-center">

      @if(!empty($about['image']))
      <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
        <div class="rounded-4 overflow-hidden shadow-lg border border-3 border-white">
          <img src="{{ media($about['image']) }}" class="img-fluid w-100 object-fit-cover" alt="{{ $about['title'] ?? '' }}" style="height: 380px;">
        </div>
      </div>
      @endif

      <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
        <h2 class="display-6 fw-bold mb-3 lh-sm text-brand-blue">{{ $about['title'] ?? '' }}</h2>
        <p class="text-secondary mb-4 leading-relaxed">{!! nl2br(e($about['text'] ?? '')) !!}</p>
        <div class="d-flex flex-wrap gap-3 align-items-center mt-4">
          @if(!empty($about['btn1_text']))
          <a href="{{ url($about['btn1_link'] ?? '/about-us') }}" class="btn btn-brand-blue rounded-pill px-4 py-2 fw-bold shadow-sm">{{ $about['btn1_text'] }}</a>
          @endif
          @if(!empty($about['btn2_text']))
          <a href="{{ url($about['btn2_link'] ?? '/contact-us') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold" style="border-color: var(--cc-brand-blue); color: var(--cc-brand-blue);">{{ $about['btn2_text'] }}</a>
          @endif
        </div>
      </div>

    </div>
  </div>
</section>
@endif

@php($streamsSec = cms_section('home', 'streams'))
@if($streamsSec !== null && $streams->count())
<section class="py-5 bg-white text-dark overflow-hidden">
  <div class="container-fluid px-0 py-4">

    <div class="text-center mb-4" data-aos="fade-up" data-aos-duration="800">
      <p class="text-brand-blue text-uppercase fw-bold mb-2 small tracking-wider">{{ $streamsSec['label'] ?? '' }}</p>
      <h2 class="display-6 fw-bold text-dark">{{ $streamsSec['title'] ?? '' }}</h2>
      <div class="mx-auto bg-brand-blue rounded mt-2" style="height: 3px; width: 60px;"></div>
    </div>

    <div class="stream-scroll-wrapper">
      <div class="stream-scroll-track" style="--stream-count: {{ $streams->count() }};">
        @foreach([1, 2] as $loopCopy)
          @foreach($streams as $stream)
          <div class="stream-card-item" @if($loopCopy === 2) aria-hidden="true" @endif>
            <div class="card h-100 border shadow-sm overflow-hidden rounded-4 card-course">
              <div class="overflow-hidden" style="height: 180px;">
                <img src="{{ media($stream->home_image ?: $stream->card_image) }}" class="card-img-top w-100 h-100 object-fit-cover" alt="{{ $stream->name }}" loading="lazy">
              </div>
              <div class="card-body p-4">
                @if($stream->home_label)
                  <span class="badge bg-primary bg-opacity-10 text-brand-blue fw-bold mb-2">{{ $stream->home_label }}</span>
                @endif
                <h5 class="fw-bold mb-2 text-dark">{{ $stream->name }}</h5>
                <p class="text-muted small mb-3">{{ $stream->home_description ?: $stream->card_description }}</p>
                <a href="{{ route('courses.category', $stream) }}" class="text-brand-blue fw-bold text-decoration-none small" @if($loopCopy === 2) tabindex="-1" @endif>
                  {{ $streamsSec['link_text'] ?? 'View Courses' }} <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          </div>
          @endforeach
        @endforeach
      </div>
    </div>
  </div>
</section>
@endif

@php($stats = cms_items('home', 'stats.items'))
@if(cms_section('home', 'stats') !== null && count($stats))
<section class="py-5 text-white position-relative" style="background: linear-gradient(135deg, var(--cc-brand-blue) 0%, var(--cc-brand-dark) 100%);">
  <div class="container py-3">
    <div class="row g-4 text-center justify-content-center">
      @foreach($stats as $i => $stat)
      <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="{{ $i * 100 }}" data-aos-duration="800">
        <h2 class="display-4 fw-bold mb-0 text-white">{{ $stat['value'] ?? '' }}</h2>
        <p class="text-white-50 small text-uppercase mb-0 mt-2">{{ $stat['label'] ?? '' }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@php($steps = cms_section('home', 'steps'))
@if($steps !== null && count(cms_items('home', 'steps.items')))
<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-4">
    <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
      <p class="text-brand-blue text-uppercase fw-bold mb-2 small tracking-wider">{{ $steps['label'] ?? '' }}</p>
      <h2 class="display-6 fw-bold text-dark">{{ $steps['title'] ?? '' }}</h2>
      <div class="mx-auto bg-brand-blue rounded mt-2" style="height: 3px; width: 60px;"></div>
    </div>

    <div class="row g-4 justify-content-center">
      @foreach(cms_items('home', 'steps.items') as $i => $step)
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i + 1) * 100 }}">
        <div class="card h-100 border-0 shadow-sm p-4 text-center rounded-4 bg-white card-course">
          <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3 mx-auto shadow-sm" style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: 800; background-color: var(--cc-brand-blue) !important;">
            {{ $step['number'] ?? str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
          </div>
          <h5 class="fw-bold text-dark mb-2">{{ $step['title'] ?? '' }}</h5>
          <p class="text-muted small mb-0">{{ $step['text'] ?? '' }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@php($tools = cms_section('home', 'tools'))
@if($tools !== null && count(cms_items('home', 'tools.items')))
<section class="py-5 bg-white">
  <div class="container py-4">
    <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
      <p class="text-brand-blue text-uppercase fw-bold mb-2 small tracking-wider">{{ $tools['label'] ?? '' }}</p>
      <h2 class="display-6 fw-bold text-dark">{{ $tools['title'] ?? '' }}</h2>
      <div class="mx-auto bg-brand-blue rounded mt-2" style="height: 3px; width: 60px;"></div>
    </div>

    <div class="row g-3 justify-content-center text-center">
      @foreach(cms_items('home', 'tools.items') as $i => $tool)
      <div class="col-6 col-md-4 col-lg-2" data-aos="zoom-in" data-aos-delay="{{ ($i + 1) * 50 }}">
        <div class="p-3 border rounded-3 bg-light shadow-sm h-100 d-flex flex-column align-items-center justify-content-center">
          <i class="{{ $tool['icon'] ?? 'fa-solid fa-gear' }} fs-2 text-primary mb-2" style="color: var(--cc-brand-blue) !important;"></i>
          <h6 class="fw-bold mb-0 text-dark small">{{ $tool['name'] ?? '' }}</h6>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@php($who = cms_section('home', 'who_join'))
@php($adv = cms_section('home', 'advantages'))
@if($who !== null || $adv !== null)
<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-4">
    <div class="row g-4 align-items-stretch justify-content-center">
      @if($who !== null)
      <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
        <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 bg-white h-100">
          <h4 class="fw-bold text-dark mb-4"><i class="{{ $who['icon'] ?? 'fa-solid fa-user-graduate' }} text-primary me-2" style="color: var(--cc-brand-blue) !important;"></i> {{ $who['title'] ?? '' }}</h4>
          <ul class="list-unstyled mb-0 text-secondary">
            @foreach(cms_items('home', 'who_join.items') as $item)
            <li class="{{ $loop->last ? '' : 'mb-3' }} d-flex align-items-start">
              <i class="fa-solid fa-check-circle text-primary fs-5 me-3 mt-1" style="color: var(--cc-brand-blue) !important;"></i>
              <div>
                <strong class="text-dark">{{ $item['title'] ?? '' }}</strong>
                <p class="small text-muted mb-0">{{ $item['text'] ?? '' }}</p>
              </div>
            </li>
            @endforeach
          </ul>
        </div>
      </div>
      @endif

      @if($adv !== null)
      <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900">
        <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 bg-white h-100">
          <h4 class="fw-bold text-dark mb-4"><i class="{{ $adv['icon'] ?? 'fa-solid fa-award' }} text-primary me-2" style="color: var(--cc-brand-blue) !important;"></i> {{ $adv['title'] ?? '' }}</h4>
          <div class="row g-3">
            @foreach(cms_items('home', 'advantages.items') as $item)
            <div class="col-sm-6">
              <div class="p-3 border rounded-3 bg-light h-100">
                <i class="{{ $item['icon'] ?? 'fa-solid fa-star' }} text-primary fs-4 mb-2" style="color: var(--cc-brand-blue) !important;"></i>
                <h6 class="fw-bold text-dark mb-1">{{ $item['title'] ?? '' }}</h6>
                <small class="text-muted">{{ $item['text'] ?? '' }}</small>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</section>
@endif

@endsection
