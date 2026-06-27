@extends('layouts.app')
@section('title','My Profile - Karunadu Hotel')
@section('content')

<div style="padding-top:80px;background:var(--cream-bg);min-height:100vh;">
<div class="container-xl py-5">
  <div class="row g-4">

    <!-- Sidebar -->
    <div class="col-lg-3">
      <div class="summary-card text-center mb-4">
        <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" style="width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid var(--gold-primary);margin-bottom:14px;">
        <h5 style="color:var(--red-dark);">{{ auth()->user()->name }}</h5>
        <p style="color:var(--text-muted);font-size:.85rem;">{{ auth()->user()->email }}</p>
        <span style="background:rgba(139,26,26,.1);color:var(--red-dark);padding:4px 14px;border-radius:20px;font-size:.78rem;font-weight:700;">{{ ucfirst(auth()->user()->role) }}</span>
      </div>
      <div class="summary-card">
        <nav style="display:flex;flex-direction:column;gap:4px;">
          @foreach([['profile','fas fa-user','My Profile'],['bookings.history','fas fa-calendar-check','My Bookings'],['contact','fas fa-headset','Support']] as $nav)
          <a href="{{ route($nav[0]) }}" style="display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:10px;font-size:.9rem;font-weight:600;color:{{ request()->routeIs($nav[0])?'var(--red-primary)':'var(--text-dark)' }};background:{{ request()->routeIs($nav[0])?'rgba(139,26,26,.08)':'' }};transition:all .2s;">
            <i class="{{ $nav[1] }}" style="width:16px;text-align:center;color:{{ request()->routeIs($nav[0])?'var(--red-primary)':'var(--text-muted)' }};"></i>{{ $nav[2] }}
          </a>
          @endforeach
          <form method="POST" action="{{ route('logout') }}" style="margin-top:8px;padding-top:8px;border-top:1px solid var(--border-color);">
            @csrf
            <button type="submit" style="display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:10px;font-size:.9rem;font-weight:600;color:#e74c3c;background:none;border:none;cursor:pointer;width:100%;">
              <i class="fas fa-sign-out-alt" style="width:16px;text-align:center;"></i>Logout
            </button>
          </form>
        </nav>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
      @if(session('success'))<div class="alert alert-success mb-4"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>@endif
      @if(session('error'))<div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>@endif

      <!-- Update Profile -->
      <div class="booking-card mb-4">
        <div class="booking-card-header"><h4><i class="fas fa-user-edit me-2"></i>Update Profile</h4></div>
        <div class="booking-card-body">
          <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="booking-form-label">Full Name *</label>
                <input type="text" name="name" class="booking-form-control" value="{{ old('name',auth()->user()->name) }}" required>
              </div>
              <div class="col-md-6">
                <label class="booking-form-label">Phone</label>
                <input type="text" name="phone" class="booking-form-control" value="{{ old('phone',auth()->user()->phone) }}">
              </div>
              <div class="col-md-6">
                <label class="booking-form-label">City</label>
                <input type="text" name="city" class="booking-form-control" value="{{ old('city',auth()->user()->city) }}">
              </div>
              <div class="col-md-6">
                <label class="booking-form-label">State</label>
                <input type="text" name="state" class="booking-form-control" value="{{ old('state',auth()->user()->state) }}">
              </div>
              <div class="col-md-6">
                <label class="booking-form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" class="booking-form-control" value="{{ old('date_of_birth',auth()->user()->date_of_birth?->format('Y-m-d')) }}">
              </div>
              <div class="col-md-6">
                <label class="booking-form-label">Gender</label>
                <select name="gender" class="booking-form-control">
                  <option value="">Select</option>
                  @foreach(['male'=>'Male','female'=>'Female','other'=>'Other'] as $v=>$l)
                  <option value="{{ $v }}" {{ auth()->user()->gender===$v?'selected':'' }}>{{ $l }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12">
                <label class="booking-form-label">Address</label>
                <textarea name="address" class="booking-form-control" rows="2">{{ old('address',auth()->user()->address) }}</textarea>
              </div>
              <div class="col-12">
                <label class="booking-form-label">Profile Photo</label>
                <input type="file" name="profile_photo" class="booking-form-control" accept="image/*">
              </div>
              <div class="col-12">
                <button type="submit" class="btn-confirm-booking" style="margin-top:0;width:auto;padding:13px 32px;">
                  <i class="fas fa-save me-2"></i>Save Changes
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Change Password -->
      <div class="booking-card mb-4">
        <div class="booking-card-header"><h4><i class="fas fa-lock me-2"></i>Change Password</h4></div>
        <div class="booking-card-body">
          <form action="{{ route('profile.change-password') }}" method="POST">
            @csrf
            <div class="row g-3">
              <div class="col-md-4">
                <label class="booking-form-label">Current Password *</label>
                <input type="password" name="current_password" class="booking-form-control @error('current_password') is-invalid @enderror" required>
                @error('current_password')<div class="text-danger" style="font-size:.8rem;">{{ $message }}</div>@enderror
              </div>
              <div class="col-md-4">
                <label class="booking-form-label">New Password *</label>
                <input type="password" name="password" class="booking-form-control" required>
              </div>
              <div class="col-md-4">
                <label class="booking-form-label">Confirm Password *</label>
                <input type="password" name="password_confirmation" class="booking-form-control" required>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-confirm-booking" style="margin-top:0;width:auto;padding:13px 32px;background:linear-gradient(135deg,var(--gold-dark),var(--gold-primary));color:var(--text-dark);">
                  <i class="fas fa-key me-2"></i>Change Password
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Recent Bookings -->
      <div class="booking-card">
        <div class="booking-card-header" style="display:flex;justify-content:space-between;align-items:center;">
          <h4 style="margin:0;"><i class="fas fa-calendar me-2"></i>Recent Bookings</h4>
          <a href="{{ route('bookings.history') }}" style="color:var(--gold-primary);font-size:.85rem;font-weight:700;">View All</a>
        </div>
        <div class="booking-card-body" style="padding:0;">
          <div class="table-responsive">
            <table style="width:100%;border-collapse:collapse;">
              <thead>
                <tr style="background:var(--cream-bg);">
                  <th style="padding:14px 20px;text-align:left;font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);font-weight:700;">Booking #</th>
                  <th style="padding:14px 20px;text-align:left;font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);font-weight:700;">Room</th>
                  <th style="padding:14px 20px;text-align:left;font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);font-weight:700;">Dates</th>
                  <th style="padding:14px 20px;text-align:left;font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);font-weight:700;">Amount</th>
                  <th style="padding:14px 20px;text-align:left;font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);font-weight:700;">Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($bookings as $b)
                <tr style="border-bottom:1px solid rgba(212,160,23,.1);">
                  <td style="padding:14px 20px;"><a href="{{ route('bookings.show',$b->id) }}" style="color:var(--red-primary);font-weight:700;font-size:.9rem;">{{ $b->booking_number }}</a></td>
                  <td style="padding:14px 20px;font-size:.88rem;">{{ $b->room->room_number ?? '-' }}<br><small style="color:var(--text-muted);">{{ $b->room->roomType->name ?? '' }}</small></td>
                  <td style="padding:14px 20px;font-size:.85rem;">{{ $b->check_in->format('d M Y') }}<br><small style="color:var(--text-muted);">to {{ $b->check_out->format('d M Y') }}</small></td>
                  <td style="padding:14px 20px;"><strong>₹{{ number_format($b->total_amount) }}</strong></td>
                  <td style="padding:14px 20px;"><span class="status-badge badge-{{ $b->status }}">{{ ucfirst(str_replace('_',' ',$b->status)) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding:40px;text-align:center;color:var(--text-muted);">No bookings yet. <a href="{{ route('rooms') }}" style="color:var(--red-primary);font-weight:700;">Book a room</a></td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if($bookings->hasPages())
          <div style="padding:16px 20px;">{{ $bookings->links() }}</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
</div>
@endsection
