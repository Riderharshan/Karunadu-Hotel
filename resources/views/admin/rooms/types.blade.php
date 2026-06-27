@extends('layouts.admin')
@section('title','Room Types')
@section('page-title','Room Types')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.rooms.index') }}">Rooms</a></li>
<li class="breadcrumb-item active">Room Types</li>
@endsection
@section('content')
<div class="row g-4">
  <div class="col-xl-8">
    <div class="admin-table-card">
      <div class="admin-table-header"><h6 class="admin-table-title"><i class="fas fa-layer-group me-2" style="color:var(--red-primary);"></i>Room Types</h6></div>
      <div class="table-responsive">
        <table class="admin-table">
          <thead><tr><th>Name</th><th>Base Price</th><th>Max Occupancy</th><th>Total Rooms</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
            @forelse($roomTypes as $t)
            <tr>
              <td><strong>{{ $t->name }}</strong><br><small class="text-muted">{{ $t->slug }}</small></td>
              <td>₹{{ number_format($t->base_price) }}/night</td>
              <td>{{ $t->max_occupancy }} guests</td>
              <td><span style="background:rgba(139,26,26,.1);color:var(--red-dark);padding:3px 10px;border-radius:12px;font-weight:700;font-size:.82rem;">{{ $t->rooms_count }}</span></td>
              <td><span class="status-badge badge-{{ $t->is_active?'confirmed':'cancelled' }}">{{ $t->is_active?'Active':'Inactive' }}</span></td>
              <td>
                <div style="display:flex;gap:6px;">
                  <a href="{{ route('admin.rooms.index',['type'=>$t->id]) }}" class="btn-action btn-action-view"><i class="fas fa-bed"></i></a>
                </div>
              </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-4 text-muted">No room types found</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div style="padding:16px 20px;">{{ $roomTypes->links() }}</div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="admin-form-card">
      <div class="admin-form-header"><h4><i class="fas fa-plus me-2"></i>Add Room Type</h4></div>
      <form action="{{ route('admin.room-types.store') }}" method="POST" class="admin-form-body">
        @csrf
        @if(session('success'))<div class="alert alert-success mb-3">{{ session('success') }}</div>@endif
        <div class="admin-form-group">
          <label class="admin-form-label">Name *</label>
          <input type="text" name="name" class="admin-form-control" placeholder="e.g. Presidential Suite" required>
        </div>
        <div class="admin-form-group">
          <label class="admin-form-label">Base Price (₹) *</label>
          <input type="number" name="base_price" class="admin-form-control" placeholder="5000" required>
        </div>
        <div class="admin-form-group">
          <label class="admin-form-label">Max Occupancy *</label>
          <input type="number" name="max_occupancy" class="admin-form-control" value="2" min="1" required>
        </div>
        <div class="admin-form-group">
          <label class="admin-form-label">Total Rooms</label>
          <input type="number" name="total_rooms" class="admin-form-control" value="1" min="1">
        </div>
        <div class="admin-form-group">
          <label class="admin-form-label">Description</label>
          <textarea name="description" class="admin-form-control" rows="3" placeholder="Room type description..."></textarea>
        </div>
        <div class="admin-form-footer"><button type="submit" class="btn-admin-primary w-100"><i class="fas fa-plus me-2"></i>Add Room Type</button></div>
      </form>
    </div>
  </div>
</div>
@endsection
