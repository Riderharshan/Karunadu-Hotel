<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password - Karunadu Hotel</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=Josefin+Sans:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
<div class="auth-wrapper">
  <div class="auth-panel-left d-none d-lg-flex">
    <div class="auth-panel-bg" style="background-image:url('{{ asset('assets/images/hero-2.jpg') }}');"></div>
    <div class="auth-panel-overlay"></div>
    <div class="auth-panel-content">
      <a href="{{ route('home') }}" class="auth-logo"><span>Karunadu Hotel</span></a>
      <div class="auth-panel-text">
        <h2>Reset Your <em>Password</em></h2>
        <p>No worries! Enter your email and we'll send you a link to reset your password.</p>
      </div>
    </div>
  </div>
  <div class="auth-panel-right">
    <div class="auth-form-wrap">
      <a href="{{ route('login') }}" class="auth-back"><i class="fas fa-arrow-left me-2"></i>Back to Login</a>
      <h1 class="auth-title">Forgot Password</h1>
      <p class="auth-subtitle">Enter your email address to receive a reset link</p>
      @if(session('success'))<div class="alert alert-success mb-4"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>@endif
      <form action="{{ route('password.email') }}" method="POST" class="auth-form">
        @csrf
        <div class="form-group-auth">
          <label class="auth-label">Email Address</label>
          <div class="auth-input-wrap">
            <i class="fas fa-envelope auth-input-icon"></i>
            <input type="email" name="email" class="auth-input @error('email') is-invalid @enderror" placeholder="your@email.com" value="{{ old('email') }}" required>
          </div>
          @error('email')<div class="text-danger" style="font-size:.8rem;margin-top:6px;">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn-auth-submit"><i class="fas fa-paper-plane me-2"></i>Send Reset Link</button>
      </form>
      <p class="auth-switch" style="margin-top:24px;">Remember your password? <a href="{{ route('login') }}">Sign In</a></p>
    </div>
  </div>
</div>
</body>
</html>
