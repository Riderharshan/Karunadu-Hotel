@extends('layouts.app')

@section('title', 'Karunadu Hotel - Luxury Karnataka Experience')

@section('content')

<!-- ===== HERO SECTION ===== -->
<section class="hero-section" id="hero">
    <div class="hero-slider swiper" id="heroSwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="hero-slide" style="background-image: url('{{ asset('assets/images/hero-1.jpg') }}')">
                    <div class="hero-overlay"></div>
                    <div class="hero-content">
                        <div class="container-xl">
                            <span class="hero-eyebrow" data-aos="fade-down" data-aos-delay="100">
                                <i class="fas fa-star"></i> Welcome to Karnataka's Finest
                            </span>
                            <h1 class="hero-title" data-aos="fade-up" data-aos-delay="200">
                                Where Royalty<br>
                                <em>Meets Comfort</em>
                            </h1>
                            <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="300">
                                Experience the grandeur of Karnataka's heritage in every detail. Luxury redefined for the modern traveller.
                            </p>
                            <div class="hero-actions" data-aos="fade-up" data-aos-delay="400">
                                <a href="{{ route('rooms') }}" class="btn-hero-primary">
                                    <i class="fas fa-bed me-2"></i>Explore Rooms
                                </a>
                                <a href="#booking-widget" class="btn-hero-secondary">
                                    <i class="fas fa-calendar me-2"></i>Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-slide" style="background-image: url('{{ asset('assets/images/hero-2.jpg') }}')">
                    <div class="hero-overlay"></div>
                    <div class="hero-content">
                        <div class="container-xl">
                            <span class="hero-eyebrow"><i class="fas fa-utensils"></i> Fine Dining Experience</span>
                            <h1 class="hero-title">Taste the<br><em>Flavours of Karnataka</em></h1>
                            <p class="hero-subtitle">Authentic Kannada cuisine crafted by master chefs using traditional recipes.</p>
                            <div class="hero-actions">
                                <a href="{{ route('restaurant') }}" class="btn-hero-primary">
                                    <i class="fas fa-utensils me-2"></i>View Menu
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-slide" style="background-image: url('{{ asset('assets/images/hero-3.jpg') }}')">
                    <div class="hero-overlay"></div>
                    <div class="hero-content">
                        <div class="container-xl">
                            <span class="hero-eyebrow"><i class="fas fa-spa"></i> Wellness & Luxury</span>
                            <h1 class="hero-title">Rejuvenate<br><em>Body & Soul</em></h1>
                            <p class="hero-subtitle">World-class spa, pool, and wellness facilities for your ultimate relaxation.</p>
                            <div class="hero-actions">
                                <a href="{{ route('services') }}" class="btn-hero-primary">
                                    <i class="fas fa-spa me-2"></i>Our Services
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next hero-arrow"></div>
        <div class="swiper-button-prev hero-arrow"></div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <div class="scroll-line"></div>
        <span>Scroll Down</span>
    </div>
</section>

