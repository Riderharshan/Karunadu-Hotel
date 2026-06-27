@extends('layouts.admin')
@section('title', isset($room) ? 'Edit Room' : 'Add New Room')
@section('page-title', isset($room) ? 'Edit Room '.$room->room_number : 'Add New Room')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.rooms.index') }}">Rooms</a></li>
    <li class="breadcrumb-item active">{{ isset($room) ? 'Edit' : 'Create' }}</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="admin-form-card">
            <form action="{{ isset($room) ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($room)) @method('PUT') @endif

                <div class="row g-4">
                    <!-- Basic Info -->
                    <div class="col-lg-8">
                        <div class="form-section">
                            <h5 class="form-section-title"><i class="fas fa-bed me-2"></i>Room Information</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Room Number</label>
                                    <input type="text" name="room_number" class="form-control @error('room_number') is-invalid @enderror"
                                        value="{{ old('room_number', $room->room_number ?? '') }}" required placeholder="e.g. 101, A-201">
                                    @error('room_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required">Room Type</label>
                                    <select name="room_type_id" class="form-select @error('room_type_id') is-invalid @enderror" required>
                                        <option value="">Select Type</option>
                                        @foreach($roomTypes as $type)
                                            <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id ?? '') == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }} (₹{{ number_format($type->base_price) }}/night)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('room_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Floor Number</label>
                                    <input type="number" name="floor_number" class="form-control" min="1" max="50"
                                        value="{{ old('floor_number', $room->floor_number ?? 1) }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">AC Type</label>
                                    <select name="ac_type" class="form-select" required>
                                        <option value="ac" {{ old('ac_type', $room->ac_type ?? '') === 'ac' ? 'selected' : '' }}>Air Conditioned</option>
                                        <option value="non_ac" {{ old('ac_type', $room->ac_type ?? '') === 'non_ac' ? 'selected' : '' }}>Non-AC</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Size (sq ft)</label>
                                    <input type="number" name="size_sqft" class="form-control" placeholder="e.g. 350"
                                        value="{{ old('size_sqft', $room->size_sqft ?? '') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Price Per Night (₹)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" name="price_per_night" class="form-control @error('price_per_night') is-invalid @enderror"
                                            step="0.01" min="0" value="{{ old('price_per_night', $room->price_per_night ?? '') }}" required>
                                    </div>
                                    @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Price Per Week (₹)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" name="price_per_week" class="form-control" step="0.01" min="0"
                                            value="{{ old('price_per_week', $room->price_per_week ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Status</label>
                                    <select name="status" class="form-select" required>
                                        @foreach(['available','occupied','maintenance','reserved'] as $s)
                                            <option value="{{ $s }}" {{ old('status', $room->status ?? 'available') === $s ? 'selected' : '' }}>
                                                {{ ucfirst($s) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3"
                                        placeholder="Room description, view, special features...">{{ old('description', $room->description ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Features/Amenities -->
                        <div class="form-section mt-4">
                            <h5 class="form-section-title"><i class="fas fa-list-check me-2"></i>Room Features</h5>
                            <div class="features-checkboxes">
                                @php
                                $allFeatures = ['WiFi','TV','Mini Bar','Safe','Air Conditioning','Bathtub','Shower','Balcony','City View','Garden View','Room Service','King Bed','Queen Bed','Twin Beds','Sofa','Work Desk','Wardrobe','Hair Dryer','Iron & Board','Tea/Coffee Maker'];
                                $selectedFeatures = old('features', $room->features ?? []);
                                @endphp
                                @foreach($allFeatures as $feature)
                                <label class="feature-check">
                                    <input type="checkbox" name="features[]" value="{{ $feature }}" {{ in_array($feature, $selectedFeatures) ? 'checked' : '' }}>
                                    <span>{{ $feature }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="col-lg-4">
                        <div class="form-section">
                            <h5 class="form-section-title"><i class="fas fa-star me-2"></i>Options</h5>
                            <label class="admin-toggle-label">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $room->is_featured ?? false) ? 'checked' : '' }}>
                                <span class="admin-toggle"></span>
                                <span>Featured Room</span>
                            </label>
                        </div>

                        <!-- Image Upload -->
                        <div class="form-section mt-4">
                            <h5 class="form-section-title"><i class="fas fa-images me-2"></i>Room Images</h5>
                            <div class="image-upload-area" id="imageUploadArea">
                                <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i>
                                <p>Drag & drop images or click to browse</p>
                                <small class="text-muted">JPG, PNG, WebP. Max 5MB each.</small>
                                <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="d-none">
                            </div>
                            <div class="image-preview-grid mt-3" id="imagePreviewGrid"></div>

                            @isset($room)
                                @if($room->images->count() > 0)
                                <div class="existing-images mt-3">
                                    <h6>Existing Images</h6>
                                    <div class="existing-images-grid">
                                        @foreach($room->images as $img)
                                        <div class="existing-img-item" id="existing-img-{{ $img->id }}">
                                            <img src="{{ $img->url }}" alt="">
                                            @if($img->is_primary)<span class="primary-badge">Primary</span>@endif
                                            <div class="existing-img-actions">
                                                @if(!$img->is_primary)
                                                <button type="button" class="btn-img-primary" onclick="setPrimary({{ $img->id }})">★</button>
                                                @endif
                                                <button type="button" class="btn-img-delete" onclick="deleteImage({{ $img->id }})">×</button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endisset
                        </div>
                    </div>
                </div>

                <div class="form-actions mt-4">
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save me-2"></i>{{ isset($room) ? 'Update Room' : 'Create Room' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
// Image upload preview
const imageInput = document.getElementById('imageInput');
const uploadArea = document.getElementById('imageUploadArea');
const previewGrid = document.getElementById('imagePreviewGrid');

uploadArea.addEventListener('click', () => imageInput.click());
uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.classList.add('dragover'); });
uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
uploadArea.addEventListener('drop', e => {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
    imageInput.files = e.dataTransfer.files;
    showPreviews(e.dataTransfer.files);
});
imageInput.addEventListener('change', e => showPreviews(e.target.files));

function showPreviews(files) {
    previewGrid.innerHTML = '';
    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.className = 'preview-img-item';
            div.innerHTML = `<img src="${e.target.result}" alt=""><span>${file.name}</span>`;
            previewGrid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

function deleteImage(id) {
    if (!confirm('Delete this image?')) return;
    $.ajax({
        url: '/admin/room-images/' + id,
        method: 'DELETE',
        data: { _token: '{{ csrf_token() }}' },
        success: () => document.getElementById('existing-img-' + id).remove()
    });
}
function setPrimary(id) {
    $.post('/admin/room-images/' + id + '/set-primary', { _token: '{{ csrf_token() }}' }, () => location.reload());
}
</script>
@endpush
