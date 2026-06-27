@extends('layouts.admin')
@section('title','Edit Room '.$room->room_number)
@section('page-title','Edit Room')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.rooms.index') }}">Rooms</a></li>
<li class="breadcrumb-item active">Edit {{ $room->room_number }}</li>
@endsection
@section('content')
<div class="row g-4">
  <div class="col-xl-8">
    <div class="admin-form-card">
      <div class="admin-form-header"><h4><i class="fas fa-edit me-2"></i>Edit Room {{ $room->room_number }}</h4></div>
      <form action="{{ route('admin.rooms.update',$room->id) }}" method="POST" enctype="multipart/form-data" class="admin-form-body">
        @csrf @method('PUT')
        <div class="row g-3">
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Room Number *</label>
              <input type="text" name="room_number" class="admin-form-control" value="{{ old('room_number',$room->room_number) }}" required>
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Room Type *</label>
              <select name="room_type_id" class="admin-form-control" required>
                @foreach($roomTypes as $t)
                  <option value="{{ $t->id }}" {{ $room->room_type_id==$t->id?'selected':'' }}>{{ $t->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Floor Number *</label>
              <input type="number" name="floor_number" class="admin-form-control" value="{{ old('floor_number',$room->floor_number) }}" min="1" required>
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">AC Type *</label>
              <select name="ac_type" class="admin-form-control" required>
                <option value="ac" {{ $room->ac_type==='ac'?'selected':'' }}>AC</option>
                <option value="non_ac" {{ $room->ac_type==='non_ac'?'selected':'' }}>Non-AC</option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Price / Night (₹) *</label>
              <input type="number" name="price_per_night" class="admin-form-control" value="{{ old('price_per_night',$room->price_per_night) }}" step="0.01" required>
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Status *</label>
              <select name="status" class="admin-form-control" required>
                @foreach(['available','occupied','maintenance','reserved'] as $s)
                  <option value="{{ $s }}" {{ $room->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Size (sq ft)</label>
              <input type="number" name="size_sqft" class="admin-form-control" value="{{ old('size_sqft',$room->size_sqft) }}">
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Price / Week (₹)</label>
              <input type="number" name="price_per_week" class="admin-form-control" value="{{ old('price_per_week',$room->price_per_week) }}" step="0.01">
            </div>
          </div>
          <div class="col-md-4">
            <div class="admin-form-group">
              <label class="admin-form-label">Price / Month (₹)</label>
              <input type="number" name="price_per_month" class="admin-form-control" value="{{ old('price_per_month',$room->price_per_month) }}" step="0.01">
            </div>
          </div>
          <div class="col-12">
            <div class="admin-form-group">
              <label class="admin-form-label">Description</label>
              <textarea name="description" class="admin-form-control" rows="3">{{ old('description',$room->description) }}</textarea>
            </div>
          </div>
          <div class="col-12">
            <div class="admin-form-group">
              <label class="admin-form-label">Features (comma separated)</label>
              <input type="text" name="features[]" class="admin-form-control" placeholder="Balcony, Sea View, Mini Bar..."
                value="{{ old('features', is_array($room->features) ? implode(', ', $room->features) : '') }}">
            </div>
          </div>
          <div class="col-12">
            <div class="admin-form-group">
              <label class="admin-form-label">Featured Room?</label>
              <div><label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                <input type="checkbox" name="is_featured" value="1" {{ $room->is_featured?'checked':'' }} style="accent-color:var(--red-primary);">
                Show this room in featured section on homepage
              </label></div>
            </div>
          </div>
          <div class="col-12">
            <div class="admin-form-group">
              <label class="admin-form-label">Add More Images</label>
              <div class="image-upload-area" onclick="this.querySelector('input').click()">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Click or drag images here</p>
                <input type="file" name="images[]" multiple accept="image/*">
              </div>
              <div class="uploaded-images-grid"></div>
            </div>
          </div>
        </div>
        <div class="admin-form-footer"><a href="{{ route('admin.rooms.index') }}" class="btn-admin-secondary">Cancel</a><button type="submit" class="btn-admin-primary"><i class="fas fa-save me-2"></i>Save Changes</button></div>
      </form>
    </div>
  </div>

  <div class="col-xl-4">
    {{-- Existing Images --}}
    <div class="admin-form-card">
      <div class="admin-form-header"><h4><i class="fas fa-images me-2"></i>Current Images</h4></div>
      <div class="admin-form-body">
        @if($room->images->count())
          <div class="row g-2">
            @foreach($room->images as $img)
            <div class="col-6" id="img-{{ $img->id }}">
              <div style="position:relative;border-radius:8px;overflow:hidden;">
                <img src="{{ $img->url }}" style="width:100%;height:100px;object-fit:cover;">
                <div style="position:absolute;top:4px;right:4px;display:flex;gap:4px;">
                  @if(!$img->is_primary)
                  <button onclick="setPrimary({{ $img->id }})" style="background:rgba(212,160,23,.9);border:none;border-radius:4px;padding:3px 7px;color:#fff;font-size:.7rem;cursor:pointer;" title="Set Primary"><i class="fas fa-star"></i></button>
                  @else
                  <span style="background:var(--gold-primary);border-radius:4px;padding:3px 7px;color:#fff;font-size:.7rem;">Primary</span>
                  @endif
                  <button onclick="deleteImage({{ $img->id }})" style="background:rgba(231,76,60,.9);border:none;border-radius:4px;padding:3px 7px;color:#fff;font-size:.7rem;cursor:pointer;"><i class="fas fa-trash"></i></button>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        @else
          <p class="text-muted" style="font-size:.85rem;">No images uploaded yet.</p>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
async function deleteImage(id) {
  if(!confirm('Delete this image?'))return;
  const res = await fetch(`/admin/room-images/${id}`,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'}});
  const d = await res.json();
  if(d.success){document.getElementById('img-'+id)?.remove();showAdminToast('Image deleted','success');}
}
async function setPrimary(id) {
  const res = await fetch(`/admin/room-images/${id}/set-primary`,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,'Accept':'application/json'}});
  const d = await res.json();
  if(d.success){showAdminToast('Primary image set','success');location.reload();}
}
</script>
@endpush
