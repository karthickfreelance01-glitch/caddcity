@extends('layouts.app')

@section('whatsapp_text', 'Hello '.setting('site_name', 'CADD CITY').', I want to know details about your academy.')

@php($hero = cms_section('about', 'hero'))
@php($intro = cms_section('about', 'intro'))
@php($vm = cms_section('about', 'vision_mission'))
@php($modes = cms_section('about', 'modes'))
@php($why = cms_section('about', 'why'))

@push('styles')
<style>
  .about-header-banner {
    position: relative;
    background: linear-gradient(rgba(16, 59, 119, 0.88), rgba(29, 92, 182, 0.8)),
                url('{{ media($hero['image'] ?? null, 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=80') }}') center/cover no-repeat;
    padding: 85px 0 65px 0;
    color: #ffffff;
  }
  .card-custom {
    transition: all 0.3s ease;
    border-radius: 14px;
    border: 1px solid var(--cc-border);
    background: #ffffff;
  }
  .card-custom:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 28px rgba(29, 92, 182, 0.12) !important;
    border-color: #90caf9;
  }
  .card-custom:hover .transition-zoom { transform: scale(1.05); }
</style>
@endpush

@section('content')

@if($hero !== null)
<section class="about-header-banner text-center">
  <div class="container py-2" data-aos="fade-up">
    @if(!empty($hero['badge']))
    <span class="badge bg-white text-dark text-uppercase px-3 py-2 fw-bold mb-3 shadow-sm">
      <i class="fa-solid fa-circle-info text-primary me-1" style="color: var(--cc-brand-blue) !important;"></i> {{ $hero['badge'] }}
    </span>
    @endif
    <h1 class="display-5 fw-bold mb-2 text-white">{{ $hero['title'] ?? 'About Us' }}</h1><br>
    @if(!empty($hero['line1']))<p class="lead opacity-90 mb-0 fs-6 fs-md-5">{{ $hero['line1'] }}</p><br>@endif
    @if(!empty($hero['line2']))<p class="lead opacity-90 mb-0 fs-6 fs-md-5">{{ $hero['line2'] }}</p>@endif
  </div>
</section>
@endif

@if($intro !== null)
<section class="py-5 position-relative overflow-hidden" style="background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);">
  <div class="container py-lg-5">
    <div class="row g-5 align-items-center">

      <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
        <div class="position-relative pe-lg-4 pb-4">
          <div class="rounded-4 overflow-hidden shadow-lg border border-3 border-white position-relative">
            <img src="{{ media($intro['image'] ?? null) }}" class="img-fluid w-100 object-fit-cover transition-zoom"
                 alt="{{ $intro['image_caption'] ?? 'Training Lab' }}" style="min-height: 400px; max-height: 460px;">
            @if(!empty($intro['image_caption']))
            <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(16, 59, 119, 0.85), transparent);">
              <span class="text-white small fw-semibold"><i class="fa-solid fa-circle-check text-success me-1"></i> {{ $intro['image_caption'] }}</span>
            </div>
            @endif
          </div>

          @if(!empty($intro['float_title']))
          <div class="position-absolute top-0 start-0 translate-middle-y ms-3 p-3 bg-white rounded-4 shadow-lg border d-flex align-items-center gap-3"
               style="z-index: 3; border-color: rgba(29, 92, 182, 0.25) !important;" data-aos="zoom-in" data-aos-delay="200">
            <div class="p-3 bg-opacity-10 rounded-circle" style="background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
              <i class="fa-solid fa-award fs-3"></i>
            </div>
            <div>
              <h5 class="fw-bold text-dark mb-0">{{ $intro['float_title'] }}</h5>
              <small class="text-muted">{{ $intro['float_subtitle'] ?? '' }}</small>
            </div>
          </div>
          @endif
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900">
        <div class="ps-lg-3">
          @if(!empty($intro['pill']))
          <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill small fw-bold mb-3" style="background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
            <i class="fa-solid fa-compass-drafting"></i> {{ $intro['pill'] }}
          </div>
          @endif

          <h2 class="display-6 fw-bold mb-3 text-dark lh-sm">
            {!! str_replace("\n", '<br class="d-none d-md-block">', e(str_replace("\r", '', $intro['heading'] ?? ''))) !!}
          </h2>

          <p class="text-secondary leading-relaxed mb-4">{!! $intro['text'] ?? '' !!}</p>

          @if(count(cms_items('about', 'intro.features')))
          <div class="row g-3 mb-4">
            @foreach(cms_items('about', 'intro.features') as $f)
            <div class="col-sm-6">
              <div class="p-3 rounded-4 bg-white border shadow-sm h-100">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <i class="{{ $f['icon'] ?? 'fa-solid fa-check' }} text-brand-blue"></i>
                  <h6 class="fw-bold text-dark mb-0">{{ $f['title'] ?? '' }}</h6>
                </div>
                <p class="small text-muted mb-0">{{ $f['text'] ?? '' }}</p>
              </div>
            </div>
            @endforeach
          </div>
          @endif

          @if(!empty($intro['quote']))
          <div class="p-3 p-md-4 bg-white rounded-4 border-start border-4 shadow-sm" style="border-left-color: var(--cc-brand-blue) !important;">
            <div class="d-flex gap-3 align-items-center">
              <i class="fa-solid fa-quote-left fs-2 flex-shrink-0 opacity-50 text-brand-blue"></i>
              <p class="mb-0 fw-semibold text-dark small leading-relaxed">{{ $intro['quote'] }}</p>
            </div>
          </div>
          @endif
        </div>
      </div>

    </div>
  </div>
