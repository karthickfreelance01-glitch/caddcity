@if(setting('show_topbar', '1') === '1')
<div class="bg-brand-dark py-2 px-3 px-md-5 small d-none d-sm-block border-bottom border-white border-opacity-10">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <div class="text-truncate me-2 text-white">
      <i class="fa-solid fa-location-dot me-2 text-warning"></i> {{ setting('address_short') }}
    </div>
    <div class="d-flex gap-3 gap-md-4 flex-shrink-0 text-white">
      @if(setting('phone_landline'))
        <span><i class="fa-solid fa-phone me-1 text-warning"></i> <a href="{{ tel_url(setting('phone_landline')) }}" class="text-white text-decoration-none">{{ setting('phone_landline') }}</a></span>
      @endif
      @if(setting('phone_mobile'))
        <span><i class="fa-solid fa-mobile-screen-button me-1 text-warning"></i> <a href="{{ tel_url(setting('phone_mobile')) }}" class="text-white text-decoration-none">{{ setting('phone_mobile') }}</a></span>
      @endif
    </div>
  </div>
</div>
@endif
