@extends('layouts.app')
@section('title','Services - Karunadu Hotel')
@push('styles')
@php
  $headerBg = file_exists(public_path('assets/images/services-header.png'))
              ? asset('assets/images/services-header.png')
              : (file_exists(public_path('assets/images/services-header.jpg'))
                  ? asset('assets/images/services-header.jpg')
                  : asset('assets/images/restaurant/header-bg.png'));
@endphp
<style>
/* ── Custom Services Page Header ── */
.page-header-section {
  position: relative;
  background: linear-gradient(135deg, rgba(26, 10, 0, 0.85) 0%, rgba(107, 15, 15, 0.75) 100%), url('{{ $headerBg }}') no-repeat center center;
  background-size: cover;
  padding: 140px 0 80px;
}
.page-header-section h1 {
  font-family: var(--font-display);
  font-size: 3.5rem;
  font-weight: 700;
  letter-spacing: 1px;
}
.page-header-section h1 em {
  font-style: italic;
  color: var(--gold-light) !important;
}
.page-header-section p {
  font-family: var(--font-serif);
  font-size: 1.2rem;
  opacity: 0.9;
  letter-spacing: 0.5px;
}
.breadcrumb-custom .breadcrumb-item a {
  color: rgba(255, 255, 255, 0.8);
  font-weight: 500;
  letter-spacing: 1px;
  text-transform: uppercase;
  font-size: 0.75rem;
}
.breadcrumb-custom .breadcrumb-item.active {
  color: var(--gold-light);
  font-weight: 600;
  letter-spacing: 1px;
  text-transform: uppercase;
  font-size: 0.75rem;
}
.breadcrumb-custom .breadcrumb-item + .breadcrumb-item::before {
  color: rgba(255, 255, 255, 0.5);
}
</style>
@endpush
@section('content')

<section class="page-header-section">
  <div class="container-xl">
    <nav aria-label="breadcrumb"><ol class="breadcrumb breadcrumb-custom"><li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item active">Services</li></ol></nav>
    <h1 data-aos="fade-up">Hotel <em>Services</em></h1>
    <p data-aos="fade-up" data-aos-delay="100">World-class amenities to make your stay extraordinary</p>
  </div>
</section>

