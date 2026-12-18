@extends('layouts.app')

@php
  $hero = cms_section('contact', 'hero');
  $cards = cms_section('contact', 'cards') ?? [];
  $form = cms_section('contact', 'form');
  $assist = cms_section('contact', 'assist');
  $info = cms_section('contact', 'info');
@endphp

@push('styles')
<style>
  .contact-header-clean {
    background: linear-gradient(135deg, var(--cc-brand-dark) 0%, var(--cc-brand-blue) 100%);
    padding: 85px 0 65px 0;
    color: #ffffff;
  }
  .contact-card {
    border: 1px solid var(--cc-border);
    border-radius: 14px;
    background: #ffffff;
    transition: all 0.3s ease;
  }
  .contact-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(29, 92, 182, 0.08) !important;
    border-color: #90caf9;
  }
  .info-box-item {
    background: #ffffff;
    border: 1px solid var(--cc-border);
    border-radius: 12px;
    padding: 18px 20px;
    transition: all 0.3s ease;
  }
  .info-box-item:hover {
    border-color: var(--cc-brand-blue);
    box-shadow: 0 4px 12px rgba(29, 92, 182, 0.08);
  }
  .hp-field { position: absolute; left: -9999px; }
</style>
@endpush

@section('content')

@if($hero !== null)
<section class="contact-header-clean text-center">
  <div class="container py-2" data-aos="fade-up">
    @if(!empty($hero['badge']))
    <span class="badge bg-white text-dark text-uppercase px-3 py-2 fw-bold mb-3 shadow-sm">
      <i class="fa-solid fa-headset text-primary me-1" style="color: var(--cc-brand-blue) !important;"></i> {{ $hero['badge'] }}
    </span>
    @endif
    <h1 class="display-5 fw-bold mb-2 text-white">{{ $hero['title'] ?? 'Contact Us' }}</h1>
    <p class="lead opacity-90 mb-0 fs-6 fs-md-5">{{ $hero['subtitle'] ?? '' }}</p>
  </div>
</section>
@endif

