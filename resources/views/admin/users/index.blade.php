@extends('layouts.admin')
@section('title','Customers')
@section('page-title','Customer Management')
@section('breadcrumb')<li class="breadcrumb-item active">Customers</li>@endsection
@section('content')
<div class="admin-table-card">
  <div class="admin-table-header">
    <h6 class="admin-table-title"><i class="fas fa-users me-2" style="color:var(--red-primary);"></i>All Customers ({{ $users->total() }})</h6>
    <form method="GET" style="display:flex;gap:8px;">
      <input type="text" name="search" class="admin-form-control" style="width:200px;" placeholder="Search..." value="{{ request('search') }}">
      <select name="status" class="admin-form-control" style="width:130px;">
        <option value="">All Status</option>
        <option value="active" {{ request('status')==='active'?'selected':'' }}>Active</option>
        <option value="inactive" {{ request('status')==='inactive'?'selected':'' }}>Inactive</option>
        <option value="banned" {{ request('status')==='banned'?'selected':'' }}>Banned</option>
      </select>
      <button type="submit" class="btn-admin-primary" style="padding:9px 18px;"><i class="fas fa-search"></i></button>
    </form>
  </div>
  <div class="table-responsive">
    <table class="admin-table">
      <thead><tr><th>Customer</th><th>Phone</th><th>City</th><th>Bookings</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($users as $u)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="{{ $u->profile_photo_url }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
              <div>
                <div style="font-weight:700;font-size:.9rem;">{{ $u->name }}</div>
                <div style="font-size:.78rem;color:var(--text-muted);">{{ $u->email }}</div>
              </div>
            </div>
          </td>
          <td>{{ $u->phone ?? '-' }}</td>
          <td>{{ $u->city ?? '-' }}</td>
          <td><span style="background:rgba(139,26,26,.1);color:var(--red-dark);padding:3px 10px;border-radius:12px;font-weight:700;font-size:.82rem;">{{ $u->bookings_count }}</span></td>
          <td>{{ $u->created_at->format('d M Y') }}</td>
          <td><span class="status-badge badge-{{ $u->status==='active'?'confirmed':($u->status==='banned'?'cancelled':'pending') }}">{{ ucfirst($u->status) }}</span></td>
          <td>
            <div style="display:flex;gap:6px;">
              <a href="{{ route('admin.users.show',$u->id) }}" class="btn-action btn-action-view"><i class="fas fa-eye"></i></a>
              <form action="{{ route('admin.users.status',$u->id) }}" method="POST">
                @csrf
                <select name="status" onchange="this.form.submit()" class="btn-action" style="border:1px solid var(--border-color);border-radius:6px;padding:5px 8px;font-size:.78rem;background:var(--cream-bg);cursor:pointer;">
                  <option value="active" {{ $u->status==='active'?'selected':'' }}>Active</option>
                  <option value="inactive" {{ $u->status==='inactive'?'selected':'' }}>Inactive</option>
                  <option value="banned" {{ $u->status==='banned'?'selected':'' }}>Banned</option>
                </select>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center py-4 text-muted">No customers found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="padding:16px 20px;">{{ $users->links() }}</div>
</div>
@endsection
