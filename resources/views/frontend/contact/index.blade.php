@extends('layouts.app')
@section('title','Contact - Karunadu Hotel')
@push('styles')
@php
  $headerBg = file_exists(public_path('assets/images/contact-header.png'))
              ? asset('assets/images/contact-header.png')
              : (file_exists(public_path('assets/images/contact-header.jpg'))
                  ? asset('assets/images/contact-header.jpg')
                  : asset('assets/images/restaurant/header-bg.png'));
@endphp
<style>
/* ── Custom Contact Page Header ── */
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
    <nav aria-label="breadcrumb"><ol class="breadcrumb breadcrumb-custom"><li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item active">Contact</li></ol></nav>
    <h1 data-aos="fade-up">Contact <em>Us</em></h1>
    <p data-aos="fade-up" data-aos-delay="100">We're here for you 24/7. Reach out anytime.</p>
  </div>
</section>

<section class="section-padding" style="background:var(--cream-bg);">
  <div class="container-xl">
    <div class="row g-5">
      <!-- Contact Info -->
      <div class="col-lg-4">
        <div data-aos="fade-right">
          <div class="section-label">Get In Touch</div>
          <h2 class="section-title">We'd Love to <em>Hear From You</em></h2>
          <p style="color:var(--text-muted);margin-bottom:32px;">Whether it's a booking inquiry, special request, or general question — our team is ready to assist.</p>

          @foreach([
            ['fas fa-map-marker-alt','Our Location','Palace Road, Bengaluru, Karnataka 560001, India'],
            ['fas fa-phone-alt','Call Us','+91 80 2222 3333 (24/7 Front Desk)'],
            ['fas fa-envelope','Email Us','reservations@karunadu.com'],
            ['fas fa-clock','Working Hours','Front Desk: 24/7 | Restaurant: 7AM–11PM'],
          ] as $info)
          <div style="display:flex;gap:16px;margin-bottom:24px;align-items:flex-start;">
            <div style="width:48px;height:48px;background:linear-gradient(135deg,var(--red-primary),var(--red-dark));border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="{{ $info[0] }}" style="color:#fff;font-size:1rem;"></i>
            </div>
            <div>
              <strong style="display:block;margin-bottom:4px;color:var(--red-dark);">{{ $info[1] }}</strong>
              <span style="color:var(--text-muted);font-size:.9rem;">{{ $info[2] }}</span>
            </div>
          </div>
          @endforeach

          <div style="margin-top:32px;">
            <strong style="display:block;margin-bottom:12px;color:var(--red-dark);">Follow Us</strong>
            <div style="display:flex;gap:10px;">
              @foreach(['fab fa-facebook-f','fab fa-instagram','fab fa-twitter','fab fa-youtube','fab fa-tripadvisor'] as $icon)
              <a href="#" class="social-link">
                <i class="{{ $icon }}"></i>
              </a>
              @endforeach
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <div class="booking-card" data-aos="fade-left">
          <div class="booking-card-header">
            <h4><i class="fas fa-paper-plane me-2"></i>Send Us a Message</h4>
          </div>
          <div class="booking-card-body">
            @if(session('success'))
              <div class="alert alert-success mb-4"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
            @endif
            <form action="{{ route('contact.submit') }}" method="POST">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="booking-form-label">Full Name *</label>
                  <input type="text" name="name" class="booking-form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Your full name" required>
                  @error('name')<div class="text-danger" style="font-size:.8rem;">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                  <label class="booking-form-label">Email Address *</label>
                  <input type="email" name="email" class="booking-form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="your@email.com" required>
                </div>
                <div class="col-md-6">
                  <label class="booking-form-label">Phone Number</label>
                  <input type="text" name="phone" class="booking-form-control" value="{{ old('phone') }}" placeholder="+91 9999999999">
                </div>
                <div class="col-md-6">
                  <label class="booking-form-label">Subject *</label>
                  <select name="subject" class="booking-form-control" required>
                    <option value="">Select Subject</option>
                    @foreach(['Room Booking Inquiry','Restaurant Reservation','Event Inquiry','Feedback & Suggestions','Complaint','Other'] as $s)
                    <option value="{{ $s }}" {{ old('subject')===$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-12">
                  <label class="booking-form-label">Message *</label>
                  <textarea name="message" class="booking-form-control" rows="5" placeholder="Tell us how we can help you..." required>{{ old('message') }}</textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn-confirm-booking" style="margin-top:0;">
                    <i class="fas fa-paper-plane me-2"></i>Send Message
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Map -->
    <div class="row mt-5">
      <div class="col-12" data-aos="fade-up">
        <div class="map-container">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.817!2d77.5854!3d12.9716!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae1670c9b44e6d%3A0xf8dfc3e8517e4fe0!2sBengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1620000000000"
            width="100%" height="400" style="border:0;border-radius:16px;" allowfullscreen loading="lazy"></iframe>
        </div>
      </div>
    </div>

    <!-- FAQ -->
    <div class="row mt-5">
      <div class="col-12 text-center mb-4">
        <div class="section-label" data-aos="fade-up">FAQ</div>
        <h2 class="section-title" data-aos="fade-up" data-aos-delay="100">Frequently Asked <em>Questions</em></h2>
      </div>
      @php $faqs = [
        ['What is the check-in and check-out time?','Check-in is at 2:00 PM and check-out is at 12:00 noon. Early check-in and late check-out are available on request, subject to availability.'],
        ['Is breakfast included in the room rate?','Breakfast is available at our restaurant and can be added to your booking. Some room packages include complimentary breakfast — please check your package details.'],
        ['Do you allow pets?','We are a pet-friendly hotel. Please inform us in advance when making your reservation. A nominal pet fee may apply.'],
        ['Is parking available?','Yes, we offer complimentary valet parking for all hotel guests. Self-parking is also available.'],
        ['What payment methods do you accept?','We accept cash, UPI (Google Pay, PhonePe, Paytm), credit/debit cards, and net banking.'],
        ['Can I cancel or modify my booking?','Bookings can be cancelled up to 48 hours before check-in for a full refund. Late cancellations may be subject to a one-night charge.'],
      ]; @endphp
      <div class="col-lg-8 mx-auto">
        <div class="accordion" id="faqAccordion">
          @foreach($faqs as $i => $faq)
          <div class="accordion-item" style="border:1px solid rgba(212,160,23,.2);border-radius:12px;margin-bottom:12px;overflow:hidden;" data-aos="fade-up" data-aos-delay="{{ $i*50 }}">
            <h2 class="accordion-header">
              <button class="accordion-button {{ $i>0?'collapsed':'' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}"
                style="background:var(--white);color:var(--red-dark);font-weight:700;font-size:.95rem;padding:18px 24px;">
                {{ $faq[0] }}
              </button>
            </h2>
            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i===0?'show':'' }}" data-bs-parent="#faqAccordion">
              <div class="accordion-body" style="color:var(--text-muted);font-size:.9rem;line-height:1.7;padding:16px 24px;">{{ $faq[1] }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
