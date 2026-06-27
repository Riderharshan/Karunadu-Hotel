@extends('layouts.admin')
@section('title','Attendance')
@section('page-title','Staff Attendance')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.staff.index') }}">Staff</a></li>
<li class="breadcrumb-item active">Attendance</li>
@endsection
@section('content')
<div class="admin-table-card">
  <div class="admin-table-header">
    <h6 class="admin-table-title"><i class="fas fa-clipboard-check me-2" style="color:var(--red-primary);"></i>Today's Attendance — {{ now()->format('d M Y') }}</h6>
  </div>
  <div class="table-responsive">
    <table class="admin-table">
      <thead><tr><th>Employee</th><th>Role</th><th>Shift</th><th>Check-in</th><th>Check-out</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        @forelse($staff as $s)
        @php $att = $s->attendance->first(); @endphp
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="{{ $s->user->profile_photo_url }}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
              <div><div style="font-weight:700;font-size:.88rem;">{{ $s->user->name }}</div><div style="font-size:.75rem;color:var(--text-muted);">{{ $s->employee_id }}</div></div>
            </div>
          </td>
          <td>{{ ucfirst($s->role) }}</td>
          <td>{{ ucfirst($s->shift) }}</td>
          <td>{{ $att?->check_in ?? '-' }}</td>
          <td>{{ $att?->check_out ?? '-' }}</td>
          <td>
            @if($att)
              <span class="status-badge badge-{{ $att->status==='present'?'confirmed':($att->status==='absent'?'cancelled':'pending') }}">{{ ucfirst(str_replace('_',' ',$att->status)) }}</span>
            @else
              <span class="status-badge badge-maintenance">Not Marked</span>
            @endif
          </td>
          <td>
            <form action="{{ route('admin.staff.attendance.mark') }}" method="POST" style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
              @csrf
              <input type="hidden" name="staff_id" value="{{ $s->id }}">
              <select name="status" class="admin-form-control" style="width:110px;padding:7px 10px;font-size:.8rem;">
                @foreach(['present','absent','half_day','leave'] as $opt)
                  <option value="{{ $opt }}" {{ $att?->status===$opt?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$opt)) }}</option>
                @endforeach
              </select>
              <input type="time" name="check_in" value="{{ $att?->check_in }}" class="admin-form-control" style="width:100px;padding:7px 10px;font-size:.8rem;">
              <button type="submit" class="btn-action btn-action-approve" style="font-size:.8rem;"><i class="fas fa-check me-1"></i>Mark</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center py-4 text-muted">No active staff found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
