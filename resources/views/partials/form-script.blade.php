{{-- Submits contact / enquiry forms with fetch: saves to the database and shows a centered thank-you popup. --}}
@php
  $popup = cms_section('enquiry', 'popup') ?: [];
  $popupTitle = $popup['title'] ?? 'Thank you, {name}!';
  $popupSteps = cms_lines('enquiry', 'popup.steps') ?: [
      'Our counselor will call you on {phone} within 24 hours',
      'You will receive the syllabus, batch timings & fee details',
      'Visit our campus for a free demo class',
  ];
  $flash = session('enquiry_popup', []);
@endphp

<div class="modal fade" id="enquirySuccessModal" tabindex="-1" aria-labelledby="enquirySuccessTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content enquiry-success-modal">

      <div class="esm-header">
        <button type="button" class="btn-close btn-close-white esm-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="esm-icon"><i class="fa-solid fa-check"></i></div>
      </div>

      <div class="esm-body text-center">
        <h4 class="fw-bold text-dark mb-1" id="enquirySuccessTitle" data-template="{{ $popupTitle }}">{{ str_replace('{name}', $flash['name'] ?? '', $popupTitle) }}</h4>
        <p class="text-secondary mb-3" id="enquirySuccessText">{{ session('success') }}</p>

        <div class="esm-ref mb-4" id="enquiryRefWrap" @if(empty($flash['reference'])) hidden @endif>
          <i class="fa-solid fa-hashtag me-1"></i> Reference No: <strong id="enquiryRef">{{ $flash['reference'] ?? '' }}</strong>
        </div>

        @if(count($popupSteps))
        <div class="esm-steps text-start mb-4">
          <div class="esm-steps-title">{{ $popup['steps_title'] ?? 'What happens next' }}</div>
          <ol class="list-unstyled mb-0">
            @foreach($popupSteps as $i => $step)
              <li>
                <span class="esm-step-no">{{ $i + 1 }}</span>
                <span class="esm-step-text" data-template="{{ $step }}">{{ str_replace('{phone}', $flash['phone'] ?? 'your number', $step) }}</span>
              </li>
            @endforeach
          </ol>
        </div>
        @endif

        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
          @if(!empty($popup['secondary_button'] ?? 'Explore Courses'))
            <a href="{{ url($popup['secondary_link'] ?? '/courses') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
              {{ $popup['secondary_button'] ?? 'Explore Courses' }}
            </a>
          @endif
          <button type="button" class="btn btn-brand-blue rounded-pill px-5 py-2" data-bs-dismiss="modal">
            {{ $popup['primary_button'] ?? 'Done' }}
          </button>
        </div>

        @if(setting('phone_mobile'))
        <p class="small text-muted mt-4 mb-0">
          {{ $popup['help_text'] ?? 'Need urgent help? Call' }}
          <a href="{{ tel_url(setting('phone_mobile')) }}" class="fw-bold text-decoration-none text-brand-blue">{{ setting('phone_mobile') }}</a>
        </p>
        @endif
      </div>

    </div>
  </div>
</div>

<style>
  .enquiry-success-modal {
    border: 0;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(16, 59, 119, 0.25);
  }
  .esm-header {
    position: relative;
    height: 96px;
    background: linear-gradient(135deg, var(--cc-brand-dark) 0%, var(--cc-brand-blue) 100%);
  }
  .esm-close {
    position: absolute;
    top: 14px;
    right: 14px;
    opacity: 0.8;
  }
  .esm-icon {
    position: absolute;
    left: 50%;
    bottom: -38px;
    transform: translateX(-50%);
    width: 76px;
    height: 76px;
    border-radius: 50%;
    background: #ffffff;
    color: #198754;
    font-size: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 0 6px rgba(255, 255, 255, 0.35), 0 10px 25px rgba(0, 0, 0, 0.15);
  }
  .modal.show .esm-icon i { animation: esmPop 0.45s ease 0.15s both; }
  @keyframes esmPop {
    0% { transform: scale(0); }
    70% { transform: scale(1.2); }
    100% { transform: scale(1); }
  }
  .esm-body { padding: 54px 32px 28px; }
  .esm-ref {
    display: inline-block;
    background: #f0f6ff;
    color: var(--cc-brand-blue);
    border: 1px dashed rgba(29, 92, 182, 0.35);
    border-radius: 30px;
    padding: 6px 16px;
    font-size: 0.85rem;
  }
  .esm-steps {
    background: var(--cc-bg-light);
    border: 1px solid var(--cc-border);
    border-radius: 14px;
    padding: 16px 18px;
  }
  .esm-steps-title {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--cc-brand-dark);
    margin-bottom: 10px;
  }
  .esm-steps li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.88rem;
    color: #475569;
    margin-bottom: 8px;
  }
  .esm-steps li:last-child { margin-bottom: 0; }
  .esm-step-no {
    flex-shrink: 0;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: var(--cc-brand-blue);
    color: #fff;
    font-size: 0.72rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 1px;
  }
  @media (max-width: 575.98px) {
    .esm-body { padding: 50px 20px 24px; }
  }
</style>

<script>
(function () {
  var modalEl = document.getElementById('enquirySuccessModal');

  function fill(data) {
    data = data || {};
    var title = document.getElementById('enquirySuccessTitle');
    var name = (data.name || '').trim();
    title.textContent = title.dataset.template.replace('{name}', name).replace(/,\s*!/, '!').replace(/\s+!/, '!');
    if (data.message) document.getElementById('enquirySuccessText').textContent = data.message;
    var refWrap = document.getElementById('enquiryRefWrap');
    if (data.reference) {
      document.getElementById('enquiryRef').textContent = data.reference;
      refWrap.hidden = false;
    } else {
      refWrap.hidden = true;
    }
    modalEl.querySelectorAll('.esm-step-text').forEach(function (el) {
      el.textContent = el.dataset.template.replace('{phone}', data.phone || 'your number');
    });
  }

  function showSuccess(data) {
    if (data) fill(data);
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }

  // Shown after a normal (non-JavaScript) form post too
  @if(session('success'))
    showSuccess(@json(['message' => session('success')] + $flash));
  @endif

  document.querySelectorAll('form[data-ajax-enquiry]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = form.querySelector('[type=submit]');
      var btnHtml = btn.innerHTML;
      var alertBox = form.querySelector('.form-alert');

      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Submitting...';
      alertBox.className = 'form-alert d-none';
      form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });

      function done() { btn.disabled = false; btn.innerHTML = btnHtml; }

      fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form)
      })
      .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
      .then(function (r) {
        done();
        if (!r.ok) {
          var errors = r.data.errors || {};
          Object.keys(errors).forEach(function (k) {
            var el = form.querySelector('[name="' + k + '"]');
            if (el) el.classList.add('is-invalid');
          });
          var first = Object.values(errors)[0];
          alertBox.textContent = (first && first[0]) || r.data.message || 'Please check the form and try again.';
          alertBox.className = 'form-alert alert alert-danger small py-2 mt-3 mb-0';
          return;
        }
        form.reset();
        form.dispatchEvent(new Event('enquiry:reset'));
        showSuccess(r.data);
      })
      .catch(function () {
        done();
        alertBox.textContent = 'Something went wrong. Please call us directly.';
        alertBox.className = 'form-alert alert alert-danger small py-2 mt-3 mb-0';
      });
    });
  });
})();
</script>
