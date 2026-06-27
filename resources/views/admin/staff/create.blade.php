@extends('layouts.admin')
@section('title','Add Staff')
@section('page-title','Add Staff Member')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}">Staff</a></li>
<li class="breadcrumb-item active">Add Staff</li>
@endsection
@section('content')
<div class="row g-4">
  <div class="col-xl-8">
    <div class="admin-form-card">
      <div class="admin-form-header"><h4><i class="fas fa-user-plus me-2"></i>Add New Staff Member</h4></div>
      <form action="{{ route('admin.staff.store') }}" method="POST" class="admin-form-body">
        @csrf
        @if($errors->any())
          <div class="alert alert-danger mb-3">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif
        <div style="font-size:.8rem;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-bottom:14px;border-bottom:1px solid var(--border-color);padding-bottom:8px;">Personal Information</div>
        <div class="row g-3 mb-4">
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Full Name *</label><input type="text" name="name" class="admin-form-control" value="{{ old('name') }}" required placeholder="John Doe"></div></div>
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Email *</label><input type="email" name="email" class="admin-form-control" value="{{ old('email') }}" required placeholder="john@example.com"></div></div>
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Phone *</label><input type="text" name="phone" class="admin-form-control" value="{{ old('phone') }}" required placeholder="+91 9999999999"></div></div>
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Password *</label><input type="password" name="password" class="admin-form-control" required placeholder="Min 6 characters"></div></div>
          <div class="col-md-12"><div class="admin-form-group"><label class="admin-form-label">Address</label><input type="text" name="address" class="admin-form-control" value="{{ old('address') }}" placeholder="Staff address"></div></div>
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Emergency Contact</label><input type="text" name="emergency_contact" class="admin-form-control" value="{{ old('emergency_contact') }}" placeholder="+91 9999999999"></div></div>
        </div>
        <div style="font-size:.8rem;font-weight:700;text-transform:uppercase;color:var(--text-muted);margin-bottom:14px;border-bottom:1px solid var(--border-color);padding-bottom:8px;">Employment Details</div>
        <div class="row g-3">
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Role *</label><select name="role" class="admin-form-control" required><option value="">Select Role</option>@foreach(['receptionist','cleaner','manager','chef','security','maintenance'] as $r)<option value="{{ $r }}" {{ old('role')===$r?'selected':'' }}>{{ ucfirst($r) }}</option>@endforeach</select></div></div>
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Department</label><input type="text" name="department" class="admin-form-control" value="{{ old('department') }}" placeholder="Front Desk, Kitchen..."></div></div>
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Shift *</label><select name="shift" class="admin-form-control" required><option value="morning" {{ old('shift')==='morning'?'selected':'' }}>Morning</option><option value="evening" {{ old('shift')==='evening'?'selected':'' }}>Evening</option><option value="night" {{ old('shift')==='night'?'selected':'' }}>Night</option></select></div></div>
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Monthly Salary (₹) *</label><input type="number" name="salary" class="admin-form-control" value="{{ old('salary') }}" required placeholder="25000"></div></div>
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Joining Date *</label><input type="date" name="joining_date" class="admin-form-control" value="{{ old('joining_date', date('Y-m-d')) }}" required></div></div>
        </div>
        <div class="admin-form-footer"><a href="{{ route('admin.staff.index') }}" class="btn-admin-secondary">Cancel</a><button type="submit" class="btn-admin-primary"><i class="fas fa-user-plus me-2"></i>Add Staff Member</button></div>
      </form>
    </div>
  </div>
</div>
@endsection
