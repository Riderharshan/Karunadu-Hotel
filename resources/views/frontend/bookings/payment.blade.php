@extends('layouts.app')
@section('title', 'Payment - Booking '.$booking->booking_number)
@section('content')
<section class="payment-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="section-label text-center mb-2">Secure Payment</div>
                <h2 class="section-title text-center mb-5">Complete Your <em>Payment</em></h2>
                <div class="row g-4">
                    <!-- Order Summary -->
                    <div class="col-lg-4">
                        <div class="payment-summary-card">
                            <h5 class="psc-title"><i class="fas fa-receipt me-2"></i>Order Summary</h5>
                            <div class="psc-booking-no">{{ $booking->booking_number }}</div>
                            <div class="psc-room">
                                <strong>Room {{ $booking->room->room_number }}</strong>
                                <span>{{ $booking->room->roomType->name ?? '' }}</span>
                            </div>
                            <div class="psc-dates">
                                <div class="psc-date-row">
                                    <span><i class="fas fa-sign-in-alt me-1"></i>Check-in</span>
                                    <strong>{{ $booking->check_in->format('d M Y') }}</strong>
                                </div>
                                <div class="psc-date-row">
                                    <span><i class="fas fa-sign-out-alt me-1"></i>Check-out</span>
                                    <strong>{{ $booking->check_out->format('d M Y') }}</strong>
                                </div>
                                <div class="psc-date-row">
                                    <span><i class="fas fa-moon me-1"></i>Nights</span>
                                    <strong>{{ $booking->total_nights }}</strong>
                                </div>
                            </div>
                            <div class="psc-price-breakdown">
                                <div class="psc-price-row"><span>Room Charges</span><span>₹{{ number_format($booking->room_price, 2) }}</span></div>
                                <div class="psc-price-row"><span>Service Charges</span><span>₹{{ number_format($booking->service_charges, 2) }}</span></div>
                                <div class="psc-price-row"><span>GST (18%)</span><span>₹{{ number_format($booking->tax_amount, 2) }}</span></div>
                                @if($booking->discount_amount > 0)
                                    <div class="psc-price-row discount"><span>Discount</span><span>-₹{{ number_format($booking->discount_amount, 2) }}</span></div>
                                @endif
                                <div class="psc-price-row psc-total"><span>Total</span><span>₹{{ number_format($booking->total_amount, 2) }}</span></div>
                            </div>
                            <div class="psc-security">
                                <i class="fas fa-shield-alt me-1"></i> 100% Secure & Encrypted
                            </div>
                        </div>
                    </div>

                    <!-- Payment Form -->
                    <div class="col-lg-8">
                        <div class="payment-form-card">
                            <h5 class="payment-form-title">Choose Payment Method</h5>

                            <!-- Payment Method Tabs -->
                            <div class="payment-methods">
                                <div class="pm-tab active" data-method="upi">
                                    <i class="fas fa-mobile-alt"></i> UPI
                                </div>
                                <div class="pm-tab" data-method="card">
                                    <i class="fas fa-credit-card"></i> Card
                                </div>
                                <div class="pm-tab" data-method="net_banking">
                                    <i class="fas fa-university"></i> Net Banking
                                </div>
                                <div class="pm-tab" data-method="cash">
                                    <i class="fas fa-money-bill-wave"></i> Cash
                                </div>
                            </div>

                            <form action="{{ route('bookings.payment.process', $booking) }}" method="POST" id="paymentForm">
                                @csrf
                                <input type="hidden" name="payment_method" id="paymentMethod" value="upi">
                                <input type="hidden" name="payment_type" id="paymentType" value="full">
                                <input type="hidden" name="amount" id="paymentAmount" value="{{ $booking->balance_amount }}">

                                <!-- UPI Panel -->
                                <div class="pm-panel active" id="panel-upi">
                                    <div class="upi-box">
                                        <div class="upi-qr">
                                            <div class="upi-qr-placeholder">
                                                <i class="fas fa-qrcode fa-4x"></i>
                                                <p>Scan QR to Pay</p>
                                                <small>karunadu@upi</small>
                                            </div>
                                        </div>
                                        <div class="upi-or"><span>or</span></div>
                                        <label class="form-label">Enter UPI ID</label>
                                        <input type="text" name="upi_id" class="form-control" placeholder="yourname@upi / yourname@oksbi">
                                    </div>
                                </div>

                                <!-- Card Panel -->
                                <div class="pm-panel" id="panel-card">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label">Card Number</label>
                                            <input type="text" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Expiry Date</label>
                                            <input type="text" class="form-control" placeholder="MM/YY">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">CVV</label>
                                            <input type="text" class="form-control" placeholder="***">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Cardholder Name</label>
                                            <input type="text" class="form-control" placeholder="As on card" value="{{ auth()->user()->name }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Net Banking Panel -->
                                <div class="pm-panel" id="panel-net_banking">
                                    <div class="bank-list">
                                        @foreach(['SBI','HDFC','ICICI','Axis','Kotak','Bank of Baroda'] as $bank)
                                        <label class="bank-option">
                                            <input type="radio" name="bank" value="{{ $bank }}">
                                            <span>{{ $bank }} Bank</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Cash Panel -->
                                <div class="pm-panel" id="panel-cash">
                                    <div class="cash-notice">
                                        <i class="fas fa-info-circle fa-2x mb-3"></i>
                                        <h5>Pay at Check-in</h5>
                                        <p>You can pay the full amount in cash at the hotel reception during check-in. Your booking will be confirmed once you arrive.</p>
                                        <div class="cash-amount">₹{{ number_format($booking->total_amount, 2) }}</div>
                                    </div>
                                </div>

                                <!-- Payment Type Selection -->
                                <div class="payment-type-section mt-4">
                                    <h6>Payment Amount</h6>
                                    <div class="payment-type-options">
                                        <label class="pt-option active" onclick="setPaymentType('full', {{ $booking->balance_amount }})">
                                            <input type="radio" name="pay_type" value="full" checked>
                                            <div>
                                                <strong>Full Payment</strong>
                                                <span>₹{{ number_format($booking->balance_amount, 2) }}</span>
                                            </div>
                                        </label>
                                        <label class="pt-option" onclick="setPaymentType('advance', {{ round($booking->total_amount * 0.3, 2) }})">
                                            <input type="radio" name="pay_type" value="advance">
                                            <div>
                                                <strong>Pay 30% Advance</strong>
                                                <span>₹{{ number_format($booking->total_amount * 0.3, 2) }}</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="payment-footer mt-4">
                                    <div class="payment-total-display">
                                        <span>Paying Now:</span>
                                        <strong id="payingNow">₹{{ number_format($booking->balance_amount, 2) }}</strong>
                                    </div>
                                    <button type="submit" class="btn-pay-now">
                                        <i class="fas fa-lock me-2"></i>Pay Securely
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
// Payment method tabs
document.querySelectorAll('.pm-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const method = this.dataset.method;
        document.querySelectorAll('.pm-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.pm-panel').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('panel-' + method).classList.add('active');
        document.getElementById('paymentMethod').value = method;
    });
});

function setPaymentType(type, amount) {
    document.getElementById('paymentType').value = type;
    document.getElementById('paymentAmount').value = amount;
    document.getElementById('payingNow').textContent = '₹' + amount.toLocaleString('en-IN', {minimumFractionDigits:2});
    document.querySelectorAll('.pt-option').forEach(o => o.classList.remove('active'));
    event.currentTarget.classList.add('active');
}
</script>
@endpush
