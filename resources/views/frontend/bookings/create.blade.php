@extends('layouts.app')
@section('title', 'Book Room '.$room->room_number.' - Karunadu Hotel')
@section('content')
<section class="booking-form-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="section-label text-center mb-2">Reservation</div>
                <h2 class="section-title text-center mb-5">Complete Your <em>Booking</em></h2>
                <div class="row g-4">
                    <!-- Room Summary -->
                    <div class="col-lg-4">
                        <div class="booking-room-summary" data-aos="fade-right">
                            <img src="{{ $room->primary_image_url }}" alt="Room {{ $room->room_number }}" class="booking-room-img"
                                onerror="this.src='https://via.placeholder.com/400x250/8B1A1A/F5E6C8?text=Room+{{ $room->room_number }}'">
                            <div class="booking-room-info">
                                <span class="booking-room-type">{{ $room->roomType->name ?? 'Deluxe' }}</span>
                                <h4>Room {{ $room->room_number }}</h4>
                                <div class="booking-room-meta">
                                    <span><i class="fas fa-ruler-combined"></i> {{ $room->size_sqft ?? 350 }} sq ft</span>
                                    <span><i class="fas fa-users"></i> Max {{ $room->roomType->max_occupancy ?? 2 }}</span>
                                    @if($room->ac_type === 'ac')<span><i class="fas fa-snowflake"></i> AC</span>@endif
                                </div>
                                <div class="booking-price-info mt-3">
                                    <div class="bpi-row">
                                        <span>Price per night</span>
                                        <strong>₹{{ number_format($room->price_per_night) }}</strong>
                                    </div>
                                    <div class="bpi-row" id="bpiNights" style="display:none;">
                                        <span>Total nights</span>
                                        <strong id="totalNightsVal">-</strong>
                                    </div>
                                    <div class="bpi-row" id="bpiRoom" style="display:none;">
                                        <span>Room charges</span>
                                        <strong id="roomChargesVal">-</strong>
                                    </div>
                                    <div class="bpi-row" id="bpiTax" style="display:none;">
                                        <span>GST (18%)</span>
                                        <strong id="taxVal">-</strong>
                                    </div>
                                    <div class="bpi-row bpi-total" id="bpiTotal" style="display:none;">
                                        <span>Total Amount</span>
                                        <strong id="totalVal">-</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Form -->
                    <div class="col-lg-8">
                        <div class="booking-form-card" data-aos="fade-left">
                            <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                                @csrf
                                <input type="hidden" name="room_id" value="{{ $room->id }}">
                                <h5 class="booking-section-title"><i class="fas fa-calendar-alt me-2"></i>Stay Details</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Check-in Date *</label>
                                        <input type="date" name="check_in" class="form-control" value="{{ $checkIn }}" min="{{ date('Y-m-d') }}" required id="checkInDate">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Check-out Date *</label>
                                        <input type="date" name="check_out" class="form-control" value="{{ $checkOut }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required id="checkOutDate">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Adults *</label>
                                        <select name="adults" class="form-select" required>
                                            @for($i=1; $i<=($room->roomType->max_occupancy ?? 4); $i++)
                                                <option value="{{ $i }}">{{ $i }} Adult{{ $i > 1 ? 's' : '' }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Children</label>
                                        <select name="children" class="form-select">
                                            @for($i=0; $i<=5; $i++)
                                                <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'Child' : 'Children' }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <h5 class="booking-section-title"><i class="fas fa-user me-2"></i>Guest Details</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone</label>
                                        <input type="text" class="form-control" value="{{ auth()->user()->phone ?? '' }}" readonly>
                                    </div>
                                </div>

                                <h5 class="booking-section-title"><i class="fas fa-comment me-2"></i>Special Requests</h5>
                                <div class="mb-4">
                                    <textarea name="special_requests" class="form-control" rows="3"
                                        placeholder="Any dietary preferences, accessibility needs, occasion celebrations, etc.">{{ old('special_requests') }}</textarea>
                                </div>

                                <div class="booking-policy-box">
                                    <h6><i class="fas fa-info-circle me-2"></i>Booking Policy</h6>
                                    <ul>
                                        <li>Free cancellation up to 24 hours before check-in</li>
                                        <li>Check-in: 2:00 PM | Check-out: 11:00 AM</li>
                                        <li>GST of 18% applicable on room charges</li>
                                        <li>Valid ID proof required at check-in</li>
                                    </ul>
                                </div>

                                <div class="booking-form-footer">
                                    <a href="{{ route('rooms.show', $room) }}" class="btn-cancel-booking">
                                        <i class="fas fa-arrow-left me-2"></i>Back
                                    </a>
                                    <button type="submit" class="btn-confirm-booking">
                                        <i class="fas fa-calendar-check me-2"></i>Confirm & Proceed to Payment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script>
const pricePerNight = {{ $room->price_per_night }};
function updatePrice() {
    const ci = document.getElementById('checkInDate').value;
    const co = document.getElementById('checkOutDate').value;
    if (!ci || !co) return;
    const nights = Math.ceil((new Date(co) - new Date(ci)) / 86400000);
    if (nights <= 0) return;
    const room = pricePerNight * nights;
    const tax = room * 0.18;
    const total = room + tax;
    document.getElementById('totalNightsVal').textContent = nights + ' night(s)';
    document.getElementById('roomChargesVal').textContent = '₹' + room.toLocaleString('en-IN');
    document.getElementById('taxVal').textContent = '₹' + Math.round(tax).toLocaleString('en-IN');
    document.getElementById('totalVal').textContent = '₹' + Math.round(total).toLocaleString('en-IN');
    ['bpiNights','bpiRoom','bpiTax','bpiTotal'].forEach(id => document.getElementById(id).style.display = 'flex');
}
document.getElementById('checkInDate').addEventListener('change', updatePrice);
document.getElementById('checkOutDate').addEventListener('change', updatePrice);
updatePrice();
</script>
@endpush
