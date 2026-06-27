@extends('layouts.admin')
@section('title','Staff Call Requests')
@section('page-title','Staff Call Requests')
@section('breadcrumb')<li class="breadcrumb-item active">Staff Calls</li>@endsection
@section('content')
<div class="admin-table-card">
  <div class="admin-table-header">
    <h6 class="admin-table-title"><i class="fas fa-bell me-2" style="color:var(--gold-dark);"></i>All Staff Call Requests</h6>
    <span style="font-size:.82rem;color:var(--text-muted);">Auto-refreshes every 30 seconds</span>
  </div>
  <div class="table-responsive">
    <table class="admin-table" id="callsTable">
      <thead><tr><th>Room</th><th>Guest</th><th>Type</th><th>Message</th><th>Requested</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($calls as $call)
        <tr id="callRow-{{ $call->id }}" style="{{ $call->status==='pending'?'background:rgba(212,160,23,.05);':'' }}">
          <td>
            <div style="font-size:1.2rem;font-weight:700;color:var(--red-dark);">{{ $call->room_number }}</div>
          </td>
          <td>
            <div style="font-weight:700;font-size:.88rem;">{{ $call->user->name }}</div>
            <div style="font-size:.78rem;color:var(--text-muted);">{{ $call->user->phone ?? '' }}</div>
          </td>
          <td>
            @php $typeIcons=['general'=>'fa-bell','emergency'=>'fa-exclamation-triangle','food'=>'fa-utensils','maintenance'=>'fa-wrench']; @endphp
            <span style="display:inline-flex;align-items:center;gap:6px;background:var(--cream-bg);padding:5px 12px;border-radius:20px;font-size:.8rem;font-weight:700;">
              <i class="fas {{ $typeIcons[$call->request_type]??'fa-bell' }}" style="color:var(--red-primary);"></i>
              {{ ucfirst($call->request_type) }}
            </span>
          </td>
          <td style="max-width:180px;font-size:.85rem;color:var(--text-muted);">{{ $call->message ?? 'No message' }}</td>
          <td style="font-size:.82rem;white-space:nowrap;">{{ $call->created_at->format('d M, h:i A') }}<br><span style="color:var(--text-muted);">{{ $call->created_at->diffForHumans() }}</span></td>
          <td>
            @if($call->status==='pending')
              <span class="status-badge badge-pending" style="animation:pulse 1.5s infinite;">Pending</span>
            @elseif($call->status==='acknowledged')
              <span class="status-badge badge-checked_in">Acknowledged</span>
            @else
              <span class="status-badge badge-confirmed">Completed</span>
            @endif
          </td>
          <td>
            <div style="display:flex;gap:6px;">
              @if($call->status==='pending')
              <button onclick="ackCall({{ $call->id }})" class="btn-action btn-action-edit"><i class="fas fa-check me-1"></i>Ack</button>
              @endif
              @if($call->status!=='completed')
              <button onclick="completeCall({{ $call->id }})" class="btn-action btn-action-approve"><i class="fas fa-flag-checkered me-1"></i>Done</button>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center py-5"><i class="fas fa-check-circle" style="font-size:2.5rem;color:#2ecc71;display:block;margin-bottom:12px;"></i>No pending staff call requests</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div style="padding:16px 20px;">{{ $calls->links() }}</div>
</div>
@endsection
@push('scripts')
<script>
async function ackCall(id){
  const res=await fetch(`/admin/staff-calls/${id}/acknowledge`,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'}});
  const d=await res.json();
  if(d.success){showAdminToast('Call acknowledged','success');setTimeout(()=>location.reload(),800);}
}
async function completeCall(id){
  const res=await fetch(`/admin/staff-calls/${id}/complete`,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'}});
  const d=await res.json();
  if(d.success){showAdminToast('Request marked complete','success');setTimeout(()=>location.reload(),800);}
}
// Auto-refresh every 30s
setTimeout(()=>location.reload(),30000);
</script>
@endpush