</section>
@endif

@if($vm !== null)
<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-lg-4">
    <div class="row g-5 align-items-center">

      <div class="col-lg-6">
        <div class="position-relative pe-4 pb-4 ms-2">
          @if(!empty($vm['image1']))
          <img src="{{ media($vm['image1']) }}" class="img-fluid rounded-4 shadow-lg object-fit-cover" alt="{{ $vm['vision_title'] ?? '' }}"
               style="height: 420px; width: 80%;" data-aos="fade-right" data-aos-duration="1000">
          @endif
          @if(!empty($vm['image2']))
          <div class="position-absolute bottom-0 end-0 p-2" style="width: 65%; z-index: 2;" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
            <img src="{{ media($vm['image2']) }}" class="img-fluid rounded-4 shadow-lg border border-4 border-white object-fit-cover" alt="{{ $vm['mission_title'] ?? '' }}" style="height: 290px; width: 100%;">
          </div>
          @endif
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
        <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 bg-white border-start border-4" style="border-left-color: var(--cc-brand-blue) !important;">
          <div class="d-flex align-items-center mb-2">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3" style="width: 45px; height: 45px; background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
              <i class="fa-solid fa-eye fs-5"></i>
            </div>
            <h4 class="fw-bold text-dark mb-0">{{ $vm['vision_title'] ?? 'Our Vision' }}</h4>
          </div>
          <p class="text-secondary small leading-relaxed mb-0 mt-2">{{ $vm['vision_text'] ?? '' }}</p>
        </div>

        <div class="card border-0 shadow-sm p-4 rounded-4 bg-white border-start border-4" style="border-left-color: var(--cc-brand-blue) !important;">
          <div class="d-flex align-items-center mb-2">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3" style="width: 45px; height: 45px; background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
              <i class="fa-solid fa-bullseye fs-5"></i>
            </div>
            <h4 class="fw-bold text-dark mb-0">{{ $vm['mission_title'] ?? 'Our Mission' }}</h4>
          </div>
          @if(!empty($vm['mission_intro']))
            <p class="text-muted small mb-2 mt-2">{{ $vm['mission_intro'] }}</p>
          @endif
          <ul class="list-unstyled mb-0 text-secondary small">
            @foreach(cms_lines('about', 'vision_mission.mission_points') as $point)
            <li class="{{ $loop->last ? '' : 'mb-2' }} d-flex align-items-center">
              <i class="fa-solid fa-circle-check text-brand-blue me-2 fs-6"></i> {{ $point }}
            </li>
            @endforeach
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>
@endif