<section class="section-padding" style="background:var(--cream-bg);">
  <div class="container-xl">

    @php
    $demoServices = [
      ['spa',       'fas fa-spa',           'Spa & Wellness',   'Rejuvenate with our Ayurvedic and modern spa treatments performed by certified therapists.', '₹1,500/session', ['Ayurvedic Massage','Aromatherapy','Facial Treatments','Body Wraps']],
      ['gym',       'fas fa-dumbbell',      'Fitness Center',   'State-of-the-art gym with modern equipment. Open 24/7 for all hotel guests.', 'Complimentary', ['Cardio Machines','Weight Training','Personal Trainer','Yoga Classes']],
      ['pool',      'fas fa-swimmer',       'Swimming Pool',    'Relax in our heated infinity pool overlooking beautiful Karnataka gardens.', 'Complimentary', ['Heated Pool','Children\'s Pool','Pool Bar','Towel Service']],
      ['cab',       'fas fa-car',           'Cab & Transport',  'Airport transfers, city tours, and outstation trips with professional drivers.', '₹500 onwards', ['Airport Transfer','City Tours','Outstation Trips','Car Rental']],
      ['laundry',   'fas fa-tshirt',        'Laundry Service',  'Same-day laundry, dry cleaning, and ironing service available for all guests.', '₹50/item', ['Same-Day Service','Dry Cleaning','Ironing','Express Service']],
      ['room_service','fas fa-concierge-bell','Room Service',    '24/7 in-room dining with a full menu from our signature restaurant.', '24/7 Available', ['Full Menu','Mini Bar Stocking','Special Requests','Birthday Setup']],
    ];
    @endphp

    @if($services->flatten()->count() > 0)
    <div class="row g-4">
      @foreach($services->flatten() as $i => $svc)
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i*80 }}">
        <div style="background:var(--white);border-radius:20px;overflow:hidden;box-shadow:var(--shadow-sm);border:1px solid rgba(212,160,23,.18);transition:all .35s ease;display:flex;flex-direction:column;height:100%;" onmouseenter="this.style.transform='translateY(-6px)';this.style.boxShadow='var(--shadow-lg)'" onmouseleave="this.style.transform='';this.style.boxShadow='var(--shadow-sm)'">
          <div style="height:5px;background:linear-gradient(90deg,var(--red-primary),var(--gold-primary));"></div>
          <div style="padding:30px;display:flex;flex-direction:column;flex-grow:1;">
            <div style="width:60px;height:60px;background:linear-gradient(135deg,var(--red-primary),var(--red-dark));border-radius:15px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
              <i class="{{ $svc->icon ?? 'fas fa-concierge-bell' }}" style="font-size:1.5rem;color:#fff;"></i>
            </div>
            <h4 style="color:var(--red-dark);margin-bottom:10px;">{{ $svc->name }}</h4>
            <p style="color:var(--text-muted);font-size:.9rem;line-height:1.7;margin-bottom:16px;flex-grow:1;">{{ $svc->description }}</p>
            <div style="display:flex;justify-content:space-between;align-items:center;padding-top:16px;border-top:1px solid rgba(212,160,23,.2);margin-top:auto;">
              <strong style="color:var(--red-primary);font-family:var(--font-display);">{{ $svc->price > 0 ? '₹'.number_format($svc->price) : 'Complimentary' }}</strong>
              @auth
              <a href="{{ route('contact') }}" class="btn-book-room" style="padding:8px 18px;font-size:.85rem;">Book Now</a>
              @else
              <a href="{{ route('login') }}" class="btn-book-room" style="padding:8px 18px;font-size:.85rem;">Login to Book</a>
              @endauth
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div class="row g-4">
      @foreach($demoServices as $i => $svc)
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $i*80 }}">
        <div style="background:var(--white);border-radius:20px;overflow:hidden;box-shadow:var(--shadow-sm);border:1px solid rgba(212,160,23,.18);transition:all .35s ease;display:flex;flex-direction:column;height:100%;" onmouseenter="this.style.transform='translateY(-6px)';this.style.boxShadow='var(--shadow-lg)'" onmouseleave="this.style.transform='';this.style.boxShadow='var(--shadow-sm)'">
          <div style="height:5px;background:linear-gradient(90deg,var(--red-primary),var(--gold-primary));"></div>
          <div style="padding:30px;display:flex;flex-direction:column;flex-grow:1;">
            <div style="width:60px;height:60px;background:linear-gradient(135deg,var(--red-primary),var(--red-dark));border-radius:15px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
              <i class="{{ $svc[1] }}" style="font-size:1.5rem;color:#fff;"></i>
            </div>
            <h4 style="color:var(--red-dark);margin-bottom:10px;">{{ $svc[2] }}</h4>
            <p style="color:var(--text-muted);font-size:.9rem;line-height:1.7;margin-bottom:16px;flex-grow:1;">{{ $svc[3] }}</p>
            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px;">
              @foreach($svc[5] as $feature)
              <span style="background:var(--cream-bg);color:var(--text-dark);font-size:.75rem;font-weight:600;padding:4px 10px;border-radius:20px;border:1px solid var(--border-color);">
                <i class="fas fa-check me-1" style="color:var(--red-primary);"></i>{{ $feature }}
              </span>
              @endforeach
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;padding-top:16px;border-top:1px solid rgba(212,160,23,.2);margin-top:auto;">
              <strong style="color:var(--red-primary);font-family:var(--font-display);">{{ $svc[4] }}</strong>
              <a href="{{ route('contact') }}" class="btn-book-room" style="padding:8px 18px;font-size:.85rem;">Enquire</a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @endif

    <!-- Call Staff Section for logged-in checked-in guests -->
    @auth
    <div class="row mt-5">
      <div class="col-12">
        <div style="background:linear-gradient(135deg,var(--red-dark),#4A0A0A);border-radius:20px;padding:40px;color:var(--white);text-align:center;" data-aos="fade-up">
          <i class="fas fa-concierge-bell" style="font-size:2.5rem;color:var(--gold-primary);margin-bottom:16px;display:block;"></i>
          <h3 style="color:var(--white);margin-bottom:10px;">Currently Staying With Us?</h3>
          <p style="color:rgba(255,255,255,.8);margin-bottom:24px;">Use the Call Staff button (bottom-right) to request any service directly from your room.</p>
          <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            @foreach([['fa-utensils','Room Service'],['fa-tshirt','Laundry'],['fa-spa','Spa Booking'],['fa-car','Cab Booking']] as $q)
            <span style="background:rgba(255,255,255,.15);padding:10px 20px;border-radius:25px;font-size:.9rem;font-weight:600;"><i class="fas {{ $q[0] }} me-2" style="color:var(--gold-primary);"></i>{{ $q[1] }}</span>
            @endforeach
          </div>
        </div>
      </div>
    </div>
    @endauth
  </div>
</section>
@endsection
