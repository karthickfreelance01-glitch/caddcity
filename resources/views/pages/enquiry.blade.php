@extends('layouts.app')

@php
  $hero = cms_section('enquiry', 'hero');
  $form = cms_section('enquiry', 'form') ?? [];
  $info = cms_section('enquiry', 'info');
  $helpline = cms_section('enquiry', 'helpline');
  $qualifications = cms_lines('enquiry', 'form.qualifications');
  $batches = cms_lines('enquiry', 'form.batches');

  // Stream -> programs map for the dependent dropdown
  $programMap = $categories->mapWithKeys(fn ($c) => [$c->name => $c->activeCourses->map(fn ($x) => $x->display_card_title)->values()]);

  // Pre-select when coming from a course page (?course=slug)
  $preStream = null; $preCourse = null;
  if ($selectedCourse) {
      foreach ($categories as $c) {
          $found = $c->activeCourses->firstWhere('slug', $selectedCourse);
          if ($found) { $preStream = $c->name; $preCourse = $found->display_card_title; break; }
      }
  }
@endphp

@push('styles')
<style>
  .enquiry-header-banner {
    position: relative;
    background: linear-gradient(rgba(16, 59, 119, 0.88), rgba(29, 92, 182, 0.82)),
                url('{{ media($hero['image'] ?? null, 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1600&q=80') }}') center/cover no-repeat;
    padding: 85px 0 65px 0;
    color: #ffffff;
  }
  .form-box {
    border: 1px solid var(--cc-border);
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 15px 35px rgba(29, 92, 182, 0.08);
  }
  .form-box .form-label {
    font-weight: 600;
    font-size: 0.88rem;
    color: #1e293b;
    margin-bottom: 6px;
  }
  .info-card {
    border-radius: 14px;
    border: 1px solid var(--cc-border);
    background: #ffffff;
    transition: all 0.3s ease;
  }
  .info-card:hover {
    border-color: var(--cc-brand-blue);
    box-shadow: 0 8px 20px rgba(29, 92, 182, 0.08);
  }
  .hp-field { position: absolute; left: -9999px; }
</style>
@endpush

@section('content')

@if($hero !== null)
<section class="enquiry-header-banner text-center">
  <div class="container py-2" data-aos="fade-up">
    @if(!empty($hero['badge']))
    <span class="badge bg-white text-dark text-uppercase px-3 py-2 fw-bold mb-3 shadow-sm">
      <i class="fa-solid fa-graduation-cap text-primary me-1" style="color: var(--cc-brand-blue) !important;"></i> {{ $hero['badge'] }}
    </span>
    @endif
    <h1 class="display-5 fw-bold mb-2 text-white">{{ $hero['title'] ?? 'Course Enquiry' }}</h1>
    <p class="lead opacity-90 mb-0 fs-6 fs-md-5">{{ $hero['subtitle'] ?? '' }}</p>
  </div>
</section>
@endif

