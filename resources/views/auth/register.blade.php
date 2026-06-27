@extends('layouts.app')
@section('title', 'Register - Karunadu Hotel')
@section('content')
<section class="auth-section">
    <div class="auth-split">
        <div class="auth-left">
            <div class="auth-left-content">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Karunadu" class="auth-logo" onerror="this.style.display='none'">
                <h1 class="auth-left-title">Join<br><em>Karunadu</em></h1>
                <p class="auth-left-tagline">Create your account and experience royal Karnataka hospitality</p>
                <div class="auth-left-features">
                    <div class="auth-feature"><i class="fas fa-tag"></i><span>Exclusive member rates</span></div>
                    <div class="auth-feature"><i class="fas fa-history"></i><span>Booking history & tracking</span></div>
                    <div class="auth-feature"><i class="fas fa-bell"></i><span>Personalised notifications</span></div>
                    <div class="auth-feature"><i class="fas fa-gift"></i><span>Loyalty rewards program</span></div>
                </div>
            </div>
        </div>
        <div class="auth-right">
            <div class="auth-form-box">
                <div class="auth-form-header">
                    <h2>Create Account</h2>
                    <p>Join thousands of happy guests</p>
                </div>
                @if($errors->any())
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('register.submit') }}" class="auth-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating-custom">
                                <label>Full Name</label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-user input-icon"></i>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Your full name" value="{{ old('name') }}" required>
                                </div>
                                @error('name')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating-custom">
                                <label>Email Address</label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-envelope input-icon"></i>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        placeholder="your@email.com" value="{{ old('email') }}" required>
                                </div>
                                @error('email')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating-custom">
                                <label>Phone Number</label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-phone input-icon"></i>
                                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="+91 98765 43210" value="{{ old('phone') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating-custom">
                                <label>Password</label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Min 8 characters" required>
                                </div>
                                @error('password')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating-custom">
                                <label>Confirm Password</label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="auth-options mt-3">
                        <label class="custom-check">
                            <input type="checkbox" required>
                            <span class="checkmark"></span>
                            I agree to the <a href="#" class="auth-link">Terms & Conditions</a>
                        </label>
                    </div>
                    <button type="submit" class="btn-auth-submit mt-3">
                        <i class="fas fa-user-plus me-2"></i>Create Account
                    </button>
                </form>
                <div class="auth-switch mt-3">
                    <p>Already have an account? <a href="{{ route('login') }}" class="auth-link-bold">Sign In</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
