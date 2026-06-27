<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Karunadu Hotel - Luxury Karnataka Experience')</title>
    <meta name="description" content="@yield('meta_description', 'Experience the royal hospitality of Karnataka at Karunadu Hotel. Luxury rooms, authentic cuisine, and world-class amenities.')">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Josefin+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Swiper.js -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>

<!-- Preloader -->
<div id="preloader">
    <div class="preloader-inner">
        <div class="preloader-logo">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Karunadu Logo" class="preloader-logo-img" onerror="this.style.display='none'">
        </div>
        <div class="preloader-bar"></div>
    </div>
</div>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container-xl">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Karunadu Hotel" class="nav-logo" onerror="this.style.display='none'">
            <span class="brand-text">
                <span class="brand-name">Karunadu</span>
                <span class="brand-tagline">Luxury Hotel</span>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="hamburger-icon">
                <span></span><span></span><span></span>
            </span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rooms*') ? 'active' : '' }}" href="{{ route('rooms') }}">Rooms</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('restaurant') ? 'active' : '' }}" href="{{ route('restaurant') }}">Restaurant</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a>
                </li>
            </ul>

            <div class="navbar-actions d-flex align-items-center gap-3">
                @auth
                    <div class="notification-bell position-relative">
                        <button class="btn-icon" id="notifBell">
                            <i class="fas fa-bell"></i>
                            @if(auth()->user()->unread_notifications_count > 0)
                                <span class="notif-badge" id="notifBadge">{{ auth()->user()->unread_notifications_count }}</span>
                            @endif
                        </button>
                        <!-- Web Notification Dropdown -->
                        <div class="web-notif-panel" id="webNotifPanel" style="display:none;">
                            <div class="web-notif-header">
                                <strong>Notifications</strong>
                                <button type="button" class="btn-mark-all" id="markAllWebNotifsRead">Mark all as read</button>
                            </div>
                            <div class="web-notif-body" id="webNotifList">
                                <div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Loading...</div>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown user-menu">
                        <button class="btn-user dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="user-avatar">
                            <span class="user-name d-none d-lg-inline">{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end user-dropdown">
                            <li class="dropdown-header">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>{{ ucfirst(auth()->user()->role) }}</small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('bookings.history') }}"><i class="fas fa-calendar me-2"></i>My Bookings</a></li>
                            @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Admin Panel</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-nav-login">Login</a>
                    <a href="{{ route('register') }}" class="btn-nav-book">Book Now</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success'))
    <div class="alert-toast alert-toast-success" id="flashToast">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button class="toast-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
@endif
@if(session('error'))
    <div class="alert-toast alert-toast-error" id="flashToast">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button class="toast-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
@endif

<!-- Main Content -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="site-footer">
    <div class="footer-top">
        <div class="container-xl">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-brand">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Karunadu" class="footer-logo" onerror="this.style.display='none'">
                        <h3 class="footer-name">Karunadu Hotel</h3>
                        <p class="footer-tagline">Where Karnataka's Royal Heritage Meets Modern Luxury</p>
                        <p class="footer-desc">Experience the grandeur of Karnataka in the heart of luxury. Our hotel combines traditional Kannada hospitality with world-class amenities for an unforgettable stay.</p>
                        <div class="social-links mt-4">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-tripadvisor"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('rooms') }}">Our Rooms</a></li>
                        <li><a href="{{ route('restaurant') }}">Restaurant</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-title">Guest Services</h5>
                    <ul class="footer-links">
                        <li><a href="#">Spa & Wellness</a></li>
                        <li><a href="#">Swimming Pool</a></li>
                        <li><a href="#">Gym & Fitness</a></li>
                        <li><a href="#">Room Service</a></li>
                        <li><a href="#">Cab Booking</a></li>
                        <li><a href="#">Laundry</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5 class="footer-title">Contact Us</h5>
                    <div class="footer-contact">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Palace Road, Bengaluru, Karnataka 560001, India</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone-alt"></i>
                            <span>+91 80 2222 3333</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@karunadu.com</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <span>24/7 Front Desk</span>
                        </div>
                    </div>
                    <div class="newsletter-mini mt-4">
                        <h6>Subscribe for Offers</h6>
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form-mini">
                            @csrf
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="Your email">
                                <button type="submit" class="btn btn-subscribe">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container-xl">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p>&copy; {{ date('Y') }} Karunadu Hotel. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="footer-badges">
                        <span><i class="fas fa-shield-alt me-1"></i>Secure Booking</span>
                        <span><i class="fas fa-award me-1"></i>5 Star Rated</span>
                        <span><i class="fas fa-leaf me-1"></i>Eco Friendly</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

@stack('scripts')
</body>
</html>