<!-- ===== BOOKING WIDGET ===== -->
<section class="booking-widget-section" id="booking-widget">
    <div class="container-xl">
        <div class="booking-widget" data-aos="fade-up">
            <h3 class="widget-title"><i class="fas fa-calendar-check me-2"></i>Check Availability</h3>
            <form action="{{ route('rooms') }}" method="GET" class="booking-form-row">
                <div class="booking-field">
                    <label><i class="fas fa-calendar-alt me-1"></i> Check-in</label>
                    <input type="date" name="check_in" min="{{ date('Y-m-d') }}" class="form-control" value="{{ request('check_in') }}">
                </div>
                <div class="booking-field">
                    <label><i class="fas fa-calendar-alt me-1"></i> Check-out</label>
                    <input type="date" name="check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="form-control" value="{{ request('check_out') }}">
                </div>
                <div class="booking-field">
                    <label><i class="fas fa-users me-1"></i> Guests</label>
                    <select name="guests" class="form-select">
                        <option value="1">1 Guest</option>
                        <option value="2">2 Guests</option>
                        <option value="3">3 Guests</option>
                        <option value="4">4+ Guests</option>
                    </select>
                </div>
                <div class="booking-field">
                    <label><i class="fas fa-bed me-1"></i> Room Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->slug }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="booking-submit">
                    <button type="submit" class="btn-book-check">
                        <i class="fas fa-search me-2"></i>Search Rooms
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- ===== ABOUT / INTRO ===== -->
<section class="about-intro-section section-padding">
    <div class="container-xl">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-images" data-aos="fade-right">
                    <div class="about-img-main">
                        <img src="{{ asset('assets/images/about-main.jpg') }}" alt="Karunadu Hotel" onerror="this.src='https://via.placeholder.com/600x500/8B1A1A/F5E6C8?text=Karunadu+Hotel'">
                    </div>
                    <div class="about-img-badge">
                        <i class="fas fa-award"></i>
                        <span>15+ Years</span>
                        <small>of Excellence</small>
                    </div>
                    <div class="about-img-secondary">
                        <img src="{{ asset('assets/images/about-secondary.jpg') }}" alt="Hotel Interior" onerror="this.src='https://via.placeholder.com/300x250/D4A017/FFFFFF?text=Luxury+Interior'">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="section-label" data-aos="fade-left" data-aos-delay="100">About Our Hotel</div>
                <h2 class="section-title" data-aos="fade-left" data-aos-delay="150">
                    A Sanctuary of <em>Karnataka's</em> Royal Heritage
                </h2>
                <p class="section-text" data-aos="fade-left" data-aos-delay="200">
                    Nestled in the cultural heartland of Karnataka, Karunadu Hotel stands as a testament to the region's rich royal legacy. We seamlessly weave traditional Hoysala-inspired architecture with contemporary luxury to offer you an experience unlike any other.
                </p>
                <p class="section-text" data-aos="fade-left" data-aos-delay="250">
                    Every corner of our hotel tells a story — from the hand-carved stone pillars to the silk-draped suites adorned with authentic Mysore paintings. Here, you're not just a guest; you're royalty.
                </p>
                <div class="about-features" data-aos="fade-left" data-aos-delay="300">
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>World-class amenities</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Authentic Karnataka cuisine</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>24/7 concierge service</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Heritage cultural experiences</span>
                    </div>
                </div>
                <a href="{{ route('rooms') }}" class="btn-primary-custom mt-4" data-aos="fade-left" data-aos-delay="350">
                    Discover Our Rooms <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== STATS COUNTER ===== -->
<section class="stats-section">
    <div class="stats-bg"></div>
    <div class="container-xl">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <i class="fas fa-bed stat-icon"></i>
                    <div class="stat-number" data-count="{{ $stats['rooms'] }}">0</div>
                    <div class="stat-label">Luxury Rooms</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <i class="fas fa-users stat-icon"></i>
                    <div class="stat-number" data-count="{{ $stats['customers'] }}">0</div>
                    <div class="stat-label">Happy Guests</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <i class="fas fa-calendar-check stat-icon"></i>
                    <div class="stat-number" data-count="{{ $stats['bookings'] }}">0</div>
                    <div class="stat-label">Bookings Made</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-card">
                    <i class="fas fa-history stat-icon"></i>
                    <div class="stat-number" data-count="{{ $stats['years'] }}">0</div>
                    <div class="stat-label">Years of Legacy</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== FEATURED ROOMS ===== -->
