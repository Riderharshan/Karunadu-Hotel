@extends('layouts.app')
@section('title', 'Room '.$room->room_number.' - Karunadu Hotel')
@section('content')

<!-- Room Gallery Hero -->
<section class="room-detail-hero">
    <div class="room-gallery-swiper swiper">
        <div class="swiper-wrapper">
            @forelse($room->images as $img)
            <div class="swiper-slide">
                <div class="room-hero-slide" style="background-image:url('{{ $img->url }}')"></div>
            </div>
            @empty
            <div class="swiper-slide">
                <div class="room-hero-slide" style="background-image:url('https://via.placeholder.com/1600x700/8B1A1A/F5E6C8?text=Room+{{ $room->room_number }}')"></div>
            </div>
            @endforelse
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="room-hero-badge">
        <span class="room-type-pill">{{ $room->roomType->name ?? 'Deluxe' }}</span>
        @if($room->ac_type === 'ac')<span class="room-ac-pill"><i class="fas fa-snowflake"></i> AC</span>@endif
    </div>
</section>

<section class="room-detail-section section-padding">
    <div class="container-xl">
        <div class="row g-5">
            <!-- Left: Room Info -->
            <div class="col-lg-8">
                <div class="room-detail-header" data-aos="fade-right">
                    <h1 class="room-detail-title">Room {{ $room->room_number }}</h1>
                    <div class="room-detail-meta">
                        <span><i class="fas fa-ruler-combined"></i> {{ $room->size_sqft ?? 350 }} sq ft</span>
                        <span><i class="fas fa-users"></i> Max {{ $room->roomType->max_occupancy ?? 2 }} guests</span>
                        <span><i class="fas fa-layer-group"></i> Floor {{ $room->floor_number }}</span>
                        <span class="room-rating-badge">
                            <i class="fas fa-star"></i> {{ number_format($room->average_rating, 1) }}
                        </span>
                    </div>
                </div>

                <div class="room-description" data-aos="fade-right" data-aos-delay="100">
                    <h3>About This Room</h3>
                    <p>{{ $room->description ?? 'Experience the finest in Karnataka luxury hospitality. This beautifully appointed room blends traditional Mysore-inspired decor with modern comforts, featuring handcrafted furniture, silk draperies, and panoramic views.' }}</p>
                </div>

                @if($room->features)
                <div class="room-amenities-section" data-aos="fade-right" data-aos-delay="150">
                    <h3>Room Amenities</h3>
                    <div class="amenities-grid">
                        @foreach($room->features as $feature)
                        <div class="amenity-item">
                            <i class="fas fa-check-circle amenity-icon"></i>
                            <span>{{ $feature }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($room->roomType && $room->roomType->amenities)
                <div class="room-amenities-section" data-aos="fade-right" data-aos-delay="200">
                    <h3>Room Type Inclusions</h3>
                    <div class="amenities-grid">
                        @foreach($room->roomType->amenities as $amenity)
                        <div class="amenity-item">
                            <i class="fas fa-star amenity-icon"></i>
                            <span>{{ $amenity }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Reviews -->
                @if($room->reviews->count() > 0)
                <div class="room-reviews-section" data-aos="fade-right" data-aos-delay="250">
                    <h3>Guest Reviews</h3>
                    <div class="reviews-summary">
                        <div class="review-score">
                            <span class="score-big">{{ number_format($room->average_rating, 1) }}</span>
                            <div class="score-stars">
                                @for($i=1;$i<=5;$i++)
                                    <i class="fas fa-star {{ $i <= $room->average_rating ? 'active' : '' }}"></i>
                                @endfor
                            </div>
                            <small>{{ $room->reviews->count() }} reviews</small>
                        </div>
                    </div>
                    @foreach($room->reviews->take(4) as $review)
                    <div class="review-item">
                        <div class="review-header">
                            <img src="{{ $review->user->profile_photo_url }}" alt="{{ $review->user->name }}" class="review-avatar"
                                onerror="this.src='https://via.placeholder.com/50x50/8B1A1A/F5E6C8?text={{ substr($review->user->name,0,1) }}'">
                            <div>
                                <strong>{{ $review->user->name }}</strong>
                                <div class="review-stars">
                                    @for($i=1;$i<=5;$i++)
                                        <i class="fas fa-star {{ $i <= $review->overall_rating ? 'active' : '' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <span class="review-date ms-auto">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="review-text">{{ $review->review_text }}</p>
                        @if($review->admin_reply)
                        <div class="review-reply">
                            <strong><i class="fas fa-reply me-1"></i> Hotel Response:</strong>
                            <p>{{ $review->admin_reply }}</p>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Right: Booking Card -->
            <div class="col-lg-4">
                <div class="booking-sticky-card sticky-top" style="top:90px;" data-aos="fade-left">
                    <div class="booking-card-header">
                        <div class="booking-card-price">
                            <span class="bc-from">Starting from</span>
                            <span class="bc-amount">₹{{ number_format($room->price_per_night) }}</span>
                            <span class="bc-per">per night</span>
                        </div>
                        @if($room->status === 'available')
                            <span class="bc-available"><i class="fas fa-check-circle me-1"></i>Available</span>
                        @else
                            <span class="bc-unavailable"><i class="fas fa-times-circle me-1"></i>{{ ucfirst($room->status) }}</span>
                        @endif
                    </div>
                    <div class="booking-card-body">
                        <form action="{{ route('bookings.create', $room) }}" method="GET">
                            <div class="bc-field">
                                <label><i class="fas fa-calendar me-1"></i> Check-in</label>
                                <input type="date" name="check_in" class="form-control" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="bc-field">
                                <label><i class="fas fa-calendar me-1"></i> Check-out</label>
                                <input type="date" name="check_out" class="form-control" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            </div>
                            <div class="bc-field">
                                <label><i class="fas fa-users me-1"></i> Guests</label>
                                <select name="adults" class="form-select">
                                    @for($i=1; $i <= ($room->roomType->max_occupancy ?? 4); $i++)
                                        <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'Adult' : 'Adults' }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="bc-price-breakdown" id="priceBreakdown" style="display:none;">
                                <div class="bc-price-row"><span>Room charges</span><span id="bcRoomPrice">-</span></div>
                                <div class="bc-price-row"><span>GST (18%)</span><span id="bcTax">-</span></div>
                                <div class="bc-price-row bc-total"><span>Total</span><span id="bcTotal">-</span></div>
                            </div>
                            @if($room->status === 'available')
                                <button type="submit" class="btn-book-now-full">
                                    <i class="fas fa-calendar-check me-2"></i>Book This Room
                                </button>
                            @else
                                <button type="button" class="btn-unavailable" disabled>Room Unavailable</button>
                            @endif
                        </form>
                        <div class="bc-guarantees">
                            <div class="bc-guarantee"><i class="fas fa-shield-alt"></i> Free cancellation</div>
                            <div class="bc-guarantee"><i class="fas fa-lock"></i> Secure payment</div>
                            <div class="bc-guarantee"><i class="fas fa-tag"></i> Best price guarantee</div>
                        </div>
                    </div>
                </div>

                <!-- Similar Rooms -->
                @if($similarRooms->count() > 0)
                <div class="similar-rooms-card mt-4" data-aos="fade-left" data-aos-delay="200">
                    <h5 class="similar-title">Similar Rooms</h5>
                    @foreach($similarRooms as $similar)
                    <a href="{{ route('rooms.show', $similar) }}" class="similar-room-item">
                        <img src="{{ $similar->primary_image_url }}" alt="Room {{ $similar->room_number }}"
                            onerror="this.src='https://via.placeholder.com/80x70/8B1A1A/F5E6C8?text={{ $similar->room_number }}'">
                        <div class="similar-room-info">
                            <strong>Room {{ $similar->room_number }}</strong>
                            <span>₹{{ number_format($similar->price_per_night) }}/night</span>
                        </div>
                        <i class="fas fa-chevron-right similar-arrow"></i>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
@push('scripts')
<script>
// Room detail gallery
const totalSlides = document.querySelectorAll('.room-gallery-swiper .swiper-slide').length;
new Swiper('.room-gallery-swiper', {
    loop: totalSlides > 1,
    autoplay: false,
    speed: 700,
    effect: 'slide',
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
        type: 'fraction',
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev'
    },
    keyboard: { enabled: true },
});

// Price calculator
const checkIn = document.querySelector('[name="check_in"]');
const checkOut = document.querySelector('[name="check_out"]');
const pricePerNight = {{ $room->price_per_night }};

function calcPrice() {
    if (!checkIn.value || !checkOut.value) return;
    const d1 = new Date(checkIn.value), d2 = new Date(checkOut.value);
    const nights = Math.ceil((d2 - d1) / 86400000);
    if (nights <= 0) return;
    const roomPrice = pricePerNight * nights;
    const tax = roomPrice * 0.18;
    const total = roomPrice + tax;
    document.getElementById('bcRoomPrice').textContent = '₹' + roomPrice.toLocaleString('en-IN');
    document.getElementById('bcTax').textContent = '₹' + Math.round(tax).toLocaleString('en-IN');
    document.getElementById('bcTotal').textContent = '₹' + Math.round(total).toLocaleString('en-IN');
    document.getElementById('priceBreakdown').style.display = 'block';
}
checkIn.addEventListener('change', calcPrice);
checkOut.addEventListener('change', calcPrice);
</script>
@endpush