<section class="py-5" style="background-color: var(--cc-bg-light);">
  <div class="container py-lg-4">
    <div class="row g-5 align-items-start">

      <div class="col-lg-7" data-aos="fade-right" data-aos-duration="800">
        <div class="form-box p-4 p-md-5 bg-white">
          <div class="mb-4">
            @if(!empty($form['badge']))
            <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-1 rounded-pill small mb-2" style="color: var(--cc-brand-blue) !important;">{{ $form['badge'] }}</span>
            @endif
            <h3 class="fw-bold text-dark mb-1">{{ $form['title'] ?? 'Student Enquiry Form' }}</h3>
            <p class="text-muted small mb-0">{{ $form['subtitle'] ?? '' }}</p>
          </div>

          @if(session('success'))
            <div class="alert alert-success small py-2">{{ session('success') }}</div>
          @endif

          <form id="enquiryForm" action="{{ route('enquiry.store') }}" method="POST" data-ajax-enquiry data-whatsapp="{{ setting('enquiry_to_whatsapp', '1') }}" novalidate>
            @csrf
            <input type="hidden" name="type" value="enquiry">
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label" for="eqName">Full Name *</label>
                <input type="text" id="eqName" name="name" class="form-control" placeholder="Enter your full name" required maxlength="120">
              </div>
              <div class="col-md-6">
                <label class="form-label" for="eqPhone">Phone Number *</label>
                <input type="tel" id="eqPhone" name="phone" class="form-control" placeholder="10-digit mobile number" required maxlength="20">
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label" for="eqQual">Qualification / Department</label>
                <select id="eqQual" name="qualification" class="form-select">
                  <option value="" selected disabled>Choose qualification...</option>
                  @foreach($qualifications as $q)
                    <option value="{{ $q }}">{{ $q }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="eqBatch">Preferred Batch Timing</label>
                <select id="eqBatch" name="batch" class="form-select">
                  <option value="" selected disabled>Choose batch slot...</option>
                  @foreach($batches as $b)
                    <option value="{{ $b }}">{{ $b }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label" for="eqStream">Training Stream / Domain *</label>
                <select id="eqStream" name="stream" class="form-select" required>
                  <option value="" {{ $preStream ? '' : 'selected' }} disabled>Select training stream...</option>
                  @foreach($categories as $i => $cat)
                    <option value="{{ $cat->name }}" {{ $preStream === $cat->name ? 'selected' : '' }}>{{ $i + 1 }}. {{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="eqSoftware">Specific Software Program *</label>
                <select id="eqSoftware" name="course" class="form-select" required>
                  <option value="" selected disabled>Select stream first...</option>
                </select>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label" for="eqMessage">Additional Query / Questions (Optional)</label>
              <textarea id="eqMessage" name="message" class="form-control" rows="3" placeholder="Ask about fees, certification, demo classes, or starting dates..." maxlength="2000"></textarea>
            </div>

            <button type="submit" class="btn btn-brand-blue rounded-pill w-100 py-3 fw-bold shadow-sm">
              <i class="fa-brands fa-whatsapp me-2 fs-5"></i> {{ $form['button_text'] ?? 'Submit Enquiry' }}
            </button>

            @if(!empty($form['note']))
            <p class="text-center text-muted small mt-2 mb-0">
              <i class="fa-solid fa-lock text-success me-1"></i> {{ $form['note'] }}
            </p>
            @endif
            <div class="form-alert d-none"></div>
          </form>
        </div>
      </div>

      <div class="col-lg-5" data-aos="fade-left" data-aos-duration="800">
        <div class="d-flex flex-column gap-3">

          @if($info !== null)
            @foreach(cms_items('enquiry', 'info.items') as $item)
            <div class="info-card p-4 shadow-sm">
              <div class="d-flex align-items-center gap-3 mb-2">
                <div class="p-3 rounded-circle" style="background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
                  <i class="{{ $item['icon'] ?? 'fa-solid fa-circle-info' }} fs-4"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-dark mb-0">{{ $item['title'] ?? '' }}</h6>
                  @if(!empty($item['subtitle']))<small class="text-muted">{{ $item['subtitle'] }}</small>@endif
                </div>
              </div>
              <p class="small text-secondary mb-0">{{ $item['text'] ?? '' }}</p>
            </div>
            @endforeach
          @endif

          @if($helpline !== null)
          <div class="info-card p-4 shadow-sm">
            <div class="d-flex align-items-center gap-3 mb-2">
              <div class="p-3 rounded-circle" style="background-color: rgba(29, 92, 182, 0.1); color: var(--cc-brand-blue);">
                <i class="fa-solid fa-phone-volume fs-4"></i>
              </div>
              <div>
                <h6 class="fw-bold text-dark mb-0">{{ $helpline['title'] ?? 'Direct Helpline' }}</h6>
                <small class="text-muted">{{ $helpline['subtitle'] ?? setting('working_hours') }}</small>
              </div>
            </div>
            <p class="small text-secondary mb-2">{{ $helpline['text'] ?? '' }}</p>
            <div class="d-flex flex-column gap-1">
              @if(setting('phone_mobile'))
                <a href="{{ tel_url(setting('phone_mobile')) }}" class="text-decoration-none fw-bold" style="color: var(--cc-brand-blue);"><i class="fa-solid fa-mobile-screen-button me-2"></i>{{ setting('phone_mobile') }}</a>
              @endif
              @if(setting('phone_landline'))
                <a href="{{ tel_url(setting('phone_landline')) }}" class="text-decoration-none fw-bold text-dark"><i class="fa-solid fa-phone me-2"></i>{{ setting('phone_landline') }}</a>
              @endif
            </div>
          </div>
          @endif

        </div>
      </div>

    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
  const programMap = @json($programMap);
  const preCourse = @json($preCourse);
  const streamSel = document.getElementById('eqStream');
  const softwareSel = document.getElementById('eqSoftware');

  function updateCourseList(selectValue) {
    softwareSel.innerHTML = '<option value="" selected disabled>Choose specific software...</option>';
    (programMap[streamSel.value] || []).forEach(function (name) {
      const opt = document.createElement('option');
      opt.value = name;
      opt.textContent = name;
      if (selectValue && selectValue === name) opt.selected = true;
      softwareSel.appendChild(opt);
    });
  }

  streamSel.addEventListener('change', function () { updateCourseList(); });
  document.getElementById('enquiryForm').addEventListener('enquiry:reset', function () {
    softwareSel.innerHTML = '<option value="" selected disabled>Select stream first...</option>';
  });
  if (streamSel.value) updateCourseList(preCourse);
</script>
@include('partials.form-script')
@endpush