<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-lg-4">

    <div class="row g-4 mb-5">
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 p-4 shadow-sm contact-card text-center">
          <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 mx-auto" style="width: 55px; height: 55px; background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
            <i class="fa-solid fa-location-dot fs-4"></i>
          </div>
          <h5 class="fw-bold text-dark mb-2">{{ $cards['campus_title'] ?? 'Our Campus' }}</h5>
          <p class="text-secondary small mb-0">{{ setting('address_full') }}</p>
        </div>
      </div>

      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 p-4 shadow-sm contact-card text-center">
          <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 mx-auto" style="width: 55px; height: 55px; background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
            <i class="fa-solid fa-phone-volume fs-4"></i>
          </div>
          <h5 class="fw-bold text-dark mb-2">{{ $cards['phone_title'] ?? 'Direct Phone Support' }}</h5>
          @if(setting('phone_mobile'))
          <p class="text-secondary small mb-1">
            Mobile: <a href="{{ tel_url(setting('phone_mobile')) }}" class="fw-bold text-decoration-none" style="color: var(--cc-brand-blue);">{{ setting('phone_mobile') }}</a>
          </p>
          @endif
          @if(setting('phone_landline'))
          <p class="text-secondary small mb-0">
            Landline: <a href="{{ tel_url(setting('phone_landline')) }}" class="text-dark fw-bold text-decoration-none">{{ setting('phone_landline') }}</a>
          </p>
          @endif
          @if(setting('email'))
          <p class="text-secondary small mb-0 mt-1">
            Email: <a href="mailto:{{ setting('email') }}" class="text-dark fw-bold text-decoration-none">{{ setting('email') }}</a>
          </p>
          @endif
        </div>
      </div>

      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 p-4 shadow-sm contact-card text-center">
          <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-3 mx-auto" style="width: 55px; height: 55px;">
            <i class="fa-brands fa-whatsapp fs-4"></i>
          </div>
          <h5 class="fw-bold text-dark mb-2">{{ $cards['whatsapp_title'] ?? 'WhatsApp Helpline' }}</h5>
          <p class="text-secondary small mb-2">{{ $cards['whatsapp_hours'] ?? setting('working_hours') }}</p>
          <div>
            <a href="{{ whatsapp_url($cards['whatsapp_message'] ?? null) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
              {{ $cards['whatsapp_button'] ?? 'Chat on WhatsApp' }}
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-5 align-items-stretch">

      @if($form !== null)
      <div class="col-lg-7" data-aos="fade-right" data-aos-duration="800">
        <div class="card border-0 shadow-sm p-4 p-md-5 rounded-4 bg-white h-100">
          <div class="mb-4">
            @if(!empty($form['badge']))
            <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-1 rounded-pill small mb-2" style="color: var(--cc-brand-blue) !important;">{{ $form['badge'] }}</span>
            @endif
            <h3 class="fw-bold text-dark mb-1">{{ $form['title'] ?? 'Send Us a Message' }}</h3>
            <p class="text-muted small mb-0">{{ $form['subtitle'] ?? '' }}</p>
          </div>

          @if(session('success'))
            <div class="alert alert-success small py-2">{{ session('success') }}</div>
          @endif

          <form action="{{ route('enquiry.store') }}" method="POST" data-ajax-enquiry data-whatsapp="{{ setting('enquiry_to_whatsapp', '1') }}" novalidate>
            @csrf
            <input type="hidden" name="type" value="contact">
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

            <div class="mb-3">
              <label class="form-label small fw-bold text-dark" for="cName">Full Name *</label>
              <input type="text" id="cName" name="name" class="form-control" placeholder="Enter your full name" required maxlength="120">
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-bold text-dark" for="cPhone">Phone Number *</label>
                <input type="tel" id="cPhone" name="phone" class="form-control" placeholder="10-digit mobile number" required maxlength="20">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-bold text-dark" for="cCourse">Interested Stream *</label>
                <select id="cCourse" name="stream" class="form-select" required>
                  <option value="" selected disabled>Select course stream...</option>
                  @foreach($categories as $i => $cat)
                    <option value="{{ $cat->name }}">{{ $i + 1 }}. {{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label small fw-bold text-dark" for="cMessage">Your Message / Query (Optional)</label>
              <textarea id="cMessage" name="message" class="form-control" rows="4" placeholder="Ask about batch timings, syllabus, or fee details..." maxlength="2000"></textarea>
            </div>

            <button type="submit" class="btn btn-brand-blue rounded-pill w-100 py-3 fw-bold shadow-sm">
              <i class="fa-solid fa-paper-plane me-2"></i> {{ $form['button_text'] ?? 'Submit Message' }}
            </button>
            <div class="form-alert d-none"></div>
          </form>
        </div>
      </div>
      @endif

      <div class="col-lg-5" data-aos="fade-left" data-aos-duration="800">
        <div class="d-flex flex-column gap-3 h-100 justify-content-between">

          @if($info !== null)
            @foreach(cms_items('contact', 'info.items') as $item)
            <div class="info-box-item shadow-sm">
              <div class="d-flex align-items-center gap-3 mb-2">
                <div class="p-2 rounded-3" style="background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
                  <i class="{{ $item['icon'] ?? 'fa-solid fa-circle-info' }} fs-5"></i>
                </div>
                <h6 class="fw-bold text-dark mb-0">{{ $item['title'] ?? '' }}</h6>
              </div>
              <p class="small text-muted mb-0">{{ $item['text'] ?? '' }}</p>
            </div>
            @endforeach
          @endif

          @if($assist !== null && setting('phone_mobile'))
          <div class="p-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, var(--cc-brand-dark), var(--cc-brand-blue));">
            <h6 class="fw-bold mb-1"><i class="fa-solid fa-phone-volume me-2"></i> {{ $assist['title'] ?? 'Need Immediate Assistance?' }}</h6>
            <p class="small text-light opacity-90 mb-3">{{ $assist['text'] ?? '' }}</p>
            <a href="{{ tel_url(setting('phone_mobile')) }}" class="btn btn-light rounded-pill btn-sm fw-bold px-4 py-2 text-dark">
              {{ $assist['button_text'] ?? 'Call' }} {{ setting('phone_mobile') }}
            </a>
          </div>
          @endif

        </div>
      </div>

    </div>

  </div>
</section>

@endsection

@push('scripts')
  @include('partials.form-script')
@endpush
