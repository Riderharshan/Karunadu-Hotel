@extends('layouts.admin')
@section('title','Rooms Management')
@section('page-title','Rooms Management')
@section('breadcrumb')<li class="breadcrumb-item active">Rooms</li>@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="badge bg-danger me-2">{{ $rooms->total() }} Rooms</span>
    </div>
    <a href="{{ route('admin.rooms.create') }}" class="btn-admin-primary">
        <i class="fas fa-plus me-2"></i>Add New Room
    </a>
</div>

<!-- Filters -->
<div class="admin-filter-bar mb-4">
    <form action="{{ route('admin.rooms.index') }}" method="GET" class="d-flex gap-2 flex-wrap">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search room #..." value="{{ request('search') }}" style="width:180px;">
        <select name="type" class="form-select form-select-sm" style="width:160px;">
            <option value="">All Types</option>
            @foreach($roomTypes as $type)
                <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select form-select-sm" style="width:150px;">
            <option value="">All Status</option>
            @foreach(['available','occupied','maintenance','reserved'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    </form>
</div>

<div class="admin-table-card">
    <div class="table-responsive">
        <table class="table admin-table align-middle">
            <thead>
                <tr>
                    <th>Room</th>
                    <th>Type</th>
                    <th>Floor</th>
                    <th>AC</th>
                    <th>Price/Night</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $room->primary_image_url }}" alt="" style="width:55px;height:45px;object-fit:cover;border-radius:6px;"
                                onerror="this.src='https://via.placeholder.com/55x45/8B1A1A/F5E6C8?text={{ $room->room_number }}'">
                            <strong>{{ $room->room_number }}</strong>
                        </div>
                    </td>
                    <td>{{ $room->roomType->name ?? '—' }}</td>
                    <td>{{ $room->floor_number }}</td>
                    <td>
                        @if($room->ac_type === 'ac')
                            <span class="badge bg-info"><i class="fas fa-snowflake me-1"></i>AC</span>
                        @else
                            <span class="badge bg-secondary">Non-AC</span>
                        @endif
                    </td>
                    <td><strong>₹{{ number_format($room->price_per_night) }}</strong></td>
                    <td>
                        <span class="status-badge status-{{ $room->status }}">{{ ucfirst($room->status) }}</span>
                    </td>
                    <td>
                        @if($room->is_featured)
                            <i class="fas fa-star text-warning"></i>
                        @else
                            <i class="far fa-star text-muted"></i>
                        @endif
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('rooms.show', $room) }}" class="action-btn view" title="View" target="_blank"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="action-btn edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="d-inline" onsubmit="return confirm('Delete this room?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn delete" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">No rooms found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $rooms->links() }}</div>
</div>
@endsection
