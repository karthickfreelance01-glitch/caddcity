@extends('admin.layouts.app')
@section('title', 'My Profile')

@section('content')
<form method="POST" action="{{ route('admin.profile.update') }}" class="card admin-card" style="max-width: 640px;">
  @csrf @method('PUT')
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Name</label>
      <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Email (login)</label>
      <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
    </div>
    <div class="col-12"><hr class="my-1"><p class="small text-muted mb-0">Change password (leave empty to keep the current one)</p></div>
    <div class="col-12">
      <label class="form-label small fw-semibold">Current password</label>
      <input type="password" name="current_password" class="form-control" autocomplete="current-password">
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">New password</label>
      <input type="password" name="password" class="form-control" autocomplete="new-password">
    </div>
    <div class="col-md-6">
      <label class="form-label small fw-semibold">Confirm new password</label>
      <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
    </div>
  </div>
  <div class="card-footer bg-white">
    <button class="btn btn-brand rounded-pill px-4 fw-bold"><i class="fa-solid fa-floppy-disk me-1"></i> Update Profile</button>
  </div>
</form>
@endsection
