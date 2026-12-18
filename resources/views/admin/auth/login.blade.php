<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Login | {{ setting('site_name', 'CADD CITY') }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="login-page">
  <div class="login-card">
    <div class="text-center mb-4">
      <div class="login-logo mx-auto mb-3"><img src="{{ media(setting('logo'), 'images/logo.jpeg') }}" alt="logo"></div>
      <h1 class="h4 fw-bold mb-1">Admin Panel</h1>
      <p class="text-muted small mb-0">Sign in to manage the website</p>
    </div>

    @if($errors->any())
      <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label small fw-semibold" for="email">Email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
          <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold" for="password">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
          <input type="password" name="password" id="password" class="form-control" required>
        </div>
      </div>
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label small" for="remember">Remember me</label>
      </div>
      <button class="btn btn-brand w-100 py-2 fw-bold rounded-pill"><i class="fa-solid fa-right-to-bracket me-1"></i> Login</button>
    </form>
    <div class="text-center mt-4"><a href="{{ route('home') }}" class="small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Back to website</a></div>
  </div>
</body>
</html>
