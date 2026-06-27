@extends('layouts.admin')
@section('title','Staff Management')
@section('page-title','Staff Management')
@section('breadcrumb')<li class="breadcrumb-item active">Staff</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 style="margin:0;color:var(--red-dark);">All Staff Members</h5>
    <p style="margin:0;font-size:.85rem;color:var(--text-muted);">{{ $staff->total() }} staff members</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.staff.attendance') }}" class="btn-admin-secondary"><i class="fas fa-clipboard-check me-2"></i>Attendance</a>
    <a href="{{ route('admin.staff.create') }}" class="btn-admin-primary"><i class="fas fa-plus me-2"></i>Add Staff</a>
  </div>
</div>
<div class="admin-table-card">
  <div class="admin-table-header">
    <h6 class="admin-table-title">Staff List</h6>
    <input type="text" data-table-search="staffTable" class="admin-form-control" style="width:220px;" placeholder="Search staff...">
  </div>
  <div class="table-responsive">
    <table class="admin-table" id="staffTable">
      <thead><tr><th>Employee</th><th>Role</th><th>Department</th><th>Shift</th><th>Salary</th><th>Joining</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($staff as $s)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="{{ $s->user->profile_photo_url }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;" onerror="this.src='https://via.placeholder.com/36/8B1A1A/fff?text={{ substr($s->user->name,0,1) }}'">
              <div>
                <div style="font-weight:700;font-size:.9rem;">{{ $s->user->name }}</div>
                <div style="font-size:.78rem;color:var(--text-muted);">{{ $s->employee_id }}</div>
              </div>
            </div>
          </td>
          <td>{{ ucfirst($s->role) }}</td>
          <td>{{ $s->department ?? '-' }}</td>
          <td><span style="background:rgba(212,160,23,.12);color:var(--gold-dark);padding:3px 10px;border-radius:12px;font-size:.78rem;font-weight:700;">{{ ucfirst($s->shift) }}</span></td>
          <td>₹{{ number_format($s->salary) }}/mo</td>
          <td>{{ $s->joining_date->format('d M Y') }}</td>
          <td><span class="status-badge badge-{{ $s->status==='active'?'available':'occupied' }}">{{ ucfirst($s->status) }}</span></td>
          <td>
            <div style="display:flex;gap:6px;">
              <a href="{{ route('admin.staff.edit',$s->id) }}" class="btn-action btn-action-edit"><i class="fas fa-edit"></i></a>
              <form action="{{ route('admin.staff.destroy',$s->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Remove this staff member?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-action btn-action-delete"><i class="fas fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center py-4 text-muted">No staff members found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="padding:16px 20px;">{{ $staff->links() }}</div>
</div>
@endsection
