@extends('layouts.admin')
@section('title','Customer: '.$user->name)
@section('page-title','Customer Details')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Customers</a></li>
<li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection
@section('content')
<div class="row g-4">
  <div class="col-xl-4">
    <div class="admin-form-card mb-4">
      <div class="admin-form-body text-center">
        <img src="{{ $user->profile_photo_url }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--gold-primary);margin-bottom:14px;">
        <h5 style="color:var(--red-dark);">{{ $user->name }}</h5>
        <p style="color:var(--text-muted);font-size:.85rem;margin-bottom:16px;">{{ $user->email }}</p>
        <div style="display:flex;flex-direction:column;gap:10px;font-size:.88rem;text-align:left;">
          <div><i class="fas fa-phone me-2" style="color:var(--red-primary);width:16px;"></i>{{ $user->phone ?? 'N/A' }}</div>
          <div><i class="fas fa-map-marker-alt me-2" style="color:var(--red-primary);width:16px;"></i>{{ $user->city ?? 'N/A' }}{{ $user->state ? ', '.$user->state : '' }}</div>
          <div><i class="fas fa-calendar me-2" style="color:var(--red-primary);width:16px;"></i>Joined {{ $user->created_at->format('d M Y') }}</div>
          <div><i class="fas fa-id-card me-2" style="color:var(--red-primary);width:16px;"></i>{{ $user->id_proof_type ?? 'No ID Proof' }}</div>
        </div>
      </div>
    </div>
    <div class="admin-form-card">
      <div class="admin-form-header"><h4>Quick Stats</h4></div>
      <div class="admin-form-body">
        @php $totalSpent = $user->bookings->sum('total_amount'); $completedBookings = $user->bookings->where('status','checked_out')->count(); @endphp
        <div style="display:flex;flex-direction:column;gap:12px;">
          <div style="background:var(--cream-bg);border-radius:10px;padding:14px;display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Total Bookings</span><strong>{{ $user->bookings->count() }}</strong></div>
          <div style="background:var(--cream-bg);border-radius:10px;padding:14px;display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Completed Stays</span><strong>{{ $completedBookings }}</strong></div>
          <div style="background:var(--cream-bg);border-radius:10px;padding:14px;display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Total Spent</span><strong style="color:var(--red-primary);">₹{{ number_format($totalSpent) }}</strong></div>
          <div style="background:var(--cream-bg);border-radius:10px;padding:14px;display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Reviews</span><strong>{{ $user->reviews->count() }}</strong></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-8">
    <div class="admin-table-card">
      <div class="admin-table-header"><h6 class="admin-table-title">Booking History</h6></div>
      <div class="table-responsive">
        <table class="admin-table">
          <thead><tr><th>Booking #</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Amount</th><th>Status</th><th></th></tr></thead>
          <tbody>
            @forelse($user->bookings as $b)
            <tr>
              <td><strong style="color:var(--red-primary);">{{ $b->booking_number }}</strong></td>
              <td>{{ $b->room->room_number ?? '-' }} <small class="text-muted">{{ $b->room->roomType->name ?? '' }}</small></td>
              <td>{{ $b->check_in->format('d M Y') }}</td>
              <td>{{ $b->check_out->format('d M Y') }}</td>
              <td>₹{{ number_format($b->total_amount) }}</td>
              <td><span class="status-badge badge-{{ $b->status }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span></td>
              <td><a href="{{ route('admin.bookings.show',$b->id) }}" class="btn-action btn-action-view"><i class="fas fa-eye"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center py-3 text-muted">No bookings</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
