@extends('layouts.admin')
@section('title','New Booking')
@section('page-title','Create Booking')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Bookings</a></li>
<li class="breadcrumb-item active">Create</li>
@endsection
@section('content')
<div class="row g-4">
  <div class="col-xl-8">
    <div class="admin-form-card">
      <div class="admin-form-header"><h4><i class="fas fa-plus me-2"></i>New Booking</h4></div>
      <form action="{{ route('admin.bookings.store') }}" method="POST" class="admin-form-body">
        @csrf
        <div class="row g-3">
          <div class="col-md-6">
            <div class="admin-form-group">
              <label class="admin-form-label">Customer</label>
              <select name="user_id" class="admin-form-control" required>
                <option value="">Select Customer</option>
                @foreach($customers as $c)
                  <option value="{{ $c->id }}" {{ old('user_id')==$c->id?'selected':'' }}>{{ $c->name }} ({{ $c->email }})</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="admin-form-group">
              <label class="admin-form-label">Room</label>
              <select name="room_id" class="admin-form-control" required id="roomSelect">
                <option value="">Select Room</option>
                @foreach($rooms as $r)
                  <option value="{{ $r->id }}" data-price="{{ $r->price_per_night }}" {{ old('room_id')==$r->id?'selected':'' }}>
                    Room {{ $r->room_number }} — {{ $r->roomType->name }} — ₹{{ number_format($r->price_per_night) }}/night
                  </option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="admin-form-group">
              <label class="admin-form-label">Check-in Date</label>
              <input type="date" name="check_in" class="admin-form-control" value="{{ old('check_in') }}" required id="checkIn">
            </div>
          </div>
          <div class="col-md-6">
            <div class="admin-form-group">
              <label class="admin-form-label">Check-out Date</label>
              <input type="date" name="check_out" class="admin-form-control" value="{{ old('check_out') }}" required id="checkOut">
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Adults</label>
              <input type="number" name="adults" class="admin-form-control" value="{{ old('adults',1) }}" min="1" max="10" required>
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Children</label>
              <input type="number" name="children" class="admin-form-control" value="{{ old('children',0) }}" min="0" max="5">
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Status</label>
              <select name="status" class="admin-form-control">
                <option value="confirmed">Confirmed</option>
                <option value="pending">Pending</option>
                <option value="checked_in">Checked In</option>
              </select>
            </div>
          </div>
          <div class="col-12">
            <div class="admin-form-group">
              <label class="admin-form-label">Special Requests</label>
              <textarea name="special_requests" class="admin-form-control" rows="3" placeholder="Any special requests...">{{ old('special_requests') }}</textarea>
            </div>
          </div>
          {{-- Price preview --}}
          <div class="col-12">
            <div id="pricePreview" style="background:var(--cream-bg);border-radius:10px;padding:16px;display:none;">
              <div style="font-size:.8rem;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-bottom:10px;">Price Estimate</div>
              <div style="display:flex;justify-content:space-between;font-size:.9rem;margin-bottom:6px;"><span>Nights</span><span id="previewNights">-</span></div>
              <div style="display:flex;justify-content:space-between;font-size:.9rem;margin-bottom:6px;"><span>Room Total</span><span id="previewRoom">-</span></div>
              <div style="display:flex;justify-content:space-between;font-size:.9rem;margin-bottom:6px;"><span>Tax (18%)</span><span id="previewTax">-</span></div>
              <div style="display:flex;justify-content:space-between;font-weight:700;font-size:1rem;border-top:1px solid var(--border-color);padding-top:8px;margin-top:4px;"><span>Total</span><span id="previewTotal" style="color:var(--red-primary);">-</span></div>
            </div>
          </div>
        </div>
        <div class="admin-form-footer" style="margin-top:0;">
          <a href="{{ route('admin.bookings.index') }}" class="btn-admin-secondary">Cancel</a>
          <button type="submit" class="btn-admin-primary"><i class="fas fa-save me-2"></i>Create Booking</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
const ci=document.getElementById('checkIn'),co=document.getElementById('checkOut'),rs=document.getElementById('roomSelect');
function updatePreview(){
  if(!ci.value||!co.value||!rs.value)return;
  const nights=Math.round((new Date(co.value)-new Date(ci.value))/86400000);
  if(nights<=0)return;
  const price=parseFloat(rs.selectedOptions[0]?.dataset.price||0);
  const room=price*nights,tax=room*.18,total=room+tax;
  document.getElementById('pricePreview').style.display='block';
  document.getElementById('previewNights').textContent=nights+' night'+(nights>1?'s':'');
  document.getElementById('previewRoom').textContent='₹'+room.toLocaleString('en-IN');
  document.getElementById('previewTax').textContent='₹'+Math.round(tax).toLocaleString('en-IN');
  document.getElementById('previewTotal').textContent='₹'+Math.round(total).toLocaleString('en-IN');
}
[ci,co,rs].forEach(el=>el?.addEventListener('change',updatePreview));
</script>
@endpush
