<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: 'DejaVu Sans', sans-serif; color: #1A0A00; background: #fff; font-size: 12px; margin: 0; padding: 30px; }
  .header { background: linear-gradient(135deg,#8B1A1A,#4A0A0A); color: #fff; padding: 24px 30px; border-radius: 8px; margin-bottom: 24px; }
  .hotel-name { font-size: 22px; font-weight: 700; margin: 0; }
  .tagline { font-size: 10px; color: rgba(255,255,255,.7); margin: 4px 0 0; }
  .invoice-title { font-size: 13px; font-weight: 700; text-align: right; margin: 0; }
  .invoice-number { font-size: 20px; color: #D4A017; text-align: right; }
  .section { margin-bottom: 20px; }
  .section-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #7A6152; border-bottom: 2px solid #D4A017; padding-bottom: 6px; margin-bottom: 12px; }
  .info-grid { display: flex; gap: 30px; }
  .info-block { flex: 1; }
  .info-label { font-size: 10px; color: #7A6152; margin-bottom: 2px; }
  .info-value { font-weight: 600; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
  th { background: #FAF4E8; padding: 10px 12px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: .06em; color: #7A6152; border-bottom: 2px solid #D4A017; }
  td { padding: 10px 12px; border-bottom: 1px solid rgba(212,160,23,.15); }
  .total-table { margin-left: auto; width: 260px; }
  .total-table td { border: none; padding: 6px 12px; }
  .total-row { background: #8B1A1A; color: #fff; }
  .total-row td { font-size: 14px; font-weight: 700; border-radius: 4px; }
  .footer { text-align: center; margin-top: 40px; padding-top: 16px; border-top: 1px solid rgba(212,160,23,.3); font-size: 10px; color: #7A6152; }
  .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 10px; font-weight: 700; }
  .badge-paid { background: rgba(46,204,113,.15); color: #1a7a3f; }
  .badge-unpaid { background: rgba(231,76,60,.15); color: #922b21; }
  .badge-partial { background: rgba(241,196,15,.15); color: #b7950b; }
</style>
</head>
<body>
<div class="header" style="display:flex;justify-content:space-between;align-items:center;">
  <div>
    <div class="hotel-name">Karunadu Hotel</div>
    <div class="tagline">Palace Road, Bengaluru, Karnataka 560001 | +91 80 2222 3333</div>
  </div>
  <div>
    <div class="invoice-title">INVOICE</div>
    <div class="invoice-number">{{ $booking->invoice->invoice_number ?? 'INV-'.date('Y').'-00001' }}</div>
  </div>
</div>

<div class="section">
  <div class="info-grid">
    <div class="info-block">
      <div class="section-title">Billed To</div>
      <div class="info-value" style="font-size:14px;">{{ $booking->user->name }}</div>
      <div>{{ $booking->user->email }}</div>
      <div>{{ $booking->user->phone ?? '' }}</div>
      <div>{{ $booking->user->city ?? '' }}{{ $booking->user->city && $booking->user->state ? ', ' : '' }}{{ $booking->user->state ?? '' }}</div>
    </div>
    <div class="info-block">
      <div class="section-title">Booking Details</div>
      <div><span class="info-label">Booking #</span><br><span class="info-value">{{ $booking->booking_number }}</span></div>
      <div style="margin-top:8px;"><span class="info-label">Check-in</span><br><span class="info-value">{{ $booking->check_in->format('d M Y') }}</span></div>
      <div style="margin-top:8px;"><span class="info-label">Check-out</span><br><span class="info-value">{{ $booking->check_out->format('d M Y') }}</span></div>
      <div style="margin-top:8px;"><span class="info-label">Nights</span><br><span class="info-value">{{ $booking->total_nights }}</span></div>
    </div>
    <div class="info-block">
      <div class="section-title">Invoice Info</div>
      <div><span class="info-label">Date</span><br><span class="info-value">{{ now()->format('d M Y') }}</span></div>
      <div style="margin-top:8px;"><span class="info-label">Payment Status</span><br>
        <span class="badge badge-{{ $booking->payment_status }}">{{ ucfirst($booking->payment_status) }}</span>
      </div>
      <div style="margin-top:8px;"><span class="info-label">Room</span><br><span class="info-value">{{ $booking->room->room_number }} — {{ $booking->room->roomType->name ?? '' }}</span></div>
    </div>
  </div>
</div>

<div class="section">
  <div class="section-title">Charges</div>
  <table>
    <thead><tr><th>#</th><th>Description</th><th>Rate</th><th>Qty</th><th style="text-align:right;">Amount</th></tr></thead>
    <tbody>
      <tr><td>1</td><td>Room {{ $booking->room->room_number }} ({{ $booking->room->roomType->name ?? '' }})</td><td>₹{{ number_format($booking->room->price_per_night) }}/night</td><td>{{ $booking->total_nights }} nights</td><td style="text-align:right;">₹{{ number_format($booking->room_price) }}</td></tr>
      @if($booking->service_charges > 0)
      <tr><td>2</td><td>Service Charges</td><td>-</td><td>-</td><td style="text-align:right;">₹{{ number_format($booking->service_charges) }}</td></tr>
      @endif
    </tbody>
  </table>
</div>

<table class="total-table">
  <tr><td>Subtotal</td><td style="text-align:right;">₹{{ number_format($booking->room_price + $booking->service_charges) }}</td></tr>
  <tr><td>GST (18%)</td><td style="text-align:right;">₹{{ number_format($booking->tax_amount) }}</td></tr>
  @if($booking->discount_amount > 0)
  <tr><td>Discount</td><td style="text-align:right;color:#2ecc71;">-₹{{ number_format($booking->discount_amount) }}</td></tr>
  @endif
  <tr class="total-row"><td>Total</td><td style="text-align:right;">₹{{ number_format($booking->total_amount) }}</td></tr>
  <tr><td>Paid</td><td style="text-align:right;color:#2ecc71;">₹{{ number_format($booking->paid_amount) }}</td></tr>
  <tr><td style="font-weight:700;">Balance Due</td><td style="text-align:right;font-weight:700;color:#8B1A1A;">₹{{ number_format($booking->balance_amount) }}</td></tr>
</table>

@if($booking->payments->count())
<div class="section" style="margin-top:30px;">
  <div class="section-title">Payment History</div>
  <table>
    <thead><tr><th>Transaction ID</th><th>Method</th><th>Date</th><th style="text-align:right;">Amount</th></tr></thead>
    <tbody>
      @foreach($booking->payments as $p)
      <tr><td>{{ $p->transaction_id }}</td><td>{{ ucfirst(str_replace('_',' ',$p->payment_method)) }}</td><td>{{ $p->paid_at?->format('d M Y') ?? '-' }}</td><td style="text-align:right;">₹{{ number_format($p->amount) }}</td></tr>
      @endforeach
    </tbody>
  </table>
</div>
@endif

<div class="footer">
  <strong>Thank you for choosing Karunadu Hotel!</strong><br>
  This is a computer-generated invoice. For queries, contact reservations@karunadu.com | +91 80 2222 3333<br>
  Palace Road, Bengaluru, Karnataka 560001 | www.karunadu.com
</div>
</body>
</html>
