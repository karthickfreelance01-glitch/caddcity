<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('partials.seo', ['seo' => $seo ?? \App\Support\Seo::make([])])

  @if(setting('favicon'))
    <link rel="icon" href="{{ media(setting('favicon')) }}">
  @endif

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800;900&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}" rel="stylesheet">
  @stack('styles')
</head>
<body>

@include('partials.topbar')
@include('partials.navbar')

<main>
  @yield('content')
</main>

@include('partials.footer')

<a href="{{ whatsapp_url(trim($__env->yieldContent('whatsapp_text')) ?: setting('whatsapp_float_message')) }}"
   class="whatsapp-float" target="_blank" rel="noopener" title="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 600, once: true });
</script>
@stack('scripts')
</body>
</html>
