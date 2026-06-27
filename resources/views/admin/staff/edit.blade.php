@extends('layouts.admin')
@section('title','Edit Staff')
@section('page-title','Edit Staff Member')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}">Staff</a></li>
<li class="breadcrumb-item active">Edit</li>
@endsection
@section('content')
<div class="row g-4">
  <div class="col-xl-8">
    <div class="admin-form-card">
      <div class="admin-form-header"><h4><i class="fas fa-user-edit me-2"></i>Edit: {{ $staff->user->name }}</h4></div>
      <form action="{{ route('admin.staff.update',$staff->id) }}" method="POST" class="admin-form-body">
        @csrf @method('PUT')
        <div class="row g-3">
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Full Name</label><input type="text" name="name" class="admin-form-control" value="{{ old('name',$staff->user->name) }}"></div></div>
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Phone</label><input type="text" name="phone" class="admin-form-control" value="{{ old('phone',$staff->user->phone) }}"></div></div>
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Role *</label><select name="role" class="admin-form-control" required>@foreach(['receptionist','cleaner','manager','chef','security','maintenance'] as $r)<option value="{{ $r }}" {{ $staff->role===$r?'selected':'' }}>{{ ucfirst($r) }}</option>@endforeach</select></div></div>
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Department</label><input type="text" name="department" class="admin-form-control" value="{{ old('department',$staff->department) }}"></div></div>
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Shift *</label><select name="shift" class="admin-form-control" required><option value="morning" {{ $staff->shift==='morning'?'selected':'' }}>Morning</option><option value="evening" {{ $staff->shift==='evening'?'selected':'' }}>Evening</option><option value="night" {{ $staff->shift==='night'?'selected':'' }}>Night</option></select></div></div>
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Salary (₹) *</label><input type="number" name="salary" class="admin-form-control" value="{{ old('salary',$staff->salary) }}" required></div></div>
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Status *</label><select name="status" class="admin-form-control" required>@foreach(['active','inactive','on_leave'] as $s)<option value="{{ $s }}" {{ $staff->status===$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select></div></div>
          <div class="col-md-4"><div class="admin-form-group"><label class="admin-form-label">Joining Date</label><input type="date" name="joining_date" class="admin-form-control" value="{{ $staff->joining_date->format('Y-m-d') }}"></div></div>
          <div class="col-12"><div class="admin-form-group"><label class="admin-form-label">Address</label><input type="text" name="address" class="admin-form-control" value="{{ old('address',$staff->address) }}"></div></div>
          <div class="col-md-6"><div class="admin-form-group"><label class="admin-form-label">Emergency Contact</label><input type="text" name="emergency_contact" class="admin-form-control" value="{{ old('emergency_contact',$staff->emergency_contact) }}"></div></div>
        </div>
        <div class="admin-form-footer"><a href="{{ route('admin.staff.index') }}" class="btn-admin-secondary">Cancel</a><button type="submit" class="btn-admin-primary"><i class="fas fa-save me-2"></i>Save Changes</button></div>
      </form>
    </div>
  </div>
</div>
@endsection