<section class="rooms-section section-padding">
    <div class="container-xl">
        <div class="text-center mb-5">
            <div class="section-label" data-aos="fade-up">Our Accommodations</div>
            <h2 class="section-title text-center" data-aos="fade-up" data-aos-delay="100">
                Rooms Crafted for <em>Royal Comfort</em>
            </h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="150">
                Each room is a masterpiece, blending Karnataka's artistic heritage with modern luxury
            </p>
        </div>

        @if($featuredRooms->count() > 0)
        <div class="row g-4">
            @foreach($featuredRooms as $room)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="room-card">
                    <div class="room-card-img">
                        <img src="{{ $room->primary_image_url }}" alt="{{ $room->room_number }}" onerror="this.src='https://via.placeholder.com/600x400/8B1A1A/F5E6C8?text=Room+{{ $room->room_number }}'">
                        <div class="room-card-overlay">
                            <a href="{{ route('rooms.show', $room) }}" class="btn-view-room">View Details</a>
                        </div>
                        <div class="room-card-badge">
                            @if($room->ac_type === 'ac')
                                <span class="badge-ac"><i class="fas fa-snowflake"></i> AC</span>
                            @endif
                            @if($room->is_featured)
                                <span class="badge-featured">Featured</span>
                            @endif
                        </div>
                    </div>
                    <div class="room-card-body">
                        <div class="room-type-label">{{ $room->roomType->name ?? 'Room' }}</div>
                        <h4 class="room-name">Room {{ $room->room_number }}</h4>
                        <div class="room-features">
                            <span><i class="fas fa-ruler-combined"></i> {{ $room->size_sqft ?? 350 }} sq ft</span>
                            <span><i class="fas fa-users"></i> Max {{ $room->roomType->max_occupancy ?? 2 }}</span>
                            <span><i class="fas fa-star"></i> {{ number_format($room->average_rating, 1) }}</span>
                        </div>
                        @if($room->features)
                            <div class="room-amenities">
                                @foreach(array_slice($room->features, 0, 4) as $feature)
                                    <span class="amenity-tag"><i class="fas fa-check me-1"></i>{{ $feature }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="room-card-footer">
                            <div class="room-price">
                                <span class="price-from">From</span>
                                <span class="price-amount">₹{{ number_format($room->price_per_night) }}</span>
                                <span class="price-per">/ night</span>
                            </div>
                            <a href="{{ route('bookings.create', $room) }}" class="btn-book-room">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-bed fa-3x mb-3" style="color: var(--red-primary);"></i>
            <h4>Rooms coming soon</h4>
        </div>
        @endif

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('rooms') }}" class="btn-outline-custom">
                View All Rooms <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="services-section section-padding bg-cream-alt">
    <div class="container-xl">
        <div class="text-center mb-5">
            <div class="section-label" data-aos="fade-up">World-Class Amenities</div>
            <h2 class="section-title text-center" data-aos="fade-up" data-aos-delay="100">
                Services Beyond <em>Expectations</em>
            </h2>
        </div>
        <div class="row g-4">
            @php
                $serviceIcons = [
                    'spa' => ['fas fa-spa', 'Spa & Wellness'],
                    'gym' => ['fas fa-dumbbell', 'Fitness Center'],
                    'pool' => ['fas fa-swimmer', 'Swimming Pool'],
                    'cab' => ['fas fa-car', 'Cab Service'],
                    'laundry' => ['fas fa-tshirt', 'Laundry'],
                    'room_service' => ['fas fa-concierge-bell', 'Room Service'],
                ];
            @endphp
            @if($services->count() > 0)
                @foreach($services->take(6) as $service)
                <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                    <div class="service-card">
                        <div class="service-icon-wrap">
                            <i class="{{ $service->icon ?? 'fas fa-concierge-bell' }} service-icon"></i>
                        </div>
                        <h5 class="service-name">{{ $service->name }}</h5>
                        @if($service->price > 0)
                            <span class="service-price">₹{{ number_format($service->price) }}</span>
                        @else
                            <span class="service-price">Complimentary</span>
                        @endif
                    </div>
                </div>
                @endforeach
            @else
                @foreach([['fas fa-spa','Spa & Wellness'],['fas fa-dumbbell','Fitness Center'],['fas fa-swimmer','Swimming Pool'],['fas fa-car','Cab Service'],['fas fa-tshirt','Laundry'],['fas fa-concierge-bell','Room Service']] as $i => $svc)
                <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                    <div class="service-card">
                        <div class="service-icon-wrap">
                            <i class="{{ $svc[0] }} service-icon"></i>
                        </div>
                        <h5 class="service-name">{{ $svc[1] }}</h5>
                        <span class="service-price">Available</span>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<!-- ===== GALLERY PREVIEW ===== -->
