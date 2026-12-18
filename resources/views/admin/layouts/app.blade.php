<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Dashboard') | {{ setting('site_name', 'CADD CITY') }} Admin</title>
  @if(setting('favicon'))<link rel="icon" href="{{ media(setting('favicon')) }}">@endif
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('css/admin.css') }}?v={{ @filemtime(public_path('css/admin.css')) }}" rel="stylesheet">
  @stack('styles')
</head>
<body>

<div class="admin-wrapper">
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <a href="{{ route('admin.dashboard') }}" class="text-decoration-none" title="{{ setting('site_name', 'CADD CITY') }}">
        <span class="brand-logo"><img src="{{ media(setting('logo'), 'images/logo.jpeg') }}" alt="{{ setting('site_name', 'CADD CITY') }}"></span>
      </a>
    </div>

    <nav class="sidebar-nav">
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>

      <div class="nav-label">Website</div>
      <a href="{{ route('admin.pages.index') }}" class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"><i class="fa-solid fa-file-pen"></i> Page Content</a>
      <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="fa-solid fa-folder-tree"></i> Course Categories</a>
      <a href="{{ route('admin.courses.index') }}" class="{{ request()->routeIs('admin.courses.*') ? 'active' : '' }}"><i class="fa-solid fa-book-open"></i> Courses</a>
      <a href="{{ route('admin.enquiries.index') }}" class="{{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
        <i class="fa-solid fa-inbox"></i> Enquiries
        @if(($newEnquiries ?? 0) > 0)<span class="badge bg-warning text-dark ms-auto">{{ $newEnquiries }}</span>@endif
      </a>

      <div class="nav-label">Configuration</div>
      <a href="{{ route('admin.seo.index') }}" class="{{ request()->routeIs('admin.seo.*') ? 'active' : '' }}"><i class="fa-solid fa-magnifying-glass-chart"></i> SEO</a>
      <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> Settings</a>
      <a href="{{ route('admin.profile.edit') }}" class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}"><i class="fa-solid fa-user-shield"></i> My Profile</a>
    </nav>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <button class="btn btn-light d-lg-none" type="button" onclick="document.getElementById('adminSidebar').classList.toggle('open')"><i class="fa-solid fa-bars"></i></button>
      <h1 class="h5 mb-0 fw-bold">@yield('title', 'Dashboard')</h1>
      <div class="ms-auto d-flex align-items-center gap-2">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Website</a>
        <form action="{{ route('admin.cache.clear') }}" method="POST" class="d-none d-md-block">
          @csrf
          <button class="btn btn-sm btn-outline-secondary rounded-pill" title="Clear cache"><i class="fa-solid fa-broom"></i></button>
        </form>
        <div class="dropdown">
          <button class="btn btn-sm btn-light rounded-pill dropdown-toggle" data-bs-toggle="dropdown"><i class="fa-solid fa-circle-user me-1"></i> {{ auth()->user()->name }}</button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i class="fa-solid fa-user me-2"></i>Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="{{ route('admin.logout') }}" method="POST">@csrf
                <button class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <main class="admin-content">
      @include('admin.partials.flash')
      @yield('content')
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/admin.js') }}?v={{ @filemtime(public_path('js/admin.js')) }}"></script>
@stack('scripts')
</body>
</html>
