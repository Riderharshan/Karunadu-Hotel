@extends('layouts.admin')
@section('title','Booking #'.$booking->booking_number)
@section('page-title','Booking Details')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Bookings</a></li>
<li class="breadcrumb-item active">#{{ $booking->booking_number }}</li>
@endsection

@section('content')
<div class="row g-4">
  {{-- LEFT: Booking Info --}}
  <div class="col-xl-8">
    {{-- Header card --}}
    <div class="admin-form-card mb-4">
      <div class="admin-form-header d-flex justify-content-between align-items-center">
        <h4><i class="fas fa-calendar-check me-2"></i>{{ $booking->booking_number }}</h4>
        <span class="status-badge badge-{{ $booking->status }}" style="font-size:.9rem;">{{ ucfirst(str_replace('_',' ',$booking->status)) }}</span>
      </div>
      <div class="admin-form-body">
        <div class="row g-4">
          <div class="col-md-6">
            <div style="background:var(--cream-bg);border-radius:12px;padding:20px;">
              <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted);margin-bottom:12px;">Guest Information</div>
              <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                <img src="{{ $booking->user->profile_photo_url }}" style="width:48px;height:48px;border-radius:50%;object-fit:cover;">
                <div>
                  <strong>{{ $booking->user->name }}</strong><br>
                  <small class="text-muted">{{ $booking->user->email }}</small>
                </div>
              </div>
              <div style="font-size:.85rem;"><i class="fas fa-phone me-2" style="color:var(--red-primary);"></i>{{ $booking->user->phone ?? 'N/A' }}</div>
            </div>
          </div>
          <div class="col-md-6">
            <div style="background:var(--cream-bg);border-radius:12px;padding:20px;">
              <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-muted);margin-bottom:12px;">Stay Details</div>
              <div class="row g-2" style="font-size:.88rem;">
                <div class="col-6"><strong>Check-in</strong><div>{{ $booking->check_in->format('d M Y') }}</div></div>
                <div class="col-6"><strong>Check-out</strong><div>{{ $booking->check_out->format('d M Y') }}</div></div>
                <div class="col-6"><strong>Nights</strong><div>{{ $booking->total_nights }}</div></div>
                <div class="col-6"><strong>Guests</strong><div>{{ $booking->adults }} Adults, {{ $booking->children }} Children</div></div>
                <div class="col-12"><strong>Room</strong><div>{{ $booking->room->room_number }} — {{ $booking->room->roomType->name ?? '' }}</div></div>
              </div>
            </div>
          </div>
        </div>

        @if($booking->special_requests)
        <div style="margin-top:16px;padding:14px 18px;background:rgba(212,160,23,.08);border-radius:10px;border-left:3px solid var(--gold-primary);">
          <strong style="font-size:.8rem;color:var(--gold-dark);">Special Requests:</strong>
          <p style="margin:4px 0 0;font-size:.88rem;">{{ $booking->special_requests }}</p>
        </div>
        @endif

        {{-- Status update --}}
        <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border-color);">
          <div style="font-size:.8rem;font-weight:700;text-transform:uppercase;margin-bottom:10px;color:var(--text-muted);">Update Status</div>
          <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" style="display:flex;gap:10px;flex-wrap:wrap;">
            @csrf
            <select name="status" class="admin-form-control" style="max-width:200px;">
              @foreach(['pending','confirmed','checked_in','checked_out','cancelled','no_show'] as $s)
              <option value="{{ $s }}" {{ $booking->status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
              @endforeach
            </select>
            <button type="submit" class="btn-admin-primary"><i class="fas fa-sync-alt me-2"></i>Update</button>
            <a href="{{ route('admin.bookings.invoice-pdf',$booking->id) }}" class="btn-admin-secondary"><i class="fas fa-file-pdf me-2"></i>Invoice PDF</a>
          </form>
        </div>
      </div>
    </div>

    {{-- Payments --}}
    <div class="admin-table-card mb-4">
      <div class="admin-table-header">
        <h6 class="admin-table-title"><i class="fas fa-rupee-sign me-2" style="color:var(--gold-dark);"></i>Payments</h6>
      </div>
      <div class="table-responsive">
        <table class="admin-table">
          <thead><tr><th>Transaction</th><th>Method</th><th>Type</th><th>Amount</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
            @forelse($booking->payments as $p)
            <tr>
              <td><code style="font-size:.8rem;">{{ $p->transaction_id }}</code></td>
              <td>{{ ucfirst(str_replace('_',' ',$p->payment_method)) }}</td>
              <td>{{ ucfirst($p->payment_type) }}</td>
              <td><strong>₹{{ number_format($p->amount) }}</strong></td>
              <td>{{ $p->paid_at ? $p->paid_at->format('d M Y') : '-' }}</td>
              <td><span class="status-badge badge-{{ $p->status === 'success' ? 'confirmed' : 'pending' }}">{{ ucfirst($p->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-3 text-muted">No payments recorded</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{-- Add payment --}}
      <div style="padding:20px;border-top:1px solid var(--border-color);">
        <div style="font-size:.8rem;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-bottom:12px;">Add Payment</div>
        <form action="{{ route('admin.bookings.payment',$booking->id) }}" method="POST">
          @csrf
          <div class="row g-2">
            <div class="col-md-3"><input name="amount" type="number" step="0.01" class="admin-form-control" placeholder="Amount" value="{{ $booking->balance_amount }}" required></div>
            <div class="col-md-3"><select name="payment_method" class="admin-form-control"><option value="cash">Cash</option><option value="upi">UPI</option><option value="card">Card</option><option value="net_banking">Net Banking</option></select></div>
            <div class="col-md-3"><select name="payment_type" class="admin-form-control"><option value="full">Full</option><option value="partial">Partial</option><option value="advance">Advance</option></select></div>
            <div class="col-md-3"><button type="submit" class="btn-admin-primary w-100"><i class="fas fa-plus me-2"></i>Add</button></div>
          </div>
        </form>
      </div>
    </div>

    {{-- Service Requests --}}
    @if($booking->serviceRequests->count())
    <div class="admin-table-card">
      <div class="admin-table-header"><h6 class="admin-table-title"><i class="fas fa-concierge-bell me-2" style="color:var(--gold-dark);"></i>Service Requests</h6></div>
      <div class="table-responsive">
        <table class="admin-table">
          <thead><tr><th>Service</th><th>Status</th><th>Amount</th><th>Requested</th></tr></thead>
          <tbody>
            @foreach($booking->serviceRequests as $sr)
            <tr><td>{{ $sr->service->name ?? '-' }}</td><td><span class="status-badge badge-{{ $sr->status === 'completed' ? 'confirmed' : 'pending' }}">{{ ucfirst($sr->status) }}</span></td><td>₹{{ number_format($sr->amount) }}</td><td>{{ $sr->created_at->format('d M Y') }}</td></tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @endif
  </div>

  {{-- RIGHT: Summary --}}
  <div class="col-xl-4">
    <div class="admin-form-card mb-4">
      <div class="admin-form-header"><h4><i class="fas fa-receipt me-2"></i>Invoice Summary</h4></div>
      <div class="admin-form-body">
        <div style="display:flex;flex-direction:column;gap:10px;font-size:.9rem;">
          @php $rows=[['Room Charges','₹'.number_format($booking->room_price)],['Service Charges','₹'.number_format($booking->service_charges)],['Tax (18%)','₹'.number_format($booking->tax_amount)],['Discount','-₹'.number_format($booking->discount_amount)]]; @endphp
          @foreach($rows as $r)
          <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">{{ $r[0] }}</span><span>{{ $r[1] }}</span></div>
          @endforeach
          <div style="border-top:2px solid var(--border-color);padding-top:10px;display:flex;justify-content:space-between;font-weight:700;font-size:1.1rem;"><span>Total</span><span style="color:var(--red-primary);">₹{{ number_format($booking->total_amount) }}</span></div>
          <div style="display:flex;justify-content:space-between;"><span style="color:#2ecc71;font-weight:700;">Paid</span><span style="color:#2ecc71;font-weight:700;">₹{{ number_format($booking->paid_amount) }}</span></div>
          <div style="display:flex;justify-content:space-between;"><span style="color:var(--red-primary);font-weight:700;">Balance</span><span style="color:var(--red-primary);font-weight:700;">₹{{ number_format($booking->balance_amount) }}</span></div>
        </div>
        <div style="margin-top:16px;">
          <span class="status-badge badge-{{ $booking->payment_status === 'paid' ? 'confirmed' : 'pending' }}" style="width:100%;justify-content:center;">
            Payment: {{ ucfirst($booking->payment_status) }}
          </span>
        </div>
      </div>
    </div>

    {{-- Room Image --}}
    @if($booking->room->images->count())
    <div class="admin-form-card">
      <div class="admin-form-header"><h4><i class="fas fa-bed me-2"></i>Room {{ $booking->room->room_number }}</h4></div>
      <img src="{{ $booking->room->primary_image_url }}" style="width:100%;height:180px;object-fit:cover;" alt="Room">
      <div class="admin-form-body" style="padding-top:16px;">
        <div style="font-size:.9rem;"><strong>Type:</strong> {{ $booking->room->roomType->name ?? '-' }}<br>
        <strong>Floor:</strong> {{ $booking->room->floor_number }}<br>
        <strong>AC:</strong> {{ strtoupper($booking->room->ac_type) }}<br>
        <strong>Rate:</strong> ₹{{ number_format($booking->room->price_per_night) }}/night</div>
      </div>
    </div>
    @endif
  </div>
</div>
@endsection
