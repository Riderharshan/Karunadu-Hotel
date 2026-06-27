@extends('layouts.app')
@section('title','My Bookings - Karunadu Hotel')
@section('content')
<div style="padding-top:80px;background:var(--cream-bg);min-height:100vh;">
<div class="container-xl py-5">
  <div class="row mb-4">
    <div class="col-12">
      <h2 style="color:var(--red-dark);">My <em style="font-family:var(--font-display);font-style:italic;">Bookings</em></h2>
      <p style="color:var(--text-muted);">All your booking history at Karunadu Hotel</p>
    </div>
  </div>
  @forelse($bookings as $b)
  <div class="booking-card mb-4" data-aos="fade-up">
    <div style="display:flex;flex-wrap:wrap;gap:0;">
      <div style="width:200px;flex-shrink:0;">
        <img src="{{ $b->room->primary_image_url }}" alt="Room {{ $b->room->room_number }}" style="width:100%;height:160px;object-fit:cover;border-radius:var(--radius-lg) 0 0 var(--radius-lg);" onerror="this.src='https://via.placeholder.com/200x160/8B1A1A/F5E6C8?text=Room+{{ $b->room->room_number }}'">
      </div>
      <div style="flex:1;padding:24px;display:flex;flex-direction:column;justify-content:space-between;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:10px;">
          <div>
            <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--gold-dark);margin-bottom:4px;">{{ $b->booking_number }}</div>
            <h5 style="margin:0;color:var(--red-dark);">Room {{ $b->room->room_number }} — {{ $b->room->roomType->name ?? '' }}</h5>
            <div style="margin-top:8px;font-size:.88rem;color:var(--text-muted);display:flex;gap:20px;flex-wrap:wrap;">
              <span><i class="fas fa-calendar-alt me-1" style="color:var(--red-primary);"></i>{{ $b->check_in->format('d M Y') }} → {{ $b->check_out->format('d M Y') }}</span>
              <span><i class="fas fa-moon me-1" style="color:var(--red-primary);"></i>{{ $b->total_nights }} nights</span>
              <span><i class="fas fa-users me-1" style="color:var(--red-primary);"></i>{{ $b->adults + $b->children }} guests</span>
            </div>
          </div>
          <div style="text-align:right;">
            <span class="status-badge badge-{{ $b->status }}" style="display:block;margin-bottom:6px;">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span>
            <div style="font-size:1.2rem;font-family:var(--font-display);font-weight:700;color:var(--red-primary);">₹{{ number_format($b->total_amount) }}</div>
            <div style="font-size:.78rem;color:var(--text-muted);">Payment: {{ ucfirst($b->payment_status) }}</div>
          </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap;">
          <a href="{{ route('bookings.show',$b->id) }}" class="btn-book-room" style="padding:9px 20px;font-size:.85rem;"><i class="fas fa-eye me-2"></i>View Details</a>
          @if($b->balance_amount > 0 && in_array($b->status,['pending','confirmed']))
          <a href="{{ route('bookings.payment',$b->id) }}" class="btn-book-room" style="padding:9px 20px;font-size:.85rem;background:linear-gradient(135deg,var(--gold-dark),var(--gold-primary));color:var(--text-dark);"><i class="fas fa-rupee-sign me-2"></i>Pay ₹{{ number_format($b->balance_amount) }}</a>
          @endif
          @if(in_array($b->status,['pending','confirmed']))
          <button onclick="cancelBooking({{ $b->id }},'{{ $b->booking_number }}')" style="padding:9px 20px;font-size:.85rem;border:2px solid #e74c3c;color:#e74c3c;background:transparent;border-radius:8px;font-weight:700;cursor:pointer;transition:all .2s;" onmouseenter="this.style.background='#e74c3c';this.style.color='#fff'" onmouseleave="this.style.background='transparent';this.style.color='#e74c3c'"><i class="fas fa-times me-2"></i>Cancel</button>
          @endif
        </div>
      </div>
    </div>
  </div>
  @empty
  <div class="empty-state" style="padding:80px 20px;">
    <i class="fas fa-calendar-times" style="font-size:4rem;color:var(--border-color);display:block;margin-bottom:16px;"></i>
    <h4>No bookings yet</h4>
    <p style="color:var(--text-muted);">Start your Karnataka royal experience today!</p>
    <a href="{{ route('rooms') }}" class="btn-primary-custom mt-3">Browse Rooms</a>
  </div>
  @endforelse
  @if($bookings->hasPages())<div class="mt-4">{{ $bookings->links() }}</div>@endif
</div>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;display:none;align-items:center;justify-content:center;">
  <div style="background:var(--white);border-radius:16px;padding:32px;width:100%;max-width:440px;margin:20px;">
    <h5 style="color:var(--red-dark);margin-bottom:12px;">Cancel Booking</h5>
    <p id="cancelText" style="color:var(--text-muted);font-size:.9rem;margin-bottom:16px;"></p>
    <form id="cancelForm" method="POST">
      @csrf
      <textarea name="cancellation_reason" class="booking-form-control" rows="3" placeholder="Reason for cancellation (required)" required style="margin-bottom:16px;"></textarea>
      <div style="display:flex;gap:10px;">
        <button type="button" onclick="document.getElementById('cancelModal').style.display='none'" class="btn-book-room" style="flex:1;background:var(--cream-bg);color:var(--text-dark);">Keep Booking</button>
        <button type="submit" style="flex:1;padding:12px;background:#e74c3c;color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer;">Yes, Cancel</button>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
function cancelBooking(id, number) {
  document.getElementById('cancelText').textContent = `Are you sure you want to cancel booking ${number}?`;
  document.getElementById('cancelForm').action = `/bookings/${id}/cancel`;
  document.getElementById('cancelModal').style.display = 'flex';
}
document.getElementById('cancelModal')?.addEventListener('click', function(e) {
  if(e.target===this) this.style.display='none';
});
</script>
@endpush