@if($modes !== null && count(cms_items('about', 'modes.items')))
<section class="py-5 bg-white border-bottom">
  <div class="container py-2">
    <div class="text-center mb-5" data-aos="fade-up">
      @if(!empty($modes['badge']))
      <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill small mb-2" style="color: var(--cc-brand-blue) !important;">{{ $modes['badge'] }}</span>
      @endif
      <h2 class="display-6 fw-bold text-dark mb-2">{{ $modes['title'] ?? '' }}</h2>
      <p class="text-secondary small mb-0">{{ $modes['subtitle'] ?? '' }}</p>
    </div>

    <div class="row g-4 justify-content-center">
      @foreach(cms_items('about', 'modes.items') as $i => $mode)
      @php($color = $mode['badge_color'] ?? 'primary')
      <div class="col-lg-6 col-md-6" data-aos="{{ $i % 2 ? 'fade-left' : 'fade-right' }}">
        <div class="card h-100 p-4 border rounded-4 shadow-sm" style="border-color: #e2e8f0; transition: all 0.3s ease;">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="p-3 rounded-3" style="background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
              <i class="{{ $mode['icon'] ?? 'fa-solid fa-desktop' }} fs-3"></i>
            </div>
            <div>
              @if(!empty($mode['badge']))
              <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} fw-bold px-2 py-1 rounded-pill small" @if($color === 'primary') style="color: var(--cc-brand-blue) !important;" @endif>{{ $mode['badge'] }}</span>
              @endif
              <h5 class="fw-bold text-dark mb-0 mt-1">{{ $mode['title'] ?? '' }}</h5>
            </div>
          </div>
          <p class="text-secondary small mb-3">{{ $mode['text'] ?? '' }}</p>
          <ul class="list-unstyled small text-secondary mb-4">
            @foreach(cms_lines('about', "modes.items.$i.points") as $point)
            <li class="mb-2"><i class="fa-solid fa-circle-check text-primary me-2" style="color: var(--cc-brand-blue) !important;"></i> {{ $point }}</li>
            @endforeach
          </ul>
          @if(!empty($mode['footer_text']))
          <div class="mt-auto pt-2 border-top">
            <small class="text-muted"><i class="{{ $mode['footer_icon'] ?? 'fa-solid fa-circle-info' }} me-1"></i> {{ $mode['footer_text'] }}</small>
          </div>
          @endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@if($why !== null)
<section class="py-5 bg-white">
  <div class="container py-lg-4">
    <div class="text-center mb-5" data-aos="fade-up">
      <p class="text-brand-blue text-uppercase fw-bold mb-2 small tracking-wider">{{ $why['label'] ?? '' }}</p>
      <h2 class="display-6 fw-bold text-dark">{{ $why['title'] ?? '' }}</h2>
      <div class="mx-auto bg-brand-blue rounded mt-2" style="height: 3px; width: 60px;"></div>
    </div>

    @if(count(cms_items('about', 'why.cards')))
    <div class="row g-4 mb-5 justify-content-center">
      @foreach(cms_items('about', 'why.cards') as $i => $card)
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($i + 1) * 100 }}">
        <div class="card h-100 border-0 shadow-sm overflow-hidden card-custom">
          @if(!empty($card['image']))
          <div class="overflow-hidden position-relative" style="height: 200px;">
            <img src="{{ media($card['image']) }}" class="w-100 h-100 object-fit-cover transition-zoom" alt="{{ $card['title'] ?? '' }}" loading="lazy">
          </div>
          @endif
          <div class="card-body p-4 text-center">
            <h5 class="fw-bold text-dark mb-2">{{ $card['title'] ?? '' }}</h5>
            <p class="text-muted small mb-0">{{ $card['text'] ?? '' }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @endif

    @if(count(cms_items('about', 'why.features')))
    <div class="row g-4 mt-2 justify-content-center">
      @foreach(cms_items('about', 'why.features') as $i => $f)
      <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="{{ ($i + 1) * 100 }}">
        <div class="p-4 rounded-4 border bg-light h-100 text-center">
          <i class="{{ $f['icon'] ?? 'fa-solid fa-star' }} fs-2 text-brand-blue mb-3"></i>
          <h6 class="fw-bold text-dark mb-1">{{ $f['title'] ?? '' }}</h6>
          <p class="text-muted small mb-0">{{ $f['text'] ?? '' }}</p>
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>
@endif

@endsection
