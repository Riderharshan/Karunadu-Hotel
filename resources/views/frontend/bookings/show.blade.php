@extends('layouts.app')
@section('title', 'Booking '.$booking->booking_number.' - Karunadu Hotel')
@push('styles')
<style>
.star-rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 8px;
}
.star-rating-input input {
    display: none;
}
.star-rating-input label {
    font-size: 1.8rem;
    color: #ddd;
    cursor: pointer;
    transition: all 0.2s ease;
    margin: 0;
}
.star-rating-input input:checked ~ label,
.star-rating-input input:hover ~ label,
.star-rating-input label:hover ~ label {
    color: #d4a017;
}
.rating-item-container {
    background: #faf8f5;
    padding: 12px 18px;
    border-radius: 8px;
    border: 1px solid rgba(212, 160, 23, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>
@endpush
@section('content')
<section class="booking-detail-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Status Banner -->
                <div class="booking-status-banner status-{{ $booking->status }} mb-4" data-aos="fade-down">
                    <div class="bsb-icon">
                        @switch($booking->status)
                            @case('confirmed') <i class="fas fa-check-circle"></i> @break
                            @case('checked_in') <i class="fas fa-door-open"></i> @break
                            @case('checked_out') <i class="fas fa-door-closed"></i> @break
                            @case('cancelled') <i class="fas fa-times-circle"></i> @break
                            @default <i class="fas fa-clock"></i>
                        @endswitch
                    </div>
                    <div class="bsb-info">
                        <h4>Booking {{ ucfirst(str_replace('_',' ', $booking->status)) }}</h4>
                        <p>Booking Reference: <strong>{{ $booking->booking_number }}</strong></p>
                    </div>
                    @if($booking->status === 'checked_in')
                        <a href="#call-staff" class="btn-call-staff-banner" onclick="document.getElementById('call-staff')?.scrollIntoView({behavior:'smooth'}); return false;">
                            <i class="fas fa-bell me-2"></i>Call Staff
                        </a>
                    @endif
                </div>

                <div class="row g-4">
                    <!-- Booking Info -->
                    <div class="col-lg-8">
                        <div class="booking-detail-card mb-4" data-aos="fade-right">
                            <h5 class="bdc-title"><i class="fas fa-calendar me-2"></i>Stay Details</h5>
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <div class="bdc-info-item">
                                        <label>Check-in</label>
                                        <strong>{{ $booking->check_in->format('d M Y') }}</strong>
                                        <small>From 2:00 PM</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="bdc-info-item">
                                        <label>Check-out</label>
                                        <strong>{{ $booking->check_out->format('d M Y') }}</strong>
                                        <small>By 11:00 AM</small>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="bdc-info-item">
                                        <label>Duration</label>
                                        <strong>{{ $booking->total_nights }} Night(s)</strong>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="bdc-info-item">
                                        <label>Guests</label>
                                        <strong>{{ $booking->adults }} Adult(s)</strong>
                                        @if($booking->children > 0)<small>{{ $booking->children }} children</small>@endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="booking-detail-card mb-4" data-aos="fade-right" data-aos-delay="100">
                            <h5 class="bdc-title"><i class="fas fa-bed me-2"></i>Room Details</h5>
                            <div class="d-flex gap-3 align-items-center">
                                <img src="{{ $booking->room->primary_image_url }}" alt="Room" style="width:100px;height:75px;object-fit:cover;border-radius:8px;"
                                    onerror="this.src='https://via.placeholder.com/100x75/8B1A1A/F5E6C8?text=Room'">
                                <div>
                                    <strong class="d-block">Room {{ $booking->room->room_number }}</strong>
                                    <span class="text-muted">{{ $booking->room->roomType->name ?? 'Standard' }}</span>
                                    @if($booking->room->ac_type === 'ac')<span class="badge-ac-small ms-2"><i class="fas fa-snowflake"></i> AC</span>@endif
                                </div>
                            </div>
                        </div>

                        <!-- Payment History -->
                        <div class="booking-detail-card mb-4" data-aos="fade-right" data-aos-delay="150">
                            <h5 class="bdc-title"><i class="fas fa-credit-card me-2"></i>Payment History</h5>
                            @if($booking->payments->count() > 0)
                                <div class="payment-history-table">
                                    @foreach($booking->payments as $payment)
                                    <div class="ph-row">
                                        <div>
                                            <strong>{{ $payment->transaction_id }}</strong>
                                            <span class="text-muted d-block small">{{ ucfirst($payment->payment_method) }} • {{ ucfirst($payment->payment_type) }}</span>
                                        </div>
                                        <div class="text-end">
                                            <strong class="text-success">₹{{ number_format($payment->amount, 2) }}</strong>
                                            <span class="d-block small text-muted">{{ $payment->paid_at?->format('d M Y H:i') }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">No payments recorded yet.</p>
                                @if($booking->balance_amount > 0)
                                    <a href="{{ route('bookings.payment', $booking) }}" class="btn-primary-custom mt-2">
                                        <i class="fas fa-credit-card me-2"></i>Make Payment
                                    </a>
                                @endif
                            @endif
                        </div>

                        @if($booking->special_requests)
                        <div class="booking-detail-card mb-4" data-aos="fade-right" data-aos-delay="200">
                            <h5 class="bdc-title"><i class="fas fa-comment me-2"></i>Special Requests</h5>
                            <p class="mb-0">{{ $booking->special_requests }}</p>
                        </div>
                        @endif

                        <!-- Call Staff Section (for checked in guests) -->
                        @if($booking->status === 'checked_in')
                        <div class="call-staff-section" id="call-staff" data-aos="fade-up">
                            <div class="call-staff-box">
                                <div class="call-staff-icon"><i class="fas fa-concierge-bell"></i></div>
                                <h4>Need Assistance?</h4>
                                <p>Our staff is just a click away. We'll be at your room in minutes.</p>
                                <div class="call-staff-types">
                                    @foreach(['general' => 'General Help', 'food' => 'Food Order', 'maintenance' => 'Maintenance', 'emergency' => 'Emergency'] as $type => $label)
                                    <button class="btn-call-type" onclick="callStaff('{{ $type }}', '{{ $booking->room->room_number }}', {{ $booking->id }})">
                                        @switch($type)
                                            @case('general') <i class="fas fa-bell"></i> @break
                                            @case('food') <i class="fas fa-utensils"></i> @break
                                            @case('maintenance') <i class="fas fa-wrench"></i> @break
                                            @case('emergency') <i class="fas fa-exclamation-triangle"></i> @break
                                        @endswitch
                                        {{ $label }}
                                    </button>
                                    @endforeach
                                </div>
                                <div id="staffCallResult" class="mt-3" style="display:none;"></div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Price Summary -->
                    <div class="col-lg-4">
                        <div class="booking-price-card" data-aos="fade-left">
                            <h5 class="bpc-title">Price Breakdown</h5>
                            <div class="bpc-row"><span>Room charges</span><span>₹{{ number_format($booking->room_price, 2) }}</span></div>
                            <div class="bpc-row"><span>Service charges</span><span>₹{{ number_format($booking->service_charges, 2) }}</span></div>
                            <div class="bpc-row"><span>GST (18%)</span><span>₹{{ number_format($booking->tax_amount, 2) }}</span></div>
                            @if($booking->discount_amount > 0)
                                <div class="bpc-row discount"><span>Discount</span><span>-₹{{ number_format($booking->discount_amount, 2) }}</span></div>
                            @endif
                            <div class="bpc-row bpc-total"><span>Total</span><span>₹{{ number_format($booking->total_amount, 2) }}</span></div>
                            <div class="bpc-row paid"><span>Paid</span><span class="text-success">₹{{ number_format($booking->paid_amount, 2) }}</span></div>
                            @if($booking->balance_amount > 0)
                                <div class="bpc-row balance"><span>Balance Due</span><span class="text-danger">₹{{ number_format($booking->balance_amount, 2) }}</span></div>
                            @endif

                            <div class="bpc-status mt-3">
                                <span class="badge bg-{{ $booking->status_badge }} fs-6 w-100 py-2">
                                    {{ ucfirst(str_replace('_',' ', $booking->status)) }}
                                </span>
                            </div>

                            <div class="bpc-actions mt-3">
                                @if($booking->invoice || $booking->payments->count() > 0)
                                    <a href="{{ route('bookings.invoice', $booking) }}" class="btn-outline-custom w-100 mb-2" target="_blank">
                                        <i class="fas fa-file-pdf me-2"></i>Download Invoice
                                    </a>
                                @endif
                                @if(in_array($booking->status, ['pending','confirmed']))
                                    <button class="btn-cancel-small w-100" data-bs-toggle="modal" data-bs-target="#cancelModal">
                                        <i class="fas fa-times me-2"></i>Cancel Booking
                                    </button>
                                @endif
                                @if($booking->status === 'checked_out' && !$booking->review)
                                    <button class="btn-review w-100 mt-2" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                        <i class="fas fa-star me-2"></i>Write Review
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content luxury-modal">
            <div class="modal-header"><h5 class="modal-title">Cancel Booking</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to cancel booking <strong>{{ $booking->booking_number }}</strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Reason for cancellation *</label>
                        <textarea name="cancellation_reason" class="form-control" rows="3" required placeholder="Please provide a reason..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Booking</button>
                    <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content luxury-modal" style="border: 1px solid rgba(212, 160, 23, 0.2);">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a0a00 0%, #6b0f0f 100%); color: #fff; border-bottom: 2px solid #d4a017;">
                <h5 class="modal-title"><i class="fas fa-star me-2" style="color:#d4a017;"></i>Write a Review</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('bookings.review.store', $booking) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="background: #fff; max-height: 70vh; overflow-y: auto;">
                    <p class="text-muted mb-4" style="font-size: 0.9rem;">Share your experience of staying in Room {{ $booking->room->room_number }}. Your ratings and feedback will guide future travelers.</p>

                    <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 20px;">
                        <div class="rating-item-container">
                            <strong style="color: #6b0f0f; font-size: 0.95rem;">Overall Experience *</strong>
                            <div class="star-rating-input">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="overall-{{ $i }}" name="overall_rating" value="{{ $i }}" required {{ $i === 5 ? 'checked' : '' }}>
                                    <label for="overall-{{ $i }}"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>

                        <div class="rating-item-container">
                            <strong style="color: #6b0f0f; font-size: 0.95rem;">Cleanliness *</strong>
                            <div class="star-rating-input">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="cleanliness-{{ $i }}" name="cleanliness_rating" value="{{ $i }}" required {{ $i === 5 ? 'checked' : '' }}>
                                    <label for="cleanliness-{{ $i }}"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>

                        <div class="rating-item-container">
                            <strong style="color: #6b0f0f; font-size: 0.95rem;">Service Quality *</strong>
                            <div class="star-rating-input">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="service-{{ $i }}" name="service_rating" value="{{ $i }}" required {{ $i === 5 ? 'checked' : '' }}>
                                    <label for="service-{{ $i }}"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>

                        <div class="rating-item-container">
                            <strong style="color: #6b0f0f; font-size: 0.95rem;">Food & Dining *</strong>
                            <div class="star-rating-input">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="food-{{ $i }}" name="food_rating" value="{{ $i }}" required {{ $i === 5 ? 'checked' : '' }}>
                                    <label for="food-{{ $i }}"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>

                        <div class="rating-item-container">
                            <strong style="color: #6b0f0f; font-size: 0.95rem;">Value for Money *</strong>
                            <div class="star-rating-input">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="value-{{ $i }}" name="value_rating" value="{{ $i }}" required {{ $i === 5 ? 'checked' : '' }}>
                                    <label for="value-{{ $i }}"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 700; color: #1a0a00; font-size: 0.9rem;">Review Title *</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g., Amazing royal service and beautiful view!" style="border: 1px solid rgba(212, 160, 23, 0.25); border-radius: 8px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 700; color: #1a0a00; font-size: 0.9rem;">Detailed Review *</label>
                        <textarea name="review_text" class="form-control" rows="4" required placeholder="Share your experience of the room comfort, services, amenities, and food during your stay..." style="border: 1px solid rgba(212, 160, 23, 0.25); border-radius: 8px;"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 700; color: #1a0a00; font-size: 0.9rem;">Room Images (Optional)</label>
                        <input type="file" name="images[]" class="form-control" multiple accept="image/*" style="border: 1px solid rgba(212, 160, 23, 0.25); border-radius: 8px;">
                        <small class="text-muted d-block mt-1">You can select multiple photos to upload.</small>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f0eae1; background: #faf8f5;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn-confirm-booking" style="margin-top: 0; padding: 10px 24px; font-size: 0.9rem; border-radius: 8px;">
                        Submit Review
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function callStaff(type, roomNumber, bookingId) {
    const resultDiv = document.getElementById('staffCallResult');
    resultDiv.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x text-warning"></i><p class="mt-2">Notifying staff...</p></div>';
    resultDiv.style.display = 'block';

    $.ajax({
        url: '{{ route("staff.call") }}',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            request_type: type,
            room_number: roomNumber,
            booking_id: bookingId,
            message: 'Guest in Room ' + roomNumber + ' needs ' + type + ' assistance.'
        },
        success: function(res) {
            resultDiv.innerHTML = '<div class="call-success-msg"><i class="fas fa-check-circle fa-2x text-success mb-2"></i><p>' + res.message + '</p></div>';
        },
        error: function() {
            resultDiv.innerHTML = '<div class="call-error-msg"><i class="fas fa-exclamation-circle fa-2x text-danger mb-2"></i><p>Failed to notify staff. Please call reception directly.</p></div>';
        }
    });
}
</script>
@endpush
