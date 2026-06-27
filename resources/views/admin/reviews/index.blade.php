@extends('layouts.admin')
@section('title','Reviews')
@section('page-title','Reviews & Ratings')
@section('breadcrumb')<li class="breadcrumb-item active">Reviews</li>@endsection
@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
  @foreach(['all','pending','approved','rejected'] as $f)
  <a href="{{ route('admin.reviews.index',['status'=>$f==='all'?'':$f]) }}"
     class="btn-action {{ (request('status')===$f || ($f==='all'&&!request('status'))) ? 'btn-action-approve' : 'btn-action-view' }}" style="font-size:.85rem;">
    {{ ucfirst($f) }} Reviews
  </a>
  @endforeach
</div>
<div class="row g-4">
  @forelse($reviews as $r)
  <div class="col-xl-6">
    <div style="background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.06);border:1px solid rgba(212,160,23,.18);overflow:hidden;">
      <div style="padding:20px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
          <div style="display:flex;align-items:center;gap:10px;">
            <img src="{{ $r->user->profile_photo_url }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
            <div>
              <strong style="font-size:.92rem;">{{ $r->user->name }}</strong>
              <div style="font-size:.78rem;color:var(--text-muted);">Room {{ $r->room->room_number ?? 'General' }}</div>
            </div>
          </div>
          <span class="status-badge badge-{{ $r->status==='approved'?'confirmed':($r->status==='rejected'?'cancelled':'pending') }}">{{ ucfirst($r->status) }}</span>
        </div>
        <div style="margin-bottom:8px;">
          @for($i=1;$i<=5;$i++)<i class="fas fa-star" style="color:{{ $i<=$r->overall_rating?'#D4A017':'#ddd' }};font-size:.85rem;"></i>@endfor
          @if($r->title)<strong style="margin-left:8px;font-size:.9rem;">{{ $r->title }}</strong>@endif
        </div>
        <p style="font-size:.88rem;color:var(--text-muted);margin-bottom:12px;line-height:1.6;">{{ Str::limit($r->review_text,200) }}</p>
        @if($r->admin_reply)
        <div style="background:rgba(139,26,26,.05);border-left:3px solid var(--red-primary);padding:10px 14px;border-radius:0 8px 8px 0;margin-bottom:12px;">
          <div style="font-size:.75rem;font-weight:700;color:var(--red-primary);margin-bottom:4px;">Admin Reply</div>
          <p style="font-size:.85rem;margin:0;">{{ $r->admin_reply }}</p>
        </div>
        @endif
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          @if($r->status!=='approved')
          <form action="{{ route('admin.reviews.approve',$r->id) }}" method="POST"><@csrf<button type="submit" class="btn-action btn-action-approve"><i class="fas fa-check me-1"></i>Approve</button></form>
          @endif
          @if($r->status!=='rejected')
          <form action="{{ route('admin.reviews.reject',$r->id) }}" method="POST">@csrf<button type="submit" class="btn-action btn-action-delete"><i class="fas fa-times me-1"></i>Reject</button></form>
          @endif
          <button onclick="toggleReply({{ $r->id }})" class="btn-action btn-action-edit"><i class="fas fa-reply me-1"></i>Reply</button>
          <form action="{{ route('admin.reviews.destroy',$r->id) }}" method="POST" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button type="submit" class="btn-action btn-action-delete"><i class="fas fa-trash"></i></button></form>
        </div>
        <div id="replyBox-{{ $r->id }}" style="display:none;margin-top:12px;">
          <form action="{{ route('admin.reviews.reply',$r->id) }}" method="POST">
            @csrf
            <textarea name="admin_reply" class="admin-form-control" rows="2" placeholder="Write your reply..." style="margin-bottom:8px;">{{ $r->admin_reply }}</textarea>
            <button type="submit" class="btn-admin-primary" style="font-size:.85rem;padding:9px 18px;"><i class="fas fa-paper-plane me-2"></i>Post Reply</button>
          </form>
        </div>
        <div style="font-size:.75rem;color:var(--text-muted);margin-top:10px;">{{ $r->created_at->format('d M Y, h:i A') }}</div>
      </div>
    </div>
  </div>
  @empty
  <div class="col-12"><div class="empty-state"><i class="fas fa-star"></i><h4>No reviews found</h4></div></div>
  @endforelse
</div>
<div class="mt-4">{{ $reviews->links() }}</div>
@endsection
@push('scripts')
<script>
function toggleReply(id){const b=document.getElementById('replyBox-'+id);b.style.display=b.style.display==='none'?'block':'none';}
</script>
@endpush
