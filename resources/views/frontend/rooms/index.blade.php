@extends('layouts.app')
@section('title', 'Our Rooms - Karunadu Hotel')
@section('content')

<!-- Page Header -->
<section class="page-header">
    <div class="page-header-bg" style="background-image: url('{{ asset('assets/images/rooms-header.jpg') }}')"></div>
    <div class="page-header-overlay"></div>
    <div class="container-xl">
        <div class="page-header-content">
            <span class="page-header-label" data-aos="fade-down">Our Accommodations</span>
            <h1 class="page-header-title" data-aos="fade-up">Rooms & Suites</h1>
            <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="100">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Rooms</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Rooms Section -->
<section class="rooms-listing-section section-padding">
    <div class="container-xl">
        <div class="row g-4">
            <!-- Filters Sidebar -->
            <div class="col-lg-3">
                <div class="filter-sidebar sticky-top" style="top:90px;" data-aos="fade-right">
                    <div class="filter-header">
                        <h5><i class="fas fa-sliders-h me-2"></i>Filter Rooms</h5>
                        <a href="{{ route('rooms') }}" class="filter-clear">Clear All</a>
                    </div>
                    <form action="{{ route('rooms') }}" method="GET" id="filterForm">
                        <!-- Dates -->
                        <div class="filter-group">
                            <h6 class="filter-label">Check-in / Check-out</h6>
                            <div class="mb-2">
                                <label class="small text-muted">Check-in</label>
                                <input type="date" name="check_in" class="form-control form-control-sm"
                                    value="{{ request('check_in') }}" min="{{ date('Y-m-d') }}">
                            </div>
                            <div>
                                <label class="small text-muted">Check-out</label>
                                <input type="date" name="check_out" class="form-control form-control-sm"
                                    value="{{ request('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            </div>
                        </div>
                        <!-- Room Type -->
                        <div class="filter-group">
                            <h6 class="filter-label">Room Type</h6>
                            @foreach($roomTypes as $type)
                            <label class="filter-check-item">
                                <input type="radio" name="type" value="{{ $type->slug }}" {{ request('type') === $type->slug ? 'checked' : '' }}>
                                <span class="filter-check-label">{{ $type->name }}</span>
                                <span class="filter-count">{{ $type->rooms()->where('status','available')->count() }}</span>
                            </label>
                            @endforeach
                        </div>
                        <!-- AC Type -->
                        <div class="filter-group">
                            <h6 class="filter-label">AC Type</h6>
                            <label class="filter-check-item">
                                <input type="radio" name="ac_type" value="ac" {{ request('ac_type') === 'ac' ? 'checked' : '' }}>
                                <span class="filter-check-label"><i class="fas fa-snowflake me-1"></i> Air Conditioned</span>
                            </label>
                            <label class="filter-check-item">
                                <input type="radio" name="ac_type" value="non_ac" {{ request('ac_type') === 'non_ac' ? 'checked' : '' }}>
                                <span class="filter-check-label"><i class="fas fa-wind me-1"></i> Non-AC</span>
                            </label>
                        </div>
                        <!-- Price Range -->
                        <div class="filter-group">
                            <h6 class="filter-label">Price Range (per night)</h6>
                            <div class="price-range-inputs">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}">
                                </div>
                                <span class="price-range-sep">to</span>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="max_price" class="form-control" placeholder="Max" value="{{ request('max_price') }}">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn-filter-apply w-100">
                            <i class="fas fa-search me-2"></i>Apply Filters
                        </button>
                    </form>
                </div>
            </div>

            <!-- Rooms Grid -->
            <div class="col-lg-9">
                <div class="rooms-listing-header mb-4">
                    <p class="results-count">
                        Showing <strong>{{ $rooms->total() }}</strong> rooms
                        @if(request()->hasAny(['type','ac_type','min_price','max_price','check_in'])) with applied filters @endif
                    </p>
                    <div class="view-toggle">
                        <button class="view-btn active" id="gridView"><i class="fas fa-th"></i></button>
                        <button class="view-btn" id="listView"><i class="fas fa-list"></i></button>
                    </div>
                </div>

                @if($rooms->count() > 0)
                <div class="row g-4" id="roomsContainer">
                    @foreach($rooms as $room)
                    <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                        <div class="room-card">
                            <div class="room-card-img">
                                <img src="{{ $room->primary_image_url }}" alt="Room {{ $room->room_number }}"
                                    onerror="this.src='https://via.placeholder.com/600x400/8B1A1A/F5E6C8?text=Room+{{ $room->room_number }}'">
                                <div class="room-card-overlay">
                                    <a href="{{ route('rooms.show', $room) }}" class="btn-view-room">View Details</a>
                                </div>
                                <div class="room-card-badge">
                                    @if($room->ac_type === 'ac')<span class="badge-ac"><i class="fas fa-snowflake"></i> AC</span>@endif
                                    @if($room->status === 'available')<span class="badge-available">Available</span>@endif
                                </div>
                            </div>
                            <div class="room-card-body">
                                <div class="room-type-label">{{ $room->roomType->name ?? 'Standard' }}</div>
                                <h4 class="room-name">Room {{ $room->room_number }}</h4>
                                <div class="room-features">
                                    <span><i class="fas fa-ruler-combined"></i> {{ $room->size_sqft ?? 350 }} sq ft</span>
                                    <span><i class="fas fa-users"></i> Max {{ $room->roomType->max_occupancy ?? 2 }}</span>
                                    <span><i class="fas fa-layer-group"></i> Floor {{ $room->floor_number }}</span>
                                </div>
                                <div class="room-card-footer">
                                    <div class="room-price">
                                        <span class="price-from">From</span>
                                        <span class="price-amount">₹{{ number_format($room->price_per_night) }}</span>
                                        <span class="price-per">/ night</span>
                                    </div>
                                    <a href="{{ route('bookings.create', $room) }}" class="btn-book-room">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $rooms->links('vendor.pagination.custom') }}</div>
                @else
                <div class="no-results-box text-center py-5">
                    <i class="fas fa-bed fa-4x mb-4" style="color: var(--red-primary); opacity:0.3;"></i>
                    <h4>No Rooms Found</h4>
                    <p class="text-muted">Try adjusting your filters or dates.</p>
                    <a href="{{ route('rooms') }}" class="btn-primary-custom mt-3">Clear Filters</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
