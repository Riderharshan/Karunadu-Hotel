@extends('layouts.app')
@section('title', 'Login - Karunadu Hotel')
@section('content')
<section class="auth-section">
    <div class="auth-split">
        <div class="auth-left">
            <div class="auth-left-content">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Karunadu" class="auth-logo" onerror="this.style.display='none'">
                <h1 class="auth-left-title">Karunadu<br><em>Hotel</em></h1>
                <p class="auth-left-tagline">Where Karnataka's Royal Heritage Meets Modern Luxury</p>
                <div class="auth-left-features">
                    <div class="auth-feature"><i class="fas fa-star"></i><span>5-Star Luxury Experience</span></div>
                    <div class="auth-feature"><i class="fas fa-shield-alt"></i><span>Secure & Private</span></div>
                    <div class="auth-feature"><i class="fas fa-concierge-bell"></i><span>24/7 Concierge</span></div>
                </div>
            </div>
        </div>
        <div class="auth-right">
            <div class="auth-form-box">
                <div class="auth-form-header">
                    <h2>Welcome Back</h2>
                    <p>Sign in to your Karunadu account</p>
                </div>
                @if($errors->any())
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
                    @csrf
                    <div class="form-floating-custom">
                        <label>Email Address</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                placeholder="your@email.com" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>
                    <div class="form-floating-custom">
                        <label>Password</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" id="passwordInput"
                                class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="auth-options">
                        <label class="custom-check">
                            <input type="checkbox" name="remember">
                            <span class="checkmark"></span>
                            Remember me
                        </label>
                        <a href="{{ route('password.request') }}" class="auth-link">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn-auth-submit">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                    </button>
                </form>
                <div class="auth-divider"><span>or</span></div>
                <div class="auth-switch">
                    <p>Don't have an account? <a href="{{ route('register') }}" class="auth-link-bold">Register Now</a></p>
                </div>
                
            </div>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endpush