<section class="gallery-preview-section section-padding">
    <div class="container-xl">
        <div class="row align-items-end mb-5">
            <div class="col-md-8">
                <div class="section-label" data-aos="fade-right">Visual Journey</div>
                <h2 class="section-title" data-aos="fade-right" data-aos-delay="100">
                    A Glimpse of Our <em>Paradise</em>
                </h2>
            </div>
            <div class="col-md-4 text-md-end" data-aos="fade-left">
                <a href="{{ route('gallery') }}" class="btn-outline-custom">View Full Gallery</a>
            </div>
        </div>
        <div class="gallery-grid">
            @foreach($gallery->take(8) as $index => $item)
            <div class="gallery-grid-item gallery-item-{{ $index % 4 == 0 ? 'large' : 'small' }}" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                <div class="gallery-img-wrap">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" onerror="this.src='https://via.placeholder.com/{{ $index % 4 == 0 ? '800x600' : '400x300' }}/8B1A1A/F5E6C8?text={{ urlencode($item->title) }}'">
                    <div class="gallery-hover">
                        <i class="fas fa-expand-alt"></i>
                        <span>{{ $item->title }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonials-section section-padding bg-cream-alt">
    <div class="container-xl">
        <div class="text-center mb-5">
            <div class="section-label" data-aos="fade-up">Guest Reviews</div>
            <h2 class="section-title text-center" data-aos="fade-up" data-aos-delay="100">
                Stories from Our <em>Valued Guests</em>
            </h2>
        </div>
        <div class="testimonials-swiper swiper" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper">
                @if($reviews->count() > 0)
                    @foreach($reviews as $review)
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="testimonial-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $review->overall_rating ? 'active' : '' }}"></i>
                                @endfor
                            </div>
                            <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                            <p class="testimonial-text">{{ Str::limit($review->review_text, 200) }}</p>
                            <div class="testimonial-author">
                                <img src="{{ $review->user->profile_photo_url }}" alt="{{ $review->user->name }}" onerror="this.src='{{ asset('assets/images/default-avatar.png') }}'">
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <span>{{ $review->user->city ?? 'Karnataka' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    @php
                        $demoReviewers = [
                            ['name'=>'Priya Sharma',  'city'=>'Bengaluru', 'slug'=>'priya-sharma',  'stars'=>5, 'text'=>'An absolutely magnificent stay! The blend of Karnataka\'s rich cultural heritage with modern luxury is something Karunadu does better than any hotel I\'ve stayed at. The staff\'s warm Kannada hospitality made us feel like true royalty.'],
                            ['name'=>'Rajesh Kumar',  'city'=>'Mysuru',    'slug'=>'rajesh-kumar',  'stars'=>5, 'text'=>'Karunadu Hotel exceeded every expectation. From the stunning Hoysala-inspired architecture to the world-class spa, every detail was thoughtfully crafted. The authentic Karnataka thali at Ruchi restaurant was the highlight of our trip!'],
                            ['name'=>'Anita Reddy',   'city'=>'Mangaluru', 'slug'=>'anita-reddy',   'stars'=>5, 'text'=>'A truly regal experience! Our suite was breathtaking — silk drapes, Mysore paintings, and a Jacuzzi with garden views. The staff remembered our preferences from day one. We will be returning every anniversary without fail.'],
                            ['name'=>'Vikram Naidu',  'city'=>'Hubli',     'slug'=>'demo-vikram',   'stars'=>5, 'text'=>'Five stars is not enough for Karunadu Hotel. The infinity pool, the heritage decor, the impeccable service — everything screams luxury. I\'ve stayed in many 5-star hotels but this one captures the soul of Karnataka like no other.'],
                        ];
                    @endphp
                    @foreach($demoReviewers as $reviewer)
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="testimonial-rating">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="fas fa-star {{ $s <= $reviewer['stars'] ? 'active' : '' }}"></i>
                                @endfor
                            </div>
                            <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                            <p class="testimonial-text">{{ $reviewer['text'] }}</p>
                            <div class="testimonial-author">
                                <img src="{{ asset('assets/images/avatars/' . $reviewer['slug'] . '.svg') }}"
                                     alt="{{ $reviewer['name'] }}"
                                     onerror="this.src='{{ asset('assets/images/default-avatar.png') }}'">
                                <div>
                                    <strong>{{ $reviewer['name'] }}</strong>
                                    <span>{{ $reviewer['city'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            <div class="swiper-pagination testimonial-pagination"></div>
        </div>
    </div>
</section>

<!-- ===== CONTACT & MAP ===== -->
<section class="contact-section section-padding">
    <div class="container-xl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="section-label" data-aos="fade-right">Get In Touch</div>
                <h2 class="section-title" data-aos="fade-right" data-aos-delay="100">
                    Visit Us or <em>Reach Out</em>
                </h2>
                <div class="contact-info-list" data-aos="fade-right" data-aos-delay="150">
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <strong>Address</strong>
                            <p>Palace Road, Bengaluru, Karnataka 560001</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <strong>Reservations</strong>
                            <p>+91 80 2222 3333</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <strong>Email</strong>
                            <p>reservations@karunadu.com</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="map-container" data-aos="fade-left" data-aos-delay="200">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.817087826001!2d77.5854!3d12.9716!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae1670c9b44e6d%3A0xf8dfc3e8517e4fe0!2sBengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin"
                        width="100%" height="350" style="border:0; border-radius: 12px;" allowfullscreen loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== NEWSLETTER ===== -->
<section class="newsletter-section">
    <div class="container-xl">
        <div class="newsletter-box" data-aos="fade-up">
            <div class="newsletter-deco-left"><i class="fas fa-leaf"></i></div>
            <div class="newsletter-deco-right"><i class="fas fa-leaf"></i></div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="newsletter-title">Subscribe to Exclusive Offers</h3>
                    <p>Get special rates, seasonal packages, and Karnataka cultural event updates delivered to your inbox.</p>
                </div>
                <div class="col-lg-6">
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                        @csrf
                        <div class="newsletter-input-group">
                            <input type="email" name="email" class="newsletter-input" placeholder="Enter your email address" required>
                            <button type="submit" class="newsletter-btn">
                                Subscribe <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Hero Swiper
const heroSwiper = new Swiper('#heroSwiper', {
    loop: true,
    autoplay: { delay: 5000, disableOnInteraction: false },
    effect: 'fade',
    fadeEffect: { crossFade: true },
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    speed: 1200,
});

// Testimonials Swiper
const testimonialsSwiper = new Swiper('.testimonials-swiper', {
    loop: true,
    autoplay: { delay: 4000 },
    slidesPerView: 1,
    spaceBetween: 30,
    pagination: { el: '.testimonial-pagination', clickable: true },
    breakpoints: {
        768: { slidesPerView: 2 },
        1200: { slidesPerView: 3 },
    },
});

// Counter animation
function animateCounters() {
    document.querySelectorAll('.stat-number').forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        const step = target / 60;
        let current = 0;
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                counter.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                counter.textContent = Math.floor(current).toLocaleString();
            }
        }, 30);
    });
}

// Run counters when in view
const statsSection = document.querySelector('.stats-section');
if (statsSection) {
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            animateCounters();
            observer.disconnect();
        }
    }, { threshold: 0.5 });
    observer.observe(statsSection);
}
</script>
@endpush
