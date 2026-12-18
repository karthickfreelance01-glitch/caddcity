<nav class="navbar navbar-expand-lg sticky-top py-2 px-3 px-md-4 shadow-sm bg-white border-bottom">
  <div class="container-fluid align-items-center">

    <a class="navbar-brand py-0" href="{{ route('home') }}">
      <img src="{{ media(setting('logo'), 'images/logo.jpeg') }}" alt="{{ setting('site_name', 'CADD CITY') }} Logo">
    </a>

    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto my-3 my-lg-0 fw-semibold align-items-lg-center gap-lg-3">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link d-flex align-items-center {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}" id="coursesDropdown">
            Courses <i class="fa-solid fa-chevron-down ms-1 small d-lg-none" style="font-size: 0.75rem;"></i>
          </a>
          @if($menuCategories->count())
          <ul class="dropdown-menu border-0 shadow" aria-labelledby="coursesDropdown">
            @foreach($menuCategories as $menuCat)
              <li>
                <a class="dropdown-item" href="{{ route('courses.category', $menuCat) }}">
                  <i class="{{ fa_icon($menuCat->menu_icon, 'fa-solid fa-layer-group') }} me-2"></i>{{ $menuCat->menu_label ?: $menuCat->name }}
                </a>
              </li>
            @endforeach
          </ul>
          @endif
        </li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact Us</a></li>
      </ul>

      <div class="d-flex align-items-center mt-2 mt-lg-0">
        <a href="{{ route('enquiry') }}" class="btn btn-brand-blue rounded-pill px-4 py-2 shadow-sm text-center">
          <i class="fa-solid fa-pencil me-1"></i> {{ setting('enquiry_button_text', 'For Enquiry') }}
        </a>
      </div>
    </div>

  </div>
</nav>
