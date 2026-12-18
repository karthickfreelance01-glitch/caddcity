<footer class="bg-brand-dark text-white pt-5 pb-3 border-top border-3">
  <div class="container">
    <div class="row g-4 mb-4">

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
        <div class="footer-logo mb-3 shadow-sm">
          <img src="{{ media(setting('logo'), 'images/logo.jpeg') }}" alt="{{ setting('site_name', 'CADD CITY') }} Logo">
        </div>
        <p class="text-white opacity-75 small pe-lg-4 mb-3">{{ setting('footer_about') }}</p>
        @if(setting('tagline'))
          <p class="text-white fw-bold small mb-3">"{{ setting('tagline') }}"</p>
        @endif
        <div class="d-flex gap-2 footer-social">
          @foreach(['facebook_url' => 'fa-facebook-f', 'instagram_url' => 'fa-instagram', 'linkedin_url' => 'fa-linkedin-in', 'youtube_url' => 'fa-youtube'] as $key => $icon)
            @if(setting($key))
              <a href="{{ setting($key) }}" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm rounded-circle"><i class="fa-brands {{ $icon }}"></i></a>
            @endif
          @endforeach
          <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm rounded-circle"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>

      <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <h5 class="fw-bold text-white mb-3">Quick Links</h5>
        <div class="bg-primary rounded mb-3" style="height: 3px; width: 40px; background-color: var(--cc-brand-blue) !important;"></div>
        <ul class="list-unstyled small">
          <li class="mb-2"><a href="{{ route('home') }}" class="text-white opacity-75 text-decoration-none"><i class="fa-solid fa-angle-right me-2 text-warning"></i>Home</a></li>
          <li class="mb-2"><a href="{{ route('about') }}" class="text-white opacity-75 text-decoration-none"><i class="fa-solid fa-angle-right me-2 text-warning"></i>About Us</a></li>
          <li class="mb-2"><a href="{{ route('courses.index') }}" class="text-white opacity-75 text-decoration-none"><i class="fa-solid fa-angle-right me-2 text-warning"></i>All Courses</a></li>
          <li class="mb-2"><a href="{{ route('enquiry') }}" class="text-white opacity-75 text-decoration-none"><i class="fa-solid fa-angle-right me-2 text-warning"></i>Admission Enquiry</a></li>
          <li class="mb-2"><a href="{{ route('contact') }}" class="text-white opacity-75 text-decoration-none"><i class="fa-solid fa-angle-right me-2 text-warning"></i>Contact Us</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
        <h5 class="fw-bold text-white mb-3">{{ setting('campus_name', 'Our Center') }}</h5>
        <div class="bg-primary rounded mb-3" style="height: 3px; width: 40px; background-color: var(--cc-brand-blue) !important;"></div>
        <ul class="list-unstyled small text-white opacity-75">
          <li class="mb-3 d-flex align-items-start">
            <i class="fa-solid fa-location-dot me-3 text-warning mt-1 fs-6"></i>
            <span>{{ setting('address_full') }}</span>
          </li>
          @if(setting('phone_mobile'))
          <li class="mb-2 d-flex align-items-center">
            <i class="fa-solid fa-mobile-screen-button me-3 text-warning fs-6"></i>
            <a href="{{ tel_url(setting('phone_mobile')) }}" class="text-white text-decoration-none fw-bold">{{ setting('phone_mobile') }}</a>
          </li>
          @endif
          @if(setting('phone_landline'))
          <li class="mb-3 d-flex align-items-center">
            <i class="fa-solid fa-phone me-3 text-warning fs-6"></i>
            <a href="{{ tel_url(setting('phone_landline')) }}" class="text-white text-decoration-none">{{ setting('phone_landline') }}</a>
          </li>
          @endif
          @if(setting('email'))
          <li class="mb-3 d-flex align-items-center">
            <i class="fa-solid fa-envelope me-3 text-warning fs-6"></i>
            <a href="mailto:{{ setting('email') }}" class="text-white text-decoration-none">{{ setting('email') }}</a>
          </li>
          @endif
        </ul>
      </div>

      @if(setting('map_embed_url'))
      <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
        <div class="rounded-3 overflow-hidden shadow-sm border border-secondary border-opacity-25" style="height: 150px;">
          <iframe src="{{ setting('map_embed_url') }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Location map"></iframe>
        </div>
      </div>
      @endif

    </div>

    <hr class="my-4 border-white opacity-10">

    <div class="row align-items-center small text-white opacity-75">
      <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
        <p class="mb-0">{{ str_replace('{year}', date('Y'), setting('copyright', '© {year} CADD CITY. All Rights Reserved.')) }}</p>
      </div>
      <div class="col-md-6 text-center text-md-end">
        <span>{{ setting('footer_location') }}</span>
      </div>
    </div>

  </div>
</footer>
